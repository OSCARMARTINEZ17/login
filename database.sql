-- Base de datos para el sistema de login y registro
CREATE DATABASE IF NOT EXISTS proyecto_login CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE proyecto_login;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    fecha_nacimiento DATE NOT NULL,
    acepto_terminos TINYINT(1) NOT NULL DEFAULT 0,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Si ya tenías la tabla creada con datos de prueba (como "Oscar"),
-- no necesitas borrar nada: solo ejecuta esto en phpMyAdmin (pestaña SQL)
-- para agregar las columnas nuevas sin perder lo que ya tienes:
--
-- ALTER TABLE usuarios
--     ADD COLUMN telefono VARCHAR(20) NOT NULL DEFAULT '' AFTER contrasena,
--     ADD COLUMN fecha_nacimiento DATE NULL AFTER telefono,
--     ADD COLUMN acepto_terminos TINYINT(1) NOT NULL DEFAULT 0 AFTER fecha_nacimiento;