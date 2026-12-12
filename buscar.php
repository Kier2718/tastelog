<?php
require_once __DIR__ . '/includes/seguridad.php';
require_once __DIR__ . '/includes/conexion.php';
require_once __DIR__ . '/includes/consultas.php';
exigirRol($pdo, ['administrador', 'usuario']);
$titulo = 'Buscar'; $pagina = 'buscar'; $nav_modo = 'app';
include 'includes/header.php';
$q = trim($_GET['q'] ?? '');
$tipo = $_GET['tipo'] ?? 'pelicula';
if (!isset(TIPOS[$tipo])) $tipo = 'pelicula';
$resultados = $q !== '' ? buscar_catalogo($pdo, $tipo, $q) : []; // catálogo propio (lo llenan los administradores)
?>
<div class="pagina-cab">
    <div>
        <h1>Buscar títulos</h1>
        <p>Encuentra una película, serie, anime, juego, libro o novela visual para agregarlo a tu lista.</p>
    </div>
</div>

<form class="filtros" method="get" action="buscar.php">
    <select name="tipo" aria-label="Tipo de título">
        <?php foreach (TIPOS as $k => $n): ?>
        <option value="<?= $k ?>"<?= $tipo === $k ? ' selected' : '' ?>><?= e($n) ?></option>
        <?php endforeach; ?>
    </select>
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Escribe un título" aria-label="Título a buscar" style="flex:1;min-width:220px" autofocus>
    <button class="boton" type="submit">Buscar</button>
</form>

<?php if ($q === ''): ?>
    <div class="vacio">
        <h2>Empieza escribiendo un título</h2>
        <p>Elige el tipo, escribe el nombre y verás los resultados aquí.</p>
    </div>
<?php elseif (!$resultados): ?>
    <div class="vacio">
        <h2>No encontramos "<?= e($q) ?>"</h2>
        <p>Revisa la ortografía o prueba con el título original.</p>
    </div>
<?php else: ?>
    <div class="grilla">
        <?php foreach ($resultados as $it): ?>
        <article class="tile">
            <div class="portada portada-<?= e($it['tipo']) ?>">
                <span class="portada-inicial" aria-hidden="true"><?= e(mb_substr($it['titulo'], 0, 1)) ?></span>
                <span class="portada-tipo"><?= e(TIPO_UNO[$it['tipo']]) ?></span>
            </div>
            <div class="tile-info">
                <h3><?= e($it['titulo']) ?></h3>
                <p class="meta"><?= e($it['anio']) ?> · <?= e(generos_texto($it)) ?></p>
                <?php if ($it['descripcion'] !== ''): ?><p class="descripcion"><?= e($it['descripcion']) ?></p><?php endif; ?>
                <a class="boton boton-chico" href="resena.php?tipo=<?= e($it['tipo']) ?>&amp;externo=<?= (int)$it['id'] ?>">Agregar a mi lista</a>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
