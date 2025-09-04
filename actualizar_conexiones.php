<?php
/**
 * Script para actualizar todas las conexiones hardcodeadas a la base de datos
 * y reemplazarlas por el uso del archivo conexion.php centralizado
 */

echo "<h1>Actualizando Conexiones de Base de Datos</h1>";

// Lista de archivos a actualizar
$archivos = [
    'actualizar_opciones_precios.php',
    'actualizar_pedido.php',
    'admin_pedidos.php',
    'configuracion.php',
    'confirmacion_pedido.php',
    'crear_tabla_opciones.php',
    'enviar_email_confirmacion_alternativo.php',
    'funciones_configuracion.php',
    'limpiar_opciones_eliminadas.php',
    'nuevo_obtener_productos.php',
    'obtener_pedido.php',
    'opciones_visualizacion.php',
    'procesar_pago.php',
    'productos.php',
    'test_opciones.php',
    'verificar_opciones.php'
];

$total_archivos = count($archivos);
$archivos_actualizados = 0;
$errores = [];

echo "<p>Total de archivos a procesar: <strong>$total_archivos</strong></p>";
echo "<hr>";

foreach ($archivos as $archivo) {
    if (!file_exists($archivo)) {
        echo "<p style='color: orange;'>⚠ Archivo no encontrado: <strong>$archivo</strong></p>";
        continue;
    }
    
    echo "<p>Procesando: <strong>$archivo</strong></p>";
    
    try {
        // Leer contenido del archivo
        $contenido = file_get_contents($archivo);
        $contenido_original = $contenido;
        
        // Reemplazos a realizar
        $reemplazos = [
            // Reemplazar conexión directa
            'new mysqli("localhost", "root", "", "america")' => 'new Conexion()',
            
            // Reemplazar verificaciones de conexión
            '$conexion->connect_error' => '$mysqli->connect_error',
            '$conexion->error' => '$mysqli->error',
            '$conexion->insert_id' => '$mysqli->insert_id',
            
            // Reemplazar métodos de conexión
            '$conexion->query(' => '$mysqli->query(',
            '$conexion->prepare(' => '$mysqli->prepare(',
            '$conexion->close()' => '$conexion->cerrarConexion()',
            
            // Agregar require_once y crear instancia
            '<?php' => "<?php\nrequire_once 'conexion.php';",
            '$conexion = new Conexion();' => '$conexion = new Conexion();' . "\n" . '$mysqli = $conexion->getConexion();'
        ];
        
        // Aplicar reemplazos
        foreach ($reemplazos as $buscar => $reemplazar) {
            $contenido = str_replace($buscar, $reemplazar, $contenido);
        }
        
        // Verificar si se realizaron cambios
        if ($contenido !== $contenido_original) {
            // Guardar archivo actualizado
            if (file_put_contents($archivo, $contenido) !== false) {
                echo "<p style='color: green;'>✓ <strong>$archivo</strong> actualizado correctamente</p>";
                $archivos_actualizados++;
            } else {
                echo "<p style='color: red;'>✗ Error al guardar <strong>$archivo</strong></p>";
                $errores[] = "Error al guardar $archivo";
            }
        } else {
            echo "<p style='color: blue;'>ℹ <strong>$archivo</strong> no requiere cambios</p>";
        }
        
    } catch (Exception $e) {
        echo "<p style='color: red;'>✗ Error procesando <strong>$archivo</strong>: " . $e->getMessage() . "</p>";
        $errores[] = "Error en $archivo: " . $e->getMessage();
    }
}

echo "<hr>";
echo "<h2>Resumen de la Actualización</h2>";
echo "<p><strong>Archivos procesados:</strong> $total_archivos</p>";
echo "<p><strong>Archivos actualizados:</strong> $archivos_actualizados</p>";
echo "<p><strong>Errores:</strong> " . count($errores) . "</p>";

if (!empty($errores)) {
    echo "<h3>Errores encontrados:</h3>";
    echo "<ul>";
    foreach ($errores as $error) {
        echo "<li style='color: red;'>$error</li>";
    }
    echo "</ul>";
}

echo "<hr>";
echo "<h2>Próximos Pasos</h2>";
echo "<p>1. <strong>Verificar archivos:</strong> Revisa algunos archivos actualizados para confirmar que los cambios son correctos</p>";
echo "<p>2. <strong>Probar funcionalidad:</strong> Ejecuta algunas páginas para asegurar que siguen funcionando</p>";
echo "<p>3. <strong>Revisar manualmente:</strong> Algunos archivos pueden requerir ajustes manuales adicionales</p>";

echo "<p><em>Script completado. Revisa los archivos actualizados antes de usar en producción.</em></p>";
?>
