<?php
// Registro público: siempre crea cuentas con rol 'usuario'. El rol nunca se lee del formulario.
require_once __DIR__ . '/includes/seguridad.php';
require_once __DIR__ . '/includes/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
verificarCsrf();

$nombre  = $_POST['nombre'] ?? '';
$correo  = $_POST['correo'] ?? '';
$clave   = $_POST['clave'] ?? '';
$clave2  = $_POST['clave2'] ?? '';

$volver = function (string $msg): void { flash('error', $msg); header('Location: registro.php'); exit; };

if (!is_string($nombre) || !is_string($correo) || !is_string($clave) || !is_string($clave2)) $volver('Datos inválidos.');
$nombre = trim($nombre);
$correo = mb_strtolower(trim($correo), 'UTF-8');

if ($nombre === '' || mb_strlen($nombre, 'UTF-8') > 100)        $volver('Escribe un nombre de hasta 100 caracteres.');
if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($correo) > 254) $volver('Escribe un correo válido.');
if (strlen($clave) < 8 || strlen($clave) > 72)                  $volver('La contraseña debe tener entre 8 y 72 caracteres.');
if (!hash_equals($clave, $clave2))                               $volver('Las contraseñas no coinciden.');

try {
    $pdo->prepare('INSERT INTO usuarios (nombre, correo, password) VALUES (?, ?, ?)')
        ->execute([$nombre, $correo, password_hash($clave, PASSWORD_DEFAULT)]);
} catch (PDOException $ex) {
    if ($ex->getCode() === '23505') $volver('Ese correo ya tiene una cuenta. Inicia sesión.');
    error_log('registro: ' . $ex->getMessage());
    $volver('No pudimos crear tu cuenta. Inténtalo de nuevo.');
}

flash('ok', 'Cuenta creada. Ya puedes iniciar sesión.');
header('Location: login.php'); exit;
