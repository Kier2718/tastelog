<?php
// Vista pública de solo lectura: compartido.php?t=TOKEN
require_once __DIR__ . '/includes/seguridad.php';
require_once __DIR__ . '/includes/conexion.php';
require_once __DIR__ . '/includes/consultas.php';

$token = $_GET['t'] ?? '';
$dueno = is_string($token) ? dueno_por_token($pdo, $token) : null;
$valido = $dueno !== null;

// Es contenido privado de otra persona: sin caché, sin indexar y sin filtrar el enlace por Referer.
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');
header('Referrer-Policy: no-referrer');
if (!$valido) http_response_code(404);

$titulo = 'Perfil compartido'; $nav_modo = 'publico';
include 'includes/header.php';
if ($valido) {
    $nombre = $dueno['nombre'];
    $items = items_usuario($pdo, $dueno['id']);
    $r = resumen($items);
}
?>
<?php if (!$valido): ?>
    <div class="vacio">
        <h2>Este enlace ya no está disponible</h2>
        <p>La persona que lo compartió pudo haberlo revocado o cambiado.</p>
        <a class="boton" href="index.php">Ir al inicio</a>
    </div>
<?php else: ?>
    <div class="perfil-cab">
        <div class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($nombre, 0, 1))) ?></div>
        <div>
            <h1>Los gustos de <?= e($nombre) ?></h1>
            <p class="meta">Perfil en TasteLog, solo lectura</p>
        </div>
    </div>

    <?php if ($items): ?>
    <?php bloque_resumen($r, false); ?>

    <h2>Toda su lista</h2>
    <div class="grilla">
        <?php foreach ($items as $it) tile($it, false); ?>
    </div>
    <?php else: ?>
    <div class="vacio"><h2>Esta lista aún está vacía</h2></div>
    <?php endif; ?>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
