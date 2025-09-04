<?php
/**
 * Script para convertir las tablas existentes a UTF-8
 * Ejecutar este archivo una sola vez para corregir la codificación
 */

require_once 'conexion.php';

try {
    $conexion = obtenerConexion();
    $mysqli = $conexion->getConexion();
    
    echo "<h2>Convirtiendo tablas a UTF-8...</h2>";
    
    // Lista de tablas a convertir
    $tablas = ['pedidos', 'detalles_pedido', 'pedidos_pendientes'];
    
    foreach ($tablas as $tabla) {
        echo "<h3>Procesando tabla: $tabla</h3>";
        
        // Verificar si la tabla existe
        $result = $mysqli->query("SHOW TABLES LIKE '$tabla'");
        if ($result->num_rows == 0) {
            echo "<p style='color: orange;'>Tabla $tabla no existe, se saltará.</p>";
            continue;
        }
        
        // Convertir la tabla a UTF-8
        $sql_convert = "ALTER TABLE $tabla CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
        
        if ($mysqli->query($sql_convert)) {
            echo "<p style='color: green;'>✓ Tabla $tabla convertida exitosamente a UTF-8</p>";
        } else {
            echo "<p style='color: red;'>✗ Error al convertir tabla $tabla: " . $mysqli->error . "</p>";
        }
        
        // Verificar la codificación actual
        $result = $mysqli->query("SHOW CREATE TABLE $tabla");
        if ($result) {
            $row = $result->fetch_assoc();
            if (strpos($row['Create Table'], 'utf8mb4') !== false) {
                echo "<p style='color: green;'>✓ Codificación verificada: UTF-8</p>";
            } else {
                echo "<p style='color: orange;'>⚠ La tabla puede no estar completamente en UTF-8</p>";
            }
        }
    }
    
    // Configurar la base de datos completa
    echo "<h3>Configurando base de datos...</h3>";
    
    $configs = [
        "ALTER DATABASE " . $mysqli->database . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci",
        "SET NAMES utf8mb4",
        "SET CHARACTER SET utf8mb4",
        "SET collation_connection = 'utf8mb4_unicode_ci'"
    ];
    
    foreach ($configs as $config) {
        if ($mysqli->query($config)) {
            echo "<p style='color: green;'>✓ " . htmlspecialchars($config) . "</p>";
        } else {
            echo "<p style='color: red;'>✗ Error: " . $mysqli->error . "</p>";
        }
    }
    
    echo "<h3 style='color: green;'>¡Conversión completada!</h3>";
    echo "<p>Las tablas ahora están configuradas para manejar correctamente los acentos y caracteres especiales.</p>";
    echo "<p><strong>Recomendación:</strong> Eliminar este archivo después de ejecutarlo.</p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
} finally {
    if (isset($conexion)) {
        $conexion->cerrarConexion();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversión a UTF-8</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2, h3 { color: #333; }
        .success { color: green; }
        .error { color: red; }
        .warning { color: orange; }
    </style>
</head>
<body>
    <h1>Conversor de Codificación a UTF-8</h1>
    <p>Este script convierte las tablas existentes a UTF-8 para manejar correctamente los acentos.</p>
</body>
</html>
