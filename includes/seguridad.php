<?php
// Sesión, CSRF, permisos y escape de salida. Se incluye ANTES de cualquier HTML.
const ROLES_VALIDOS = ['administrador', 'usuario'];

// ¿La petición llegó por HTTPS? Detrás de un proxy (Render, etc.) el servidor ve HTTP y el proxy avisa con X-Forwarded-Proto.
function es_https(): bool {
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || strtolower($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
}

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'lifetime' => 0, 'path' => '/',
        'secure'   => es_https(),
        'httponly' => true, 'samesite' => 'Lax',
    ]);
    session_start();
}

// Escape para texto y atributos HTML entre comillas.
function e($valor): string {
    return htmlspecialchars((string)$valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// URL de un asset con ?v=<fecha de modificación>: al cambiar el archivo el navegador lo vuelve a descargar
// (evita que un app.js/style.css viejo en caché rompa filtros que ya se corrigieron en el servidor).
function asset(string $ruta): string {
    $f = __DIR__ . '/../' . $ruta;
    return $ruta . (is_file($f) ? '?v=' . filemtime($f) : '');
}

function logueado(): bool { return !empty($_SESSION['usuario_id']); }
// Solo para mostrar u ocultar opciones. El permiso real lo decide exigirRol() en el servidor.
function esAdmin(): bool { return ($_SESSION['rol'] ?? '') === 'administrador'; }

function exigirLogin(): void {
    if (!logueado()) { header('Location: login.php'); exit; }
    header('Cache-Control: no-store');
}

function denegar(): void {
    http_response_code(403);
    echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">'
       . '<title>Acceso denegado | TasteLog</title><link rel="stylesheet" href="assets/css/style.css"></head>'
       . '<body><main><div class="vacio"><h2>No tienes permiso para entrar aquí</h2>'
       . '<p>Tu cuenta no puede usar esta página.</p><a class="boton" href="mi-lista.php">Volver a mi lista</a></div></main></body></html>';
    exit;
}

// Consulta el rol y el estado actuales: si te desactivan o te cambian el rol, el cambio aplica de inmediato.
function exigirRol(PDO $pdo, array $roles): void {
    exigirLogin();
    $s = $pdo->prepare('SELECT rol, estado FROM usuarios WHERE id = ?');
    $s->execute([$_SESSION['usuario_id']]);
    $u = $s->fetch();
    if (!$u || (int)$u['estado'] !== 1) {
        $_SESSION = []; session_destroy();
        header('Location: login.php'); exit;
    }
    $_SESSION['rol'] = $u['rol'];
    if (!in_array($u['rol'], $roles, true)) denegar();
}

function tokenCsrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }

function verificarCsrf(): void {
    $t = $_POST['csrf'] ?? null;
    if (!is_string($t) || !isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $t)) {
        http_response_code(403); exit('Solicitud no válida');
    }
}

// Mensajes de una sola vez (se muestran en header.php)
function flash(string $tipo, string $msg): void { $_SESSION['flash'] = ['tipo' => $tipo, 'msg' => $msg]; }
function tomarFlash(): ?array {
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}
