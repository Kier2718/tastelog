<?php
// Los bucles del menú usan variables $nav_* para no pisar las de la página que lo incluye (p. ej. $id).
// Variables que puede definir cada página antes de incluir este archivo:
//   $titulo   -> título de la pestaña
//   $pagina   -> id de la página activa en el nav
//   $nav_modo -> 'app', 'invitado' o 'publico' (por defecto depende de si hay sesión)
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/componentes.php';
$titulo   = $titulo   ?? 'TasteLog';
$pagina   = $pagina   ?? '';
$nav_modo = $nav_modo ?? (logueado() ? 'app' : 'invitado');

$enlaces_app = [
    'lista'     => ['mi-lista.php', 'Mi lista'],
    'buscar'    => ['buscar.php', 'Buscar'],
    'perfil'    => ['perfil.php', 'Perfil'],
    'compartir' => ['compartir.php', 'Compartir'],
];
// Solo se muestran a administradores (el servidor igual los protege con exigirRol).
$enlaces_admin = [
    'catalogo' => ['catalogo.php', 'Catálogo'],
    'usuarios' => ['usuarios.php', 'Usuarios'],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> | TasteLog</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=Hanken+Grotesk:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">
    <script src="<?= e(asset('assets/js/app.js')) ?>" defer></script>
</head>
<body>
<a class="salto" href="#contenido">Saltar al contenido</a>
<header class="nav-barra">
    <nav class="nav" aria-label="Principal">
        <a class="logo" href="<?= $nav_modo === 'app' ? 'mi-lista.php' : 'index.php' ?>">Taste<span>Log</span></a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="nav-enlaces">Menú</button>
        <ul class="nav-enlaces" id="nav-enlaces">
            <?php if ($nav_modo === 'app'): ?>
                <?php foreach ($enlaces_app as $nav_id => [$nav_url, $nav_texto]): ?>
                <li><a href="<?= $nav_url ?>"<?= $pagina === $nav_id ? ' class="activo" aria-current="page"' : '' ?>><?= $nav_texto ?></a></li>
                <?php endforeach; ?>
                <?php if (esAdmin()): foreach ($enlaces_admin as $nav_id => [$nav_url, $nav_texto]): ?>
                <li><a href="<?= $nav_url ?>"<?= $pagina === $nav_id ? ' class="activo" aria-current="page"' : '' ?>><?= $nav_texto ?></a></li>
                <?php endforeach; endif; ?>
                <li class="nav-fin nav-usuario">
                    <?= e($_SESSION['nombre'] ?? '') ?>
                    <?php if (esAdmin()): ?><span class="rol-tag">Administrador</span><?php endif; ?>
                </li>
                <li>
                    <form method="post" action="logout.php">
                        <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
                        <button class="nav-salir" type="submit">Cerrar sesión</button>
                    </form>
                </li>
            <?php elseif ($nav_modo === 'publico'): ?>
                <li class="nav-solo-lectura">Estás viendo un perfil en modo de solo lectura</li>
                <li class="nav-fin"><a class="boton boton-chico" href="registro.php">Crear mi TasteLog</a></li>
            <?php else: ?>
                <li><a href="index.php"<?= $pagina === 'inicio' ? ' class="activo" aria-current="page"' : '' ?>>Inicio</a></li>
                <li class="nav-fin"><a href="login.php"<?= $pagina === 'login' ? ' class="activo" aria-current="page"' : '' ?>>Iniciar sesión</a></li>
                <li><a class="boton boton-chico" href="registro.php">Crear cuenta</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
<main id="contenido">
<?php if ($f = tomarFlash()): ?>
    <p class="aviso<?= $f['tipo'] === 'error' ? ' aviso-error' : '' ?> aviso-flash" role="alert"><?= e($f['msg']) ?></p>
<?php endif; ?>
