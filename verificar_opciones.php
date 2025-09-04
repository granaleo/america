<?php
// Conectar a la base de datos
$conexion = new mysqli("localhost", "root", "", "america");

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

echo "<h2>Verificación de Opciones de Visualización</h2>";

// Verificar si la tabla existe
$sql_check_table = "SHOW TABLES LIKE 'opciones_visualizacion'";
$result = $conexion->query($sql_check_table);

if ($result->num_rows > 0) {
    echo "<p style='color: green;'>✅ La tabla 'opciones_visualizacion' existe</p>";
    
    // Mostrar todas las opciones
    $sql_select = "SELECT * FROM opciones_visualizacion ORDER BY categoria, nombre";
    $result = $conexion->query($sql_select);
    
    if ($result->num_rows > 0) {
        echo "<h3>Opciones actuales:</h3>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>ID</th><th>Nombre</th><th>Descripción</th><th>Valor</th><th>Categoría</th><th>Fecha Modificación</th></tr>";
        
        while ($row = $result->fetch_assoc()) {
            $valor_texto = $row['valor'] ? 'Habilitado (1)' : 'Deshabilitado (0)';
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['nombre'] . "</td>";
            echo "<td>" . $row['descripcion'] . "</td>";
            echo "<td>" . $valor_texto . "</td>";
            echo "<td>" . $row['categoria'] . "</td>";
            echo "<td>" . $row['fecha_modificacion'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color: red;'>❌ La tabla está vacía</p>";
    }
} else {
    echo "<p style='color: red;'>❌ La tabla 'opciones_visualizacion' NO existe</p>";
    echo "<p><a href='crear_tabla_opciones.php'>Crear tabla y datos iniciales</a></p>";
}

// Verificar si se recibió un POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<h3>Datos POST recibidos:</h3>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
}

echo "<br><a href='configuracion.php'>Volver a Configuración</a>";
?> 