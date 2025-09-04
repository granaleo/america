<?php
echo "<h2>Configuración del Directorio de Fotos</h2>";

$directorio_fotos = 'images/productos/';

echo "<h3>1. Verificación del directorio:</h3>";
echo "<p><strong>Directorio objetivo:</strong> $directorio_fotos</p>";

// Verificar si el directorio existe
if (is_dir($directorio_fotos)) {
    echo "<p>✅ El directorio ya existe</p>";
} else {
    echo "<p>❌ El directorio no existe</p>";
}

// Verificar permisos del directorio padre
$directorio_padre = dirname($directorio_fotos);
if (is_dir($directorio_padre)) {
    echo "<p>✅ El directorio padre existe: $directorio_padre</p>";
    
    if (is_writable($directorio_padre)) {
        echo "<p>✅ El directorio padre es escribible</p>";
    } else {
        echo "<p>❌ El directorio padre NO es escribible</p>";
    }
} else {
    echo "<p>❌ El directorio padre no existe: $directorio_padre</p>";
}

echo "<h3>2. Creación del directorio:</h3>";

try {
    // Crear directorio si no existe
    if (!is_dir($directorio_fotos)) {
        if (mkdir($directorio_fotos, 0755, true)) {
            echo "<p>✅ Directorio creado exitosamente</p>";
        } else {
            echo "<p>❌ Error al crear el directorio</p>";
        }
    } else {
        echo "<p>✅ El directorio ya existe</p>";
    }
    
    // Verificar permisos del directorio creado
    if (is_dir($directorio_fotos)) {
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
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<h3>3. Prueba de escritura:</h3>";

// Crear un archivo de prueba
$archivo_prueba = $directorio_fotos . 'test.txt';
$contenido_prueba = 'Archivo de prueba creado el ' . date('Y-m-d H:i:s');

if (file_put_contents($archivo_prueba, $contenido_prueba)) {
    echo "<p>✅ Archivo de prueba creado exitosamente</p>";
    
    // Leer el archivo
    if (file_get_contents($archivo_prueba) === $contenido_prueba) {
        echo "<p>✅ Archivo de prueba leído correctamente</p>";
    } else {
        echo "<p>❌ Error al leer el archivo de prueba</p>";
    }
    
    // Eliminar archivo de prueba
    if (unlink($archivo_prueba)) {
        echo "<p>✅ Archivo de prueba eliminado</p>";
    } else {
        echo "<p>❌ Error al eliminar archivo de prueba</p>";
    }
} else {
    echo "<p>❌ Error al crear archivo de prueba</p>";
}

echo "<h3>4. Información del sistema:</h3>";
echo "<p><strong>Usuario del servidor web:</strong> " . get_current_user() . "</p>";
echo "<p><strong>Permisos del directorio actual:</strong> " . substr(sprintf('%o', fileperms('.')), -4) . "</p>";

if (is_dir($directorio_fotos)) {
    echo "<p><strong>Permisos del directorio de fotos:</strong> " . substr(sprintf('%o', fileperms($directorio_fotos)), -4) . "</p>";
}

echo "<h3>5. Enlaces:</h3>";
echo "<p><a href='admin_productos.php' target='_blank'>🔗 Gestión de Productos</a></p>";
echo "<p><a href='test_filtros_admin.php' target='_blank'>🔗 Test de Filtros</a></p>";

echo "<h3>6. Recomendaciones:</h3>";
echo "<ul>";
echo "<li>El directorio debe tener permisos 755 (rwxr-xr-x)</li>";
echo "<li>El usuario del servidor web debe tener permisos de escritura</li>";
echo "<li>Verificar que el directorio esté dentro del document root del servidor</li>";
echo "<li>Considerar configurar límites de tamaño de archivo en PHP (upload_max_filesize, post_max_size)</li>";
echo "</ul>";
?>
