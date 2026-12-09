<?php
require_once __DIR__ . '/includes/seguridad.php';
require_once __DIR__ . '/includes/conexion.php';
exigirRol($pdo, ['administrador', 'usuario']);
$titulo = 'Perfil'; $pagina = 'perfil'; $nav_modo = 'app';
include 'includes/header.php';
$nombre = $_SESSION['nombre'] ?? 'Invitado';
$items = items_demo(); // TODO: datos reales desde PostgreSQL
$r = resumen($items);
?>
<div class="perfil-cab">
    <div class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($nombre, 0, 1))) ?></div>
    <div>
        <h1><?= e($nombre) ?></h1>
        <p class="meta">Resumen de tus gustos</p>
    </div>
</div>

<?php bloque_resumen($r); ?>

<h2>Agregado recientemente</h2>
<div class="grilla">
    <?php foreach (array_slice($items, 0, 4) as $it) tile($it, false); ?>
</div>
<?php include 'includes/footer.php'; ?>
