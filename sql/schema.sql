-- TasteLog: tabla de usuarios para PostgreSQL

CREATE TYPE rol_usuario AS ENUM ('administrador', 'usuario');

CREATE TABLE usuarios (
    id         BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nombre     VARCHAR(100) NOT NULL,
    correo     VARCHAR(254) NOT NULL,
    password   VARCHAR(255) NOT NULL,              -- hash de password_hash(), nunca la clave original
    rol        rol_usuario  NOT NULL DEFAULT 'usuario',
    estado     SMALLINT     NOT NULL DEFAULT 1 CHECK (estado IN (0, 1)),  -- 1 = activo, 0 = deshabilitado
    creado_en  TIMESTAMPTZ  NOT NULL DEFAULT now()
);

-- Correo único sin distinguir mayúsculas
CREATE UNIQUE INDEX usuarios_correo_uq ON usuarios (lower(correo));

-- ---------------------------------------------------------------------------
-- Catálogo de títulos y reseñas de cada usuario
-- ---------------------------------------------------------------------------

CREATE TYPE tipo_titulo AS ENUM ('pelicula', 'serie', 'anime', 'juego', 'libro', 'novela_visual');

-- Catálogo compartido: lo llenan los administradores (catalogo.php) y lo consultan todos al buscar.
CREATE TABLE titulos (
    id         BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    tipo       tipo_titulo  NOT NULL,
    titulo     VARCHAR(200) NOT NULL,
	descripcion   TEXT,
    anio       SMALLINT     CHECK (anio BETWEEN 1000 AND 9999),
    generos    VARCHAR(60)[],
	portada    VARCHAR(500),
    creado_en  TIMESTAMPTZ  NOT NULL DEFAULT now()
);

-- Evita duplicados en el catálogo (mismo tipo, título y año, sin distinguir mayúsculas)
CREATE UNIQUE INDEX titulos_unico_uq ON titulos (tipo, lower(titulo), anio);

-- Una reseña = la calificación de un usuario a un título
CREATE TABLE resenas (
    id          BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    usuario_id  BIGINT        NOT NULL REFERENCES usuarios(id) ON DELETE CASCADE,
    titulo_id   BIGINT        NOT NULL REFERENCES titulos(id)  ON DELETE CASCADE,
    nota        SMALLINT      NOT NULL CHECK (nota BETWEEN 1 AND 5),
    opinion     VARCHAR(1000),
    fecha       DATE          NOT NULL,
    creado_en   TIMESTAMPTZ   NOT NULL DEFAULT now(),
    UNIQUE (usuario_id, titulo_id)   -- un usuario no reseña dos veces el mismo título
);

CREATE INDEX resenas_usuario_idx ON resenas (usuario_id, fecha DESC);

-- ---------------------------------------------------------------------------
-- Enlace de solo lectura para compartir la lista (compartir.php / compartido.php)
-- Un usuario tiene como máximo un enlace: regenerar cambia el token, revocar lo desactiva.
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS enlaces_compartidos (
    id          BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    usuario_id  BIGINT       NOT NULL UNIQUE REFERENCES usuarios(id) ON DELETE CASCADE,
    token       CHAR(32)     NOT NULL UNIQUE CHECK (token ~ '^[0-9a-f]{32}$'),   -- bin2hex(random_bytes(16))
    activo      BOOLEAN      NOT NULL DEFAULT TRUE,
    creado_en   TIMESTAMPTZ  NOT NULL DEFAULT now(),
    revocado_en TIMESTAMPTZ
);
