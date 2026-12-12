<?php
// Consultas a PostgreSQL. Devuelven filas con el formato que esperan tile() y resumen():
// id, tipo, titulo, anio, generos (lista de textos), portada, descripcion, nota, fecha, opinion.

// Todas las reseñas de un usuario, la más reciente primero.
function items_usuario(PDO $pdo, int $usuarioId): array {
    $s = $pdo->prepare(
        'SELECT r.id, r.titulo_id, t.tipo::text AS tipo, t.titulo, t.anio, to_json(t.generos) AS generos, t.portada, t.descripcion,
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
        'SELECT r.id, r.titulo_id, t.tipo::text AS tipo, t.titulo, t.anio, to_json(t.generos) AS generos, t.portada, t.descripcion,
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
    $s = $pdo->prepare('SELECT id, tipo::text AS tipo, titulo, anio, to_json(generos) AS generos, portada, descripcion FROM titulos WHERE id = ?');
    $s->execute([$tituloId]);
    $f = $s->fetch(PDO::FETCH_ASSOC);
    return $f ? fila_titulo($f) : null;
}

// Busca en el catálogo por tipo y texto (parte del título, sin distinguir mayúsculas).
// $tipo debe venir ya validado contra TIPOS.
function buscar_catalogo(PDO $pdo, string $tipo, string $q, int $limite = 24): array {
    $like = '%' . strtr($q, ['\\' => '\\\\', '%' => '\\%', '_' => '\\_']) . '%';
    $s = $pdo->prepare(
        'SELECT id, tipo::text AS tipo, titulo, anio, to_json(generos) AS generos, portada, descripcion
           FROM titulos
          WHERE tipo = ?::tipo_titulo AND titulo ILIKE ?
          ORDER BY (lower(titulo) = lower(?)) DESC, titulo
          LIMIT ' . (int)$limite
    );
    $s->execute([$tipo, $like, $q]);
    return array_map('fila_titulo', $s->fetchAll(PDO::FETCH_ASSOC));
}

// Limpia una lista de géneros leída de la BD: recorta espacios (incluidos los no separables),
// colapsa espacios internos, quita vacíos y repetidos (sin distinguir mayúsculas).
function limpiar_generos($lista): array {
    $vistos = [];
    foreach ((array)$lista as $g) {
        $g = trim(preg_replace('/[\s\x{00A0}]+/u', ' ', preg_replace('/[\p{Cf}]+/u', '', (string)$g)));
        if ($g === '') continue;
        $vistos[mb_strtolower($g)] ??= $g;
    }
    return array_values($vistos);
}

function fila_titulo(array $f): array {
    return [
        'id' => (int)$f['id'], 'tipo' => $f['tipo'], 'titulo' => $f['titulo'],
        'anio' => (int)$f['anio'], 'generos' => limpiar_generos(json_decode($f['generos'] ?? 'null', true) ?: []), 'portada' => $f['portada'] ?? null,
        'descripcion' => (string)($f['descripcion'] ?? ''),
    ];
}

function fila_resena(array $f): array {
    return fila_titulo($f) + [
        'titulo_id' => (int)$f['titulo_id'], 'nota' => (int)$f['nota'],
        'fecha' => $f['fecha'], 'opinion' => (string)$f['opinion'],
    ];
}

// Convierte el texto del formulario ("Acción, Ciencia ficción") en una lista limpia:
// sin vacíos, sin repetidos (sin distinguir mayúsculas) y con cada género de máximo 60 caracteres.
// Para guardarla en PostgreSQL pasa json_encode($lista) y conviértela en la consulta:
//   INSERT INTO titulos (..., generos) VALUES (..., ARRAY(SELECT jsonb_array_elements_text(?::jsonb)))
function parsear_generos(string $texto): array {
    $vistos = [];
    foreach (explode(',', $texto) as $g) {
        $g = trim(preg_replace('/\s+/u', ' ', $g));
        if ($g === '' || mb_strlen($g) > 60) continue;
        $vistos[mb_strtolower($g)] ??= $g;
    }
    return array_values($vistos);
}

// Inserta un título en el catálogo y devuelve su id.
// Lanza PDOException con código 23505 si ya existe (mismo tipo, título y año).
function crear_titulo(PDO $pdo, string $tipo, string $titulo, int $anio, array $generos, ?string $portada, ?string $descripcion = null): int {
    $s = $pdo->prepare(
        'INSERT INTO titulos (tipo, titulo, anio, generos, portada, descripcion)
         VALUES (?::tipo_titulo, ?, ?, ARRAY(SELECT jsonb_array_elements_text(?::jsonb))::varchar(60)[], ?, ?)
         RETURNING id'
    );
    $s->execute([$tipo, $titulo, $anio, json_encode($generos, JSON_UNESCAPED_UNICODE), $portada, $descripcion]);
    return (int)$s->fetchColumn();
}

// Crea la reseña de un usuario para un título y devuelve su id.
// Lanza PDOException con código 23505 si ya lo reseñó, o 23503 si el título no existe.
function crear_resena(PDO $pdo, int $usuarioId, int $tituloId, int $nota, ?string $opinion, string $fecha): int {
    $s = $pdo->prepare(
        'INSERT INTO resenas (usuario_id, titulo_id, nota, opinion, fecha) VALUES (?, ?, ?, ?, ?) RETURNING id'
    );
    $s->execute([$usuarioId, $tituloId, $nota, $opinion, $fecha]);
    return (int)$s->fetchColumn();
}

// Actualiza nota, opinión y fecha de una reseña, solo si es del usuario. Devuelve true si se modificó una fila.
function actualizar_resena(PDO $pdo, int $usuarioId, int $resenaId, int $nota, ?string $opinion, string $fecha): bool {
    $s = $pdo->prepare('UPDATE resenas SET nota = ?, opinion = ?, fecha = ? WHERE id = ? AND usuario_id = ?');
    $s->execute([$nota, $opinion, $fecha, $resenaId, $usuarioId]);
    return $s->rowCount() === 1;
}

// ---------------------------------------------------------------------------
// Enlace compartido de solo lectura
// ---------------------------------------------------------------------------

// Enlace del usuario: ['token' => ..., 'activo' => bool], o null si nunca generó uno.
function enlace_usuario(PDO $pdo, int $usuarioId): ?array {
    $s = $pdo->prepare('SELECT token, activo FROM enlaces_compartidos WHERE usuario_id = ?');
    $s->execute([$usuarioId]);
    $f = $s->fetch(PDO::FETCH_ASSOC);
    return $f ? ['token' => trim($f['token']), 'activo' => (bool)$f['activo']] : null;
}

// Crea el enlace del usuario o, si ya tenía uno, le pone un token nuevo y lo reactiva
// (el token anterior deja de funcionar). Devuelve el token nuevo.
function generar_enlace(PDO $pdo, int $usuarioId): string {
    $token = bin2hex(random_bytes(16));
    $s = $pdo->prepare(
        'INSERT INTO enlaces_compartidos (usuario_id, token) VALUES (?, ?)
         ON CONFLICT (usuario_id) DO UPDATE
            SET token = EXCLUDED.token, activo = TRUE, creado_en = now(), revocado_en = NULL'
    );
    $s->execute([$usuarioId, $token]);
    return $token;
}

// Desactiva el enlace. Devuelve false si el usuario no tenía uno activo.
function revocar_enlace(PDO $pdo, int $usuarioId): bool {
    $s = $pdo->prepare('UPDATE enlaces_compartidos SET activo = FALSE, revocado_en = now() WHERE usuario_id = ? AND activo');
    $s->execute([$usuarioId]);
    return $s->rowCount() > 0;
}

// Dueño de un token vigente (['id', 'nombre']), o null si no existe, está revocado o la cuenta está deshabilitada.
function dueno_por_token(PDO $pdo, string $token): ?array {
    if (!preg_match('/^[0-9a-f]{32}$/', $token)) return null;
    $s = $pdo->prepare(
        'SELECT u.id, u.nombre
           FROM enlaces_compartidos c JOIN usuarios u ON u.id = c.usuario_id
          WHERE c.token = ? AND c.activo AND u.estado = 1'
    );
    $s->execute([$token]);
    $f = $s->fetch(PDO::FETCH_ASSOC);
    return $f ? ['id' => (int)$f['id'], 'nombre' => $f['nombre']] : null;
}

// URL pública del enlace, armada con el host y la carpeta desde donde se sirve la app.
function url_compartido(string $token): string {
    $https = es_https();
    $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    return ($https ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $dir . '/compartido.php?t=' . $token;
}

