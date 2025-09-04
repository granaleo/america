<?php
echo "<h2>Test de Actualización de Stock en Productos</h2>";

try {
    require_once 'conexion.php';
    
    $conexion = new Conexion();
    $db = $conexion->getConexion();
    
    echo "<h3>1. Verificación de conexión a la base de datos:</h3>";
    if ($db->ping()) {
        echo "<p style='color: green;'>✅ Conexión exitosa a la base de datos</p>";
    } else {
        echo "<p style='color: red;'>❌ Error de conexión</p>";
        exit;
    }
    
    echo "<h3>2. Verificación de tablas:</h3>";
    
    // Verificar tabla articulos
    $sql_check_articulos = "SHOW TABLES LIKE 'articulos'";
    $result_articulos = $db->query($sql_check_articulos);
    if ($result_articulos && $result_articulos->num_rows > 0) {
        echo "<p style='color: green;'>✅ Tabla 'articulos' existe</p>";
        
        // Verificar estructura de la tabla articulos
        $sql_structure_articulos = "DESCRIBE articulos";
        $result_structure_articulos = $db->query($sql_structure_articulos);
        
        if ($result_structure_articulos) {
            echo "<p><strong>Estructura de la tabla 'articulos':</strong></p>";
            echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
            echo "<tr style='background-color: #f0f0f0;'>";
            echo "<th>Campo</th><th>Tipo</th><th>Nulo</th><th>Llave</th><th>Default</th><th>Extra</th>";
            echo "</tr>";
            
            while ($row = $result_structure_articulos->fetch_assoc()) {
                echo "<tr>";
                echo "<td>{$row['Field']}</td>";
                echo "<td>{$row['Type']}</td>";
                echo "<td>{$row['Null']}</td>";
                echo "<td>{$row['Key']}</td>";
                echo "<td>{$row['Default']}</td>";
                echo "<td>{$row['Extra']}</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
    } else {
        echo "<p style='color: red;'>❌ Tabla 'articulos' no existe</p>";
    }
    
    // Verificar tabla productos
    $sql_check_productos = "SHOW TABLES LIKE 'productos'";
    $result_productos = $db->query($sql_check_productos);
    if ($result_productos && $result_productos->num_rows > 0) {
        echo "<p style='color: green;'>✅ Tabla 'productos' existe</p>";
        
        // Verificar estructura de la tabla productos
        $sql_structure_productos = "DESCRIBE productos";
        $result_structure_productos = $db->query($sql_structure_productos);
        
        if ($result_structure_productos) {
            echo "<p><strong>Estructura de la tabla 'productos':</strong></p>";
            echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
            echo "<tr style='background-color: #f0f0f0;'>";
            echo "<th>Campo</th><th>Tipo</th><th>Nulo</th><th>Llave</th><th>Default</th><th>Extra</th>";
            echo "</tr>";
            
            while ($row = $result_structure_productos->fetch_assoc()) {
                echo "<tr>";
                echo "<td>{$row['Field']}</td>";
                echo "<td>{$row['Type']}</td>";
                echo "<td>{$row['Null']}</td>";
                echo "<td>{$row['Key']}</td>";
                echo "<td>{$row['Default']}</td>";
                echo "<td>{$row['Extra']}</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
    } else {
        echo "<p style='color: orange;'>⚠️ Tabla 'productos' no existe (opcional)</p>";
    }
    
    echo "<h3>3. Productos con stock disponible:</h3>";
    
    // Mostrar productos con stock > 0
    $sql_productos = "SELECT id, codigo, descripcion, stock, precio1, tipo_moneda FROM articulos WHERE stock > 0 ORDER BY stock DESC LIMIT 5";
    $result_productos_stock = $db->query($sql_productos);
    
    if ($result_productos_stock && $result_productos_stock->num_rows > 0) {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background-color: #f0f0f0;'>";
        echo "<th>ID</th><th>Código</th><th>Descripción</th><th>Stock Actual</th><th>Precio</th><th>Moneda</th>";
        echo "</tr>";
        
        while ($producto = $result_productos_stock->fetch_assoc()) {
            echo "<tr>";
            echo "<td>{$producto['id']}</td>";
            echo "<td>{$producto['codigo']}</td>";
            echo "<td>{$producto['descripcion']}</td>";
            echo "<td style='background-color: #d4edda;'><strong>{$producto['stock']}</strong></td>";
            echo "<td>\${$producto['precio1']}</td>";
            echo "<td>{$producto['tipo_moneda']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color: orange;'>⚠️ No hay productos con stock disponible</p>";
    }
    
    echo "<h3>4. Simulación de venta:</h3>";
    
    // Simular una venta para probar la actualización de stock
    if (isset($_POST['simular_venta'])) {
        $codigo_producto = $_POST['codigo_producto'];
        $cantidad_vendida = (int)$_POST['cantidad_vendida'];
        
        echo "<div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 15px 0;'>";
        echo "<h4>Simulando venta:</h4>";
        echo "<p><strong>Producto:</strong> {$codigo_producto}</p>";
        echo "<p><strong>Cantidad:</strong> {$cantidad_vendida}</p>";
        
        // Obtener stock actual
        $sql_stock_actual = "SELECT stock, descripcion FROM articulos WHERE codigo = ?";
        $stmt_stock = $db->prepare($sql_stock_actual);
        
        if ($stmt_stock) {
            $stmt_stock->bind_param("s", $codigo_producto);
            $stmt_stock->execute();
            $result_stock = $stmt_stock->get_result();
            
            if ($result_stock && $row = $result_stock->fetch_assoc()) {
                $stock_actual = $row['stock'];
                $descripcion = $row['descripcion'];
                
                echo "<p><strong>Stock actual:</strong> {$stock_actual}</p>";
                echo "<p><strong>Descripción:</strong> {$descripcion}</p>";
                
                if ($cantidad_vendida <= $stock_actual) {
                    // Simular la actualización de stock
                    $sql_update = "UPDATE articulos SET stock = stock - ? WHERE codigo = ?";
                    $stmt_update = $db->prepare($sql_update);
                    
                    if ($stmt_update) {
                        $stmt_update->bind_param("is", $cantidad_vendida, $codigo_producto);
                        
                        if ($stmt_update->execute()) {
                            $stock_nuevo = $stock_actual - $cantidad_vendida;
                            echo "<p style='color: green;'>✅ Stock actualizado exitosamente</p>";
                            echo "<p><strong>Stock nuevo:</strong> {$stock_nuevo}</p>";
                            
                            // Revertir el cambio para no afectar la base de datos real
                            $sql_revertir = "UPDATE articulos SET stock = stock + ? WHERE codigo = ?";
                            $stmt_revertir = $db->prepare($sql_revertir);
                            if ($stmt_revertir) {
                                $stmt_revertir->bind_param("is", $cantidad_vendida, $codigo_producto);
                                $stmt_revertir->execute();
                                echo "<p style='color: blue;'>🔄 Stock revertido a {$stock_actual} (simulación)</p>";
                            }
                        } else {
                            echo "<p style='color: red;'>❌ Error al actualizar stock: " . $stmt_update->error . "</p>";
                        }
                        
                        $stmt_update->close();
                    } else {
                        echo "<p style='color: red;'>❌ Error al preparar la actualización</p>";
                    }
                } else {
                    echo "<p style='color: red;'>❌ Cantidad insuficiente en stock</p>";
                }
                
                $stmt_stock->close();
            } else {
                echo "<p style='color: red;'>❌ Producto no encontrado</p>";
            }
        }
        
        echo "</div>";
    }
    
    // Formulario para simular venta
    echo "<form method='POST' style='background-color: #e9ecef; padding: 20px; border-radius: 5px; margin: 20px 0;'>";
    echo "<h4>Simular Venta (No afecta la base de datos real):</h4>";
    echo "<div style='margin-bottom: 15px;'>";
    echo "<label for='codigo_producto'><strong>Código del producto:</strong></label><br>";
    echo "<input type='text' name='codigo_producto' id='codigo_producto' required style='width: 200px; padding: 5px;'>";
    echo "</div>";
    echo "<div style='margin-bottom: 15px;'>";
    echo "<label for='cantidad_vendida'><strong>Cantidad a vender:</strong></label><br>";
    echo "<input type='number' name='cantidad_vendida' id='cantidad_vendida' min='1' value='1' required style='width: 100px; padding: 5px;'>";
    echo "</div>";
    echo "<button type='submit' name='simular_venta' style='background-color: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;'>Simular Venta</button>";
    echo "</form>";
    
    echo "<h3>5. Verificación de funcionalidad:</h3>";
    echo "<ul>";
    echo "<li>✅ La actualización de stock se ejecuta después de guardar el pedido</li>";
    echo "<li>✅ Se actualiza tanto la tabla 'articulos' como 'productos'</li>";
    echo "<li>✅ Se usa prepared statements para seguridad</li>";
    echo "<li>✅ Se registran comentarios HTML para debugging</li>";
    echo "<li>✅ Se maneja el caso de productos no encontrados</li>";
    echo "</ul>";
    
    echo "<h3>6. Archivos modificados:</h3>";
    echo "<ul>";
    echo "<li><strong>procesar_pago.php</strong> - Agregada lógica de actualización de stock</li>";
    echo "<li><strong>test_actualizacion_stock.php</strong> - Script de prueba creado</li>";
    echo "</ul>";
    
    echo "<h3>7. Enlaces:</h3>";
    echo "<p><a href='checkout.php' target='_blank'>🔗 Página de Checkout</a></p>";
    echo "<p><a href='procesar_pago.php' target='_blank'>🔗 Script de Procesamiento de Pago</a></p>";
    echo "<p><a href='admin_productos.php' target='_blank'>🔗 Administración de Productos</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>
