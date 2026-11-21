"""Independent, integer-grid validator for the local fixed-layout experiment.

No application import, SQL, database connection, packing or production mutation.
Each cut is one full-span operation on one current block (no stacked operations).
"""
from __future__ import annotations

import argparse
from collections import Counter
from copy import deepcopy
from decimal import Decimal
import hashlib
import json
from pathlib import Path


class InvalidSequence(ValueError):
    pass


def require(condition: bool, message: str) -> None:
    if not condition:
        raise InvalidSequence(message)


def integer(value, label: str) -> int:
    require(type(value) is int, f"{label}: expected an integer grid coordinate")
    return value


def rect(value: dict, label: str) -> tuple[int, int, int, int]:
    require(isinstance(value, dict), f"{label}: missing rectangle")
    result = tuple(integer(value.get(k), label + '.' + k) for k in ('x', 'y', 'w', 'h'))
    require(result[2] > 0 and result[3] > 0, f"{label}: non-positive dimensions")
    return result


def as_rect(value: tuple[int, int, int, int]) -> dict:
    return dict(zip(('x', 'y', 'w', 'h'), value))


def cm_grid(value, scale: int = 100) -> int:
    """Accept only representational float noise, not a geometric tolerance."""
    scaled = Decimal(str(value)) * scale
    nearest = scaled.to_integral_value()
    require(abs(scaled - nearest) <= Decimal('0.000001'),
            f"A V2 coordinate is not representable on the .01 cm grid: {value}")
    return int(nearest)


def reference_contract(reference: dict) -> dict:
    require(reference.get('unit_scale') == 100, 'Reference grid must be .01 cm')
    require(reference.get('kerf') == 1, 'Reference kerf must be .01 cm')
    root = rect(reference.get('root'), 'reference.root')
    require(root == (0, 0, 30500, 12200), 'Unexpected reference sheet')
    objects = reference.get('objects')
    require(isinstance(objects, list), 'Reference objects missing')
    by_id = {}
    for obj in objects:
        require(isinstance(obj, dict) and isinstance(obj.get('id'), str), 'Invalid reference ID')
        require(obj['id'] not in by_id, 'Duplicate reference ID: ' + obj['id'])
        require(obj.get('kind') in ('piece', 'remnant'), 'Invalid protected kind')
        shape = rect(obj.get('rect', obj), 'object ' + obj['id'])
        x, y, w, h = shape
        require(x >= 0 and y >= 0 and x + w <= root[2] and y + h <= root[3],
                'Object outside the sheet: ' + obj['id'])
        by_id[obj['id']] = {'kind': obj['kind'], 'rect': shape}
    require(Counter(obj['kind'] for obj in by_id.values()) == {'piece': 12, 'remnant': 2},
            'Expected exactly 12 pieces and 2 recoverable remnants')
    entries = list(by_id.items())
    for i, (aid, a) in enumerate(entries):
        ax, ay, aw, ah = a['rect']
        for bid, b in entries[i + 1:]:
            bx, by, bw, bh = b['rect']
            require(not (ax < bx + bw and bx < ax + aw and ay < by + bh and by < ay + ah),
                    f'Protected objects overlap: {aid}/{bid}')
    return {'root': root, 'kerf': 1, 'objects': by_id}


def v2_to_canonical(node: dict, contract: dict) -> dict:
    block = tuple(cm_grid(node[k]) for k in ('x', 'y', 'largo', 'ancho'))
    typ = node.get('tipo')
    if typ in ('corte_vertical', 'corte_horizontal'):
        axis = 'x' if typ == 'corte_vertical' else 'y'
        cut = node.get('corte', {})
        require(cut.get('direccion') == ('vertical' if axis == 'x' else 'horizontal'),
                'V2 direction disagrees with node type')
        first_key, second_key = ('izquierda', 'derecha') if axis == 'x' else ('arriba', 'abajo')
        require(first_key in node, 'V2 cut has no first block')
        result = {'type': 'cut', 'axis': axis, 'pos': cm_grid(cut.get('posicion')),
                  'rect': as_rect(block), 'kerf': cm_grid(cut.get('kerf')),
                  'length': cm_grid(cut.get('longitud')),
                  'first': v2_to_canonical(node[first_key], contract),
                  'second': v2_to_canonical(node[second_key], contract) if second_key in node else None}
        if 'kerf_en_bloque' in cut:
            result['kerf_in_block'] = cm_grid(cut['kerf_en_bloque'])
        return result
    if typ == 'pieza':
        expected = 'P' + str(node.get('pieza_id')) + ':' + str(node.get('numero'))
        require(expected in contract['objects'], 'Unknown V2 piece identity: ' + expected)
        return {'type': 'piece', 'id': expected, 'rect': as_rect(block)}
    if typ in ('retal', 'retal_protegido'):
        matches = [name for name, obj in contract['objects'].items()
                   if obj['kind'] == 'remnant' and obj['rect'] == block]
        if matches:
            require(len(matches) == 1, 'Ambiguous remnant identity')
            return {'type': 'remnant', 'id': matches[0], 'rect': as_rect(block)}
        require(typ != 'retal_protegido', 'A protected V2 remnant changed geometry')
        return {'type': 'waste', 'rect': as_rect(block)}
    raise InvalidSequence('Unresolved or unknown V2 terminal: ' + str(typ))


