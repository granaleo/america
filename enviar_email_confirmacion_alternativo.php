<?php
header('Content-Type: application/json');

// Permitir CORS si es necesario
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Solo permitir método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

try {
    // Obtener datos del JSON
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);

    if (!$data) {
        echo json_encode(['success' => false, 'message' => 'Datos inválidos: ' . json_last_error_msg()]);
        exit;
    }

    // Extraer datos
    $nombre = $data['nombre'] ?? '';
    $email = $data['email'] ?? '';
    $telefono = $data['telefono'] ?? '';
    $direccion = $data['direccion'] ?? '';
    $ciudad = $data['ciudad'] ?? '';
    $provincia = $data['provincia'] ?? '';
    $codigoPostal = $data['codigoPostal'] ?? '';
    $metodoPago = $data['metodoPago'] ?? '';
    $productos = $data['productos'] ?? [];
    $total = $data['total'] ?? 0;

    // Validar datos requeridos
    if (empty($nombre) || empty($email) || empty($productos)) {
        echo json_encode(['success' => false, 'message' => 'Datos incompletos: nombre=' . $nombre . ', email=' . $email . ', productos=' . count($productos)]);
        exit;
    }

    // Conectar a la base de datos
    $conexion = new mysqli("localhost", "root", "", "america");
    if ($conexion->connect_error) {
        echo json_encode(['success' => false, 'message' => 'Error de conexión a la base de datos: ' . $conexion->connect_error]);
        exit;
    }

    // Crear tabla de pedidos si no existe
    $sql_crear_tabla = "CREATE TABLE IF NOT EXISTS pedidos_pendientes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        telefono VARCHAR(50),
        direccion TEXT,
        ciudad VARCHAR(100),
        provincia VARCHAR(100),
        codigo_postal VARCHAR(20),
        metodo_pago VARCHAR(50),
        total DECIMAL(10,2),
        productos TEXT,
        fecha_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        estado ENUM('pendiente', 'procesado', 'cancelado') DEFAULT 'pendiente',
        email_enviado TINYINT(1) DEFAULT 0
    )";

    if (!$conexion->query($sql_crear_tabla)) {
        echo json_encode(['success' => false, 'message' => 'Error creando tabla de pedidos: ' . $conexion->error]);
        $conexion->close();
        exit;
    }

    // Insertar pedido en la base de datos
    $sql_insert = "INSERT INTO pedidos_pendientes (nombre, email, telefono, direccion, ciudad, provincia, codigo_postal, metodo_pago, total, productos) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conexion->prepare($sql_insert);
    
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Error preparando consulta: ' . $conexion->error]);
        $conexion->close();
        exit;
    }

    $productos_json = json_encode($productos);
    $stmt->bind_param("ssssssssds", $nombre, $email, $telefono, $direccion, $ciudad, $provincia, $codigoPostal, $metodoPago, $total, $productos_json);
    
    if (!$stmt->execute()) {
        echo json_encode(['success' => false, 'message' => 'Error guardando pedido: ' . $stmt->error]);
        $stmt->close();
        $conexion->close();
        exit;
    }

    $pedido_id = $conexion->insert_id;
    $stmt->close();

    // Intentar enviar email
    $email_enviado = false;
    if (function_exists('mail')) {
        $para = 'soporte@americacomputacion.com.ar';
        $asunto = 'Nuevo Pedido Confirmado - América Computación';
        
        $cuerpo = "NUEVO PEDIDO CONFIRMADO (ID: $pedido_id)\n";
        $cuerpo .= "==========================================\n\n";
        $cuerpo .= "INFORMACIÓN DEL CLIENTE:\n";
        $cuerpo .= "Nombre: " . $nombre . "\n";
        $cuerpo .= "Email: " . $email . "\n";
        $cuerpo .= "Teléfono: " . $telefono . "\n\n";
        $cuerpo .= "DIRECCIÓN DE ENVÍO:\n";
        $cuerpo .= "Dirección: " . $direccion . "\n";
        $cuerpo .= "Ciudad: " . $ciudad . "\n";
        $cuerpo .= "Provincia: " . $provincia . "\n";
        $cuerpo .= "Código Postal: " . $codigoPostal . "\n\n";
        $cuerpo .= "MÉTODO DE PAGO:\n";
        $cuerpo .= ucfirst($metodoPago) . "\n\n";
        $cuerpo .= "PRODUCTOS SOLICITADOS:\n";
        $cuerpo .= "======================\n";
        foreach ($productos as $producto) {
            $cuerpo .= "Código: " . $producto['codigo'] . "\n";
            $cuerpo .= "Descripción: " . $producto['descripcion'] . "\n";
            $cuerpo .= "Precio: $" . number_format($producto['precio'], 2, ',', '.') . "\n";
            $cuerpo .= "Cantidad: " . $producto['cantidad'] . "\n";
            $cuerpo .= "Subtotal: $" . number_format($producto['precio'] * $producto['cantidad'], 2, ',', '.') . "\n";
            $cuerpo .= "----------------------\n";
        }
        $cuerpo .= "\nTOTAL DEL PEDIDO: $" . number_format($total, 2, ',', '.') . "\n\n";
        $cuerpo .= "FECHA Y HORA: " . date('d/m/Y H:i:s') . "\n";
        $cuerpo .= "ID del pedido: " . $pedido_id . "\n\n";
        $cuerpo .= "Este pedido está guardado en la base de datos.\n";
        $cuerpo .= "Por favor, contactar al cliente para confirmar disponibilidad y coordinar el retiro.\n\n";
        $cuerpo .= "Saludos,\n";
        $cuerpo .= "Sistema de Pedidos - América Computación";

        $headers = "From: noreply@americacomputacion.com.ar\r\n";
        $headers .= "Reply-To: " . $email . "\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        $email_enviado = @mail($para, $asunto, $cuerpo, $headers);
    }

    // Actualizar estado del email en la base de datos
    $sql_update = "UPDATE pedidos_pendientes SET email_enviado = ? WHERE id = ?";
    $stmt = $conexion->prepare($sql_update);
    $email_status = $email_enviado ? 1 : 0;
    $stmt->bind_param("ii", $email_status, $pedido_id);
    $stmt->execute();
    $stmt->close();

    $conexion->close();

    if ($email_enviado) {
        echo json_encode([
            'success' => true, 
            'message' => 'Pedido guardado exitosamente (ID: ' . $pedido_id . ') y email enviado al soporte'
        ]);
    } else {
        echo json_encode([
            'success' => true, 
            'message' => 'Pedido guardado exitosamente (ID: ' . $pedido_id . '). Email falló, pero el pedido está en la base de datos'
        ]);
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error interno: ' . $e->getMessage()]);
} catch (Error $e) {
    echo json_encode(['success' => false, 'message' => 'Error fatal: ' . $e->getMessage()]);
}
?>
