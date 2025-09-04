<?php
session_start();
require_once 'funciones_clientes.php';

// Verificar si hay productos en el carrito
if (empty($_SESSION['carrito'])) {
    header('Location: ' . construirUrlAbsoluta('carrito.php'));
    exit;
}

// Verificar si se recibieron los datos del formulario
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . construirUrlAbsoluta('checkout.php'));
    exit;
}

// Obtener datos del formulario
$nombre = $_POST['nombre'];
$email = $_POST['email'];
$telefono = $_POST['telefono'];
$direccion = $_POST['direccion'];
$ciudad = $_POST['ciudad'];
$provincia = $_POST['provincia'];
$codigo_postal = $_POST['codigo_postal'];
$metodo_pago = $_POST['metodo_pago'];

// Obtener cliente_id si el usuario está logueado
$cliente_id = null;
if (ClienteManager::clienteLogueado()) {
    $cliente = ClienteManager::obtenerClienteLogueado();
    if ($cliente) {
        $cliente_id = $cliente['id'];
    }
}

// Calcular total
$total = 0;
foreach ($_SESSION['carrito'] as $item) {
    $total += $item['precio'] * $item['cantidad'];
}

// Conectar a la base de datos
require_once 'conexion.php';
$conexion = new Conexion();
$mysqli = $conexion->getConexion();

