<?php
// Mostrar errores para depuración
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h2>Prueba de Conexión</h2>";

try {
    // Incluir el archivo de conexión
    require_once 'conexion.php';
    echo "<p style='color: green;'>✓ Archivo conexion.php cargado correctamente</p>";

    // Crear instancia de la conexión
    $conexion = new Conexion();
    echo "<p style='color: green;'>✓ Instancia de Conexion creada correctamente</p>";

    // Obtener la conexión
    $db = $conexion->getConexion();
    echo "<p style='color: green;'>✓ Conexión a la base de datos establecida</p>";

    // Probar una consulta simple
    $resultado = $db->query("SELECT COUNT(*) as total FROM articulos");
    if ($resultado) {
        $row = $resultado->fetch_assoc();
        echo "<p style='color: green;'>✓ Consulta a la base de datos exitosa</p>";
        echo "<p>Total de artículos en la base de datos: " . $row['total'] . "</p>";
    }

    // Cerrar la conexión
    $conexion->cerrarConexion();
    echo "<p style='color: green;'>✓ Conexión cerrada correctamente</p>";

} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}
?> 