<?php
require_once __DIR__ . '/includes/seguridad.php';
require_once __DIR__ . '/includes/conexion.php';
exigirRol($pdo, ['administrador', 'usuario']);
// Sirve para agregar (?tipo=...&externo=ID) y para editar (?id=ID) una reseña.
require_once __DIR__ . '/includes/consultas.php';
$uid = (int)$_SESSION['usuario_id'];
$id = (int)($_GET['id'] ?? 0);
$editando = $id > 0;
if ($editando) {
    $it = resena_usuario($pdo, $uid, $id);
} else {
    $it = titulo_catalogo($pdo, (int)($_GET['externo'] ?? 0));
    if ($it) {
        // Si ya lo reseñó, se edita la reseña existente en vez de crear una duplicada.
        $existente = resena_id_de_titulo($pdo, $uid, $it['id']);
        if ($existente) { header('Location: resena.php?id=' . $existente); exit; }
        $it += ['titulo_id' => $it['id'], 'nota' => 0, 'fecha' => date('Y-m-d'), 'opinion' => ''];
    }
}
$titulo = 'Reseña'; $pagina = 'lista'; $nav_modo = 'app';
include 'includes/header.php';
if ($it === null): ?>
<div class="vacio">
    <h2>No encontramos ese título</h2>
    <p>Búscalo de nuevo para agregarlo a tu lista.</p>
    <a class="boton" href="buscar.php">Buscar títulos</a>
</div>
<?php include 'includes/footer.php'; return; endif;
$nota_actual = $it['nota'];
$fecha = $it['fecha'];
?>
<div class="pagina-cab">
    <div>
        <h1><?= $editando ? 'Editar reseña' : 'Agregar a mi lista' ?></h1>
    </div>
</div>

<div class="auth" style="align-items:start">
    <div class="tile" style="max-width:260px">
        <div class="portada portada-<?= e($it['tipo']) ?>">
            <span class="portada-inicial" aria-hidden="true"><?= e(mb_substr($it['titulo'], 0, 1)) ?></span>
            <span class="portada-tipo"><?= e(TIPO_UNO[$it['tipo']]) ?></span>
        </div>
        <div class="tile-info">
            <h3><?= e($it['titulo']) ?></h3>
            <p class="meta"><?= e($it['anio']) ?> · <?= e(generos_texto($it)) ?></p>
            <?php if (!empty($it['descripcion'])): ?><p class="descripcion descripcion-completa"><?= e($it['descripcion']) ?></p><?php endif; ?>
        </div>
    </div>

    <form class="form" action="guardar_resena.php" method="post">
        <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
        <input type="hidden" name="id" value="<?= $id ?>">
        <input type="hidden" name="titulo_id" value="<?= (int)$it['titulo_id'] ?>">
        <fieldset class="campo" style="border:0;padding:0">
            <legend>Tu calificación</legend>
            <div class="estrellas-input">
                <?php for ($i = 5; $i >= 1; $i--): ?>
                <input type="radio" id="e<?= $i ?>" name="nota" value="<?= $i ?>"<?= $nota_actual === $i ? ' checked' : '' ?> required>
                <label for="e<?= $i ?>" title="<?= $i ?> estrellas"><span class="sr" hidden><?= $i ?></span>★</label>
                <?php endfor; ?>
            </div>
        </fieldset>
        <div class="campo">
            <label for="opinion">Tu opinión</label>
            <textarea id="opinion" name="opinion" maxlength="1000"><?= e($it['opinion']) ?></textarea>
            <span class="ayuda">Opcional. Máximo 1000 caracteres.</span>
        </div>
        <div class="campo">
            <label for="fecha">Fecha en que lo terminaste</label>
            <input type="date" id="fecha" name="fecha" value="<?= e($fecha) ?>" max="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="fila-botones">
            <button class="boton" type="submit"><?= $editando ? 'Guardar cambios' : 'Guardar reseña' ?></button>
            <a class="boton boton-borde" href="mi-lista.php">Cancelar</a>
        </div>
    </form>
</div>
<?php include 'includes/footer.php'; ?>
