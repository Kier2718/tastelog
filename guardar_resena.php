<?php
// Crea (id = 0) o actualiza (id > 0) la reseña del usuario en sesión.
require_once __DIR__ . '/includes/seguridad.php';
require_once __DIR__ . '/includes/conexion.php';
require_once __DIR__ . '/includes/consultas.php';
exigirRol($pdo, ['administrador', 'usuario']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
verificarCsrf();

$uid = (int)$_SESSION['usuario_id'];
$id        = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
$titulo_id = filter_input(INPUT_POST, 'titulo_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$nota      = filter_input(INPUT_POST, 'nota', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);
$opinion   = $_POST['opinion'] ?? '';
$fecha     = $_POST['fecha'] ?? '';

// Vuelve al formulario de la misma reseña con un mensaje.
$volver = function (string $msg) use ($id, $titulo_id): void {
    flash('error', $msg);
    header('Location: ' . ($id ? 'resena.php?id=' . $id : 'resena.php?externo=' . (int)$titulo_id));
    exit;
};

if ($id === false || $id === null || !is_string($opinion) || !is_string($fecha)) { http_response_code(400); exit('Datos inválidos'); }
if (!$id && !$titulo_id) { http_response_code(400); exit('Datos inválidos'); }
if (!$nota) $volver('Elige una calificación de 1 a 5 estrellas.');

$opinion = trim($opinion);
if (mb_strlen($opinion, 'UTF-8') > 1000) $volver('La opinión puede tener máximo 1000 caracteres.');
$opinion = $opinion === '' ? null : $opinion;

$d = DateTime::createFromFormat('!Y-m-d', $fecha);
if (!$d || $d->format('Y-m-d') !== $fecha) $volver('Escribe una fecha válida.');
if ($fecha > date('Y-m-d')) $volver('La fecha no puede ser futura.');

try {
    if ($id) {
        // El título no se cambia al editar; solo nota, opinión y fecha, y solo si la reseña es del usuario.
        if (!resena_usuario($pdo, $uid, $id)) { http_response_code(404); exit('Reseña no encontrada'); }
        actualizar_resena($pdo, $uid, $id, $nota, $opinion, $fecha);
        flash('ok', 'Cambios guardados.');
    } else {
        crear_resena($pdo, $uid, $titulo_id, $nota, $opinion, $fecha);
        flash('ok', 'Título agregado a tu lista.');
    }
} catch (PDOException $ex) {
    if ($ex->getCode() === '23505') {            // ya lo había reseñado: mandarlo a editar la existente
        $existente = resena_id_de_titulo($pdo, $uid, (int)$titulo_id);
        if ($existente) { header('Location: resena.php?id=' . $existente); exit; }
    }
    if ($ex->getCode() === '23503') { flash('error', 'Ese título ya no existe en el catálogo.'); header('Location: buscar.php'); exit; }
    error_log('guardar_resena: ' . $ex->getMessage());
    $volver('No pudimos guardar la reseña. Inténtalo de nuevo.');
}

header('Location: mi-lista.php'); exit;
