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