def validate_tree(tree: dict, contract: dict, declared_cuts=None) -> dict:
    objects = contract['objects']
    seen = Counter()
    recovered = {}
    operations = []
    waste_area = 0
    kerf_area = 0

    def visit(node, block, assigned, route='root'):
        nonlocal waste_area, kerf_area
        require(isinstance(node, dict), route + ': missing node')
        require(rect(node.get('rect'), route) == block, route + ': block geometry changed')
        kind = node.get('type')
        x, y, w, h = block
        if kind in ('piece', 'remnant'):
            oid = node.get('id')
            require(isinstance(oid, str) and oid in objects, route + ': unknown object ID')
            require(assigned == [oid], route + ': object missing, duplicated or joined')
            expected = objects[oid]
            require(expected['kind'] == kind and expected['rect'] == block,
                    route + ': object resized, displaced or fragmented')
            seen[oid] += 1
            require(seen[oid] == 1, route + ': object identity repeated')
            if kind == 'remnant':
                recovered[oid] = block
            return
        if kind == 'waste':
            require(not assigned, route + ': discarded a piece or recoverable remnant')
            waste_area += w * h
            return
        require(kind == 'cut', route + ': unknown node type')
        axis = node.get('axis')
        require(axis in ('x', 'y'), route + ': invalid cut axis')
        require('kerf' not in node or integer(node['kerf'], route + '.kerf') == contract['kerf'],
                route + ': kerf changed')
        pos = integer(node.get('pos'), route + '.pos')
        start, limit = (x, x + w) if axis == 'x' else (y, y + h)
        require(start < pos < limit, route + ': cut is outside current block or on its boundary')
        end = min(limit, pos + contract['kerf'])
        span = h if axis == 'x' else w
        if 'length' in node:
            require(integer(node['length'], route + '.length') == span,
                    route + ': cut does not cross the full block')
        if 'kerf_in_block' in node:
            require(integer(node['kerf_in_block'], route + '.kerf_in_block') == end - pos,
                    route + ': clipped kerf is inconsistent')
        expected_segment = {'from': [pos, y] if axis == 'x' else [x, pos],
                            'to': [pos, y + h] if axis == 'x' else [x + w, pos]}
        if 'segment' in node:
            require(node['segment'] == expected_segment, route + ': shortened or moved segment')
        before, after = [], []
        for oid in assigned:
            ox, oy, ow, oh = objects[oid]['rect']
            a, b = (ox, ox + ow) if axis == 'x' else (oy, oy + oh)
            if b <= pos:
                before.append(oid)
            elif a >= end:
                after.append(oid)
            else:
                raise InvalidSequence(route + ': cut/kerf crosses protected object ' + oid)
        first = (x, y, pos - x, h) if axis == 'x' else (x, y, w, pos - y)
        second = (end, y, x + w - end, h) if axis == 'x' else (x, end, w, y + h - end)
        operations.append({'order': len(operations) + 1, 'route': route,
                           'axis': axis, 'position': pos, 'block': as_rect(block),
                           'segment': expected_segment, 'kerf': contract['kerf'],
                           'kerf_in_block': end - pos})
        kerf_area += (end - pos) * span
        visit(node.get('first'), first, before, route + '.first')
        if second[2] == 0 or second[3] == 0:
            require(node.get('second') is None and not after, route + ': nonempty zero-width child')
        else:
            visit(node.get('second'), second, after, route + '.second')

    visit(tree, contract['root'], list(objects))
    require(seen == Counter({oid: 1 for oid in objects}), 'Protected objects not all recovered once')
    count = len(operations)
    if declared_cuts is not None:
        require(type(declared_cuts) is int and declared_cuts == count,
                'Declared number of operations does not match reconstructed count')
    protected_area = sum(o['rect'][2] * o['rect'][3] for o in objects.values())
    sheet_area = contract['root'][2] * contract['root'][3]
    require(sheet_area == protected_area + waste_area + kerf_area, 'Area is not conserved')
    remnants = []
    for oid, obj in objects.items():
        if obj['kind'] != 'remnant':
            continue
        before = as_rect(obj['rect'])
        after = as_rect(recovered[oid])
        remnants.append({'id': oid, 'before_grid': before, 'after_grid': after,
                         'before_cm': {k: str(Decimal(v) / 100) for k, v in before.items()},
                         'after_cm': {k: str(Decimal(v) / 100) for k, v in after.items()},
                         'unchanged': before == after,
                         'area_cm2_exact': str(Decimal(obj['rect'][2] * obj['rect'][3]) / 10000)})
    return {'valid': True, 'cuts': count, 'pieces': 12, 'recoverable_remnants': 2,
            'remnants': remnants, 'protected_area_grid2': protected_area,
            'waste_area_grid2': waste_area, 'kerf_area_grid2': kerf_area,
            'sheet_area_grid2': sheet_area, 'operations': operations}


