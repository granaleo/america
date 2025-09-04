-- Script para corregir problemas de codificación UTF-8
-- Ejecutar este script en tu base de datos

-- 1. Cambiar la codificación de la base de datos
ALTER DATABASE `america` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- 2. Cambiar la codificación de las tablas existentes
ALTER TABLE `configuracion` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE `opciones_visualizacion` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- 3. Cambiar la codificación de columnas específicas si es necesario
ALTER TABLE `configuracion` MODIFY `clave` VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE `configuracion` MODIFY `valor` TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE `configuracion` MODIFY `descripcion` VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- 4. Verificar la configuración actual
SELECT 
    TABLE_NAME,
    TABLE_COLLATION,
    TABLE_SCHEMA
FROM information_schema.TABLES 
WHERE TABLE_SCHEMA = 'america';

-- 5. Verificar la configuración de columnas
SELECT 
    COLUMN_NAME,
    CHARACTER_SET_NAME,
    COLLATION_NAME
FROM information_schema.COLUMNS 
WHERE TABLE_SCHEMA = 'america' 
AND TABLE_NAME = 'configuracion';
