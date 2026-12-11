<?php
// Vista pública de solo lectura: compartido.php?t=TOKEN
$titulo = 'Perfil compartido'; $nav_modo = 'publico';
include 'includes/header.php';
$token = $_GET['t'] ?? '';
$valido = true; // TODO: comprobar $token contra la base de datos (y que no esté revocado)
$nombre = 'Gerson';
$items = []; // TODO: buscar al dueño del token y usar items_usuario($pdo, $duenoId)
$r = resumen($items);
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

    <?php bloque_resumen($r); ?>

    <h2>Toda su lista</h2>
    <?php if ($items): ?>
    <div class="grilla">
        <?php foreach ($items as $it) tile($it, false); ?>
    </div>
    <?php else: ?>
    <div class="vacio"><h2>Esta lista aún está vacía</h2></div>
    <?php endif; ?>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
