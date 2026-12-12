<?php
// Conexión a PostgreSQL. Orígenes de las credenciales, en este orden:
//   1. DATABASE_URL  (postgresql://usuario:clave@host/base?sslmode=require), como la entrega Neon.
//   2. DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS (y opcional DB_SSLMODE).
//   3. includes/config.local.php (desarrollo local; está en .gitignore).
function credenciales_bd(): array {
    $url = getenv('DATABASE_URL');
    if ($url) {
        $p = parse_url($url);
        if ($p && !empty($p['host'])) {
            parse_str($p['query'] ?? '', $q);
            return [
                'host' => $p['host'], 'port' => $p['port'] ?? 5432,
                'dbname' => ltrim($p['path'] ?? '', '/'),
                'user' => urldecode($p['user'] ?? ''), 'pass' => urldecode($p['pass'] ?? ''),
                'sslmode' => $q['sslmode'] ?? 'require',
            ];
        }
    }
    if (getenv('DB_HOST')) {
        return [
            'host' => getenv('DB_HOST'), 'port' => getenv('DB_PORT') ?: 5432,
            'dbname' => getenv('DB_NAME') ?: '', 'user' => getenv('DB_USER') ?: '', 'pass' => getenv('DB_PASS') ?: '',
            'sslmode' => getenv('DB_SSLMODE') ?: 'prefer',
        ];
    }
    return require __DIR__ . '/config.local.php';
}

try {
    $config = credenciales_bd();
    $dsn = "pgsql:host={$config['host']};port={$config['port']};dbname={$config['dbname']}";
    if (!empty($config['sslmode'])) $dsn .= ";sslmode={$config['sslmode']}";
    $pdo = new PDO($dsn, $config['user'], $config['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
} catch (PDOException $e) {
    error_log('Error de conexión: ' . $e->getMessage());
    http_response_code(500);
    die('No pudimos conectar con la base de datos. Inténtalo de nuevo en unos minutos.');
}
