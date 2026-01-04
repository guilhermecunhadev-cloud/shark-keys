<?php
declare(strict_types=1);

function load_config(): array {
    $path = __DIR__ . '/app.php';
    if (!file_exists($path)) {
        $example = __DIR__ . '/app.example.php';
        if (file_exists($example)) {
            copy($example, $path);
        }
    }
    return require $path;
}

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $cfg = load_config()['db'];
    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s',
        $cfg['host'], $cfg['port'], $cfg['name'], $cfg['charset']
    );
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    $pdo = new PDO($dsn, $cfg['user'], $cfg['pass'], $options);
    return $pdo;
}

function base_url(string $path = ''): string {
    $base = rtrim(load_config()['app']['base_url'], '/');
    $path = ltrim($path, '/');
    return $base . '/' . $path;
}

function app_name(): string {
    return load_config()['app']['name'];
}

