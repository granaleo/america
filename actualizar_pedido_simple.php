<?php
// Versión simplificada y robusta de actualizar_pedido.php
// Asegurar que no haya output antes del JSON
ob_start();

// Incluir conexión
require_once 'conexion.php';

// Configurar headers
header('Content-Type: application/json; charset=UTF-8');

try {
    // Obtener datos POST
    $input = file_get_contents('php://input');
    $datos = json_decode($input, true);
    
    if (!$datos || !isset($datos['id']) || !isset($datos['estado']) || !isset($datos['entregado'])) {
        throw new Exception('Datos incompletos');
    }
    
    // Validar datos
    $id = intval($datos['id']);
    $estado = $datos['estado'];
    $entregado = intval($datos['entregado']);
    
    if ($id <= 0) {
        throw new Exception('ID inválido');
    }
    
    // Conectar BD
    $conexion = obtenerConexion();
    $mysqli = $conexion->getConexion();
    
    // Actualizar
    $sql = "UPDATE pedidos SET estado = ?, entregado = ? WHERE id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("sii", $estado, $entregado, $id);
    
    if (!$stmt->execute()) {
        throw new Exception('Error al ejecutar: ' . $stmt->error);
    }
    
    // Limpiar buffer y enviar respuesta
    ob_clean();
    
    echo json_encode([
        'success' => true,
        'message' => 'Pedido actualizado correctamente'
    ]);
    
} catch (Exception $e) {
    // Limpiar buffer y enviar error
    ob_clean();
    
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
    
} finally {
    // Cerrar conexiones
    if (isset($stmt)) $stmt->close();
    if (isset($conexion)) $conexion->cerrarConexion();
    
    // Terminar buffer
    ob_end_flush();
}
?>
