

CREATE DATABASE IF NOT EXISTS sistema_auth
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE sistema_auth;

CREATE TABLE IF NOT EXISTS usuarios (
    id              INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    cedula             CHAR(10)     NOT NULL,          
    nombre          VARCHAR(100)    NOT NULL,
    correo          VARCHAR(150)    NOT NULL,
    password        VARCHAR(255)    NOT NULL,          -- hash bcrypt
    fecha_registro  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_cedula (cedula),
    UNIQUE KEY uq_correo (correo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


