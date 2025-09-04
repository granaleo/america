<?php
echo "<h2>Debug de Actualización de Stock en Checkout</h2>";

try {
    require_once 'conexion.php';
    
    $conexion = new Conexion();
    $db = $conexion->getConexion();
    
    echo "<h3>1. Verificación de conexión:</h3>";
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
        $sql_structure = "DESCRIBE articulos";
        $result_structure = $db->query($sql_structure);
        
        if ($result_structure) {
            echo "<p><strong>Campos de la tabla 'articulos':</strong></p>";
            echo "<ul>";
            while ($row = $result_structure->fetch_assoc()) {
                echo "<li><strong>{$row['Field']}</strong> - {$row['Type']} ({$row['Null']})</li>";
            }
            echo "</ul>";
        }
    } else {
        echo "<p style='color: red;'>❌ Tabla 'articulos' no existe</p>";
        exit;
    }
    
    echo "<h3>3. Simulación del carrito de sesión:</h3>";
    
    // Simular el carrito que se enviaría desde el checkout
    $carrito_simulado = [
        [
            'codigo' => 'TEST001',
            'descripcion' => 'Producto de Prueba 1',
            'precio' => 100.00,
            'cantidad' => 2
        ]
    ];
    
    echo "<p><strong>Carrito simulado:</strong></p>";
    echo "<pre>" . print_r($carrito_simulado, true) . "</pre>";
    
    echo "<h3>4. Verificación de productos en la base de datos:</h3>";
    
    // Buscar productos que coincidan con el código del carrito
    foreach ($carrito_simulado as $item) {
        $codigo = $item['codigo'];
        
        echo "<h4>Producto: {$codigo}</h4>";
        
        // Buscar en tabla articulos
        $sql_buscar = "SELECT id, codigo, descripcion, stock, precio1 FROM articulos WHERE codigo = ?";
        $stmt_buscar = $db->prepare($sql_buscar);
        
        if ($stmt_buscar) {
            $stmt_buscar->bind_param("s", $codigo);
            $stmt_buscar->execute();
            $result_buscar = $stmt_buscar->get_result();
            
            if ($result_buscar && $result_buscar->num_rows > 0) {
                $producto = $result_buscar->fetch_assoc();
                echo "<p style='color: green;'>✅ Producto encontrado en tabla 'articulos':</p>";
                echo "<ul>";
                echo "<li><strong>ID:</strong> {$producto['id']}</li>";
                echo "<li><strong>Código:</strong> {$producto['codigo']}</li>";
                echo "<li><strong>Descripción:</strong> {$producto['descripcion']}</li>";
                echo "<li><strong>Stock actual:</strong> <span style='background-color: #d4edda; padding: 2px 5px; border-radius: 3px;'>{$producto['stock']}</span></li>";
                echo "<li><strong>Precio:</strong> \${$producto['precio1']}</li>";
                echo "</ul>";
                
                // Simular la actualización de stock
                $stock_actual = $producto['stock'];
                $cantidad_vendida = $item['cantidad'];
                $stock_nuevo = $stock_actual - $cantidad_vendida;
                
                echo "<p><strong>Simulación de venta:</strong></p>";
                echo "<ul>";
                echo "<li>Stock actual: {$stock_actual}</li>";
                echo "<li>Cantidad vendida: {$cantidad_vendida}</li>";
                echo "<li>Stock después de venta: {$stock_nuevo}</li>";
                echo "</ul>";
                
                // Probar la actualización real
                echo "<h4>Prueba de actualización de stock:</h4>";
                
                $sql_update = "UPDATE articulos SET stock = stock - ? WHERE codigo = ?";
                $stmt_update = $db->prepare($sql_update);
                
                if ($stmt_update) {
                    $stmt_update->bind_param("is", $cantidad_vendida, $codigo);
                    
                    if ($stmt_update->execute()) {
                        $filas_afectadas = $stmt_update->affected_rows;
                        
                        if ($filas_afectadas > 0) {
                            echo "<p style='color: green;'>✅ Stock actualizado exitosamente</p>";
                            echo "<p><strong>Filas afectadas:</strong> {$filas_afectadas}</p>";
                            
                            // Verificar el nuevo stock
                            $sql_verificar = "SELECT stock FROM articulos WHERE codigo = ?";
                            $stmt_verificar = $db->prepare($sql_verificar);
                            if ($stmt_verificar) {
                                $stmt_verificar->bind_param("s", $codigo);
                                $stmt_verificar->execute();
                                $result_verificar = $stmt_verificar->get_result();
                                if ($result_verificar && $row = $result_verificar->fetch_assoc()) {
                                    echo "<p><strong>Stock después de actualización:</strong> <span style='background-color: #d4edda; padding: 2px 5px; border-radius: 3px;'>{$row['stock']}</span></p>";
                                }
                                $stmt_verificar->close();
                            }
                            
                            // Revertir el cambio para no afectar la base de datos real
                            $sql_revertir = "UPDATE articulos SET stock = stock + ? WHERE codigo = ?";
                            $stmt_revertir = $db->prepare($sql_revertir);
                            if ($stmt_revertir) {
                                $stmt_revertir->bind_param("is", $cantidad_vendida, $codigo);
                                $stmt_revertir->execute();
                                echo "<p style='color: blue;'>🔄 Stock revertido a {$stock_actual} (simulación)</p>";
                            }
                            
                        } else {
                            echo "<p style='color: orange;'>⚠️ No se afectaron filas (producto no encontrado o stock ya es 0)</p>";
                        }
                        
                    } else {
                        echo "<p style='color: red;'>❌ Error al ejecutar la actualización: " . $stmt_update->error . "</p>";
                    }
                    
                    $stmt_update->close();
                } else {
                    echo "<p style='color: red;'>❌ Error al preparar la actualización: " . $db->error . "</p>";
                }
                
            } else {
                echo "<p style='color: red;'>❌ Producto NO encontrado en tabla 'articulos'</p>";
                
                // Mostrar algunos productos disponibles para referencia
                $sql_productos_disponibles = "SELECT codigo, descripcion, stock FROM articulos LIMIT 5";
                $result_disponibles = $db->query($sql_productos_disponibles);
                
                if ($result_disponibles && $result_disponibles->num_rows > 0) {
                    echo "<p><strong>Productos disponibles en la base de datos:</strong></p>";
                    echo "<ul>";
                    while ($row = $result_disponibles->fetch_assoc()) {
                        echo "<li><strong>{$row['codigo']}</strong> - {$row['descripcion']} (Stock: {$row['stock']})</li>";
                    }
                    echo "</ul>";
                }
            }
            
            $stmt_buscar->close();
        } else {
            echo "<p style='color: red;'>❌ Error al preparar búsqueda: " . $db->error . "</p>";
        }
    }
    
    echo "<h3>5. Verificación de permisos de base de datos:</h3>";
    
    // Verificar si el usuario tiene permisos de UPDATE
    $sql_permisos = "SHOW GRANTS FOR CURRENT_USER()";
    $result_permisos = $db->query($sql_permisos);
    
    if ($result_permisos) {
        echo "<p><strong>Permisos del usuario actual:</strong></p>";
        echo "<ul>";
        while ($row = $result_permisos->fetch_assoc()) {
            $grant = array_values($row)[0];
            if (strpos($grant, 'UPDATE') !== false || strpos($grant, 'ALL PRIVILEGES') !== false) {
                echo "<li style='color: green;'>✅ {$grant}</li>";
            } else {
                echo "<li>{$grant}</li>";
            }
        }
        echo "</ul>";
    }
    
    echo "<h3>6. Verificación de transacciones:</h3>";
    
    // Verificar si hay transacciones activas
    $sql_transaccion = "SELECT @@autocommit";
    $result_transaccion = $db->query($sql_transaccion);
    
    if ($result_transaccion) {
        $autocommit = $result_transaccion->fetch_array()[0];
        echo "<p><strong>Autocommit:</strong> " . ($autocommit ? 'ON' : 'OFF') . "</p>";
        
        if ($autocommit) {
            echo "<p style='color: green;'>✅ Las transacciones se confirman automáticamente</p>";
        } else {
            echo "<p style='color: orange;'>⚠️ Las transacciones NO se confirman automáticamente</p>";
        }
    }
    
    echo "<h3>7. Recomendaciones para solucionar el problema:</h3>";
    echo "<ol>";
    echo "<li><strong>Verificar que el código del producto coincida exactamente</strong> entre el carrito y la base de datos</li>";
    echo "<li><strong>Verificar que el campo 'codigo' en la tabla 'articulos' sea único</strong></li>";
    echo "<li><strong>Verificar que no haya restricciones de clave foránea</strong> que impidan la actualización</li>";
    echo "<li><strong>Verificar que el usuario de la base de datos tenga permisos UPDATE</strong></li>";
    echo "<li><strong>Agregar logging más detallado</strong> en procesar_pago.php</li>";
    echo "</ol>";
    
    echo "<h3>8. Scripts de prueba:</h3>";
    echo "<p><a href='test_actualizacion_stock.php' target='_blank'>🔗 Test de Actualización de Stock</a></p>";
    echo "<p><a href='verificar_checkout_stock.php' target='_blank'>🔗 Verificación del Checkout</a></p>";
    echo "<p><a href='admin_productos.php' target='_blank'>🔗 Administración de Productos</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>
