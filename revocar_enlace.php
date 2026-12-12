<?php
// Desactiva el enlace de solo lectura del usuario en sesión.
require_once __DIR__ . '/includes/seguridad.php';
require_once __DIR__ . '/includes/conexion.php';
require_once __DIR__ . '/includes/consultas.php';
exigirRol($pdo, ['administrador', 'usuario']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
verificarCsrf();

try {
    flash('ok', revocar_enlace($pdo, (int)$_SESSION['usuario_id']) ? 'Enlace revocado. Nadie puede ver tu perfil con él.' : 'No tenías un enlace activo.');
} catch (PDOException $ex) {
    error_log('revocar_enlace: ' . $ex->getMessage());
    flash('error', 'No pudimos revocar el enlace. Inténtalo de nuevo.');
}
header('Location: compartir.php'); exit;
