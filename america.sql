-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS america;
USE america;

-- Crear la tabla articulos
CREATE TABLE IF NOT EXISTS articulos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) NOT NULL UNIQUE,
    descripcion VARCHAR(255) NOT NULL,
    precio1 DECIMAL(10,2) NOT NULL,
    precio2 DECIMAL(10,2) NOT NULL,
    fecha_modificacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    stock INT NOT NULL DEFAULT 0,
    tipo_moneda ENUM('ARS', 'USD') NOT NULL DEFAULT 'ARS',
    foto VARCHAR(255),
    nivel_aparicion INT NOT NULL DEFAULT 0,
    rubro VARCHAR(50) NOT NULL,
    subrubro VARCHAR(50),
    INDEX idx_codigo (codigo),
    INDEX idx_rubro (rubro),
    INDEX idx_nivel (nivel_aparicion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci; 