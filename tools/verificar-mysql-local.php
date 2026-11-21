<?php

// Sonda CLI local: carga la configuracion efectiva de Laravel sin arrancar
// proveedores de la aplicacion, middleware, sesiones ni tareas de inicio.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require dirname(__DIR__).'/vendor/autoload.php';

try {
    $app = require dirname(__DIR__).'/bootstrap/app.php';
    $app->bootstrapWith([
        Illuminate\Foundation\Bootstrap\LoadEnvironmentVariables::class,
        Illuminate\Foundation\Bootstrap\LoadConfiguration::class,
    ]);

    $config = $app->make('config');
    $mysql = $config->get('database.connections.mysql', []);
    if ($config->get('database.default') !== 'mysql'
        || ($mysql['driver'] ?? null) !== 'mysql'
        || ($mysql['host'] ?? null) !== '127.0.0.1'
        || (string) ($mysql['port'] ?? '') !== '3307'
        || ($mysql['database'] ?? null) !== 'checador_final'
        || !empty($mysql['url'])
        || !empty($mysql['unix_socket'])
        || !empty($mysql['read'])
        || !empty($mysql['write'])
        || isset(($mysql['options'] ?? [])[PDO::MYSQL_ATTR_INIT_COMMAND])) {
        fwrite(STDERR, "ERROR: configuracion MySQL fuera del destino local autorizado. No se intento conectar.\n");
        exit(2);
    }

    if (in_array('--configuration-only', $argv, true)) {
        echo "Configuracion Laravel local validada: 127.0.0.1:3307 / checador_final. Sin conexion.\n";
        exit(0);
    }

    // Bloquea conexiones alternativas solamente en este proceso de la sonda.
    $mysql['options'][PDO::ATTR_TIMEOUT] = 5;
    $config->set('database.connections', ['mysql' => $mysql]);
    (new Illuminate\Database\DatabaseServiceProvider($app))->register();
    $pdo = $app->make('db')->connection('mysql')->getPdo();
    $result = $pdo->query('SELECT 1 AS conexion, DATABASE() AS base, @@port AS puerto')->fetch(PDO::FETCH_ASSOC);
    if ((int) ($result['conexion'] ?? 0) !== 1
        || ($result['base'] ?? null) !== 'checador_final'
        || (int) ($result['puerto'] ?? 0) !== 3307) {
        throw new RuntimeException('La identidad del servidor no coincide.');
    }
    echo "Conexion Laravel/PDO MySQL verificada: 127.0.0.1:3307 / checador_final; SELECT 1 OK.\n";
} catch (Throwable $error) {
    // No imprimir excepciones: pueden contener SQL, rutas o credenciales.
    fwrite(STDERR, "ERROR: no se pudo verificar la conexion MySQL local de Laravel. Revisar el servicio y sus logs.\n");
    exit(1);
}
