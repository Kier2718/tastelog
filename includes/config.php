<?php
// Constantes del sitio y funciones de resumen. Las consultas a PostgreSQL están en consultas.php.
require_once __DIR__ . '/seguridad.php';

const TIPOS = [
    'pelicula'       => 'Películas',
    'serie'          => 'Series',
    'anime'          => 'Anime',
    'juego'          => 'Juegos',
    'libro'          => 'Libros',
    'novela_visual'  => 'Novelas visuales',
];
const TIPO_UNO = [
    'pelicula'       => 'Película',
    'serie'          => 'Serie',
    'anime'          => 'Anime',
    'juego'          => 'Juego',
    'libro'          => 'Libro',
    'novela_visual'  => 'Novela visual',
];

function estrellas(int $n): string {
    $n = max(0, min(5, $n));
    return '<span class="estrellas" aria-label="' . $n . ' de 5 estrellas">'
         . str_repeat('★', $n) . '<span class="vacia">' . str_repeat('★', 5 - $n) . '</span></span>';
}

function resumen(array $items): array {
    $total = count($items);
    $prom = $total ? array_sum(array_column($items, 'nota')) / $total : 0;
    $por_tipo = array_fill_keys(array_keys(TIPOS), 0);
    $generos = [];
    foreach ($items as $it) {
        if (isset($por_tipo[$it['tipo']])) $por_tipo[$it['tipo']]++;
        foreach ($it['generos'] as $g) $generos[$g] = ($generos[$g] ?? 0) + 1;
    }
    arsort($generos);
    $fav = $items;
    usort($fav, fn($a, $b) => [$b['nota'], $b['fecha']] <=> [$a['nota'], $a['fecha']]);
    return ['total'=>$total, 'promedio'=>round($prom, 1), 'por_tipo'=>$por_tipo, 'generos'=>array_slice($generos, 0, 5, true), 'favoritos'=>array_slice($fav, 0, 5)];
}
