<?php
// Conectar a la base de datos
$conexion = new mysqli("localhost", "root", "", "america");

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

echo "<h2>Limpiando Opciones Eliminadas</h2>";

// Opciones a eliminar
$opciones_a_eliminar = [
    'mostrar_filtros_productos'
];

foreach ($opciones_a_eliminar as $opcion) {
    $sql_check = "SELECT id FROM opciones_visualizacion WHERE nombre = ?";
    $stmt = $conexion->prepare($sql_check);
    $stmt->bind_param("s", $opcion);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $sql_delete = "DELETE FROM opciones_visualizacion WHERE nombre = ?";
        $stmt = $conexion->prepare($sql_delete);
        $stmt->bind_param("s", $opcion);
        
        if ($stmt->execute()) {
            echo "<p style='color: green;'>✅ Opción '{$opcion}' eliminada correctamente</p>";
        } else {
            echo "<p style='color: red;'>❌ Error eliminando opción '{$opcion}': " . $stmt->error . "</p>";
        }
    } else {
        echo "<p style='color: blue;'>ℹ️ Opción '{$opcion}' no existe en la base de datos</p>";
    }
}

echo "<br><h3>Resumen de Cambios:</h3>";
echo "<ul>";
echo "<li><strong>Eliminado:</strong> mostrar_filtros_productos (Sección de filtros removida)</li>";
echo "<li><strong>Mantenido:</strong> mostrar_precios (Usado para productos de nivel 0)</li>";
echo "</ul>";

echo "<br><h3>Opciones de Precios Actuales:</h3>";
echo "<ul>";
echo "<li><strong>Nivel 1 (Ofertas Especiales):</strong> mostrar_precios_ofertas</li>";
echo "<li><strong>Nivel 2 (Productos Destacados):</strong> mostrar_precios_destacados</li>";
echo "<li><strong>Nivel 3 (Más Productos):</strong> mostrar_precios_mas_productos</li>";
echo "<li><strong>Nivel 0 (Productos Generales):</strong> mostrar_precios (opción general)</li>";
echo "</ul>";

echo "<br><p><strong>Proceso completado.</strong></p>";
echo "<p><a href='configuracion.php'>Ir a Configuración</a> | <a href='verificar_opciones.php'>Verificar Opciones</a></p>";
?> 