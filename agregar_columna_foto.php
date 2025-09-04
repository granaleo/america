<?php
echo "<h2>Agregar Columna Foto a Tabla Productos</h2>";

try {
    require_once 'conexion.php';
    $conexion = new Conexion();
    $db = $conexion->getConexion();
    
    echo "<h3>1. Verificación de la tabla productos:</h3>";
    
    // Verificar si existe la tabla productos
    $sql_check_table = "SHOW TABLES LIKE 'productos'";
    $result_check_table = $db->query($sql_check_table);
    
    if ($result_check_table && $result_check_table->num_rows > 0) {
        echo "<p>✅ La tabla 'productos' existe</p>";
        
        // Verificar si ya tiene la columna foto
        $sql_check_column = "SHOW COLUMNS FROM productos LIKE 'foto'";
        $result_check_column = $db->query($sql_check_column);
        
        if ($result_check_column && $result_check_column->num_rows > 0) {
            echo "<p>✅ La tabla 'productos' ya tiene la columna 'foto'</p>";
            
            // Mostrar información de la columna
            $column_info = $result_check_column->fetch_assoc();
            echo "<p><strong>Tipo de dato:</strong> " . $column_info['Type'] . "</p>";
            echo "<p><strong>Permite NULL:</strong> " . ($column_info['Null'] === 'YES' ? 'Sí' : 'No') . "</p>";
            echo "<p><strong>Valor por defecto:</strong> " . ($column_info['Default'] ?? 'NULL') . "</p>";
            
        } else {
            echo "<p>❌ La tabla 'productos' NO tiene la columna 'foto'</p>";
            
            echo "<h3>2. Agregando columna foto:</h3>";
            
            // Agregar la columna foto
            $sql_add_column = "ALTER TABLE productos ADD COLUMN foto VARCHAR(255) NULL AFTER descripcion";
            $result_add = $db->query($sql_add_column);
            
            if ($result_add) {
                echo "<p>✅ Columna 'foto' agregada exitosamente</p>";
                
                // Verificar que se agregó correctamente
                $sql_verify = "SHOW COLUMNS FROM productos LIKE 'foto'";
                $result_verify = $db->query($sql_verify);
                
                if ($result_verify && $result_verify->num_rows > 0) {
                    $column_info = $result_verify->fetch_assoc();
                    echo "<p><strong>Columna creada:</strong></p>";
                    echo "<ul>";
                    echo "<li><strong>Nombre:</strong> " . $column_info['Field'] . "</li>";
                    echo "<li><strong>Tipo:</strong> " . $column_info['Type'] . "</li>";
                    echo "<li><strong>Permite NULL:</strong> " . ($column_info['Null'] === 'YES' ? 'Sí' : 'No') . "</li>";
                    echo "<li><strong>Valor por defecto:</strong> " . ($column_info['Default'] ?? 'NULL') . "</li>";
                    echo "</ul>";
                }
                
            } else {
                echo "<p>❌ Error al agregar la columna: " . $db->error . "</p>";
            }
        }
        
    } else {
        echo "<p>❌ La tabla 'productos' NO existe</p>";
        echo "<p>Se debe crear la tabla primero o verificar el nombre correcto</p>";
    }
    
    echo "<h3>3. Verificación de la tabla articulos:</h3>";
    
    // Verificar si existe la tabla articulos
    $sql_check_articulos = "SHOW TABLES LIKE 'articulos'";
    $result_check_articulos = $db->query($sql_check_articulos);
    
    if ($result_check_articulos && $result_check_articulos->num_rows > 0) {
        echo "<p>✅ La tabla 'articulos' existe</p>";
        
        // Verificar si tiene la columna foto
        $sql_check_articulos_foto = "SHOW COLUMNS FROM articulos LIKE 'foto'";
        $result_check_articulos_foto = $db->query($sql_check_articulos_foto);
        
        if ($result_check_articulos_foto && $result_check_articulos_foto->num_rows > 0) {
            echo "<p>✅ La tabla 'articulos' tiene la columna 'foto'</p>";
            
            // Contar productos con fotos en articulos
            $sql_count_fotos = "SELECT COUNT(*) as total FROM articulos WHERE foto IS NOT NULL AND foto != ''";
            $result_count_fotos = $db->query($sql_count_fotos);
            
            if ($result_count_fotos && $row = $result_count_fotos->fetch_assoc()) {
                echo "<p><strong>Productos con fotos en 'articulos':</strong> {$row['total']}</p>";
            }
            
        } else {
            echo "<p>❌ La tabla 'articulos' NO tiene la columna 'foto'</p>";
            echo "<p>Se debe agregar también a esta tabla:</p>";
            echo "<pre>ALTER TABLE articulos ADD COLUMN foto VARCHAR(255) NULL;</pre>";
        }
        
    } else {
        echo "<p>❌ La tabla 'articulos' NO existe</p>";
    }
    
    echo "<h3>4. Estructura recomendada:</h3>";
    
    echo "<p><strong>Para mantener consistencia, ambas tablas deben tener:</strong></p>";
    echo "<ul>";
    echo "<li><strong>Columna 'foto':</strong> VARCHAR(255) NULL</li>";
    echo "<li><strong>Directorio:</strong> images/productos/</li>";
    echo "<li><strong>Formato de rutas:</strong> images/productos/nombre_archivo.ext</li>";
    echo "</ul>";
    
    echo "<h3>5. Próximos pasos:</h3>";
    
    echo "<ol>";
    echo "<li>✅ Verificar que ambas tablas tengan la columna 'foto'</li>";
    echo "<li>🔗 Ejecutar <a href='sincronizar_fotos.php'>sincronizar_fotos.php</a> para sincronizar datos</li>";
    echo "<li>🔗 Ejecutar <a href='crear_directorio_fotos.php'>crear_directorio_fotos.php</a> para crear el directorio</li>";
    echo "<li>🔗 Probar la funcionalidad en <a href='admin_productos.php'>admin_productos.php</a></li>";
    echo "</ol>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<h3>Enlaces:</h3>";
echo "<p><a href='sincronizar_fotos.php' target='_blank'>🔗 Sincronizar Fotos</a></p>";
echo "<p><a href='crear_directorio_fotos.php' target='_blank'>🔗 Crear Directorio de Fotos</a></p>";
echo "<p><a href='admin_productos.php' target='_blank'>🔗 Gestión de Productos</a></p>";
echo "<p><a href='productos.php' target='_blank'>🔗 Página de Productos</a></p>";

echo "<h3>Comandos SQL útiles:</h3>";
echo "<pre>";
echo "-- Agregar columna foto a productos\n";
echo "ALTER TABLE productos ADD COLUMN foto VARCHAR(255) NULL AFTER descripcion;\n\n";
echo "-- Agregar columna foto a articulos (si no existe)\n";
echo "ALTER TABLE articulos ADD COLUMN foto VARCHAR(255) NULL AFTER descripcion;\n\n";
echo "-- Verificar estructura de las tablas\n";
echo "DESCRIBE productos;\n";
echo "DESCRIBE articulos;\n";
echo "</pre>";
?>
