-- Script de la base de datos del proyecto TOURNAMENT (MySQL)
-- Las contraseñas se guardan con hash. Los datos de prueba se cargan con: php artisan migrate:fresh --seed

CREATE DATABASE IF NOT EXISTS tournament CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tournament;

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(255) NOT NULL DEFAULT 'cliente',
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE password_reset_tokens (
    email VARCHAR(255) PRIMARY KEY,
    token VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL
);

CREATE TABLE sessions (
    id VARCHAR(255) PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    payload LONGTEXT NOT NULL,
    last_activity INT NOT NULL,
    INDEX (user_id),
    INDEX (last_activity)
);

CREATE TABLE torneos (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    nombre VARCHAR(255) NOT NULL,
    deporte VARCHAR(255) NOT NULL,
    fecha_inicio DATETIME NOT NULL,
    formato VARCHAR(255) NOT NULL,
    estado VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE equipos (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    torneo_id BIGINT UNSIGNED NOT NULL,
    user_id BIGINT UNSIGNED NULL,
    nombre VARCHAR(255) NOT NULL,
    delegado VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (torneo_id) REFERENCES torneos(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE partidos (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    torneo_id BIGINT UNSIGNED NOT NULL,
    equipo_local_id BIGINT UNSIGNED NOT NULL,
    equipo_visita_id BIGINT UNSIGNED NOT NULL,
    goles_local INT NOT NULL DEFAULT 0,
    goles_visita INT NOT NULL DEFAULT 0,
    estado VARCHAR(255) NOT NULL DEFAULT 'Programado',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (torneo_id) REFERENCES torneos(id) ON DELETE CASCADE,
    FOREIGN KEY (equipo_local_id) REFERENCES equipos(id) ON DELETE CASCADE,
    FOREIGN KEY (equipo_visita_id) REFERENCES equipos(id) ON DELETE CASCADE
);

CREATE TABLE posiciones (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    torneo_id BIGINT UNSIGNED NOT NULL,
    equipo_id BIGINT UNSIGNED NOT NULL,
    PJ INT NOT NULL DEFAULT 0,
    PG INT NOT NULL DEFAULT 0,
    PE INT NOT NULL DEFAULT 0,
    PP INT NOT NULL DEFAULT 0,
    GF INT NOT NULL DEFAULT 0,
    GC INT NOT NULL DEFAULT 0,
    PTS INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (torneo_id) REFERENCES torneos(id) ON DELETE CASCADE,
    FOREIGN KEY (equipo_id) REFERENCES equipos(id) ON DELETE CASCADE
);
