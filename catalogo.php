<?php
// Agregar contenido al catálogo (solo administrador). La opción aparece solo para admins;
// el guardado real (guardar_catalogo.php) queda pendiente.
require_once __DIR__ . '/includes/seguridad.php';
require_once __DIR__ . '/includes/conexion.php';
exigirRol($pdo, ['administrador']);
$titulo = 'Catálogo'; $pagina = 'catalogo'; $nav_modo = 'app';
include 'includes/header.php';
?>
<div class="pagina-cab">
    <div>
        <h1>Agregar al catálogo</h1>
        <p>Suma una película, serie, anime, juego, libro o novela visual para que los usuarios lo encuentren al buscar.</p>
    </div>
</div>

<form class="form" style="max-width:640px" action="guardar_catalogo.php" method="post">
    <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
    <div class="campo">
        <label for="tipo">Tipo</label>
        <select id="tipo" name="tipo" required>
            <?php foreach (TIPO_UNO as $k => $n): ?><option value="<?= $k ?>"><?= e($n) ?></option><?php endforeach; ?>
        </select>
    </div>
    <div class="campo">
        <label for="titulo">Título</label>
        <input type="text" id="titulo" name="titulo" maxlength="200" required>
    </div>
    <div class="campo">
        <label for="anio">Año</label>
        <input type="text" id="anio" name="anio" inputmode="numeric" pattern="[0-9]{4}" maxlength="4" required>
    </div>
    <div class="campo">
        <label for="generos">Géneros</label>
        <input type="text" id="generos" name="generos" maxlength="300" required>
        <span class="ayuda">Separa varios géneros con comas. Ejemplo: Acción, Ciencia ficción.</span>
    </div>
    <div class="campo">
        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" maxlength="1000"></textarea>
        <span class="ayuda">Opcional. Una sinopsis breve. Máximo 1000 caracteres.</span>
    </div>
    <div class="campo">
        <label for="portada">Dirección de la portada</label>
        <input type="text" id="portada" name="portada" maxlength="500">
        <span class="ayuda">Opcional. Pega el enlace de una imagen.</span>
    </div>
    <div class="fila-botones">
        <button class="boton" type="submit">Agregar al catálogo</button>
        <a class="boton boton-borde" href="mi-lista.php">Cancelar</a>
    </div>
</form>
<?php include 'includes/footer.php'; ?>
