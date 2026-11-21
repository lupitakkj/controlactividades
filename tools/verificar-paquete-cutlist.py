"""Test the actual deployment candidate in a disposable copy; no SQL/migrations."""
from pathlib import Path
import io
import json
import os
import shutil
import subprocess
import tempfile
import zipfile

ROOT = Path(__file__).resolve().parents[1]
PACKAGE = ROOT / 'releases/CutList-20261120-01'
PHP = 'C:/xampp/php82/php.exe'

def run(args, **kwargs):
    r = subprocess.run(args, cwd=ROOT, capture_output=True, text=True, **kwargs)
    if r.returncode:
        raise RuntimeError(r.stdout + r.stderr)
    return r.stdout + r.stderr

def main():
    candidate = Path(tempfile.mkdtemp(prefix='rijaya-cutlist-candidate-'))
    archived = subprocess.check_output(['git', 'archive', '--format=zip', 'e242842'], cwd=ROOT)
    with zipfile.ZipFile(io.BytesIO(archived)) as z:
        for member in z.infolist():
            name = member.filename
            if name.startswith(('app/', 'bootstrap/', 'config/', 'resources/', 'routes/', 'tests/', 'public/', 'lang/')) or name in ('composer.json', 'composer.lock', 'artisan'):
                if name.startswith('bootstrap/cache/') and not name.endswith('.gitignore'):
                    continue
                dest = (candidate / name).resolve()
                if not dest.is_relative_to(candidate.resolve()):
                    raise RuntimeError('Ruta inesperada en archivo base')
                z.extract(member, candidate)
    for path in (PACKAGE / '01_ARCHIVOS_APLICACION').rglob('*'):
        if path.is_file():
            dest = candidate / path.relative_to(PACKAGE / '01_ARCHIVOS_APLICACION')
            dest.parent.mkdir(parents=True, exist_ok=True)
            shutil.copyfile(path, dest)
    for directory in ['storage/framework/views', 'storage/framework/cache', 'storage/framework/sessions', 'storage/logs', 'bootstrap/cache']:
        (candidate / directory).mkdir(parents=True, exist_ok=True)
    # Vendor is reused read-only by convention; application/config/cache live in temp.
    cmd = f"New-Item -ItemType Junction -Path '{candidate / 'vendor'}' -Target '{ROOT / 'vendor'}' | Out-Null"
    run(['powershell', '-NoProfile', '-Command', cmd])
    unit_names = ['CutListCalculationCorrectionTest.php', 'CutListOptimizerTest.php',
                  'CutListMaterialSummaryTest.php',
                  'CutListProjectTest.php', 'CutListMaterialContractTest.php']
    test_paths = []
    for name in unit_names:
        dest = candidate / 'tests/Unit' / name
        dest.parent.mkdir(parents=True, exist_ok=True)
        shutil.copyfile(ROOT / 'tests/Unit' / name, dest)
        test_paths.append(str(dest))
    http = candidate / 'tests/Feature/CutListProjectsHttpTest.php'
    http.parent.mkdir(parents=True, exist_ok=True)
    shutil.copyfile(ROOT / 'tests/Feature/CutListProjectsHttpTest.php', http)
    test_paths.append(str(http))
    boot = candidate / 'package-test-bootstrap.php'
    php_root = json.dumps(str(ROOT).replace('\\', '/'))
    php_candidate = json.dumps(str(candidate).replace('\\', '/'))
    boot.write_text('''<?php
$root=ROOT_PLACEHOLDER;$candidate=CANDIDATE_PLACEHOLDER;
$loader=require $root.'/vendor/autoload.php';
$loader->setPsr4('App\\\\',[$candidate.'/app']);
$loader->setPsr4('Tests\\\\',[$candidate.'/tests']);
$map=[];foreach($loader->getClassMap() as $class=>$file){
 if(str_starts_with($class,'App\\\\')||str_starts_with($class,'Tests\\\\')){
  $relative=(str_starts_with($class,'App\\\\')?'app/':'tests/').str_replace('\\\\','/',substr($class,strpos($class,'\\\\')+1)).'.php';
  if(is_file($candidate.'/'.$relative))$map[$class]=$candidate.'/'.$relative;
 }
}$loader->addClassMap($map);
$_ENV['APP_BASE_PATH']=$_SERVER['APP_BASE_PATH']=$candidate;putenv('APP_BASE_PATH='.$candidate);
$_ENV['APP_ENV']=$_SERVER['APP_ENV']='testing';putenv('APP_ENV=testing');
$_ENV['DB_CONNECTION']=$_SERVER['DB_CONNECTION']='clp1_blocked';putenv('DB_CONNECTION=clp1_blocked');
// Clave aleatoria exclusiva de esta prueba, nunca la configuración real.
$_ENV['APP_KEY']=$_SERVER['APP_KEY']='base64:'.base64_encode(random_bytes(32));putenv('APP_KEY='.$_ENV['APP_KEY']);
'''.replace('ROOT_PLACEHOLDER', php_root).replace('CANDIDATE_PLACEHOLDER', php_candidate), encoding='utf-8')
    result = run([PHP, str(ROOT/'vendor/phpunit/phpunit/phpunit'), '--no-configuration',
                  '--bootstrap', str(boot), '--do-not-cache-result', *test_paths])
    # Confirm classes really came from package/candidate, not the working tree.
    probe = 'require '+json.dumps(str(boot).replace('\\','/'))+';echo (new ReflectionClass(App\\Services\\CutListOptimizer::class))->getFileName();'
    origin = run([PHP, '-r', probe]).strip()
    if candidate.as_posix().lower() not in origin.replace('\\', '/').lower():
        raise RuntimeError('Se cargó un motor fuera del candidato')
    evidence = PACKAGE / '03_VERIFICACION'
    evidence.mkdir(exist_ok=True)
    (evidence/'phpunit-candidato.txt').write_text(result, encoding='utf-8')
    (evidence/'candidato.json').write_text(json.dumps({'directorio_temporal':str(candidate),
        'motor_efectivo':origin,'base':'e242842 + paquete de21archivos',
        'sql_ejecutado':False,'env_productivo_copiado':False},ensure_ascii=False,indent=2),encoding='utf-8')
    print(result)
    print('Origen motor confirmado:', origin)

if __name__ == '__main__':
    main()
