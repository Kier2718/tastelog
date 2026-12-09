<?php
require_once __DIR__ . '/includes/seguridad.php';
if (logueado()) { header('Location: mi-lista.php'); exit; }
$titulo = 'Crear cuenta'; $pagina = 'registro';
include 'includes/header.php';
?>
<div class="auth">
    <div class="auth-lado">
        <h1>Crea tu catálogo personal.</h1>
        <p>Tu lista es tuya. Solo la ve quien tenga el enlace que tú generes.</p>
    </div>
    <form class="form" action="registrar.php" method="post">
        <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
        <div class="campo">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" maxlength="100" autocomplete="name" required>
        </div>
        <div class="campo">
            <label for="correo">Correo electrónico</label>
            <input type="email" id="correo" name="correo" maxlength="254" autocomplete="email" required>
        </div>
        <div class="campo">
            <label for="clave">Contraseña</label>
            <input type="password" id="clave" name="clave" minlength="8" maxlength="72" autocomplete="new-password" required>
            <span class="ayuda">Usa entre 8 y 72 caracteres.</span>
        </div>
        <div class="campo">
            <label for="clave2">Repite la contraseña</label>
            <input type="password" id="clave2" name="clave2" minlength="8" maxlength="72" autocomplete="new-password" required>
        </div>
        <button class="boton" type="submit">Crear cuenta</button>
        <p class="form-pie">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
    </form>
</div>
<?php include 'includes/footer.php'; ?>
