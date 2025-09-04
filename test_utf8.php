<?php
// Archivo de prueba para verificar codificación UTF-8
require_once 'conexion.php';

$conexion_obj = new Conexion();
$conexion = $conexion_obj->getConexion();

echo "<h2>Prueba de Codificación UTF-8</h2>";

// 1. Verificar configuración de la conexión
echo "<h3>1. Configuración de la Conexión:</h3>";
echo "<p><strong>Charset:</strong> " . $conexion->character_set_name() . "</p>";
echo "<p><strong>Collation:</strong> " . $conexion->get_charset()->collation . "</p>";

// 2. Verificar configuración de la base de datos
echo "<h3>2. Configuración de la Base de Datos:</h3>";
$result = $conexion->query("SELECT @@character_set_database, @@collation_database");
if ($result) {
    $row = $result->fetch_assoc();
    echo "<p><strong>Charset DB:</strong> " . $row['@@character_set_database'] . "</p>";
    echo "<p><strong>Collation DB:</strong> " . $row['@@collation_database'] . "</p>";
}

// 3. Probar inserción de texto con acentos
echo "<h3>3. Prueba de Inserción con Acentos:</h3>";

// Crear tabla de prueba si no existe
$sql_crear = "CREATE TABLE IF NOT EXISTS test_utf8 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    texto TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";

if ($conexion->query($sql_crear)) {
    echo "<p>✅ Tabla de prueba creada correctamente</p>";
} else {
    echo "<p>❌ Error creando tabla: " . $conexion->error . "</p>";
}

// Insertar texto con acentos
$texto_con_acentos = "Texto con acentos: á é í ó ú ñ Á É Í Ó Ú Ñ";
$sql_insert = "INSERT INTO test_utf8 (texto) VALUES (?)";
$stmt = $conexion->prepare($sql_insert);

if ($stmt) {
    $stmt->bind_param("s", $texto_con_acentos);
    if ($stmt->execute()) {
        echo "<p>✅ Texto insertado correctamente</p>";
        
        // Recuperar y mostrar el texto
        $id_insertado = $conexion->insert_id;
        $sql_select = "SELECT texto FROM test_utf8 WHERE id = ?";
        $stmt_select = $conexion->prepare($sql_select);
        $stmt_select->bind_param("i", $id_insertado);
        $stmt_select->execute();
        $result = $stmt_select->get_result();
        
        if ($row = $result->fetch_assoc()) {
            echo "<p><strong>Texto insertado:</strong> " . htmlspecialchars($row['texto']) . "</p>";
            echo "<p><strong>Longitud:</strong> " . strlen($row['texto']) . " caracteres</p>";
            echo "<p><strong>Bytes:</strong> " . strlen(utf8_encode($row['texto'])) . " bytes</p>";
        }
        
        $stmt_select->close();
    } else {
        echo "<p>❌ Error insertando texto: " . $stmt->error . "</p>";
    }
    $stmt->close();
} else {
    echo "<p>❌ Error preparando consulta: " . $conexion->error . "</p>";
}

// 4. Verificar configuración de tablas
echo "<h3>4. Configuración de Tablas:</h3>";
$result = $conexion->query("SHOW TABLE STATUS LIKE 'test_utf8'");
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo "<p><strong>Tabla:</strong> " . $row['Name'] . "</p>";
    echo "<p><strong>Collation:</strong> " . $row['Collation'] . "</p>";
}

// 5. Limpiar tabla de prueba
$conexion->query("DROP TABLE IF EXISTS test_utf8");
echo "<p>🧹 Tabla de prueba eliminada</p>";

$conexion_obj->cerrarConexion();
echo "<p>✅ Conexión cerrada</p>";
?>
