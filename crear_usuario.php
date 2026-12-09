<?php
// Solo por consola. Ejemplo (XAMPP Windows), desde la carpeta del proyecto:
//   C:\xampp\php\php.exe crear_usuario.php "Tu Nombre" tu@correo.test "UnaClaveSegura-2026" administrador
// Crea el primer administrador y cuentas de prueba. Bórralo del servidor cuando termines.
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
require __DIR__ . '/includes/seguridad.php';
require __DIR__ . '/includes/conexion.php';

[$_, $nombre, $correo, $clave, $rol] = $argv + [null, null, null, null, 'usuario'];
if (!$nombre || !$correo || !$clave || !in_array($rol, ROLES_VALIDOS, true)) {
    exit("Uso: php crear_usuario.php \"Nombre\" correo clave [administrador|usuario]\n");
}
$pdo->prepare('INSERT INTO usuarios (nombre, correo, password, rol) VALUES (?, ?, ?, ?::rol_usuario)')
    ->execute([$nombre, mb_strtolower($correo), password_hash($clave, PASSWORD_DEFAULT), $rol]);
echo "Cuenta creada ($rol)\n";
