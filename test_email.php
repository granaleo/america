<?php
// Archivo de prueba para verificar la función mail()
header('Content-Type: text/html; charset=utf-8');

echo "<h1>Test de Función Mail()</h1>";

// Verificar si la función mail está disponible
if (function_exists('mail')) {
    echo "<p style='color: green;'>✓ Función mail() está disponible</p>";
} else {
    echo "<p style='color: red;'>✗ Función mail() NO está disponible</p>";
    exit;
}

// Verificar configuración del servidor
echo "<h2>Configuración del Servidor:</h2>";
echo "<p><strong>PHP Version:</strong> " . phpversion() . "</p>";
echo "<p><strong>Server Software:</strong> " . ($_SERVER['SERVER_SOFTWARE'] ?? 'No disponible') . "</p>";
echo "<p><strong>OS:</strong> " . PHP_OS . "</p>";

// Verificar configuración de mail
echo "<h2>Configuración de Mail:</h2>";
$mail_config = ini_get_all('mail');
foreach ($mail_config as $key => $value) {
    echo "<p><strong>$key:</strong> " . $value['local_value'] . "</p>";
}

// Intentar enviar un email de prueba
echo "<h2>Test de Envío:</h2>";

$para = 'test@example.com';
$asunto = 'Test de Email - América Computación';
$mensaje = "Este es un email de prueba para verificar que la función mail() funciona correctamente.\n\n";
$mensaje .= "Fecha: " . date('Y-m-d H:i:s') . "\n";
$mensaje .= "Servidor: " . $_SERVER['HTTP_HOST'] . "\n";

$headers = "From: noreply@americacomputacion.com.ar\r\n";
$headers .= "Reply-To: noreply@americacomputacion.com.ar\r\n";
$headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

echo "<p>Intentando enviar email de prueba...</p>";

$enviado = @mail($para, $asunto, $mensaje, $headers);

if ($enviado) {
    echo "<p style='color: green;'>✓ Email de prueba enviado exitosamente</p>";
} else {
    echo "<p style='color: red;'>✗ Error al enviar email de prueba</p>";
    
    // Obtener información del error
    $error = error_get_last();
    if ($error) {
        echo "<p><strong>Último error:</strong> " . $error['message'] . "</p>";
    }
}

// Verificar logs de error
echo "<h2>Logs de Error:</h2>";
$error_log = ini_get('error_log');
if ($error_log && file_exists($error_log)) {
    echo "<p><strong>Archivo de log:</strong> $error_log</p>";
    $log_content = file_get_contents($error_log);
    if ($log_content) {
        $lines = array_slice(explode("\n", $log_content), -10); // Últimas 10 líneas
        echo "<p><strong>Últimas líneas del log:</strong></p>";
        echo "<pre>" . htmlspecialchars(implode("\n", $lines)) . "</pre>";
    }
} else {
    echo "<p>No se encontró archivo de log de errores</p>";
}

// Verificar permisos de escritura
echo "<h2>Permisos de Escritura:</h2>";
$test_file = 'test_write.txt';
if (file_put_contents($test_file, 'test') !== false) {
    echo "<p style='color: green;'>✓ Permisos de escritura OK</p>";
    unlink($test_file); // Eliminar archivo de prueba
} else {
    echo "<p style='color: red;'>✗ Problema con permisos de escritura</p>";
}

echo "<hr>";
echo "<p><em>Este archivo de prueba te ayudará a identificar problemas con la función mail() en tu servidor.</em></p>";
?>
