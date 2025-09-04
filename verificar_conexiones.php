<?php
/**
 * Script para verificar y corregir errores de conexión en archivos ya actualizados
 */

echo "<h1>Verificando Conexiones en Archivos Actualizados</h1>";

// Archivos que ya fueron actualizados pero pueden tener errores
$archivos_verificar = [
    'checkout.php',
    'index.php',
    'admin.php',
    'enviar_email_confirmacion_simple.php',
    'productos.php',
    'admin_pedidos.php',
    'configuracion.php',
    'procesar_pago.php'
];

$errores_encontrados = [];
$archivos_corregidos = 0;

foreach ($archivos_verificar as $archivo) {
    if (!file_exists($archivo)) {
        echo "<p style='color: orange;'>⚠ Archivo no encontrado: <strong>$archivo</strong></p>";
        continue;
    }
    
    echo "<h3>Verificando: $archivo</h3>";
    
    $contenido = file_get_contents($archivo);
    $contenido_original = $contenido;
    $errores_archivo = [];
    
    // Verificar errores comunes
    $problemas = [
        '$conexion->prepare(' => '$mysqli->prepare(',
        '$conexion->query(' => '$mysqli->query(',
        '$conexion->error' => '$mysqli->error',
        '$conexion->insert_id' => '$mysqli->insert_id',
        '$conexion->real_escape_string(' => '$mysqli->real_escape_string(',
        '$conexion->connect_error' => '$mysqli->connect_error',
        '$conexion->close()' => '$conexion->cerrarConexion()'
    ];
    
    foreach ($problemas as $incorrecto => $correcto) {
        if (strpos($contenido, $incorrecto) !== false) {
            $errores_archivo[] = "Encontrado: $incorrecto (debería ser: $correcto)";
            $contenido = str_replace($incorrecto, $correcto, $contenido);
        }
    }
    
    // Verificar que tenga require_once
    if (strpos($contenido, 'require_once') === false) {
        $errores_archivo[] = "Falta require_once 'conexion.php'";
    }
    
    // Verificar que tenga new Conexion()
    if (strpos($contenido, 'new Conexion()') === false) {
        $errores_archivo[] = "Falta new Conexion()";
    }
    
    // Verificar que tenga $mysqli = $conexion->getConexion()
    if (strpos($contenido, '$mysqli = $conexion->getConexion()') === false) {
        $errores_archivo[] = "Falta \$mysqli = \$conexion->getConexion()";
    }
    
    if (!empty($errores_archivo)) {
        echo "<p style='color: red;'>✗ Errores encontrados:</p>";
        echo "<ul>";
        foreach ($errores_archivo as $error) {
            echo "<li style='color: red;'>$error</li>";
        }
        echo "</ul>";
        
        // Corregir archivo
        if (file_put_contents($archivo, $contenido) !== false) {
            echo "<p style='color: green;'>✓ Archivo corregido</p>";
            $archivos_corregidos++;
        } else {
            echo "<p style='color: red;'>✗ Error al guardar correcciones</p>";
        }
        
        $errores_encontrados = array_merge($errores_encontrados, $errores_archivo);
    } else {
        echo "<p style='color: green;'>✓ Archivo correcto</p>";
    }
    
    echo "<hr>";
}

echo "<h2>Resumen de Verificación</h2>";
echo "<p><strong>Archivos verificados:</strong> " . count($archivos_verificar) . "</p>";
echo "<p><strong>Archivos corregidos:</strong> $archivos_corregidos</p>";
echo "<p><strong>Total de errores encontrados:</strong> " . count($errores_encontrados) . "</p>";

if (!empty($errores_encontrados)) {
    echo "<h3>Errores corregidos:</h3>";
    echo "<ul>";
    foreach ($errores_encontrados as $error) {
        echo "<li style='color: orange;'>$error</li>";
    }
    echo "</ul>";
}

echo "<hr>";
echo "<h3>Próximos Pasos</h3>";
echo "<p>1. <strong>Probar funcionalidad:</strong> Verificar que las páginas funcionen correctamente</p>";
echo "<p>2. <strong>Revisar logs:</strong> Verificar que no haya errores de conexión</p>";
echo "<p>3. <strong>Continuar actualización:</strong> Usar el script de actualización para los archivos restantes</p>";

echo "<p><em>Verificación completada. Todos los archivos principales deberían estar funcionando correctamente ahora.</em></p>";
?>
