<?php
// Archivo de prueba para diagnosticar problemas con headers
session_start();

echo "<h2>Diagnóstico de Headers</h2>";

// Verificar si headers ya fueron enviados
echo "<p><strong>Headers enviados:</strong> " . (headers_sent() ? 'SÍ' : 'NO') . "</p>";

// Verificar información del servidor
echo "<p><strong>Servidor:</strong> " . $_SERVER['SERVER_SOFTWARE'] . "</p>";
echo "<p><strong>PHP Version:</strong> " . phpversion() . "</p>";

// Verificar configuración de output buffering
echo "<p><strong>Output Buffering:</strong> " . (ob_get_level() > 0 ? 'Activado (Nivel: ' . ob_get_level() . ')' : 'Desactivado') . "</p>";

// Verificar configuración de sesiones
echo "<p><strong>Session Save Path:</strong> " . session_save_path() . "</p>";
echo "<p><strong>Session Status:</strong> " . session_status() . "</p>";

// Probar redirección
if (isset($_GET['test_redirect'])) {
    echo "<p>Probando redirección...</p>";
    
    if (!headers_sent()) {
        header('Location: test_headers.php?redirected=1');
        exit;
    } else {
        echo "<p style='color: red;'>ERROR: Headers ya fueron enviados, no se puede redirigir</p>";
    }
}

if (isset($_GET['redirected'])) {
    echo "<p style='color: green;'>¡Redirección exitosa!</p>";
}

// Botones de prueba
echo "<hr>";
echo "<h3>Pruebas:</h3>";
echo "<a href='?test_redirect=1' class='btn btn-primary'>Probar Redirección</a> ";
echo "<a href='test_headers.php' class='btn btn-secondary'>Limpiar</a>";

// Verificar si hay espacios en blanco antes de <?php
echo "<hr>";
echo "<h3>Verificación de archivo:</h3>";
echo "<p>Este archivo no debe tener espacios en blanco antes de &lt;?php</p>";
echo "<p>Primera línea del archivo: '" . trim(file_get_contents(__FILE__)) . "'</p>";
?>
