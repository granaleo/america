<?php
/**
 * Archivo de prueba para verificar obtener_pedido.php
 * Este archivo ayuda a diagnosticar problemas con la obtención de datos del pedido
 */

require_once 'conexion.php';

// Headers para UTF-8
header('Content-Type: text/html; charset=UTF-8');

try {
    $conexion = obtenerConexion();
    $mysqli = $conexion->getConexion();
    
    echo "<h2>🧪 Prueba de obtener_pedido.php</h2>";
    
    // Verificar si hay pedidos en la base de datos
    $sql_count = "SELECT COUNT(*) as total FROM pedidos";
    $result_count = $mysqli->query($sql_count);
    $total_pedidos = $result_count->fetch_assoc()['total'];
    
    echo "<h3>📊 Estado de la base de datos:</h3>";
    echo "<p><strong>Total de pedidos:</strong> $total_pedidos</p>";
    
    if ($total_pedidos == 0) {
        echo "<p style='color: orange;'>⚠ No hay pedidos en la base de datos. Debe crear pedidos primero.</p>";
        echo "<p>Para crear pedidos de prueba, puede:</p>";
        echo "<ul>";
        echo "<li>Ir al checkout y completar una compra</li>";
        echo "<li>O ejecutar <code>test_codificacion.php</code> para crear datos de prueba</li>";
        echo "</ul>";
    } else {
        // Obtener el primer pedido para probar
        $sql_first = "SELECT id, nombre, email, total FROM pedidos ORDER BY id DESC LIMIT 1";
        $result_first = $mysqli->query($sql_first);
        $primer_pedido = $result_first->fetch_assoc();
        
        echo "<p style='color: green;'>✓ Pedidos encontrados en la base de datos</p>";
        echo "<p><strong>Último pedido:</strong> ID #{$primer_pedido['id']} - {$primer_pedido['nombre']} - ${$primer_pedido['total']}</p>";
        
        // Probar obtener_pedido.php
        echo "<h3>🔍 Probando obtener_pedido.php:</h3>";
        
        $pedido_id = $primer_pedido['id'];
        $url = "obtener_pedido.php?id=$pedido_id";
        
        echo "<p><strong>URL de prueba:</strong> <a href='$url' target='_blank'>$url</a></p>";
        
        // Simular la llamada directamente
        echo "<h4>Respuesta directa del servidor:</h4>";
        
        $sql_pedido = "SELECT * FROM pedidos WHERE id = ?";
        $stmt_pedido = $mysqli->prepare($sql_pedido);
        $stmt_pedido->bind_param("i", $pedido_id);
        $stmt_pedido->execute();
        $resultado_pedido = $stmt_pedido->get_result();
        $pedido = $resultado_pedido->fetch_assoc();
        
        if ($pedido) {
            echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
            echo "<h5>📋 Datos del pedido #{$pedido['id']}:</h5>";
            echo "<ul>";
            echo "<li><strong>Nombre:</strong> " . htmlspecialchars($pedido['nombre']) . "</li>";
            echo "<li><strong>Email:</strong> " . htmlspecialchars($pedido['email']) . "</li>";
            echo "<li><strong>Teléfono:</strong> " . htmlspecialchars($pedido['telefono']) . "</li>";
            echo "<li><strong>Dirección:</strong> " . htmlspecialchars($pedido['direccion']) . "</li>";
            echo "<li><strong>Ciudad:</strong> " . htmlspecialchars($pedido['ciudad']) . "</li>";
            echo "<li><strong>Provincia:</strong> " . htmlspecialchars($pedido['provincia']) . "</li>";
            echo "<li><strong>Código Postal:</strong> " . htmlspecialchars($pedido['codigo_postal']) . "</li>";
            echo "<li><strong>Método de Pago:</strong> " . htmlspecialchars($pedido['metodo_pago']) . "</li>";
            echo "<li><strong>Total:</strong> $" . number_format($pedido['total'], 2, ',', '.') . "</li>";
            echo "<li><strong>Estado:</strong> " . htmlspecialchars($pedido['estado']) . "</li>";
            echo "<li><strong>Entregado:</strong> " . ($pedido['entregado'] ? 'Sí' : 'No') . "</li>";
            echo "<li><strong>Fecha:</strong> " . htmlspecialchars($pedido['fecha_pedido']) . "</li>";
            echo "</ul>";
            echo "</div>";
            
            // Verificar detalles del pedido
            $sql_detalles = "SELECT * FROM detalles_pedido WHERE pedido_id = ?";
            $stmt_detalles = $mysqli->prepare($sql_detalles);
            $stmt_detalles->bind_param("i", $pedido_id);
            $stmt_detalles->execute();
            $resultado_detalles = $stmt_detalles->get_result();
            $detalles = [];
            
            while ($detalle = $resultado_detalles->fetch_assoc()) {
                $detalles[] = $detalle;
            }
            
            echo "<h5>📦 Detalles del pedido:</h5>";
            if (count($detalles) > 0) {
                echo "<table class='table table-sm table-striped' style='background: white;'>";
                echo "<thead><tr><th>Producto ID</th><th>Descripción</th><th>Cantidad</th><th>Precio</th><th>Subtotal</th></tr></thead>";
                echo "<tbody>";
                foreach ($detalles as $detalle) {
                    $subtotal = $detalle['precio'] * $detalle['cantidad'];
                    echo "<tr>";
                    echo "<td><code>" . htmlspecialchars($detalle['producto_id']) . "</code></td>";
                    echo "<td>" . htmlspecialchars($detalle['descripcion']) . "</td>";
                    echo "<td>" . $detalle['cantidad'] . "</td>";
                    echo "<td>$" . number_format($detalle['precio'], 2, ',', '.') . "</td>";
                    echo "<td><strong>$" . number_format($subtotal, 2, ',', '.') . "</strong></td>";
                    echo "</tr>";
                }
                echo "</tbody>";
                echo "</table>";
            } else {
                echo "<p style='color: orange;'>⚠ No hay detalles para este pedido</p>";
            }
            
            // Simular la respuesta JSON que debería devolver obtener_pedido.php
            echo "<h4>📄 Respuesta JSON esperada:</h4>";
            $json_response = [
                'pedido' => $pedido,
                'detalles' => $detalles
            ];
            
            echo "<pre style='background: #f8f9fa; padding: 15px; border-radius: 5px; overflow-x: auto;'>";
            echo htmlspecialchars(json_encode($json_response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            echo "</pre>";
            
        } else {
            echo "<p style='color: red;'>✗ No se pudo obtener el pedido</p>";
        }
        
        $stmt_pedido->close();
        if (isset($stmt_detalles)) $stmt_detalles->close();
    }
    
    // Verificar estructura de las tablas
    echo "<h3>🏗️ Estructura de las tablas:</h3>";
    
    $tablas = ['pedidos', 'detalles_pedido'];
    foreach ($tablas as $tabla) {
        echo "<h4>Tabla: $tabla</h4>";
        $result = $mysqli->query("SHOW TABLES LIKE '$tabla'");
        if ($result->num_rows > 0) {
            echo "<p style='color: green;'>✓ Tabla $tabla existe</p>";
            
            // Mostrar estructura
            $result_structure = $mysqli->query("DESCRIBE $tabla");
            if ($result_structure) {
                echo "<table class='table table-sm' style='background: white;'>";
                echo "<thead><tr><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Llave</th><th>Default</th><th>Extra</th></tr></thead>";
                echo "<tbody>";
                while ($row = $result_structure->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['Field']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Type']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Null']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Key']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Default']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Extra']) . "</td>";
                    echo "</tr>";
                }
                echo "</tbody>";
                echo "</table>";
            }
        } else {
            echo "<p style='color: red;'>✗ Tabla $tabla no existe</p>";
        }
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
    <title>Prueba de obtener_pedido.php</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 20px; 
            line-height: 1.6;
        }
        h2, h3, h4, h5 { color: #333; }
        .success { color: green; }
        .error { color: red; }
        .warning { color: orange; }
        .info { color: blue; }
        ul { margin: 10px 0; }
        li { margin: 5px 0; }
        code { background: #f4f4f4; padding: 2px 4px; border-radius: 3px; }
        pre { font-size: 12px; }
    </style>
</head>
<body>
    <h1>🧪 Prueba de obtener_pedido.php</h1>
    <p>Este archivo verifica que la obtención de datos del pedido funcione correctamente.</p>
    
    <h3>📋 Pasos para diagnosticar problemas:</h3>
    <ol>
        <li><strong>Verificar que hay pedidos</strong> en la base de datos</li>
        <li><strong>Probar obtener_pedido.php</strong> directamente</li>
        <li><strong>Verificar la estructura</strong> de las tablas</li>
        <li><strong>Revisar la consola del navegador</strong> para errores JavaScript</li>
    </ol>
    
    <h3>🔧 Archivos relacionados:</h3>
    <ul>
        <li><code>obtener_pedido.php</code> - API para obtener datos del pedido</li>
        <li><code>admin_pedidos.php</code> - Interfaz de administración</li>
        <li><code>conexion.php</code> - Conexión a la base de datos</li>
    </ul>
</body>
</html>
