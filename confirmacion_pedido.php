<?php
session_start();

// Verificar si hay un pedido exitoso
if (!isset($_SESSION['pedido_exitoso']) || !isset($_SESSION['pedido_id'])) {
    header('Location: ' . construirUrlAbsoluta('index.php'));
    exit;
}

// Conectar a la base de datos
require_once 'conexion.php';
require_once 'funciones_clientes.php';
$conexion_obj = obtenerConexion();
$conexion = $conexion_obj->getConexion();

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Obtener información del pedido
$sql = "SELECT * FROM pedidos WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $_SESSION['pedido_id']);
$stmt->execute();
$resultado = $stmt->get_result();
$pedido = $resultado->fetch_assoc();

// Obtener detalles del pedido
$sql = "SELECT pd.*, a.descripcion, a.tipo_moneda 
        FROM detalles_pedido pd 
        JOIN articulos a ON pd.codigo_producto = a.codigo 
        WHERE pd.pedido_id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $_SESSION['pedido_id']);
$stmt->execute();
$detalles = $stmt->get_result();

// Limpiar las variables de sesión después de obtener los datos
$pedido_id = $_SESSION['pedido_id'];
unset($_SESSION['pedido_exitoso']);
unset($_SESSION['pedido_id']);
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
        @media print {
            .no-print {
                display: none;
            }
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
                            <p class="text-muted">Gracias por tu compra. Tu pedido ha sido procesado correctamente.</p>
                        </div>

                        <div class="mb-4">
                            <h5>Información del Pedido</h5>
                            <p><strong>Número de Pedido:</strong> #<?php echo $pedido_id; ?></p>
                            <p><strong>Fecha:</strong> <?php echo date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])); ?></p>
                            <p><strong>Estado:</strong> <?php echo ucfirst($pedido['estado']); ?></p>
                        </div>

                        <div class="mb-4">
                            <h5>Detalles del Pedido</h5>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Producto</th>
                                            <th class="text-center">Cantidad</th>
                                            <th class="text-end">Precio Unit.</th>
                                            <th class="text-end">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($detalle = $detalles->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($detalle['descripcion']); ?></td>
                                                <td class="text-center"><?php echo $detalle['cantidad']; ?></td>
                                                <td class="text-end"><?php echo $detalle['tipo_moneda'] . ' ' . number_format($detalle['precio_unitario'], 2, ',', '.'); ?></td>
                                                <td class="text-end"><?php echo $detalle['tipo_moneda'] . ' ' . number_format($detalle['precio_unitario'] * $detalle['cantidad'], 2, ',', '.'); ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                            <td class="text-end"><strong><?php echo $pedido['tipo_moneda'] . ' ' . number_format($pedido['total'], 2, ',', '.'); ?></strong></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h5>Información de Envío</h5>
                            <p><strong>Nombre:</strong> <?php echo htmlspecialchars($pedido['nombre']); ?></p>
                            <p><strong>Dirección:</strong> <?php echo htmlspecialchars($pedido['direccion']); ?></p>
                            <p><strong>Ciudad:</strong> <?php echo htmlspecialchars($pedido['ciudad']); ?></p>
                            <p><strong>Provincia:</strong> <?php echo htmlspecialchars($pedido['provincia']); ?></p>
                            <p><strong>Código Postal:</strong> <?php echo htmlspecialchars($pedido['codigo_postal']); ?></p>
                        </div>

                        <div class="text-center no-print">
                            <button class="btn btn-primary me-2" onclick="window.print()">
                                <i class="bi bi-printer"></i> Imprimir Comprobante
                            </button>
                            <a href="index.php" class="btn btn-secondary">
                                <i class="bi bi-house"></i> Volver al Inicio
                            </a>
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
$conexion->close();
?> 