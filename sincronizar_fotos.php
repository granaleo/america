<?php
echo "<h2>Sincronización de Fotos entre Tablas</h2>";

try {
    require_once 'conexion.php';
    $conexion = new Conexion();
    $db = $conexion->getConexion();
    
    echo "<h3>1. Verificación de tablas:</h3>";
    
    // Verificar si existen ambas tablas
    $tablas = ['articulos', 'productos'];
    foreach ($tablas as $tabla) {
        $sql_check = "SHOW TABLES LIKE '$tabla'";
        $result_check = $db->query($sql_check);
        
        if ($result_check && $result_check->num_rows > 0) {
            echo "<p>✅ La tabla '$tabla' existe</p>";
            
            // Verificar si tiene columna foto
            $sql_column = "SHOW COLUMNS FROM $tabla LIKE 'foto'";
            $result_column = $db->query($sql_column);
            
            if ($result_column && $result_column->num_rows > 0) {
                echo "<p>  ✅ Tiene columna 'foto'</p>";
            } else {
                echo "<p>  ❌ NO tiene columna 'foto'</p>";
            }
        } else {
            echo "<p>❌ La tabla '$tabla' NO existe</p>";
        }
    }
    
    echo "<h3>2. Estadísticas por tabla:</h3>";
    
    foreach ($tablas as $tabla) {
        echo "<h4>Tabla: $tabla</h4>";
        
        // Contar total de registros
        $sql_count = "SELECT COUNT(*) as total FROM $tabla";
        $result_count = $db->query($sql_count);
        
        if ($result_count && $row = $result_count->fetch_assoc()) {
            $total = $row['total'];
            echo "<p><strong>Total de registros:</strong> $total</p>";
            
            // Contar registros con fotos
            $sql_fotos = "SELECT COUNT(*) as con_fotos FROM $tabla WHERE foto IS NOT NULL AND foto != ''";
            $result_fotos = $db->query($sql_fotos);
            
            if ($result_fotos && $row_fotos = $result_fotos->fetch_assoc()) {
                $con_fotos = $row_fotos['con_fotos'];
                $sin_fotos = $total - $con_fotos;
                echo "<p><strong>Con fotos:</strong> $con_fotos</p>";
                echo "<p><strong>Sin fotos:</strong> $sin_fotos</p>";
                
                if ($total > 0) {
                    $porcentaje = round(($con_fotos / $total) * 100, 1);
                    echo "<p><strong>Porcentaje con fotos:</strong> {$porcentaje}%</p>";
                }
            }
        }
    }
    
    echo "<h3>3. Verificación de directorio de fotos:</h3>";
    
    $directorio_fotos = 'images/productos/';
    
    if (is_dir($directorio_fotos)) {
        echo "<p>✅ El directorio de fotos existe: $directorio_fotos</p>";
        
        if (is_writable($directorio_fotos)) {
            echo "<p>✅ El directorio es escribible</p>";
        } else {
            echo "<p>❌ El directorio NO es escribible</p>";
        }
        
        // Contar archivos en el directorio
        $archivos = glob($directorio_fotos . '*');
        echo "<p><strong>Archivos en el directorio:</strong> " . count($archivos) . "</p>";
        
        if (count($archivos) > 0) {
            echo "<p><strong>Primeros 10 archivos:</strong></p>";
            echo "<table border='1' style='border-collapse: collapse;'>";
            echo "<tr><th>Archivo</th><th>Tamaño</th><th>Última Modificación</th></tr>";
            
            for ($i = 0; $i < min(10, count($archivos)); $i++) {
                $nombre = basename($archivos[$i]);
                $tamaño = filesize($archivos[$i]);
                $fecha = date('Y-m-d H:i:s', filemtime($archivos[$i]));
                
                echo "<tr>";
                echo "<td>$nombre</td>";
                echo "<td>" . number_format($tamaño / 1024, 2) . " KB</td>";
                echo "<td>$fecha</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
        
    } else {
        echo "<p>❌ El directorio de fotos NO existe: $directorio_fotos</p>";
        echo "<p>Ejecuta <a href='crear_directorio_fotos.php'>crear_directorio_fotos.php</a> para crearlo</p>";
    }
    
    echo "<h3>4. Sincronización de fotos:</h3>";
    
    // Verificar si ambas tablas tienen la columna foto
    $tabla_articulos_ok = false;
    $tabla_productos_ok = false;
    
    $sql_check_articulos = "SHOW COLUMNS FROM articulos LIKE 'foto'";
    $result_check_articulos = $db->query($sql_check_articulos);
    $tabla_articulos_ok = ($result_check_articulos && $result_check_articulos->num_rows > 0);
    
    $sql_check_productos = "SHOW COLUMNS FROM productos LIKE 'foto'";
    $result_check_productos = $db->query($sql_check_productos);
    $tabla_productos_ok = ($result_check_productos && $result_check_productos->num_rows > 0);
    
    if ($tabla_articulos_ok && $tabla_productos_ok) {
        echo "<p>✅ Ambas tablas tienen columna 'foto'</p>";
        
        // Sincronizar fotos de articulos a productos
        echo "<h4>Sincronizando fotos de 'articulos' a 'productos':</h4>";
        
        $sql_sync = "UPDATE productos p 
                     INNER JOIN articulos a ON p.id = a.id 
                     SET p.foto = a.foto 
                     WHERE a.foto IS NOT NULL AND a.foto != '' 
                     AND (p.foto IS NULL OR p.foto != a.foto)";
        
        $result_sync = $db->query($sql_sync);
        
        if ($result_sync) {
            $filas_afectadas = $db->affected_rows;
            echo "<p>✅ Sincronización completada. Filas actualizadas: $filas_afectadas</p>";
        } else {
            echo "<p>❌ Error en sincronización: " . $db->error . "</p>";
        }
        
    } else {
        echo "<p>❌ No se puede sincronizar. Falta columna 'foto' en alguna tabla</p>";
        
        if (!$tabla_articulos_ok) {
            echo "<p>Agregar columna a 'articulos':</p>";
            echo "<pre>ALTER TABLE articulos ADD COLUMN foto VARCHAR(255) NULL;</pre>";
        }
        
        if (!$tabla_productos_ok) {
            echo "<p>Agregar columna a 'productos':</p>";
            echo "<pre>ALTER TABLE productos ADD COLUMN foto VARCHAR(255) NULL;</pre>";
        }
    }
    
    echo "<h3>5. Verificación de rutas de fotos:</h3>";
    
    // Verificar que las fotos en la base de datos apunten al directorio correcto
    $sql_rutas = "SELECT id, descripcion, foto FROM articulos WHERE foto IS NOT NULL AND foto != '' LIMIT 5";
    $result_rutas = $db->query($sql_rutas);
    
    if ($result_rutas && $result_rutas->num_rows > 0) {
        echo "<p><strong>Verificando rutas de fotos:</strong></p>";
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>ID</th><th>Descripción</th><th>Ruta en BD</th><th>Archivo Existe</th><th>Ruta Correcta</th></tr>";
        
        while ($row = $result_rutas->fetch_assoc()) {
            $archivo_existe = file_exists($row['foto']) ? '✅ Sí' : '❌ No';
            $ruta_correcta = strpos($row['foto'], 'images/productos/') === 0 ? '✅ Sí' : '❌ No';
            
            echo "<tr>";
            echo "<td>{$row['id']}</td>";
            echo "<td>{$row['descripcion']}</td>";
            echo "<td>{$row['foto']}</td>";
            echo "<td>$archivo_existe</td>";
            echo "<td>$ruta_correcta</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<h3>Enlaces:</h3>";
echo "<p><a href='admin_productos.php' target='_blank'>🔗 Gestión de Productos</a></p>";
echo "<p><a href='productos.php' target='_blank'>🔗 Página de Productos</a></p>";
echo "<p><a href='crear_directorio_fotos.php' target='_blank'>🔗 Crear Directorio de Fotos</a></p>";
echo "<p><a href='test_fotos_admin.php' target='_blank'>🔗 Test de Fotos</a></p>";

echo "<h3>Recomendaciones:</h3>";
echo "<ul>";
echo "<li>Ejecutar este script para sincronizar las tablas</li>";
echo "<li>Verificar que ambas tablas tengan la columna 'foto'</li>";
echo "<li>Asegurar que las rutas apunten a 'images/productos/'</li>";
echo "<li>Considerar unificar las tablas si es posible</li>";
echo "</ul>";
?>
