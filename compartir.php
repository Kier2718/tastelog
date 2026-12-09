<?php
require_once __DIR__ . '/includes/seguridad.php';
require_once __DIR__ . '/includes/conexion.php';
exigirRol($pdo, ['administrador', 'usuario']);
$titulo = 'Compartir'; $pagina = 'compartir'; $nav_modo = 'app';
include 'includes/header.php';
$activo = true; // TODO: leer de la base de datos si el usuario tiene un token vigente
$token = 'f3a9c1d27be84a60'; // TODO: bin2hex(random_bytes(16)) al generar
$url = 'http://localhost/tastelog/compartido.php?t=' . $token;
?>
<div class="pagina-cab">
    <div>
        <h1>Compartir mi perfil</h1>
        <p>Cualquier persona con el enlace puede ver tu lista, pero no editarla.</p>
    </div>
</div>

<section class="panel">
    <h2>Enlace de solo lectura</h2>
    <p class="estado<?= $activo ? '' : ' inactivo' ?>"><?= $activo ? 'Enlace activo' : 'Enlace revocado' ?></p>
    <?php if ($activo): ?>
    <div class="enlace-fila">
        <input type="text" id="enlace" value="<?= e($url) ?>" readonly aria-label="Enlace para compartir">
        <button class="boton" type="button" data-copiar="enlace">Copiar enlace</button>
    </div>
    <div class="fila-botones">
        <button class="boton boton-borde" type="button" data-abrir-dialogo="dlg-regenerar">Regenerar enlace</button>
        <button class="boton boton-peligro" type="button" data-abrir-dialogo="dlg-revocar">Revocar enlace</button>
    </div>
    <?php else: ?>
    <p>Nadie puede ver tu perfil ahora mismo. Genera un enlace nuevo cuando quieras compartirlo.</p>
    <form action="generar_enlace.php" method="post" style="margin-top:1rem">
        <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>"><button class="boton" type="submit">Generar enlace</button></form>
    <?php endif; ?>
</section>

<section class="panel">
    <h2>Exportar mi lista</h2>
    <p>Descarga una copia de tus reseñas para guardarla o abrirla en otra herramienta.</p>
    <div class="fila-botones" style="margin-top:1.25rem">
        <a class="boton boton-borde" href="exportar.php?formato=pdf">Descargar PDF</a>
        <a class="boton boton-borde" href="exportar.php?formato=json">Descargar JSON</a>
    </div>
</section>

<dialog id="dlg-regenerar" aria-labelledby="t-reg">
    <form method="post" action="generar_enlace.php">
        <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
        <h2 id="t-reg">¿Regenerar el enlace?</h2>
        <p>El enlace actual dejará de funcionar y se creará uno nuevo.</p>
        <div class="fila-botones">
            <button type="button" class="boton boton-borde" data-cerrar>Cancelar</button>
            <button type="submit" class="boton">Regenerar enlace</button>
        </div>
    </form>
</dialog>
<dialog id="dlg-revocar" aria-labelledby="t-rev">
    <form method="post" action="revocar_enlace.php">
        <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
        <h2 id="t-rev">¿Revocar el enlace?</h2>
        <p>Nadie podrá ver tu perfil con el enlace actual hasta que generes otro.</p>
        <div class="fila-botones">
            <button type="button" class="boton boton-borde" data-cerrar>Cancelar</button>
            <button type="submit" class="boton boton-peligro">Revocar enlace</button>
        </div>
    </form>
</dialog>
<?php include 'includes/footer.php'; ?>
