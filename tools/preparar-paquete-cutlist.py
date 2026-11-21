"""Build local CutList candidate. Never connects, deploys, runs SQL or alters Git."""
from pathlib import Path
import difflib
import hashlib
import json
import re
import shutil
import subprocess

ROOT = Path(__file__).resolve().parents[1]
OUT = ROOT / 'releases/CutList-20261120-01'
BASE = 'e242842'

def git_file(name):
    r = subprocess.run(['git', 'show', BASE + ':' + name], cwd=ROOT, capture_output=True)
    return r.stdout if r.returncode == 0 else None

def digest(data):
    return hashlib.sha256(data).hexdigest()

def build():
    files = OUT / '01_ARCHIVOS_APLICACION'
    if files.exists():
        raise SystemExit('Ya existe la carpeta de aplicación; no se sobrescribe el paquete.')
    files.mkdir(parents=True)
    names = [
        'app/Http/Controllers/CutListProyectoController.php',
        'app/Http/Controllers/MaterialController.php',
        'app/Models/CutListProyecto.php', 'app/Models/CutListProyectoPieza.php',
        'app/Models/CutListProyectoHoja.php', 'app/Models/Materia.php',
        'app/Models/Pieza.php', 'app/Models/Hoja.php',
        'app/Policies/CutListProyectoPolicy.php',
        'app/Services/CutListProjectService.php',
        'app/Services/CutListMaterialSummary.php',
        'app/Services/CutListOptimizer.php',
        'app/View/Components/AppLayout.php',
        'resources/views/cutlist/index.blade.php',
        'resources/views/layouts/app.blade.php',
        'public/build/manifest.json',
    ]
    vite = json.loads((ROOT / 'public/build/manifest.json').read_text())
    for entry in vite.values():
        for asset in [entry.get('file'), *entry.get('css', []), *entry.get('assets', [])]:
            if asset:
                names.append('public/build/' + asset)
    for name in dict.fromkeys(names):
        target = files / name
        target.parent.mkdir(parents=True, exist_ok=True)
        shutil.copyfile(ROOT / name, target)

    # Shared files are candidates from the known commit plus ONLY CutList.
    # Never take all current web/nav changes from other modules.
    web = (git_file('routes/web.php') or b'').decode('utf-8')
    current_web = (ROOT / 'routes/web.php').read_text(encoding='utf-8-sig')
    start = current_web.index('// CUTLIST - PROYECTOS PRIVADOS')
    end = current_web.index("Route::get('/prueba-tablas-ticketsapp'", start)
    block = current_web[start:end].rstrip()
    old_start = web.index('// CUTLIST - SIN AUTENTICACIÓN')
    old_end = web.index("Route::get('/prueba-tablas-ticketsapp'", old_start)
    web = web[:old_start] + block + '\n\n' + web[old_end:]

    api = (git_file('routes/api.php') or b'').decode('utf-8')
    # All removed endpoints in this baseline belong to the old global CutList API.
    api, removed = re.subn(r"^Route::(?:get|post|put|delete)\('/(?:materiales|hojas|piezas)(?:/[^']*)?'[^\n]*\n?", '', api, flags=re.M)
    api, optimizer_removed = re.subn(r"^Route::post\('/cutlist/optimizar'[^\n]*\n?", '', api, flags=re.M)
    assert removed == 12 and optimizer_removed == 1, (removed, optimizer_removed)
    api += '\n// CutList privado usa sesión web/CSRF en routes/web.php.\n'

    nav = (git_file('resources/views/layouts/navigation.blade.php') or b'').decode('utf-8')
    current_nav = (ROOT / 'resources/views/layouts/navigation.blade.php').read_text(encoding='utf-8-sig')
    link_start = current_nav.index('        {{-- CUTLIST:')
    link_end = current_nav.index('        @endif', link_start) + len('        @endif')
    link = current_nav[link_start:link_end]
    marker = '        {{-- Los diseñadores solo ven Dashboard y Agenda Corporativa. --}}'
    assert nav.count(marker) == 1
    nav = nav.replace(marker, link + '\n\n' + marker)
    # Coordinated shell fixes needed by the embedded page; no CO/import gates.
    nav = nav.replace('sidebarOpen && window.innerWidth <= 768', 'sidebarOpen && viewportMovil')
    nav = nav.replace('!sidebarOpen && window.innerWidth <= 768', '!sidebarOpen && viewportMovil')
    nav, overlay = re.subn(r'    @media \(max-width: 768px\) \{\s*#sidebarMobileOverlay\s*\{\s*display: none;\s*\}\s*#sidebarMobileOverlay.visible\s*\{\s*display: block;\s*\}\s*\}', '', nav)
    assert overlay == 1, overlay
    generated = {'routes/web.php': web, 'routes/api.php': api,
                 'resources/views/layouts/navigation.blade.php': nav}
    for name, text in generated.items():
        target = files / name
        target.parent.mkdir(parents=True, exist_ok=True)
        target.write_text(text, encoding='utf-8', newline='\n')

    manifest = {'base_local': BASE, 'produccion_comparada': False,
                'estado': 'CANDIDATO_NO_PUBLICAR_HASTA_VALIDAR_DESTINO_Y_MYSQL', 'archivos': []}
    patch = []
    for target in sorted(files.rglob('*')):
        if not target.is_file():
            continue
        name = target.relative_to(files).as_posix()
        content = target.read_bytes()
        base = git_file(name)
        allowed = [] if base is None else list(dict.fromkeys([
            digest(base), digest(base.replace(b'\r\n', b'\n').replace(b'\n', b'\r\n'))]))
        manifest['archivos'].append({'ruta': name, 'sha256': digest(content),
            'bytes': len(content), 'base_sha256_admitidos': allowed,
            'generado_selectivamente': name in generated,
            'origen': 'HEAD + CutList y shell móvil' if name in generated else 'archivo local verificado'})
        if name.endswith(('.php', '.json')):
            old = base.decode('utf-8-sig').splitlines(True) if base else []
            new = content.decode('utf-8-sig').splitlines(True)
            patch += difflib.unified_diff(old, new, fromfile='a/' + name if base else '/dev/null', tofile='b/' + name)
    (OUT / 'MANIFIESTO.json').write_text(json.dumps(manifest, ensure_ascii=False, indent=2), encoding='utf-8')
    (OUT / 'CAMBIOS_RESPECTO_BASE.patch').write_text(''.join(patch), encoding='utf-8')
    print(f'Paquete preparado: {len(manifest["archivos"])} archivos de aplicación; SQL no ejecutado.')

if __name__ == '__main__':
    build()
