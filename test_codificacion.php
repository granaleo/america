<?php
/**
 * Archivo de prueba para verificar la codificación UTF-8
 * Este archivo ayuda a confirmar que los acentos se guarden correctamente
 */

require_once 'conexion.php';

// Headers para UTF-8
header('Content-Type: text/html; charset=UTF-8');

try {
    $conexion = obtenerConexion();
    $mysqli = $conexion->getConexion();
    
    echo "<h2>Prueba de Codificación UTF-8</h2>";
    
    // Datos de prueba con acentos
    $datos_prueba = [
        'nombre' => 'José María González',
        'email' => 'jose.maria@ejemplo.com',
        'telefono' => '+54 11 1234-5678',
        'direccion' => 'Av. Corrientes 1234, Piso 5º',
        'ciudad' => 'Buenos Aires',
        'provincia' => 'Buenos Aires',
        'codigo_postal' => 'C1043',
        'metodo_pago' => 'Transferencia Bancaria',
        'total' => 12500.50
    ];
    
    echo "<h3>Datos de prueba:</h3>";
    echo "<ul>";
    foreach ($datos_prueba as $campo => $valor) {
        echo "<li><strong>$campo:</strong> " . htmlspecialchars($valor) . "</li>";
    }
    echo "</ul>";
    
    // Verificar si la tabla pedidos existe
    $result = $mysqli->query("SHOW TABLES LIKE 'pedidos'");
    if ($result->num_rows == 0) {
        echo "<p style='color: red;'>✗ La tabla 'pedidos' no existe. Debe ejecutar procesar_pago.php primero.</p>";
    } else {
        echo "<p style='color: green;'>✓ Tabla 'pedidos' encontrada</p>";
        
        // Verificar la codificación de la tabla
        $result = $mysqli->query("SHOW CREATE TABLE pedidos");
        if ($result) {
            $row = $result->fetch_assoc();
            if (strpos($row['Create Table'], 'utf8mb4') !== false) {
                echo "<p style='color: green;'>✓ Tabla configurada en UTF-8</p>";
            } else {
                echo "<p style='color: orange;'>⚠ Tabla no está en UTF-8. Ejecute convertir_tablas_utf8.php</p>";
            }
        }
        
        // Insertar datos de prueba
        echo "<h3>Insertando datos de prueba...</h3>";
        
        $sql = "INSERT INTO pedidos (nombre, email, telefono, direccion, ciudad, provincia, codigo_postal, metodo_pago, total) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $mysqli->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ssssssssd", 
                $datos_prueba['nombre'],
                $datos_prueba['email'],
                $datos_prueba['telefono'],
                $datos_prueba['direccion'],
                $datos_prueba['ciudad'],
                $datos_prueba['provincia'],
                $datos_prueba['codigo_postal'],
                $datos_prueba['metodo_pago'],
                $datos_prueba['total']
            );
            
            if ($stmt->execute()) {
                $pedido_id = $mysqli->insert_id;
                echo "<p style='color: green;'>✓ Datos insertados exitosamente (ID: $pedido_id)</p>";
                
                // Verificar que se guardaron correctamente
                $sql_verificar = "SELECT * FROM pedidos WHERE id = ?";
                $stmt_verificar = $mysqli->prepare($sql_verificar);
                $stmt_verificar->bind_param("i", $pedido_id);
                $stmt_verificar->execute();
                $resultado = $stmt_verificar->get_result();
                $pedido = $resultado->fetch_assoc();
                
                echo "<h3>Datos recuperados de la base de datos:</h3>";
                echo "<ul>";
                foreach ($pedido as $campo => $valor) {
                    if ($campo !== 'id' && $campo !== 'fecha_pedido' && $campo !== 'estado' && $campo !== 'entregado') {
                        echo "<li><strong>$campo:</strong> " . htmlspecialchars($valor) . "</li>";
                    }
                }
                echo "</ul>";
                
                // Limpiar datos de prueba
                $sql_limpiar = "DELETE FROM pedidos WHERE id = ?";
                $stmt_limpiar = $mysqli->prepare($sql_limpiar);
                $stmt_limpiar->bind_param("i", $pedido_id);
                $stmt_limpiar->execute();
                echo "<p style='color: blue;'>ℹ Datos de prueba eliminados</p>";
                
            } else {
                echo "<p style='color: red;'>✗ Error al insertar: " . $stmt->error . "</p>";
            }
            $stmt->close();
        } else {
            echo "<p style='color: red;'>✗ Error al preparar la consulta: " . $mysqli->error . "</p>";
        }
    }
    
    // Verificar configuración de la conexión
    echo "<h3>Configuración de la conexión:</h3>";
    $charset = $mysqli->character_set_name();
    echo "<p><strong>Charset actual:</strong> $charset</p>";
    
    if ($charset === 'utf8mb4') {
        echo "<p style='color: green;'>✓ Conexión configurada correctamente en UTF-8</p>";
    } else {
        echo "<p style='color: red;'>✗ Conexión no está en UTF-8</p>";
    }
    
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
    <title>Prueba de Codificación UTF-8</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 20px; 
            line-height: 1.6;
        }
        h2, h3 { color: #333; }
        .success { color: green; }
        .error { color: red; }
        .warning { color: orange; }
        .info { color: blue; }
        ul { margin: 10px 0; }
        li { margin: 5px 0; }
        code { background: #f4f4f4; padding: 2px 4px; border-radius: 3px; }
    </style>
</head>
<body>
    <h1>🧪 Prueba de Codificación UTF-8</h1>
    <p>Este archivo verifica que la codificación UTF-8 funcione correctamente en la base de datos.</p>
    
    <h3>📋 Pasos para solucionar problemas de acentos:</h3>
    <ol>
        <li><strong>Ejecutar este archivo</strong> para verificar el estado actual</li>
        <li><strong>Si hay errores:</strong> Ejecutar <code>convertir_tablas_utf8.php</code></li>
        <li><strong>Verificar que checkout.php</strong> tenga <code>&lt;meta charset="UTF-8"&gt;</code></li>
        <li><strong>Probar con datos reales</strong> en el formulario de checkout</li>
    </ol>
    
    <h3>🔧 Archivos modificados:</h3>
    <ul>
        <li><code>conexion.php</code> - Configuración UTF-8 mejorada</li>
        <li><code>procesar_pago.php</code> - Tablas creadas con UTF-8</li>
        <li><code>convertir_tablas_utf8.php</code> - Conversor de tablas existentes</li>
        <li><code>test_codificacion.php</code> - Este archivo de prueba</li>
    </ul>
</body>
</html>
