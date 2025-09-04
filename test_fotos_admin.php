<?php
echo "<h2>Test de Funcionalidad de Fotos - Admin Productos</h2>";

try {
    require_once 'conexion.php';
    $conexion = new Conexion();
    $db = $conexion->getConexion();
    
    echo "<h3>1. Verificación de la tabla articulos:</h3>";
    
    // Verificar si existe la columna foto
    $sql_check_column = "SHOW COLUMNS FROM articulos LIKE 'foto'";
    $result_check = $db->query($sql_check_column);
    
    if ($result_check && $result_check->num_rows > 0) {
        echo "<p>✅ La columna 'foto' existe en la tabla articulos</p>";
        
        // Obtener información de la columna
        $column_info = $result_check->fetch_assoc();
        echo "<p><strong>Tipo de dato:</strong> " . $column_info['Type'] . "</p>";
        echo "<p><strong>Permite NULL:</strong> " . ($column_info['Null'] === 'YES' ? 'Sí' : 'No') . "</p>";
        echo "<p><strong>Valor por defecto:</strong> " . ($column_info['Default'] ?? 'NULL') . "</p>";
    } else {
        echo "<p>❌ La columna 'foto' NO existe en la tabla articulos</p>";
        echo "<p>Se debe agregar la columna manualmente:</p>";
        echo "<pre>ALTER TABLE articulos ADD COLUMN foto VARCHAR(255) NULL;</pre>";
    }
    
    echo "<h3>2. Productos con fotos:</h3>";
    
    $sql_fotos = "SELECT id, descripcion, foto FROM articulos WHERE foto IS NOT NULL AND foto != '' LIMIT 5";
    $result_fotos = $db->query($sql_fotos);
    
    if ($result_fotos && $result_fotos->num_rows > 0) {
        echo "<p><strong>Productos con fotos:</strong></p>";
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>ID</th><th>Descripción</th><th>Ruta de Foto</th><th>Archivo Existe</th></tr>";
        
        while ($row = $result_fotos->fetch_assoc()) {
            $archivo_existe = file_exists($row['foto']) ? '✅ Sí' : '❌ No';
            echo "<tr>";
            echo "<td>{$row['id']}</td>";
            echo "<td>{$row['descripcion']}</td>";
            echo "<td>{$row['foto']}</td>";
            echo "<td>$archivo_existe</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No hay productos con fotos en la base de datos</p>";
    }
    
    echo "<h3>3. Productos sin fotos:</h3>";
    
    $sql_sin_fotos = "SELECT id, descripcion FROM articulos WHERE foto IS NULL OR foto = '' LIMIT 5";
    $result_sin_fotos = $db->query($sql_sin_fotos);
    
    if ($result_sin_fotos && $result_sin_fotos->num_rows > 0) {
        echo "<p><strong>Productos sin fotos:</strong></p>";
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>ID</th><th>Descripción</th></tr>";
        
        while ($row = $result_sin_fotos->fetch_assoc()) {
            echo "<tr>";
            echo "<td>{$row['id']}</td>";
            echo "<td>{$row['descripcion']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Todos los productos tienen fotos</p>";
    }
    
    echo "<h3>4. Estadísticas de fotos:</h3>";
    
    $sql_stats = "SELECT 
                    COUNT(*) as total_productos,
                    COUNT(foto) as con_fotos,
                    COUNT(*) - COUNT(foto) as sin_fotos
                   FROM articulos";
    $result_stats = $db->query($sql_stats);
    
    if ($result_stats && $row = $result_stats->fetch_assoc()) {
        echo "<p><strong>Total de productos:</strong> {$row['total_productos']}</p>";
        echo "<p><strong>Con fotos:</strong> {$row['con_fotos']}</p>";
        echo "<p><strong>Sin fotos:</strong> {$row['sin_fotos']}</p>";
        
        if ($row['total_productos'] > 0) {
            $porcentaje = round(($row['con_fotos'] / $row['total_productos']) * 100, 1);
            echo "<p><strong>Porcentaje con fotos:</strong> {$porcentaje}%</p>";
        }
    }
    
    echo "<h3>5. Verificación del directorio de uploads:</h3>";
    
    $directorio_fotos = 'images/productos/';
    
    if (is_dir($directorio_fotos)) {
        echo "<p>✅ El directorio de fotos existe: $directorio_fotos</p>";
        
        if (is_writable($directorio_fotos)) {
            echo "<p>✅ El directorio es escribible</p>";
        } else {
            echo "<p>❌ El directorio NO es escribible</p>";
        }
        
        if (is_readable($directorio_fotos)) {
            echo "<p>✅ El directorio es legible</p>";
        } else {
            echo "<p>❌ El directorio NO es legible</p>";
        }
        
        // Contar archivos en el directorio
        $archivos = glob($directorio_fotos . '*');
        echo "<p><strong>Archivos en el directorio:</strong> " . count($archivos) . "</p>";
        
        if (count($archivos) > 0) {
            echo "<p><strong>Primeros 5 archivos:</strong></p>";
            echo "<ul>";
            for ($i = 0; $i < min(5, count($archivos)); $i++) {
                $nombre = basename($archivos[$i]);
                $tamaño = filesize($archivos[$i]);
                echo "<li>$nombre (" . number_format($tamaño / 1024, 2) . " KB)</li>";
            }
            echo "</ul>";
        }
        
    } else {
        echo "<p>❌ El directorio de fotos NO existe: $directorio_fotos</p>";
        echo "<p>Ejecuta <a href='crear_directorio_fotos.php' target='_blank'>crear_directorio_fotos.php</a> para crearlo</p>";
    }
    
    echo "<h3>6. Configuración de PHP para uploads:</h3>";
    
    $configs = [
        'upload_max_filesize' => ini_get('upload_max_filesize'),
        'post_max_size' => ini_get('post_max_size'),
        'max_file_uploads' => ini_get('max_file_uploads'),
        'file_uploads' => ini_get('file_uploads') ? 'Habilitado' : 'Deshabilitado'
    ];
    
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>Configuración</th><th>Valor</th></tr>";
    
    foreach ($configs as $config => $valor) {
        echo "<tr>";
        echo "<td>$config</td>";
        echo "<td>$valor</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<h3>Enlaces:</h3>";
echo "<p><a href='admin_productos.php' target='_blank'>🔗 Gestión de Productos</a></p>";
echo "<p><a href='crear_directorio_fotos.php' target='_blank'>🔗 Crear Directorio de Fotos</a></p>";
echo "<p><a href='test_filtros_admin.php' target='_blank'>🔗 Test de Filtros</a></p>";

echo "<h3>Recomendaciones:</h3>";
echo "<ul>";
echo "<li>Verificar que la columna 'foto' exista en la tabla articulos</li>";
echo "<li>Crear el directorio uploads/productos/ con permisos 755</li>";
echo "<li>Configurar límites de upload en php.ini si es necesario</li>";
echo "<li>Verificar que las rutas de fotos existentes sean accesibles</li>";
echo "</ul>";
?>
