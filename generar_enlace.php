<?php
// Crea el enlace de solo lectura del usuario en sesión, o lo regenera (el anterior deja de funcionar).
require_once __DIR__ . '/includes/seguridad.php';
require_once __DIR__ . '/includes/conexion.php';
require_once __DIR__ . '/includes/consultas.php';
exigirRol($pdo, ['administrador', 'usuario']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
verificarCsrf();

$uid = (int)$_SESSION['usuario_id'];
$tenia = enlace_usuario($pdo, $uid);
try {
    generar_enlace($pdo, $uid);
    flash('ok', $tenia && $tenia['activo'] ? 'Enlace regenerado. El anterior ya no funciona.' : 'Enlace generado.');
} catch (PDOException $ex) {
    error_log('generar_enlace: ' . $ex->getMessage());
    flash('error', 'No pudimos generar el enlace. Inténtalo de nuevo.');
}
header('Location: compartir.php'); exit;
