-- ============================================
-- THE MONSTARS GYM - Database Setup Script
-- ============================================
-- Este script crea la base de datos y la tabla necesaria
-- para el sistema de gestión del gimnasio

-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS monstars_gym CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Usar la base de datos
USE monstars_gym;

-- Crear la tabla de usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_completo VARCHAR(100) NOT NULL,
    edad INT NOT NULL,
    direccion VARCHAR(200) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    peso DECIMAL(5,2) NOT NULL COMMENT 'Peso en kilogramos',
    talla DECIMAL(5,2) NOT NULL COMMENT 'Talla en metros',
    correo VARCHAR(100) NOT NULL UNIQUE,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_correo (correo),
    INDEX idx_nombre (nombre_completo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Mensaje de confirmación
SELECT 'Base de datos y tabla creadas exitosamente' AS Mensaje;
