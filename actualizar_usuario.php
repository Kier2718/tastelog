<?php
require_once __DIR__ . '/includes/seguridad.php';
require_once __DIR__ . '/includes/conexion.php';
exigirRol($pdo, ['administrador']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
verificarCsrf();

$id     = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$estado = filter_input(INPUT_POST, 'estado', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 1]]);
$rol    = $_POST['rol'] ?? '';
if (!$id || $estado === null || $estado === false || !is_string($rol) || !in_array($rol, ROLES_VALIDOS, true)) {
    http_response_code(400); exit('Datos inválidos');
}

// Un administrador no puede quitarse el rol ni desactivarse a sí mismo (evita quedarse sin administradores).
if ($id === (int)$_SESSION['usuario_id'] && ($rol !== 'administrador' || $estado !== 1)) {
    flash('error', 'No puedes cambiar el rol ni desactivar tu propia cuenta.');
    header('Location: usuarios.php'); exit;
}

try {
    $existe = $pdo->prepare('SELECT 1 FROM usuarios WHERE id = ?');
    $existe->execute([$id]);
    if (!$existe->fetch()) { http_response_code(404); exit('Usuario no encontrado'); }

    $pdo->prepare('UPDATE usuarios SET rol = ?::rol_usuario, estado = ? WHERE id = ?')
        ->execute([$rol, $estado, $id]);
    flash('ok', 'Cambios guardados.');
} catch (PDOException $ex) {
    error_log('actualizar_usuario: ' . $ex->getMessage());
    flash('error', 'No se pudo guardar el cambio.');
}
header('Location: usuarios.php'); exit;
