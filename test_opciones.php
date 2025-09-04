<?php
// Conectar a la base de datos
$conexion = new mysqli("localhost", "root", "", "america");

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

echo "<h2>Test de Opciones de Visualización</h2>";

// Procesar formulario de prueba
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<h3>Datos POST recibidos:</h3>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    
    if (isset($_POST['opciones']) && is_array($_POST['opciones'])) {
        echo "<h3>Procesando opciones:</h3>";
        $actualizaciones = 0;
        
        foreach ($_POST['opciones'] as $nombre => $valor) {
            $sql_update = "UPDATE opciones_visualizacion SET valor = ? WHERE nombre = ?";
            $stmt = $conexion->prepare($sql_update);
            $valor_boolean = $valor == '1' ? 1 : 0;
            $stmt->bind_param("is", $valor_boolean, $nombre);
            
            if ($stmt->execute()) {
                echo "<p style='color: green;'>✅ $nombre = $valor_boolean</p>";
                $actualizaciones++;
            } else {
                echo "<p style='color: red;'>❌ Error actualizando $nombre: " . $stmt->error . "</p>";
            }
        }
        
        echo "<p><strong>Total de actualizaciones: $actualizaciones</strong></p>";
    }
}

// Mostrar formulario de prueba
?>
<form method="POST">
    <h3>Formulario de Prueba</h3>
    
    <?php
    // Obtener opciones actuales
    $sql = "SELECT * FROM opciones_visualizacion ORDER BY categoria, nombre";
    $result = $conexion->query($sql);
    
    if ($result && $result->num_rows > 0) {
        while ($opcion = $result->fetch_assoc()) {
            echo "<div class='form-check form-switch mb-2'>";
            echo "<input class='form-check-input' type='checkbox' 
                       id='test_{$opcion['nombre']}' 
                       name='opciones[{$opcion['nombre']}]' 
                       value='1' " . ($opcion['valor'] ? 'checked' : '') . ">";
            echo "<input type='hidden' name='opciones[{$opcion['nombre']}]' value='0'>";
            echo "<label class='form-check-label' for='test_{$opcion['nombre']}'>";
            echo "{$opcion['descripcion']} (Actual: " . ($opcion['valor'] ? 'Habilitado' : 'Deshabilitado') . ")";
            echo "</label>";
            echo "</div>";
        }
    }
    ?>
    
    <button type="submit" class="btn btn-primary">Probar Guardado</button>
</form>

<br>
<a href="configuracion.php">Volver a Configuración</a>
<a href="verificar_opciones.php">Verificar Estado</a> 