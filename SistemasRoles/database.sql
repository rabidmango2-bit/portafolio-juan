-- Ejecuta este archivo completo en HeidiSQL (Laragon > Base de datos).
CREATE DATABASE IF NOT EXISTS ep1_usuarios
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE ep1_usuarios;

CREATE TABLE IF NOT EXISTS usuarios (
    id       INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nombre   VARCHAR(100) NOT NULL,
    correo   VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,              -- hash bcrypt, nunca texto plano
    rol      ENUM('admin', 'usuario')   NOT NULL DEFAULT 'usuario',
    estado   ENUM('activo', 'inactivo') NOT NULL DEFAULT 'activo'
) ENGINE=InnoDB;

-- Cuentas de prueba (las claves originales vienen en LEEME.md)
INSERT IGNORE INTO usuarios (nombre, correo, password, rol, estado) VALUES
('Administrador Principal', 'admin@example.com', '$2y$10$AMSOl.jFqxyOkXQ4EQd/b.e5yD7PBVrtLX1N3Ye3y2U5SiFUMQ0M2', 'admin', 'activo'),
('Usuario de Prueba', 'usuario@example.com', '$2y$10$W2X6cCO4Qmd1UJ3SZJEZb.fPO3zw79ndZ.GcU75iit0M4D/9M7H1q', 'usuario', 'activo'),
('Cuenta Inactiva', 'inactivo@example.com', '$2y$10$kEaMEaSUWtwBKX7gpHkH1umR7HU0b0BFen3bkte7i2CA8Tv.CeKKa', 'usuario', 'inactivo');