// Crear tabla si no existe con codificación UTF-8
$sql = "CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NULL,
    nombre VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    email VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    telefono VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    direccion VARCHAR(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    ciudad VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    provincia VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    codigo_postal VARCHAR(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    metodo_pago VARCHAR(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    estado ENUM('pendiente', 'en_proceso', 'completado', 'cancelado') DEFAULT 'pendiente',
    entregado BOOLEAN DEFAULT FALSE,
    fecha_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE SET NULL,
    INDEX idx_cliente_id (cliente_id),
    INDEX idx_email (email),
    INDEX idx_fecha (fecha_pedido)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (!$mysqli->query($sql)) {
    die("Error al crear la tabla: " . $mysqli->error);
}

// Insertar el pedido
$sql = "INSERT INTO pedidos (cliente_id, nombre, email, telefono, direccion, ciudad, provincia, codigo_postal, metodo_pago, total) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("issssssssd", $cliente_id, $nombre, $email, $telefono, $direccion, $ciudad, $provincia, $codigo_postal, $metodo_pago, $total);

if (!$stmt->execute()) {
    die("Error al guardar el pedido: " . $stmt->error);
}

$pedido_id = $mysqli->insert_id;

// Crear tabla para los detalles del pedido si no existe con codificación UTF-8
$sql = "CREATE TABLE IF NOT EXISTS detalles_pedido (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    producto_id VARCHAR(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    descripcion VARCHAR(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    cantidad INT NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (!$mysqli->query($sql)) {
    die("Error al crear la tabla de detalles: " . $mysqli->error);
}



// Insertar los detalles del pedido
$sql = "INSERT INTO detalles_pedido (pedido_id, producto_id, descripcion, cantidad, precio) VALUES (?, ?, ?, ?, ?)";
$stmt = $mysqli->prepare($sql);

foreach ($_SESSION['carrito'] as $codigo_producto => $item) {
    // Usar el código de artículo como producto_id
    $producto_id = $codigo_producto; // La clave del array es el código del producto
    
    // Verificar que el código no esté vacío
    if (empty($producto_id)) {
        // Si el código está vacío, usar el código del item
        $producto_id = isset($item['codigo']) ? $item['codigo'] : 'SIN_CODIGO';
    }
    
    $stmt->bind_param("issid", 
        $pedido_id, 
        $producto_id, 
        $item['descripcion'], 
        $item['cantidad'], 
        $item['precio']
    );
    
    if (!$stmt->execute()) {
        die("Error al guardar los detalles del pedido: " . $stmt->error);
    }
}

// ACTUALIZAR STOCK DE LOS PRODUCTOS VENDIDOS
echo "<!-- Actualizando stock de productos... -->";
foreach ($_SESSION['carrito'] as $codigo_producto => $item) {
    $cantidad_vendida = $item['cantidad'];
    
    if (!empty($codigo_producto)) {
        // Actualizar stock en la tabla articulos
        $sql_update_stock = "UPDATE articulos SET stock = stock - ? WHERE codigo = ?";
        $stmt_update = $mysqli->prepare($sql_update_stock);
        
        if ($stmt_update) {
            $stmt_update->bind_param("is", $cantidad_vendida, $codigo_producto);
            
            if (!$stmt_update->execute()) {
                echo "<!-- Error al actualizar stock del producto {$codigo_producto}: " . $stmt_update->error . " -->";
            } else {
                // Verificar si se afectó alguna fila
                if ($stmt_update->affected_rows > 0) {
                    echo "<!-- Stock actualizado para producto {$codigo_producto}: -{$cantidad_vendida} unidades -->";
                } else {
                    echo "<!-- No se encontró el producto {$codigo_producto} para actualizar stock -->";
                }
            }
            
            $stmt_update->close();
        } else {
            echo "<!-- Error al preparar actualización de stock para producto {$codigo_producto} -->";
        }
        
        // Solo actualizar stock en la tabla articulos (la tabla productos no existe)
        // El stock se actualiza correctamente en la tabla articulos arriba
    }
}

// Cerrar conexión
$stmt->close();
$conexion->cerrarConexion();

// Obtener el nombre del método de pago para mostrar
switch ($metodo_pago) {
    case 'efectivo':
        $nombre_metodo = 'Pago en Efectivo';
        break;
    case 'card':
        $nombre_metodo = 'Tarjeta de Crédito/Débito';
        break;
    case 'mercadopago':
        $nombre_metodo = 'Mercado Pago';
        break;
    case 'paypal':
        $nombre_metodo = 'PayPal';
        break;
    case 'transfer':
        $nombre_metodo = 'Transferencia Bancaria';
        break;
    default:
        $nombre_metodo = $metodo_pago;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmación de Pedido - América Computación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .confirmation-card {
            border: 2px solid #198754;
            border-radius: 10px;
        }
        .print-button {
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card confirmation-card">
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                            <h2 class="mt-3">¡Pedido Confirmado!</h2>
                            <p class="text-muted">Gracias por tu compra, <?php echo htmlspecialchars($nombre); ?></p>
                        </div>

                        <div class="mb-4">
                            <h5>Información del Cliente</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Cliente:</strong> <?php echo htmlspecialchars($nombre); ?></p>
                                    <p class="mb-1"><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
                                    <p class="mb-1"><strong>Tel:</strong> <?php echo htmlspecialchars($telefono); ?></p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Dirección:</strong> <?php echo htmlspecialchars($direccion); ?></p>
                                    <p class="mb-1"><strong>Ciudad:</strong> <?php echo htmlspecialchars($ciudad); ?></p>
                                    <p class="mb-1"><strong>CP:</strong> <?php echo htmlspecialchars($codigo_postal); ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h5>Detalles del Pedido</h5>
                            <?php foreach ($_SESSION['carrito'] as $item): ?>
                                <div class="d-flex justify-content-between mb-2">
                                    <span><?php if (isset($item['codigo']) && !empty($item['codigo'])): ?>(<?php echo htmlspecialchars($item['codigo']); ?>) <?php endif; ?><?php echo htmlspecialchars($item['descripcion']); ?> x <?php echo $item['cantidad']; ?></span>
                                    <span>$<?php echo number_format($item['precio'] * $item['cantidad'], 2, ',', '.'); ?></span>
                                </div>
                            <?php endforeach; ?>
                            
                            <hr>
                            <div class="d-flex justify-content-between mb-2">
                                <strong>Subtotal:</strong>
                                <span>$<?php echo number_format($total, 2, ',', '.'); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <strong>Envío:</strong>
                                <span>Consultar con el vendedor</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <strong>Total:</strong>
                                <strong>$<?php echo number_format($total, 2, ',', '.'); ?></strong>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h5>Información de Pago</h5>
                            <p><strong>Método de Pago:</strong> <?php echo $nombre_metodo; ?></p>
                            <?php if ($metodo_pago === 'efectivo'): ?>
                                <div class="alert alert-info">
                                    <i class="bi bi-info-circle"></i> Recuerda que puedes retirar tu pedido en nuestro local una vez confirmado.
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="text-center">
                            <a href="index.php" class="btn btn-primary me-2">
                                <i class="bi bi-house"></i> Volver al Inicio
                            </a>
                            <button onclick="window.print()" class="btn btn-secondary print-button">
                                <i class="bi bi-printer"></i> Imprimir Resumen
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
// Limpiar el carrito después de procesar el pedido
$_SESSION['carrito'] = array();
?> 