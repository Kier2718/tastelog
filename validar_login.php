<?php
require_once __DIR__ . '/includes/seguridad.php';
require_once __DIR__ . '/includes/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
verificarCsrf();

$correo = $_POST['correo'] ?? '';
$clave  = $_POST['clave'] ?? '';
if (!is_string($correo) || !is_string($clave) || $clave === '' ||
    !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    flash('error', 'Escribe un correo y una contraseña válidos.');
    header('Location: login.php'); exit;
}

try {
    $stmt = $pdo->prepare('SELECT id, nombre, password, rol, estado FROM usuarios WHERE lower(correo) = lower(?)');
    $stmt->execute([trim($correo)]);
    $u = $stmt->fetch();
} catch (PDOException $ex) {
    error_log('login: ' . $ex->getMessage());
    flash('error', 'No pudimos iniciar sesión ahora. Inténtalo de nuevo en unos minutos.');
    header('Location: login.php'); exit;
}


if (!$u || (int)$u['estado'] !== 1 || !password_verify($clave, $u['password'])) {
    flash('error', 'Correo o contraseña incorrectos.');
    header('Location: login.php'); exit;
}

session_regenerate_id(true);
$_SESSION = [
    'usuario_id' => (int)$u['id'],
    'nombre'     => $u['nombre'],
    'rol'        => $u['rol'], 
];
header('Location: mi-lista.php'); exit;
