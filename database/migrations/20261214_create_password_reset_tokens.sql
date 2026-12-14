CREATE TABLE IF NOT EXISTS recuperacion_clave (
    user_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    usuario VARCHAR(254) NOT NULL,
    token_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NULL,
    creado DATETIME NOT NULL,
    expira DATETIME NOT NULL,
    PRIMARY KEY (user_hash),
    UNIQUE KEY uq_recuperacion_clave_token (token_hash)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
