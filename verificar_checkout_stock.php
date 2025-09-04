<?php
echo "<h2>Verificación del Checkout y Actualización de Stock</h2>";

try {
    require_once 'conexion.php';
    
    $conexion = new Conexion();
    $db = $conexion->getConexion();
    
    echo "<h3>1. Verificación del flujo de checkout:</h3>";
    
    // Verificar que el archivo procesar_pago.php existe y tiene la funcionalidad
    if (file_exists('procesar_pago.php')) {
        $contenido_procesar = file_get_contents('procesar_pago.php');
        
        if (strpos($contenido_procesar, 'ACTUALIZAR STOCK DE LOS PRODUCTOS VENDIDOS') !== false) {
            echo "<p style='color: green;'>✅ Función de actualización de stock encontrada en procesar_pago.php</p>";
        } else {
            echo "<p style='color: red;'>❌ Función de actualización de stock NO encontrada en procesar_pago.php</p>";
        }
        
        if (strpos($contenido_procesar, 'UPDATE articulos SET stock = stock - ? WHERE codigo = ?') !== false) {
            echo "<p style='color: green;'>✅ Query de actualización de stock en tabla articulos encontrada</p>";
        } else {
            echo "<p style='color: red;'>❌ Query de actualización de stock en tabla articulos NO encontrada</p>";
        }
        
        if (strpos($contenido_procesar, 'UPDATE productos SET stock = stock - ? WHERE codigo = ?') !== false) {
            echo "<p style='color: green;'>✅ Query de actualización de stock en tabla productos encontrada</p>";
        } else {
            echo "<p style='color: orange;'>⚠️ Query de actualización de stock en tabla productos NO encontrada (opcional)</p>";
        }
        
    } else {
        echo "<p style='color: red;'>❌ Archivo procesar_pago.php no encontrado</p>";
    }
    
    echo "<h3>2. Verificación de la estructura del carrito:</h3>";
    
    // Simular la estructura del carrito que se envía al checkout
    $carrito_simulado = [
        [
            'codigo' => 'TEST001',
            'descripcion' => 'Producto de Prueba 1',
            'precio' => 100.00,
            'cantidad' => 2
        ],
        [
            'codigo' => 'TEST002',
            'descripcion' => 'Producto de Prueba 2',
            'precio' => 150.00,
            'cantidad' => 1
        ]
    ];
    
    echo "<p><strong>Estructura del carrito que se envía al checkout:</strong></p>";
    echo "<pre>" . print_r($carrito_simulado, true) . "</pre>";
    
    echo "<h3>3. Verificación de campos ocultos en checkout.php:</h3>";
    
    if (file_exists('checkout.php')) {
        $contenido_checkout = file_get_contents('checkout.php');
        
        if (strpos($contenido_checkout, 'productos[]') !== false) {
            echo "<p style='color: green;'>✅ Campo oculto 'productos[]' encontrado en checkout.php</p>";
        } else {
            echo "<p style='color: red;'>❌ Campo oculto 'productos[]' NO encontrado en checkout.php</p>";
        }
        
        if (strpos($contenido_checkout, 'cantidades[]') !== false) {
            echo "<p style='color: green;'>✅ Campo oculto 'cantidades[]' encontrado en checkout.php</p>";
        } else {
            echo "<p style='color: red;'>❌ Campo oculto 'cantidades[]' NO encontrado en checkout.php</p>";
        }
        
        if (strpos($contenido_checkout, 'action="procesar_pago.php"') !== false) {
            echo "<p style='color: green;'>✅ Formulario apunta a procesar_pago.php</p>";
        } else {
            echo "<p style='color: red;'>❌ Formulario NO apunta a procesar_pago.php</p>";
        }
        
    } else {
        echo "<p style='color: red;'>❌ Archivo checkout.php no encontrado</p>";
    }
    
    echo "<h3>4. Verificación de la base de datos:</h3>";
    
    // Verificar que las tablas necesarias existen
    $tablas_requeridas = ['articulos', 'productos', 'pedidos', 'detalles_pedido'];
    
    foreach ($tablas_requeridas as $tabla) {
        $sql_check = "SHOW TABLES LIKE '{$tabla}'";
        $result = $db->query($sql_check);
        
        if ($result && $result->num_rows > 0) {
            echo "<p style='color: green;'>✅ Tabla '{$tabla}' existe</p>";
        } else {
            if (in_array($tabla, ['articulos', 'pedidos', 'detalles_pedido'])) {
                echo "<p style='color: red;'>❌ Tabla '{$tabla}' NO existe (requerida)</p>";
            } else {
                echo "<p style='color: orange;'>⚠️ Tabla '{$tabla}' NO existe (opcional)</p>";
            }
        }
    }
    
    echo "<h3>5. Flujo completo del checkout:</h3>";
    echo "<ol>";
    echo "<li><strong>Usuario completa checkout.php</strong> - Formulario con datos de contacto y método de pago</li>";
    echo "<li><strong>Se envían datos a procesar_pago.php</strong> - Incluye productos[] y cantidades[] del carrito</li>";
    echo "<li><strong>Se crea el pedido</strong> - Se inserta en la tabla 'pedidos'</li>";
    echo "<li><strong>Se guardan los detalles</strong> - Se insertan en la tabla 'detalles_pedido'</li>";
    echo "<li><strong>Se actualiza el stock</strong> - Se resta la cantidad vendida del stock disponible</li>";
    echo "<li><strong>Se muestra confirmación</strong> - Página de éxito y se limpia el carrito</li>";
    echo "</ol>";
    
    echo "<h3>6. Código de actualización de stock implementado:</h3>";
    echo "<div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 15px 0;'>";
    echo "<pre style='background-color: #e9ecef; padding: 10px; border-radius: 3px; overflow-x: auto;'>";
    echo htmlspecialchars('// ACTUALIZAR STOCK DE LOS PRODUCTOS VENDIDOS
foreach ($_SESSION[\'carrito\'] as $item) {
    $codigo_producto = isset($item[\'codigo\']) ? $item[\'codigo\'] : \'\';
    $cantidad_vendida = $item[\'cantidad\'];
    
    if (!empty($codigo_producto)) {
        // Actualizar stock en la tabla articulos
        $sql_update_stock = "UPDATE articulos SET stock = stock - ? WHERE codigo = ?";
        $stmt_update = $conexion->prepare($sql_update_stock);
        
        if ($stmt_update) {
            $stmt_update->bind_param("is", $cantidad_vendida, $codigo_producto);
            $stmt_update->execute();
            $stmt_update->close();
        }
        
        // También actualizar stock en la tabla productos si existe
        $sql_update_stock_productos = "UPDATE productos SET stock = stock - ? WHERE codigo = ?";
        $stmt_update_productos = $conexion->prepare($sql_update_stock_productos);
        
        if ($stmt_update_productos) {
            $stmt_update_productos->bind_param("is", $cantidad_vendida, $codigo_producto);
            $stmt_update_productos->execute();
            $stmt_update_productos->close();
        }
    }
}');
    echo "</pre>";
    echo "</div>";
    
    echo "<h3>7. Recomendaciones de seguridad:</h3>";
    echo "<ul>";
    echo "<li>✅ Se usan prepared statements para prevenir SQL injection</li>";
    echo "<li>✅ Se valida que el código del producto no esté vacío</li>";
    echo "<li>✅ Se maneja el caso de productos no encontrados</li>";
    echo "<li>✅ Se registran comentarios HTML para debugging</li>";
    echo "<li>⚠️ Considerar agregar validación de stock antes de la venta</li>";
    echo "<li>⚠️ Considerar agregar transacciones para consistencia de datos</li>";
    echo "</ul>";
    
    echo "<h3>8. Pruebas recomendadas:</h3>";
    echo "<ol>";
    echo "<li>Agregar productos al carrito desde la página principal</li>";
    echo "<li>Ir al checkout y completar el formulario</li>";
    echo "<li>Verificar que se procese el pago correctamente</li>";
    echo "<li>Verificar que el stock se actualice en la base de datos</li>";
    echo "<li>Verificar que el carrito se limpie después de la venta</li>";
    echo "</ol>";
    
    echo "<h3>9. Enlaces de prueba:</h3>";
    echo "<p><a href='test_actualizacion_stock.php' target='_blank'>🔗 Test de Actualización de Stock</a></p>";
    echo "<p><a href='checkout.php' target='_blank'>🔗 Página de Checkout</a></p>";
    echo "<p><a href='admin_productos.php' target='_blank'>🔗 Administración de Productos (para ver stock)</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>
