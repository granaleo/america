<?php
// Script de debug simple para actualizar_pedido.php
header('Content-Type: text/html; charset=UTF-8');

echo "<h2>Debug de actualizar_pedido.php</h2>";

// Simular la llamada que hace el JavaScript
$datos_test = [
    'id' => 1,
    'estado' => 'completado',
    'entregado' => 1
];

echo "<h3>Datos de prueba:</h3>";
echo "<pre>" . json_encode($datos_test, JSON_PRETTY_PRINT) . "</pre>";

echo "<h3>Llamando a actualizar_pedido.php...</h3>";

// Hacer la llamada POST
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']) . '/actualizar_pedido.php');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($datos_test));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json'
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
$error = curl_error($ch);
curl_close($ch);

echo "<h3>Respuesta del servidor:</h3>";
echo "<p><strong>HTTP Code:</strong> $httpCode</p>";

if ($error) {
    echo "<p><strong>Error cURL:</strong> $error</p>";
}

$headers = substr($response, 0, $headerSize);
$body = substr($response, $headerSize);

echo "<h4>Headers de respuesta:</h4>";
echo "<pre>$headers</pre>";

echo "<h4>Cuerpo de la respuesta:</h4>";
echo "<pre>" . htmlspecialchars($body) . "</pre>";

echo "<h4>Longitud de la respuesta:</h4>";
echo "<p>" . strlen($body) . " caracteres</p>";

echo "<h4>Respuesta como array:</h4>";
$decoded = json_decode($body, true);
if (json_last_error() === JSON_ERROR_NONE) {
    echo "<pre>" . json_encode($decoded, JSON_PRETTY_PRINT) . "</pre>";
} else {
    echo "<p><strong>Error JSON:</strong> " . json_last_error_msg() . "</p>";
    echo "<p><strong>Respuesta cruda:</strong> " . htmlspecialchars($body) . "</p>";
}

echo "<h4>Verificación en BD:</h4>";
try {
    require_once 'conexion.php';
    $conexion = obtenerConexion();
    $mysqli = $conexion->getConexion();
    
    $sql = "SELECT id, estado, entregado, fecha_pedido FROM pedidos WHERE id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $datos_test['id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        echo "<p><strong>Estado actual en BD:</strong></p>";
        echo "<ul>";
        echo "<li>ID: " . $row['id'] . "</li>";
        echo "<li>Estado: " . $row['estado'] . "</li>";
        echo "<li>Entregado: " . ($row['entregado'] ? 'Sí' : 'No') . "</li>";
        echo "<li>Fecha: " . $row['fecha_pedido'] . "</li>";
        echo "</ul>";
    } else {
        echo "<p>No se encontró el pedido con ID " . $datos_test['id'] . "</p>";
    }
    
    $stmt->close();
    $conexion->cerrarConexion();
    
} catch (Exception $e) {
    echo "<p><strong>Error al consultar BD:</strong> " . $e->getMessage() . "</p>";
}
?>
