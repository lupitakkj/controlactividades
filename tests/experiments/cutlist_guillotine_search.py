"""Fixed-layout guillotine experiment. No application changes, SQL or deployment.

Every rectangle (piece or recoverable remnant) is immutable. Search coordinates
are integers in units of .01 cm. The finite candidate set uses object far edges
and near edges minus kerf, not every possible continuous cut coordinate.
"""
from __future__ import annotations

import argparse
import hashlib
import json
import time
from decimal import Decimal
from functools import lru_cache
from pathlib import Path

ROOT = Path(__file__).resolve().parents[2]
DEFAULT_REFERENCE = ROOT / 'docs/evidencias/CL-CUT-EXPERIMENTO/referencia-v2.json'
DEFAULT_OUTPUT = ROOT / 'docs/evidencias/CL-CUT-EXPERIMENTO/busqueda.json'
INF = 10**9


class LimitReached(RuntimeError):
    pass


def cm_grid(value, scale=100):
    exact = Decimal(str(value)) * scale
    if exact != exact.to_integral_value():
        raise ValueError(f'Coordinate not on declared grid: {value}')
    return int(exact)


def rect_dict(block):
    x, y, x1, y1 = block
    return {'x': x, 'y': y, 'w': x1-x, 'h': y1-y}


def count_cuts(tree):
    if tree is None or tree['type'] != 'cut':
        return 0
    return 1 + count_cuts(tree['first']) + count_cuts(tree.get('second'))


class FixedGuillotineSearch:
    def __init__(self, root, objects, kerf, seconds=60, max_states=1_000_000):
        self.root = (root['x'], root['y'], root['x']+root['w'], root['y']+root['h'])
        self.objects = objects
        self.kerf = kerf
        self.deadline = time.monotonic()+seconds
        self.max_states = max_states
        self.stats = {'states': 0, 'candidate_coordinates': 0, 'valid_splits': 0,
                      'rejected_crossing_object': 0, 'bound_prunes': 0}
        self.rects = [(o['x'], o['y'], o['x']+o['w'], o['y']+o['h']) for o in objects]
        self.areas = [o['w']*o['h'] for o in objects]
        if len({o['id'] for o in objects}) != len(objects):
            raise ValueError('Object IDs must be unique')
        if kerf < 0:
            raise ValueError('Negative kerf')
        for i, a in enumerate(self.rects):
            if not (self.root[0] <= a[0] < a[2] <= self.root[2]
                    and self.root[1] <= a[1] < a[3] <= self.root[3]):
                raise ValueError('Object outside sheet or nonpositive size')
            for b in self.rects[:i]:
                if min(a[2], b[2]) > max(a[0], b[0]) and min(a[3], b[3]) > max(a[1], b[1]):
                    raise ValueError('Protected objects overlap')

    def guard(self):
        self.stats['states'] += 1
        if self.stats['states'] > self.max_states or time.monotonic() > self.deadline:
            raise LimitReached('Declared search limit reached')

    def lower_bound(self, block, ids):
        if not ids:
            return 0
        n = len(ids)
        residual = (block[2]-block[0])*(block[3]-block[1])-sum(self.areas[i] for i in ids)
        # With n-1 cuts and n protected leaves there can be no waste leaf.
        # Bound saw area by the longest side of this block per operation.
        max_saw = (n-1)*self.kerf*max(block[2]-block[0], block[3]-block[1])
        return n if residual > max_saw else n-1

    def splits(self, block, ids, axis_order=(0, 1), descending=False):
        for axis in axis_order:
            low, high = block[axis], block[axis+2]
            positions = {self.rects[i][axis+2] for i in ids}
            positions |= {self.rects[i][axis]-self.kerf for i in ids}
            for pos in sorted(positions, reverse=descending):
                self.stats['candidate_coordinates'] += 1
                if not low < pos < high:
                    continue
                end = min(high, pos+self.kerf)
                before, after = [], []
                for i in ids:
                    rect = self.rects[i]
                    if rect[axis+2] <= pos:
                        before.append(i)
                    elif rect[axis] >= end:
                        after.append(i)
                    else:
                        self.stats['rejected_crossing_object'] += 1
                        break
                else:
                    a, b = list(block), list(block)
                    a[axis+2] = pos
                    b[axis] = end
                    b = tuple(b) if end < high else None
                    self.stats['valid_splits'] += 1
                    yield axis, pos, tuple(a), tuple(before), b, tuple(after)

    def leaf(self, block, ids):
        if not ids:
            return {'type': 'waste', 'rect': rect_dict(block)}
        if len(ids) == 1 and self.rects[ids[0]] == block:
            obj = self.objects[ids[0]]
            return {'type': obj['kind'], 'id': obj['id'], 'rect': rect_dict(block)}
        return None

    def cut(self, block, axis, pos, first, second):
        return {'type': 'cut', 'axis': 'x' if axis == 0 else 'y', 'pos': pos,
                'kerf': self.kerf, 'rect': rect_dict(block), 'first': first, 'second': second}

    def greedy(self, axis_order=(0, 1), descending=False):
        """V2-style first-valid split, without changing any protected rectangle."""
        def visit(block, ids):
            self.guard()
            leaf = self.leaf(block, ids)
            if leaf is not None:
                return leaf
            for axis, pos, a, ai, b, bi in self.splits(block, ids, axis_order, descending):
                first = visit(a, ai)
                second = visit(b, bi) if b else None
                if first is None or (b and second is None):
                    return None
                return self.cut(block, axis, pos, first, second)
            return None
        return visit(self.root, tuple(range(len(self.objects))))

    def solve(self, limit=14):
        """Memoized exact minimization within the finite candidate family and cap."""
        @lru_cache(maxsize=None)
        def visit(block, ids, cap):
            self.guard()
            leaf = self.leaf(block, ids)
            if leaf is not None:
                return 0, leaf
            lower = self.lower_bound(block, ids)
            if cap < lower:
                self.stats['bound_prunes'] += 1
                return INF, None
            best, chosen = INF, None
            options = list(self.splits(block, ids))
            # Try two populated subblocks before clean-up trims.
            options.sort(key=lambda s: (not(s[3] and s[5]), abs(len(s[3])-len(s[5]))))
            for axis, pos, a, ai, b, bi in options:
                la = self.lower_bound(a, ai)
                lb = self.lower_bound(b, bi) if b else 0
                bound = min(cap, best-1)
                if 1+la+lb > bound:
                    self.stats['bound_prunes'] += 1
                    continue
                ca, first = visit(a, ai, bound-1-lb)
                if ca == INF:
                    continue
                cb, second = visit(b, bi, bound-1-ca) if b else (0, None)
                cost = 1+ca+cb
                if first is not None and (not b or second is not None) and cost <= cap and cost < best:
                    best, chosen = cost, self.cut(block, axis, pos, first, second)
                    if best == lower:
                        break
            return best, chosen
        cost, tree = visit(self.root, tuple(range(len(self.objects))), limit)
        self.stats['cache'] = visit.cache_info()._asdict()
        return cost, tree


