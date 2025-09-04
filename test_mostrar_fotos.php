<?php
echo "<h2>Test de Visualización de Fotos</h2>";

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
    } else {
        echo "<p>❌ La columna 'foto' NO existe en la tabla articulos</p>";
        echo "<p>Se debe agregar la columna manualmente:</p>";
        echo "<pre>ALTER TABLE articulos ADD COLUMN foto VARCHAR(255) NULL;</pre>";
        exit;
    }
    
    echo "<h3>2. Productos con fotos (primeros 5):</h3>";
    
    $sql_fotos = "SELECT id, descripcion, foto FROM articulos WHERE foto IS NOT NULL AND foto != '' LIMIT 5";
    $result_fotos = $db->query($sql_fotos);
    
    if ($result_fotos && $result_fotos->num_rows > 0) {
        echo "<p><strong>Productos con fotos:</strong></p>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background-color: #f0f0f0;'>";
        echo "<th>ID</th><th>Descripción</th><th>Nombre Archivo</th><th>Ruta Completa</th><th>Archivo Existe</th><th>Vista Previa</th>";
        echo "</tr>";
        
        while ($row = $result_fotos->fetch_assoc()) {
            $ruta_completa = 'images/productos/' . $row['foto'];
            $archivo_existe = file_exists($ruta_completa) ? '✅ Sí' : '❌ No';
            
            echo "<tr>";
            echo "<td>{$row['id']}</td>";
            echo "<td>{$row['descripcion']}</td>";
            echo "<td><code>{$row['foto']}</code></td>";
            echo "<td><code>$ruta_completa</code></td>";
            echo "<td>$archivo_existe</td>";
            echo "<td>";
            
            if (file_exists($ruta_completa)) {
                echo "<img src='$ruta_completa' alt='Foto del producto' style='width: 50px; height: 50px; object-fit: cover; border: 1px solid #ccc;'>";
            } else {
                echo "<span style='color: red;'>Archivo no encontrado</span>";
            }
            
            echo "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
    } else {
        echo "<p>No hay productos con fotos en la base de datos</p>";
    }
    
    echo "<h3>3. Verificación del directorio:</h3>";
    
    $directorio_fotos = 'images/productos/';
    
    if (is_dir($directorio_fotos)) {
        echo "<p>✅ El directorio de fotos existe: $directorio_fotos</p>";
        
        // Contar archivos en el directorio
        $archivos = glob($directorio_fotos . '*');
        echo "<p><strong>Archivos en el directorio:</strong> " . count($archivos) . "</p>";
        
        if (count($archivos) > 0) {
            echo "<p><strong>Primeros 10 archivos:</strong></p>";
            echo "<table border='1' style='border-collapse: collapse;'>";
            echo "<tr><th>Archivo</th><th>Tamaño</th><th>Ruta Relativa</th></tr>";
            
            for ($i = 0; $i < min(10, count($archivos)); $i++) {
                $nombre = basename($archivos[$i]);
                $tamaño = filesize($archivos[$i]);
                $ruta_relativa = 'images/productos/' . $nombre;
                
                echo "<tr>";
                echo "<td>$nombre</td>";
                echo "<td>" . number_format($tamaño / 1024, 2) . " KB</td>";
                echo "<td><code>$ruta_relativa</code></td>";
                echo "</tr>";
            }
            echo "</table>";
        }
        
    } else {
        echo "<p>❌ El directorio de fotos NO existe: $directorio_fotos</p>";
        echo "<p>Ejecuta <a href='crear_directorio_fotos.php'>crear_directorio_fotos.php</a> para crearlo</p>";
    }
    
    echo "<h3>4. Prueba de construcción de rutas:</h3>";
    
    echo "<p><strong>Ejemplo de cómo se construyen las rutas:</strong></p>";
    echo "<ul>";
    echo "<li><strong>Nombre en BD:</strong> producto_123_1234567890.jpg</li>";
    echo "<li><strong>Ruta completa:</strong> images/productos/producto_123_1234567890.jpg</li>";
    echo "<li><strong>HTML generado:</strong> &lt;img src=\"images/productos/producto_123_1234567890.jpg\"&gt;</li>";
    echo "</ul>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<h3>Enlaces:</h3>";
echo "<p><a href='admin_productos.php' target='_blank'>🔗 Gestión de Productos</a></p>";
echo "<p><a href='crear_directorio_fotos.php' target='_blank'>🔗 Crear Directorio de Fotos</a></p>";
echo "<p><a href='agregar_columna_foto.php' target='_blank'>🔗 Agregar Columna Foto</a></p>";

echo "<h3>Recomendaciones:</h3>";
echo "<ul>";
echo "<li>Verificar que la columna 'foto' exista en la tabla articulos</li>";
echo "<li>Crear el directorio images/productos/ si no existe</li>";
echo "<li>Las fotos se guardan solo con el nombre del archivo, no con la ruta completa</li>";
echo "<li>El código construye la ruta completa agregando 'images/productos/' al nombre del archivo</li>";
echo "</ul>";
?>
