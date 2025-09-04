<?php
header('Content-Type: application/json');

// Permitir CORS si es necesario
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Habilitar reporte de errores para debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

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

    // Configurar email
    $para = 'ventas@americacomputacion.com.ar';
    $asunto = 'Nuevo Pedido Confirmado - América Computación';

    // Construir el cuerpo del email
    $cuerpo = "NUEVO PEDIDO CONFIRMADO\n";
    $cuerpo .= "========================\n\n";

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
    $cuerpo .= "IP del cliente: " . ($_SERVER['REMOTE_ADDR'] ?? 'No disponible') . "\n\n";

    $cuerpo .= "Este es un pedido automático generado desde el sitio web.\n";
    $cuerpo .= "Por favor, contactar al cliente para confirmar disponibilidad y coordinar el retiro.\n\n";

    $cuerpo .= "Saludos,\n";
    $cuerpo .= "Sistema de Pedidos - América Computación";

    // Configurar headers del email
    $headers = "From: noreply@americacomputacion.com.ar\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    // Verificar si la función mail está disponible
    if (!function_exists('mail')) {
        echo json_encode(['success' => false, 'message' => 'Función mail() no disponible en este servidor']);
        exit;
    }

    // Intentar enviar el email al soporte
    $enviado = @mail($para, $asunto, $cuerpo, $headers);
    
    if ($enviado) {
        // También enviar una copia al cliente
        $asuntoCliente = 'Confirmación de Pedido - América Computación';
        $cuerpoCliente = "Estimado/a " . $nombre . ",\n\n";
        $cuerpoCliente .= "Su pedido ha sido confirmado exitosamente.\n\n";
        $cuerpoCliente .= "DETALLES DEL PEDIDO:\n";
        $cuerpoCliente .= "====================\n\n";
        
        foreach ($productos as $producto) {
            $cuerpoCliente .= "• " . $producto['descripcion'] . " x" . $producto['cantidad'] . " - $" . number_format($producto['precio'] * $producto['cantidad'], 2, ',', '.') . "\n";
        }
        
        $cuerpoCliente .= "\nTotal: $" . number_format($total, 2, ',', '.') . "\n\n";
        $cuerpoCliente .= "Método de pago: " . ucfirst($metodoPago) . "\n\n";
        $cuerpoCliente .= "INSTRUCCIONES:\n";
        $cuerpoCliente .= "1. Comuníquese por WhatsApp al número de contacto para coordinar el retiro\n";
        $cuerpoCliente .= "2. Presente este email al retirar su pedido\n";
        $cuerpoCliente .= "3. El pedido estará disponible en nuestro local\n\n";
        $cuerpoCliente .= "Dirección: Av. Juan Domingo Perón 2854, Valentín Alsina\n";
        $cuerpoCliente .= "Horario: Lunes a Viernes de 9:00 a 13:00 y de 16:00 a 20:00\n\n";
        $cuerpoCliente .= "Gracias por elegir América Computación.\n\n";
        $cuerpoCliente .= "Saludos cordiales,\n";
        $cuerpoCliente .= "Equipo de América Computación";
        
        $headersCliente = "From: ventas@americacomputacion.com.ar\r\n";
        $headersCliente .= "Reply-To: ventas@americacomputacion.com.ar\r\n";
        $headersCliente .= "X-Mailer: PHP/" . phpversion() . "\r\n";
        $headersCliente .= "Content-Type: text/plain; charset=UTF-8\r\n";
        
        $enviadoCliente = @mail($email, $asuntoCliente, $cuerpoCliente, $headersCliente);
        
        if ($enviadoCliente) {
            echo json_encode(['success' => true, 'message' => 'Emails enviados exitosamente al soporte y al cliente']);
        } else {
            echo json_encode(['success' => true, 'message' => 'Email enviado al soporte, pero falló al cliente']);
        }
    } else {
        // Intentar método alternativo: guardar en archivo de log
        $logData = [
            'fecha' => date('Y-m-d H:i:s'),
            'tipo' => 'pedido',
            'cliente' => $nombre,
            'email' => $email,
            'total' => $total,
            'productos' => $productos
        ];
        
        $logFile = 'pedidos_pendientes.log';
        $logEntry = json_encode($logData) . "\n";
        
        if (file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX) !== false) {
            echo json_encode(['success' => false, 'message' => 'Email falló, pero pedido guardado en log. Contacte al administrador.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al enviar email y al guardar log. Contacte al administrador.']);
        }
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error interno: ' . $e->getMessage()]);
} catch (Error $e) {
    echo json_encode(['success' => false, 'message' => 'Error fatal: ' . $e->getMessage()]);
}
?>