def attempt(tree, contract, declared_cuts=None):
    try:
        return validate_tree(tree, contract, declared_cuts)
    except (InvalidSequence, KeyError, TypeError, ValueError) as error:
        return {'valid': False, 'reason': str(error)}


def leaves(tree, kind=None):
    result = []
    if tree.get('type') == 'cut':
        result += leaves(tree['first'], kind)
        if tree.get('second') is not None:
            result += leaves(tree['second'], kind)
    elif kind is None or tree.get('type') == kind:
        result.append(tree)
    return result


def negative_tests(valid_tree, contract):
    tests = []
    def run(name, mutate=None, declared=None):
        candidate = deepcopy(valid_tree)
        if mutate:
            mutate(candidate)
        verdict = attempt(candidate, contract, declared)
        tests.append({'name': name, 'rejected': not verdict['valid'], 'reason': verdict.get('reason')})
        require(not verdict['valid'], 'Validator wrongly accepted negative case: ' + name)
        return verdict
    run('changed kerf', lambda t: t.update(kerf=2))
    run('short full-block operation', lambda t: t.update(length=(t['rect']['h'] if t['axis'] == 'x' else t['rect']['w']) - 1))
    run('displaced piece', lambda t: leaves(t, 'piece')[0]['rect'].__setitem__('x', leaves(t, 'piece')[0]['rect']['x'] + 1))
    run('missing piece', lambda t: leaves(t, 'piece')[0].update(type='waste'))
    run('duplicate identity', lambda t: leaves(t, 'piece')[1].update(id=leaves(t, 'piece')[0]['id']))
    run('discarded recoverable remnant', lambda t: leaves(t, 'remnant')[0].update(type='waste'))
    run('resized recoverable remnant', lambda t: leaves(t, 'remnant')[0]['rect'].__setitem__('w', leaves(t, 'remnant')[0]['rect']['w'] - 1))
    remnant_id, remnant = next((oid, o) for oid, o in contract['objects'].items() if o['kind'] == 'remnant')
    rx, ry, rw, rh = remnant['rect']
    def parent_of(node, oid):
        if node.get('type') != 'cut':
            return None
        for child in (node.get('first'), node.get('second')):
            if child is not None and child.get('type') == 'remnant' and child.get('id') == oid:
                return node
        for child in (node.get('first'), node.get('second')):
            found = parent_of(child, oid) if child is not None else None
            if found:
                return found
        return None
    def cross_remnant(t):
        # Move the remnant's own final separating cut into its interior.
        # Other protected rectangles stay on the original opposite side;
        # this specifically exercises the remnant-crossing rejection.
        parent = parent_of(t, remnant_id)
        require(parent is not None, 'No separating parent for protected remnant')
        parent['pos'] = rx + max(1, rw // 2) if parent['axis'] == 'x' else ry + max(1, rh // 2)
        parent.pop('kerf_in_block', None)
    crossed = run('cut across recoverable remnant', cross_remnant)
    require('crosses protected object ' + remnant_id in crossed['reason'],
            'The remnant-crossing negative case did not reach its intended guard')
    def subdivide_remnant(t):
        leaf = next(item for item in leaves(t, 'remnant') if item['id'] == remnant_id)
        x, y, w, h = rect(leaf['rect'], 'negative remnant')
        pos = x + w // 2
        leaf.clear()
        leaf.update(type='cut', axis='x', pos=pos, kerf=contract['kerf'],
                    rect=as_rect((x, y, w, h)),
                    first={'type': 'waste', 'rect': as_rect((x, y, pos - x, h))},
                    second={'type': 'waste', 'rect': as_rect((pos + 1, y, x + w - pos - 1, h))})
    divided = run('subdivide recoverable remnant into geometrically valid waste blocks', subdivide_remnant)
    require('crosses protected object ' + remnant_id in divided['reason'],
            'Subdividing a remnant was not rejected specifically as protected-object damage')
    run('missing subblock', lambda t: t.update(first=None))
    run('underreported operations', declared=validate_tree(valid_tree, contract)['cuts'] - 1)
    return tests


def fixed_layout_lower_bound(contract: dict, validated_upper_bound: int) -> dict:
    """Check a geometric 15-cut certificate independent of search discretization.

    The argument is for this fixed layout and indivisible protected rectangles,
    not for alternative packings, machine stacking or unrestricted cutting.
    """
    rx, ry, rw, rh = contract['root']
    objects = contract['objects']
    piece_rects = [obj['rect'] for obj in objects.values() if obj['kind'] == 'piece']
    max_right = max(obj['rect'][0] + obj['rect'][2] for obj in objects.values())
    max_piece_bottom = max(y + h for x, y, w, h in piece_rects)
    bottom_pieces = [(x, y, w, h) for x, y, w, h in piece_rects if y + h == max_piece_bottom]
    bottom_right = max(x + w for x, y, w, h in bottom_pieces)
    a = (max_right, ry, rx + rw - max_right, rh)
    b = (rx, max_piece_bottom, bottom_right - rx, ry + rh - max_piece_bottom)
    require(a[2] > 0 and b[2] > 0 and b[3] > 0, 'Empty waste-witness region')

    def overlaps(left, right):
        x, y, w, h = left
        u, v, q, t = right
        return x < u + q and u < x + w and y < v + t and v < y + h

    require(all(not overlaps(a, obj['rect']) and not overlaps(b, obj['rect'])
                for obj in objects.values()), 'A waste witness crosses a protected object')
    barriers = []
    for oid, obj in objects.items():
        x, y, w, h = obj['rect']
        if (obj['kind'] == 'remnant' and b[0] + b[2] < x
                and x + w < a[0] and y < b[1]
                and y + h >= b[1] + b[3]):
            barriers.append(oid)
    require(bool(barriers), 'No intact remnant separates the waste witness regions')
    budget = 14
    maximum_kerf_area_per_cut = max(rw, rh) * contract['kerf']
    maximum_removed_area = budget * maximum_kerf_area_per_cut
    require(a[2] * a[3] > maximum_removed_area and b[2] * b[3] > maximum_removed_area,
            'Saw kerf could consume an entire waste witness region')
    protected_leaves = len(objects)
    required_waste_leaves = 2
    require(protected_leaves + required_waste_leaves > budget + 1,
            'Binary-tree leaf bound does not rule out the target budget')
    lower_bound = protected_leaves + required_waste_leaves - 1
    return {
        'checked': True,
        'scope': 'This exact fixed layout; 12 finished pieces and 2 indivisible remnants; '
                 'axis-aligned full-block guillotine cuts, kerf .01 cm, no stacking.',
        'target_ruled_out': 'At most 14 operations',
        'witness_A_grid': as_rect(a), 'witness_B_grid': as_rect(b),
        'witness_A_area_cm2': str(Decimal(a[2] * a[3]) / 10000),
        'witness_B_area_cm2': str(Decimal(b[2] * b[3]) / 10000),
        'max_kerf_area_per_cut_cm2': str(Decimal(maximum_kerf_area_per_cut) / 10000),
        'max_kerf_area_14_cuts_cm2': str(Decimal(maximum_removed_area) / 10000),
        'barrier_remnant_ids': barriers,
        'facts': {
            'witness_interiors_contain_no_protected_rectangle': True,
            'each_witness_exceeds_all_14_saw_slabs_combined': True,
            'barrier_spans_all_witness_B_y_and_lies_between_A_and_B_x': True,
            'minimum_protected_terminal_blocks': protected_leaves,
            'minimum_additional_waste_terminal_blocks_under_14_cuts': required_waste_leaves,
            'required_leaves': protected_leaves + required_waste_leaves,
            'maximum_leaves_from_14_binary_or_unary_cuts': budget + 1,
        },
        'proof': [
            'Use interiors of A and B, excluding their boundaries. Each is initially waste.',
            'Every cut removes at most sheet_max_side*kerf area. With at most 14 cuts, '
            'neither A nor B can be fully consumed by saw slabs; each retains material.',
            'If one rectangular waste terminal contained a surviving point in both regions, '
            'its x interval would cross the barrier remnant, and its y interval would contain '
            'the B point, strictly inside the barrier y range. It would overlap the intact '
            'barrier with positive area. Therefore at least two waste terminals are necessary.',
            'The 14 protected objects need 14 distinct exact terminal blocks. Together with '
            'at least two waste terminals this requires 16 leaves. A cut splits only one '
            'block into at most two, so 14 operations can create at most 15 leaves. '
            'Unary clipped-edge cuts do not increase that maximum. Contradiction.',
        ],
        'lower_bound_cuts': lower_bound,
        'validated_upper_bound_cuts': validated_upper_bound,
        'minimum_for_this_model_certified': validated_upper_bound == lower_bound,
        'minimum_cuts_this_model': lower_bound if validated_upper_bound == lower_bound else None,
        'not_a_claim_about_other_packings_or_machines': True,
    }


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument('--reference', type=Path, default=Path('docs/evidencias/CL-CUT-EXPERIMENTO/referencia-v2.json'))
    parser.add_argument('--search', type=Path, default=Path('docs/evidencias/CL-CUT-EXPERIMENTO/busqueda.json'))
    parser.add_argument('--output', type=Path, default=Path('docs/evidencias/CL-CUT-EXPERIMENTO/validacion.json'))
    args = parser.parse_args()
    reference = json.loads(args.reference.read_text(encoding='utf-8-sig'))
    contract = reference_contract(reference)
    baseline = v2_to_canonical(reference['arbol_v2'], contract)
    baseline_report = attempt(baseline, contract)
    require(baseline_report['valid'], 'V2 baseline failed independent validation: ' + str(baseline_report))
    v2_alternatives = []
    for alternative in reference.get('alternativas_v2', []):
        candidate = v2_to_canonical(alternative['arbol'], contract)
        verdict = attempt(candidate, contract, alternative.get('cantidad_cortes'))
        v2_alternatives.append({'name': alternative.get('id'), **verdict})
    results = []
    if args.search.exists():
        search = json.loads(args.search.read_text(encoding='utf-8-sig'))
        require(search.get('scale', search.get('unit_scale')) == 100, 'Search scale changed')
        require(search.get('kerf') == 1, 'Search kerf changed')
        require(search.get('reference_sha256') == hashlib.sha256(args.reference.read_bytes()).hexdigest(),
                'Search was run against a different reference file; rerun after exporting the reference')
        for alternative in search.get('alternatives', []):
            if alternative.get('tree') is None:
                results.append({'name': alternative.get('name'), 'valid': None,
                                'search_status': alternative.get('status'),
                                'reason': 'No sequence produced; geometric validation is not applicable. '
                                          'The independent lower-bound certificate is evaluated separately.'})
                continue
            verdict = attempt(alternative.get('tree'), contract, alternative.get('cuts'))
            results.append({'name': alternative.get('name'), **verdict})
    output = {'reference_sha256': hashlib.sha256(args.reference.read_bytes()).hexdigest(),
              'unit_scale': 100, 'kerf': 1, 'validation_independent_of_solver': True,
              'semantics': 'One full-span cut per block, .01 cm kerf; no stacking; clipped boundary kerf allowed as V2.',
              'baseline': baseline_report, 'v2_alternatives': v2_alternatives,
              'alternatives': results,
              'negative_tests': negative_tests(baseline, contract),
              'fixed_layout_certificate': fixed_layout_lower_bound(contract, baseline_report['cuts'])}
    args.output.parent.mkdir(parents=True, exist_ok=True)
    args.output.write_text(json.dumps(output, ensure_ascii=False, indent=2) + '\n', encoding='utf-8')
    print('V2:', baseline_report['cuts'], 'cuts; 12 pieces and 2 unchanged recoverable remnants.')
    for item in v2_alternatives:
        print('V2', item['name'], ':', 'VALID ' + str(item['cuts']) if item['valid'] else 'REJECTED ' + item['reason'])
    for item in results:
        state = ('VALID ' + str(item['cuts']) if item['valid'] is True
                 else 'NO SEQUENCE ' + str(item.get('search_status')) if item['valid'] is None
                 else 'REJECTED ' + item['reason'])
        print(item['name'], ':', state)
    print('Negative cases rejected:', len(output['negative_tests']))
    print('Fixed-layout certified minimum:', output['fixed_layout_certificate']['minimum_cuts_this_model'])


if __name__ == '__main__':
    main()