def flatten(tree):
    cuts = []
    def visit(node):
        if node is None or node['type'] != 'cut':
            return
        block = node['rect']
        cuts.append({'order': len(cuts)+1, 'axis': node['axis'], 'position': node['pos'],
                     'block': block, 'kerf': node['kerf'],
                     'length': block['h'] if node['axis'] == 'x' else block['w']})
        visit(node['first']); visit(node.get('second'))
    visit(tree)
    return cuts


def normalize_reference(data):
    scale = data.get('unit_scale', 100)
    if 'objects' in data and 'root' in data:
        return data['root'], data['objects'], data['kerf'], scale
    objects = []
    for group, kind in [('piezas', 'piece'), ('retales_recuperables', 'remnant')]:
        for obj in data[group]:
            objects.append({'id': str(obj['id']), 'kind': kind, 'x': cm_grid(obj['x'], scale),
                            'y': cm_grid(obj['y'], scale), 'w': cm_grid(obj['largo'], scale),
                            'h': cm_grid(obj['ancho'], scale)})
    return {'x': 0, 'y': 0, 'w': cm_grid(data['hoja']['largo'], scale),
            'h': cm_grid(data['hoja']['ancho'], scale)}, objects, cm_grid(data['configuracion']['kerf'], scale), scale


def self_test():
    root = {'x': 0, 'y': 0, 'w': 100, 'h': 100}
    piece = {'id': 'P1', 'kind': 'piece', **root}
    search = FixedGuillotineSearch(root, [piece], 1)
    assert search.solve(0)[0] == 0
    partial = dict(piece, w=50, h=40)
    search = FixedGuillotineSearch(root, [partial], 1)
    assert search.solve(1)[1] is None
    cost, tree = search.solve(2)
    assert cost == count_cuts(tree) == 2
    two = [dict(piece, w=50), dict(piece, id='R1', kind='remnant', x=51, w=49)]
    search = FixedGuillotineSearch(root, two, 1)
    cost, tree = search.solve(1)
    assert cost == 1 and count_cuts(tree) == 1
    assert tree['first']['id'] == 'P1' and tree['second']['id'] == 'R1'
    assert all(isinstance(tree['rect'][key], int) for key in root)
    print('SELF TEST PASS: exact fit0, partial piece2, bound rejects1, intact remnant1, integer geometry.')


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument('--reference', type=Path, default=DEFAULT_REFERENCE)
    parser.add_argument('--output', type=Path, default=DEFAULT_OUTPUT)
    parser.add_argument('--seconds', type=float, default=60)
    parser.add_argument('--max-states', type=int, default=1_000_000)
    parser.add_argument('--self-test', action='store_true')
    args = parser.parse_args()
    if args.self_test:
        self_test(); return
    raw = args.reference.read_bytes()
    data = json.loads(raw.decode('utf-8-sig'))
    root, objects, kerf, scale = normalize_reference(data)
    output = {'experiment_only': True, 'reference_sha256': hashlib.sha256(raw).hexdigest(),
              'unit_scale': scale, 'root': root, 'kerf': kerf, 'objects': objects,
              'candidate_family': 'Object far edges and near edges minus kerf, both axes; trims allowed.',
              'continuous_optimality_claimed': False,
              'count_model': 'One full-block guillotine operation per cut node, no simultaneous stacking.',
              'boundary_model': 'Kerf clipped at the upper/right boundary exactly as V2; no lower/left overhang.',
              'alternatives': []}
    for axis_order, label in [((0, 1), 'vertical_first'), ((1, 0), 'horizontal_first')]:
        for descending in [False, True]:
            search = FixedGuillotineSearch(root, objects, kerf, args.seconds, args.max_states)
            started = time.monotonic()
            try:
                tree = search.greedy(axis_order, descending)
                status = 'complete' if tree else 'incomplete'
            except LimitReached:
                tree, status = None, 'limit_reached'
            output['alternatives'].append({'name': label+('_descending' if descending else '_ascending'),
                'status': status, 'cuts': count_cuts(tree) if tree else None, 'tree': tree,
                'steps': flatten(tree) if tree else [], 'statistics': search.stats,
                'elapsed_seconds': round(time.monotonic()-started, 6)})
    search = FixedGuillotineSearch(root, objects, kerf, args.seconds, args.max_states)
    started = time.monotonic()
    try:
        cost, tree = search.solve(14)
        status = 'improvement_found' if tree else 'no_solution_at_most14_in_candidate_family'
    except LimitReached:
        cost, tree, status = INF, None, 'limit_reached_inconclusive'
    output['alternatives'].append({'name': 'memoized_search_at_most14', 'status': status,
        'cuts': cost if tree else None, 'tree': tree, 'steps': flatten(tree) if tree else [],
        'statistics': search.stats, 'limits': {'seconds': args.seconds, 'max_states': args.max_states},
        'elapsed_seconds': round(time.monotonic()-started, 6)})
    search15 = FixedGuillotineSearch(root, objects, kerf, args.seconds, args.max_states)
    started = time.monotonic()
    try:
        cost15, tree15 = search15.solve(15)
        status15 = 'complete' if tree15 else 'no_solution_in_candidate_family_at_most15'
    except LimitReached:
        cost15, tree15, status15 = INF, None, 'limit_reached_inconclusive'
    output['alternatives'].append({'name': 'memoized_best_at_most15', 'status': status15,
        'cuts': cost15 if tree15 else None, 'tree': tree15, 'steps': flatten(tree15) if tree15 else [],
        'statistics': search15.stats, 'limits': {'seconds': args.seconds, 'max_states': args.max_states},
        'elapsed_seconds': round(time.monotonic()-started, 6)})
    output['best_found'] = min((a['cuts'] for a in output['alternatives'] if a['cuts'] is not None), default=None)
    output['general_lower_bound'] = search.lower_bound(search.root, tuple(range(len(objects))))
    args.output.parent.mkdir(parents=True, exist_ok=True)
    args.output.write_text(json.dumps(output, ensure_ascii=False, indent=2), encoding='utf-8')
    for alternative in output['alternatives']:
        print(alternative['name'], alternative['status'], 'cuts=', alternative['cuts'],
              'states=', alternative['statistics']['states'], 'seconds=', alternative['elapsed_seconds'])
    print('Best found:', output['best_found'], '; no absolute continuous optimum claimed.')


if __name__ == '__main__':
    main()
