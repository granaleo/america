-- Script para crear la tabla de pedidos pendientes
-- Compatible con versiones antiguas de MariaDB

USE america;

-- Crear tabla de pedidos si no existe
CREATE TABLE IF NOT EXISTS pedidos_pendientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    telefono VARCHAR(50),
    direccion TEXT,
    ciudad VARCHAR(100),
    provincia VARCHAR(100),
    codigo_postal VARCHAR(20),
    metodo_pago VARCHAR(50),
    total DECIMAL(10,2),
    productos TEXT,
    fecha_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    estado VARCHAR(20) DEFAULT 'pendiente',
    email_enviado TINYINT(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Crear índices para mejor rendimiento
CREATE INDEX idx_email ON pedidos_pendientes(email);
CREATE INDEX idx_estado ON pedidos_pendientes(estado);
CREATE INDEX idx_fecha ON pedidos_pendientes(fecha_pedido);

-- Verificar que la tabla se creó correctamente
DESCRIBE pedidos_pendientes;

-- Mostrar mensaje de confirmación
SELECT 'Tabla pedidos_pendientes creada exitosamente' AS mensaje;
