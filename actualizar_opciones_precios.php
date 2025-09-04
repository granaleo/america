<?php
// Conectar a la base de datos
$conexion = new mysqli("localhost", "root", "", "america");

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

echo "<h2>Actualizando Opciones de Precios por Nivel</h2>";

// Nuevas opciones de precios por nivel
$nuevas_opciones = [
    ['mostrar_precios_ofertas', 'Mostrar precios en ofertas especiales (Nivel 1)', 1, 'productos'],
    ['mostrar_precios_destacados', 'Mostrar precios en productos destacados (Nivel 2)', 1, 'productos'],
    ['mostrar_precios_mas_productos', 'Mostrar precios en más productos (Nivel 3)', 1, 'productos']
];

foreach ($nuevas_opciones as $opcion) {
    $sql_check = "SELECT id FROM opciones_visualizacion WHERE nombre = ?";
    $stmt = $conexion->prepare($sql_check);
    $stmt->bind_param("s", $opcion[0]);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 0) {
        $sql_insert = "INSERT INTO opciones_visualizacion (nombre, descripcion, valor, categoria) VALUES (?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql_insert);
        $stmt->bind_param("ssis", $opcion[0], $opcion[1], $opcion[2], $opcion[3]);
        
        if ($stmt->execute()) {
            echo "<p style='color: green;'>✅ Opción '{$opcion[0]}' agregada correctamente</p>";
        } else {
            echo "<p style='color: red;'>❌ Error agregando opción '{$opcion[0]}': " . $stmt->error . "</p>";
        }
    } else {
        echo "<p style='color: blue;'>ℹ️ Opción '{$opcion[0]}' ya existe</p>";
    }
}

echo "<br><h3>Opciones de Precios por Nivel:</h3>";
echo "<ul>";
echo "<li><strong>Nivel 1 (Ofertas Especiales):</strong> mostrar_precios_ofertas</li>";
echo "<li><strong>Nivel 2 (Productos Destacados):</strong> mostrar_precios_destacados</li>";
echo "<li><strong>Nivel 3 (Más Productos):</strong> mostrar_precios_mas_productos</li>";
echo "<li><strong>Nivel 0 (Productos Generales):</strong> mostrar_precios (opción general)</li>";
echo "</ul>";

echo "<br><p><strong>Proceso completado.</strong></p>";
echo "<p><a href='configuracion.php'>Ir a Configuración</a> | <a href='verificar_opciones.php'>Verificar Opciones</a></p>";
?> 