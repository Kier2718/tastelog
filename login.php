<?php
require_once __DIR__ . '/includes/seguridad.php';
if (logueado()) { header('Location: mi-lista.php'); exit; }
$titulo = 'Iniciar sesión'; $pagina = 'login';
include 'includes/header.php';
?>
<div class="auth">
    <div class="auth-lado">
        <h1>Qué bueno verte de nuevo.</h1>
        <p>Entra para ver tu lista, agregar títulos nuevos y gestionar tu enlace compartido.</p>
    </div>
    <form class="form" action="validar_login.php" method="post">
        <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
        <div class="campo">
            <label for="correo">Correo electrónico</label>
            <input type="email" id="correo" name="correo" autocomplete="email" required>
        </div>
        <div class="campo">
            <label for="clave">Contraseña</label>
            <input type="password" id="clave" name="clave" autocomplete="current-password" required>
        </div>
        <button class="boton" type="submit">Iniciar sesión</button>
        <p class="form-pie">¿No tienes cuenta? <a href="registro.php">Crea una</a></p>
    </form>
</div>
<?php include 'includes/footer.php'; ?>
