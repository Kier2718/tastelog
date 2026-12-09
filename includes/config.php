<?php
// Constantes y datos de demostración. Reemplaza items_demo() por consultas a PostgreSQL.
require_once __DIR__ . '/seguridad.php';

const TIPOS = ['pelicula' => 'Películas', 'juego' => 'Juegos', 'libro' => 'Libros'];
const TIPO_UNO = ['pelicula' => 'Película', 'juego' => 'Juego', 'libro' => 'Libro'];

function estrellas(int $n): string {
    $n = max(0, min(5, $n));
    return '<span class="estrellas" aria-label="' . $n . ' de 5 estrellas">'
         . str_repeat('★', $n) . '<span class="vacia">' . str_repeat('★', 5 - $n) . '</span></span>';
}

function items_demo(): array {
    return [
        ['id'=>1,'tipo'=>'pelicula','titulo'=>'Spider-Man: Into the Spider-Verse','anio'=>2018,'genero'=>'Animación','nota'=>5,'fecha'=>'2026-11-02','opinion'=>'Visualmente no se parece a nada. La banda sonora no la he soltado.'],
        ['id'=>2,'tipo'=>'juego','titulo'=>'Hollow Knight','anio'=>2017,'genero'=>'Aventura','nota'=>5,'fecha'=>'2026-10-18','opinion'=>'Me perdí durante horas y quería seguir perdido.'],
        ['id'=>3,'tipo'=>'libro','titulo'=>'El señor de las moscas','anio'=>1954,'genero'=>'Ficción','nota'=>4,'fecha'=>'2026-09-27','opinion'=>'Incómodo y brillante. El final golpea.'],
        ['id'=>4,'tipo'=>'pelicula','titulo'=>'Interstellar','anio'=>2014,'genero'=>'Ciencia ficción','nota'=>5,'fecha'=>'2026-08-14','opinion'=>'La escena del reencuentro con los mensajes me destrozó.'],
        ['id'=>5,'tipo'=>'juego','titulo'=>'Celeste','anio'=>2018,'genero'=>'Plataformas','nota'=>4,'fecha'=>'2026-07-30','opinion'=>'Difícil, pero cada pantalla enseña algo.'],
        ['id'=>6,'tipo'=>'libro','titulo'=>'Cien años de soledad','anio'=>1967,'genero'=>'Realismo mágico','nota'=>5,'fecha'=>'2026-06-21','opinion'=>'Tuve que hacer un árbol genealógico para no perderme. Valió la pena.'],
        ['id'=>7,'tipo'=>'pelicula','titulo'=>'Whiplash','anio'=>2014,'genero'=>'Drama','nota'=>4,'fecha'=>'2026-05-09','opinion'=>'Tensa de principio a fin.'],
        ['id'=>8,'tipo'=>'juego','titulo'=>'Stardew Valley','anio'=>2016,'genero'=>'Simulación','nota'=>3,'fecha'=>'2026-04-02','opinion'=>'Relajante, pero me cansé a mitad del segundo año.'],
    ];
}

function resumen(array $items): array {
    $total = count($items);
    $prom = $total ? array_sum(array_column($items, 'nota')) / $total : 0;
    $por_tipo = array_fill_keys(array_keys(TIPOS), 0);
    $generos = [];
    foreach ($items as $it) {
        $por_tipo[$it['tipo']]++;
        $generos[$it['genero']] = ($generos[$it['genero']] ?? 0) + 1;
    }
    arsort($generos);
    $fav = $items;
    usort($fav, fn($a, $b) => [$b['nota'], $b['fecha']] <=> [$a['nota'], $a['fecha']]);
    return ['total'=>$total, 'promedio'=>round($prom, 1), 'por_tipo'=>$por_tipo, 'generos'=>array_slice($generos, 0, 5, true), 'favoritos'=>array_slice($fav, 0, 5)];
}
