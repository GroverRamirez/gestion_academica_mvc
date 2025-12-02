-- Base de datos para el proyecto MVC de Gestión Académica
-- Ejecutar este script en phpMyAdmin o MySQL antes de usar la aplicación

-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS gestion_academica;
USE gestion_academica;

-- Crear la tabla de registros académicos
CREATE TABLE IF NOT EXISTS registros_academicos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante VARCHAR(100) NOT NULL,
    materia VARCHAR(100) NOT NULL,
    nota_final INT NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    -- Validación a nivel de BD: nota entre 0 y 100
    CONSTRAINT chk_nota_final CHECK (nota_final >= 0 AND nota_final <= 100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar algunos datos de ejemplo (opcional, para pruebas)
INSERT INTO registros_academicos (estudiante, materia, nota_final) VALUES
('Juan Pérez', 'Matemáticas', 85),
('María García', 'Programación', 92),
('Carlos López', 'Base de Datos', 78),
('Ana Martínez', 'Matemáticas', 88);

-- Verificar que los datos se insertaron correctamente
SELECT * FROM registros_academicos;

-- Nota: La contraseña por defecto en config/database.php es '' (vacía)
-- Ajusta DB_USER y DB_PASS según tu configuración de XAMPP/WAMP/LAMP

