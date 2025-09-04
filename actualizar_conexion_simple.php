<?php
/**
 * Script simple para actualizar la conexión de un archivo específico
 */

$archivo = $_GET['archivo'] ?? '';

if (empty($archivo)) {
    echo "<h1>Actualizador de Conexiones</h1>";
    echo "<p>Uso: ?archivo=nombre_archivo.php</p>";
    echo "<h2>Archivos pendientes:</h2>";
    
    $archivos_pendientes = [
        'actualizar_opciones_precios.php',
        'actualizar_pedido.php',
        'crear_tabla_opciones.php',
        'enviar_email_confirmacion_alternativo.php',
        'funciones_configuracion.php',
        'limpiar_opciones_eliminadas.php',
        'nuevo_obtener_productos.php',
        'obtener_pedido.php',
        'opciones_visualizacion.php',
        'test_opciones.php',
        'verificar_opciones.php'
    ];
    
    echo "<ul>";
    foreach ($archivos_pendientes as $arch) {
        echo "<li><a href='?archivo=$arch'>$arch</a></li>";
    }
    echo "</ul>";
    exit;
}

if (!file_exists($archivo)) {
    die("Archivo no encontrado: $archivo");
}

echo "<h1>Actualizando: $archivo</h1>";

// Leer contenido
$contenido = file_get_contents($archivo);
$contenido_original = $contenido;

// Aplicar reemplazos
$reemplazos = [
    'new mysqli("localhost", "root", "", "america")' => 'new Conexion()',
    '$conexion->connect_error' => '$mysqli->connect_error',
    '$conexion->error' => '$mysqli->error',
    '$conexion->insert_id' => '$mysqli->insert_id',
    '$conexion->query(' => '$mysqli->query(',
    '$conexion->prepare(' => '$mysqli->prepare(',
    '$conexion->close()' => '$conexion->cerrarConexion()',
    '$conexion->real_escape_string(' => '$mysqli->real_escape_string('
];

foreach ($reemplazos as $buscar => $reemplazar) {
    $contenido = str_replace($buscar, $reemplazar, $contenido);
}

// Agregar require_once y crear instancia si no existe
if (strpos($contenido, 'require_once') === false) {
    $contenido = str_replace('<?php', "<?php\nrequire_once 'conexion.php';", $contenido);
}

if (strpos($contenido, 'new Conexion()') !== false && strpos($contenido, '$mysqli = $conexion->getConexion()') === false) {
    $contenido = str_replace('$conexion = new Conexion();', '$conexion = new Conexion();' . "\n" . '$mysqli = $conexion->getConexion();', $contenido);
}

// Verificar cambios
if ($contenido !== $contenido_original) {
    // Guardar archivo
    if (file_put_contents($archivo, $contenido) !== false) {
        echo "<p style='color: green;'>✓ Archivo actualizado correctamente</p>";
        
        // Mostrar diferencias
        echo "<h3>Cambios realizados:</h3>";
        echo "<pre style='background: #f5f5f5; padding: 10px; max-height: 400px; overflow-y: auto;'>";
        echo htmlspecialchars($contenido);
        echo "</pre>";
    } else {
        echo "<p style='color: red;'>✗ Error al guardar el archivo</p>";
    }
} else {
    echo "<p style='color: blue;'>ℹ No se requieren cambios en este archivo</p>";
}

echo "<hr>";
echo "<p><a href='actualizar_conexion_simple.php'>← Volver al listado</a></p>";
?>
