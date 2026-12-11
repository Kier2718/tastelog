<?php
// Consultas a PostgreSQL. Devuelven filas con el formato que esperan tile() y resumen():
// id, tipo, titulo, anio, genero, portada, nota, fecha, opinion.

// Todas las reseñas de un usuario, la más reciente primero.
function items_usuario(PDO $pdo, int $usuarioId): array {
    $s = $pdo->prepare(
        'SELECT r.id, r.titulo_id, t.tipo::text AS tipo, t.titulo, t.anio, t.genero, t.portada,
                r.nota, r.fecha, COALESCE(r.opinion, \'\') AS opinion
           FROM resenas r
           JOIN titulos t ON t.id = r.titulo_id
          WHERE r.usuario_id = ?
          ORDER BY r.fecha DESC, r.id DESC'
    );
    $s->execute([$usuarioId]);
    return array_map('fila_resena', $s->fetchAll(PDO::FETCH_ASSOC));
}

// Una reseña, solo si pertenece al usuario (así nadie edita la reseña de otro cambiando el id).
function resena_usuario(PDO $pdo, int $usuarioId, int $resenaId): ?array {
    $s = $pdo->prepare(
        'SELECT r.id, r.titulo_id, t.tipo::text AS tipo, t.titulo, t.anio, t.genero, t.portada,
                r.nota, r.fecha, COALESCE(r.opinion, \'\') AS opinion
           FROM resenas r
           JOIN titulos t ON t.id = r.titulo_id
          WHERE r.id = ? AND r.usuario_id = ?'
    );
    $s->execute([$resenaId, $usuarioId]);
    $f = $s->fetch(PDO::FETCH_ASSOC);
    return $f ? fila_resena($f) : null;
}

// Id de la reseña que el usuario ya hizo de un título, o null si todavía no lo reseñó.
function resena_id_de_titulo(PDO $pdo, int $usuarioId, int $tituloId): ?int {
    $s = $pdo->prepare('SELECT id FROM resenas WHERE usuario_id = ? AND titulo_id = ?');
    $s->execute([$usuarioId, $tituloId]);
    $id = $s->fetchColumn();
    return $id === false ? null : (int)$id;
}

// Un título del catálogo por id.
function titulo_catalogo(PDO $pdo, int $tituloId): ?array {
    $s = $pdo->prepare('SELECT id, tipo::text AS tipo, titulo, anio, genero, portada FROM titulos WHERE id = ?');
    $s->execute([$tituloId]);
    $f = $s->fetch(PDO::FETCH_ASSOC);
    return $f ? fila_titulo($f) : null;
}

// Busca en el catálogo por tipo y texto (parte del título, sin distinguir mayúsculas).
// $tipo debe venir ya validado contra TIPOS.
function buscar_catalogo(PDO $pdo, string $tipo, string $q, int $limite = 24): array {
    $like = '%' . strtr($q, ['\\' => '\\\\', '%' => '\\%', '_' => '\\_']) . '%';
    $s = $pdo->prepare(
        'SELECT id, tipo::text AS tipo, titulo, anio, genero, portada
           FROM titulos
          WHERE tipo = ?::tipo_titulo AND titulo ILIKE ?
          ORDER BY (lower(titulo) = lower(?)) DESC, titulo
          LIMIT ' . (int)$limite
    );
    $s->execute([$tipo, $like, $q]);
    return array_map('fila_titulo', $s->fetchAll(PDO::FETCH_ASSOC));
}

function fila_titulo(array $f): array {
    return [
        'id' => (int)$f['id'], 'tipo' => $f['tipo'], 'titulo' => $f['titulo'],
        'anio' => (int)$f['anio'], 'genero' => $f['genero'], 'portada' => $f['portada'] ?? null,
    ];
}

function fila_resena(array $f): array {
    return fila_titulo($f) + [
        'titulo_id' => (int)$f['titulo_id'], 'nota' => (int)$f['nota'],
        'fecha' => $f['fecha'], 'opinion' => (string)$f['opinion'],
    ];
}
