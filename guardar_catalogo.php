<?php
// Guarda un título nuevo en el catálogo (solo administrador).
require_once __DIR__ . '/includes/seguridad.php';
require_once __DIR__ . '/includes/conexion.php';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/consultas.php';
exigirRol($pdo, ['administrador']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
verificarCsrf();

$tipo    = $_POST['tipo'] ?? '';
$titulo  = $_POST['titulo'] ?? '';
$anio    = $_POST['anio'] ?? '';
$generos = $_POST['generos'] ?? '';
$portada = $_POST['portada'] ?? '';
$descripcion = $_POST['descripcion'] ?? '';

$volver = function (string $msg): void { flash('error', $msg); header('Location: catalogo.php'); exit; };

if (!is_string($tipo) || !is_string($titulo) || !is_string($anio) || !is_string($generos) || !is_string($portada) || !is_string($descripcion)) {
    $volver('Datos inválidos.');
}
if (!isset(TIPOS[$tipo])) $volver('Elige un tipo válido.');

$titulo = trim(preg_replace('/\s+/u', ' ', $titulo));
if ($titulo === '' || mb_strlen($titulo, 'UTF-8') > 200) $volver('Escribe un título de hasta 200 caracteres.');

$anio = filter_var(trim($anio), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1000, 'max_range' => 9999]]);
if ($anio === false) $volver('Escribe un año de 4 dígitos.');

$lista = parsear_generos($generos);
if (!$lista) $volver('Escribe al menos un género (máximo 60 caracteres cada uno).');

$descripcion = trim($descripcion);
if (mb_strlen($descripcion, 'UTF-8') > 1000) $volver('La descripción puede tener máximo 1000 caracteres.');
$descripcion = $descripcion === '' ? null : $descripcion;

$portada = trim($portada);
if ($portada === '') {
    $portada = null;
} elseif (strlen($portada) > 500 || !filter_var($portada, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $portada)) {
    $volver('La portada debe ser un enlace http o https de hasta 500 caracteres.');
}

try {
    crear_titulo($pdo, $tipo, $titulo, $anio, $lista, $portada, $descripcion);
} catch (PDOException $ex) {
    if ($ex->getCode() === '23505') $volver('Ese título ya existe en el catálogo (mismo tipo y año).');
    error_log('guardar_catalogo: ' . $ex->getMessage());
    $volver('No pudimos guardar el título. Inténtalo de nuevo.');
}

flash('ok', 'Título agregado al catálogo.');
header('Location: catalogo.php'); exit;
