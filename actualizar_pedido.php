<?php
// Asegurar que no haya output antes del JSON
ob_start();

require_once 'conexion.php';

// Configurar headers correctos
header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-cache, must-revalidate');

try {
    // Conectar a la base de datos usando la conexión universal
    $conexion = obtenerConexion();
    $mysqli = $conexion->getConexion();

    // Verificar conexión
    if ($mysqli->connect_error) {
        throw new Exception('Error de conexión a la base de datos');
    }

    // Obtener datos del POST
    $input = file_get_contents('php://input');
    if (!$input) {
        throw new Exception('No se recibieron datos del POST');
    }

    $datos = json_decode($input, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('Error al decodificar JSON: ' . json_last_error_msg());
    }

    // Validar datos requeridos
    if (!isset($datos['id']) || !isset($datos['estado']) || !isset($datos['entregado'])) {
        throw new Exception('Datos incompletos: faltan campos requeridos');
    }

    // Validar que el ID sea un número
    $id = intval($datos['id']);
    if ($id <= 0) {
        throw new Exception('ID de pedido inválido');
    }

    // Validar estado
    $estados_permitidos = ['pendiente', 'en_proceso', 'completado', 'cancelado'];
    if (!in_array($datos['estado'], $estados_permitidos)) {
        throw new Exception('Estado no válido: ' . $datos['estado']);
    }

    // Validar campo entregado
    $entregado = intval($datos['entregado']);
    if (!in_array($entregado, [0, 1])) {
        throw new Exception('Valor de entregado no válido');
    }

    // Actualizar pedido
    $sql = "UPDATE pedidos SET estado = ?, entregado = ? WHERE id = ?";
    $stmt = $mysqli->prepare($sql);
    
    if (!$stmt) {
        throw new Exception('Error preparando la consulta: ' . $mysqli->error);
    }

    $stmt->bind_param("sii", $datos['estado'], $entregado, $id);
    
    if (!$stmt->execute()) {
        throw new Exception('Error ejecutando la actualización: ' . $stmt->error);
    }

    // Verificar que se haya actualizado al menos una fila
    if ($stmt->affected_rows === 0) {
        throw new Exception('No se encontró el pedido con ID: ' . $id);
    }

    // Limpiar cualquier output anterior
    ob_clean();

    // Devolver respuesta exitosa
    echo json_encode([
        'success' => true,
        'message' => 'Pedido actualizado exitosamente',
        'data' => [
            'id' => $id,
            'estado' => $datos['estado'],
            'entregado' => $entregado,
            'timestamp' => date('Y-m-d H:i:s')
        ]
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    // Limpiar cualquier output anterior
    ob_clean();
    
    // Log del error para debugging
    error_log("Error en actualizar_pedido.php: " . $e->getMessage());
    
    // Devolver error en formato JSON
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'timestamp' => date('Y-m-d H:i:s')
    ], JSON_UNESCAPED_UNICODE);

} finally {
    // Cerrar statement si existe
    if (isset($stmt)) {
        $stmt->close();
    }
    
    // Cerrar conexión si existe
    if (isset($conexion)) {
        $conexion->cerrarConexion();
    }
    
    // Limpiar y terminar el buffer
    ob_end_flush();
}
?>