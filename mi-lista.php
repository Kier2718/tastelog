<?php
require_once __DIR__ . '/includes/seguridad.php';
require_once __DIR__ . '/includes/conexion.php';
require_once __DIR__ . '/includes/consultas.php';
exigirRol($pdo, ['administrador', 'usuario']);
$titulo = 'Mi lista'; $pagina = 'lista'; $nav_modo = 'app';
include 'includes/header.php';
$items = items_usuario($pdo, (int)$_SESSION['usuario_id']);
// Géneros únicos (sin distinguir mayúsculas), ordenados; la clave es el valor que usa el filtro.
$generos = [];
foreach ($items as $it) foreach ($it['generos'] as $g) $generos[mb_strtolower($g)] ??= $g;
uasort($generos, 'strcasecmp');
?>
<div class="pagina-cab">
    <div>
        <h1>Mi lista</h1>
        <p><?= count($items) ?> títulos registrados</p>
    </div>
    <div class="fila-botones">
        <?php if (esAdmin()): ?><a class="boton boton-borde" href="catalogo.php">Agregar al catálogo</a><?php endif; ?>
        <a class="boton" href="buscar.php">Agregar título</a>
    </div>
</div>

<?php if (!$items): ?>
<div class="vacio">
    <h2>Tu lista está vacía</h2>
    <p>Busca una película, serie, anime, juego, libro o novela visual para empezar.</p>
    <a class="boton" href="buscar.php">Agregar título</a>
</div>
<?php else: ?>
<div class="filtros">
    <div class="chips" role="group" aria-label="Filtrar por tipo">
        <button class="chip" type="button" data-tipo="todos" aria-pressed="true">Todo</button>
        <?php foreach (TIPOS as $k => $n): ?>
        <button class="chip" type="button" data-tipo="<?= $k ?>" aria-pressed="false"><?= e($n) ?></button>
        <?php endforeach; ?>
    </div>
    <input type="search" id="f-texto" placeholder="Buscar en mi lista" aria-label="Buscar en mi lista">
    <select id="f-nota" aria-label="Calificación mínima">
        <option value="0">Cualquier calificación</option>
        <?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>"><?= $i ?> estrellas o más</option><?php endfor; ?>
    </select>
    <select id="f-genero" aria-label="Género">
        <option value="">Todos los géneros</option>
        <?php foreach ($generos as $clave => $g): ?><option value="<?= e($clave) ?>"><?= e($g) ?></option><?php endforeach; ?>
    </select>
</div>

<div class="grilla" id="grilla-lista">
    <?php foreach ($items as $it) tile($it); ?>
</div>

<div class="vacio" id="sin-resultados" hidden>
    <h2>Nada coincide con esos filtros</h2>
    <p>Prueba con otra calificación, otro género o un texto distinto.</p>
</div>

<?php endif; ?>

<dialog id="dlg-eliminar" aria-labelledby="dlg-titulo">
    <form method="post" action="eliminar.php">
        <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
        <input type="hidden" name="id" value="" data-id-destino>
        <h2 id="dlg-titulo">¿Eliminar esta reseña?</h2>
        <p>Se borrará <strong data-titulo-destino></strong> de tu lista, con su calificación y opinión.</p>
        <div class="fila-botones">
            <button type="button" class="boton boton-borde" data-cerrar>Cancelar</button>
            <button type="submit" class="boton boton-peligro">Eliminar reseña</button>
        </div>
    </form>
</dialog>
<?php include 'includes/footer.php'; ?>
