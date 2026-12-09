<?php
$titulo = 'Inicio'; $pagina = 'inicio';
include 'includes/header.php';
?>
<section class="hero">
    <div>
        <h1>Lo que ves, juegas y lees, en un solo lugar.</h1>
        <p class="lead">Registra tus películas, videojuegos y libros con calificación y opinión. Comparte tu perfil con un enlace que nadie puede editar.</p>
        <div class="hero-botones">
            <a class="boton" href="registro.php">Crear mi TasteLog</a>
            <a class="boton boton-borde" href="login.php">Ya tengo cuenta</a>
        </div>
    </div>
    <ul class="registro-vivo" aria-label="Ejemplo de registro">
        <?php foreach (array_slice(items_demo(), 0, 5) as $it): ?>
        <li><span class="t"><?= e($it['titulo']) ?></span><?= estrellas((int)$it['nota']) ?>
            <span class="meta"><?= e(TIPO_UNO[$it['tipo']]) ?>, <?= e($it['anio']) ?></span><span class="meta"><?= date('d/m/Y', strtotime($it['fecha'])) ?></span></li>
        <?php endforeach; ?>
    </ul>
</section>

<section class="seccion">
    <div class="tres-col">
        <div><h3>Películas</h3><p>Busca cualquier título, agrégalo a tu lista y deja lo que pensaste al terminarla.</p></div>
        <div><h3>Videojuegos</h3><p>Guarda lo que jugaste y cuánto lo disfrutaste, sin depender de una plataforma.</p></div>
        <div><h3>Libros</h3><p>Lleva el control de tus lecturas y recupera tus opiniones cuando las necesites.</p></div>
    </div>
</section>

<section class="seccion">
    <h2>Cómo funciona</h2>
    <ol class="pasos">
        <li><h3>Busca un título</h3><p>Encuentra películas, juegos y libros con su portada, año y género.</p></li>
        <li><h3>Califícalo</h3><p>Pon de 1 a 5 estrellas, escribe tu opinión y elige la fecha.</p></li>
        <li><h3>Compártelo</h3><p>Genera un enlace de solo lectura. Puedes regenerarlo o revocarlo cuando quieras.</p></li>
    </ol>
</section>

<div class="cta">
    <h2>Empieza tu lista hoy.</h2>
    <a class="boton" href="registro.php">Crear cuenta gratis</a>
</div>
<?php include 'includes/footer.php'; ?>
