<?php
header('Content-Type: application/json; charset=UTF-8');

// Habilitar reporte de errores para debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    // Conectar a la base de datos usando la conexión universal
    require_once 'conexion.php';
    $conexion = obtenerConexion();
    $mysqli = $conexion->getConexion();

    // Verificar conexión
    if ($mysqli->connect_error) {
        throw new Exception('Error de conexión: ' . $mysqli->connect_error);
    }

    // Obtener ID del pedido
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    if ($id <= 0) {
        throw new Exception('ID de pedido inválido: ' . $id);
    }

    // Obtener información del pedido
    $sql = "SELECT * FROM pedidos WHERE id = ?";
    $stmt = $mysqli->prepare($sql);
    
    if (!$stmt) {
        throw new Exception('Error preparando consulta de pedido: ' . $mysqli->error);
    }
    
    $stmt->bind_param("i", $id);
    
    if (!$stmt->execute()) {
        throw new Exception('Error ejecutando consulta de pedido: ' . $stmt->error);
    }
    
    $resultado = $stmt->get_result();
    $pedido = $resultado->fetch_assoc();

    if (!$pedido) {
        throw new Exception('Pedido no encontrado con ID: ' . $id);
    }

    // Obtener detalles del pedido
    $sql_detalles = "SELECT * FROM detalles_pedido WHERE pedido_id = ?";
    $stmt_detalles = $mysqli->prepare($sql_detalles);
    
    if (!$stmt_detalles) {
        throw new Exception('Error preparando consulta de detalles: ' . $mysqli->error);
    }
    
    $stmt_detalles->bind_param("i", $id);
    
    if (!$stmt_detalles->execute()) {
        throw new Exception('Error ejecutando consulta de detalles: ' . $stmt_detalles->error);
    }
    
    $resultado_detalles = $stmt_detalles->get_result();
    $detalles = [];

    while ($detalle = $resultado_detalles->fetch_assoc()) {
        $detalles[] = $detalle;
    }

    // Cerrar statements
    $stmt->close();
    $stmt_detalles->close();

    // Preparar respuesta
    $response = [
        'success' => true,
        'pedido' => $pedido,
        'detalles' => $detalles,
        'debug' => [
            'pedido_id' => $id,
            'total_detalles' => count($detalles),
            'timestamp' => date('Y-m-d H:i:s')
        ]
    ];

    // Devolver datos
    echo json_encode($response, JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    // Log del error
    error_log("Error en obtener_pedido.php: " . $e->getMessage());
    
    // Devolver error en formato JSON
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'debug' => [
            'timestamp' => date('Y-m-d H:i:s'),
            'file' => __FILE__,
            'line' => __LINE__
        ]
    ], JSON_UNESCAPED_UNICODE);
    
} finally {
    // Cerrar conexión si existe
    if (isset($conexion)) {
        $conexion->cerrarConexion();
    }
} 