<?php
session_start();
require_once 'funciones_clientes.php';

// Inicializar el carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = array();
}

// Procesar eliminación de producto
if (isset($_POST['eliminar'])) {
    $id = $_POST['id'];
    if (isset($_SESSION['carrito'][$id])) {
        unset($_SESSION['carrito'][$id]);
    }
}

// Procesar actualización de cantidad
if (isset($_POST['actualizar_cantidad'])) {
    $id = $_POST['id'];
    $cantidad = max(1, intval($_POST['cantidad']));
    if (isset($_SESSION['carrito'][$id])) {
        $_SESSION['carrito'][$id]['cantidad'] = $cantidad;
    }
}

// Calcular total
$total = 0;
foreach ($_SESSION['carrito'] as $item) {
    $total += $item['precio'] * $item['cantidad'];
}

// Verificar si el cliente está logueado
$cliente_logueado = ClienteManager::clienteLogueado();
$cliente = null;
if ($cliente_logueado) {
    $cliente = ClienteManager::obtenerClienteLogueado();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras - América Computación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .carrito-item {
            border-bottom: 1px solid #dee2e6;
            padding: 1rem 0;
        }
        .cantidad-input {
            width: 70px;
        }
        .btn-eliminar {
            color: #dc3545;
            cursor: pointer;
        }
        .btn-eliminar:hover {
            color: #bd2130;
        }
        .total-section {
            background-color: #f8f9fa;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-top: 2rem;
        }
        .cliente-info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <h1 class="mb-4">Carrito de Compras</h1>
        
        <?php if (empty($_SESSION['carrito'])): ?>
            <div class="alert alert-info">
                Tu carrito está vacío. <a href="index.php">¡Agrega algunos productos!</a>
            </div>
        <?php else: ?>
            <!-- Información del cliente -->
            <?php if ($cliente_logueado): ?>
                <div class="cliente-info">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h5 class="mb-1">
                                <i class="bi bi-person-check me-2"></i>
                                Bienvenido, <?php echo htmlspecialchars($cliente['nombre'] . ' ' . $cliente['apellido']); ?>
                            </h5>
                            <p class="mb-0">Email: <?php echo htmlspecialchars($cliente['email']); ?></p>
                        </div>
                        <div class="col-md-4 text-end">
                            <a href="logout.php" class="btn btn-outline-light btn-sm">
                                <i class="bi bi-box-arrow-right me-1"></i>
                                Cerrar Sesión
                            </a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-warning">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h6 class="mb-1">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                Para continuar con la compra, necesitas iniciar sesión
                            </h6>
                            <p class="mb-0">¿No tienes cuenta? Regístrate gratis y disfruta de nuestros productos.</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <a href="login.php?redirect=carrito.php" class="btn btn-primary me-2">
                                <i class="bi bi-box-arrow-in-right me-1"></i>
                                Iniciar Sesión
                            </a>
                            <a href="registro.php" class="btn btn-outline-primary">
                                <i class="bi bi-person-plus me-1"></i>
                                Registrarse
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-md-8">
                    <?php foreach ($_SESSION['carrito'] as $id => $item): ?>
                        <div class="carrito-item">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h5><?php if (isset($item['codigo']) && !empty($item['codigo'])): ?>(<?php echo htmlspecialchars($item['codigo']); ?>) <?php endif; ?><?php echo htmlspecialchars($item['descripcion']); ?></h5>
                                    <p class="text-muted">Precio unitario: $<?php echo number_format($item['precio'], 2, ',', '.'); ?></p>
                                </div>
                                <div class="col-md-3">
                                    <form method="POST" class="d-flex align-items-center">
                                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                                        <input type="number" name="cantidad" value="<?php echo $item['cantidad']; ?>" 
                                               class="form-control cantidad-input me-2" min="1">
                                        <button type="submit" name="actualizar_cantidad" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-arrow-clockwise"></i>
                                        </button>
                                    </form>
                                </div>
                                <div class="col-md-2 text-end">
                                    <p class="mb-0">$<?php echo number_format($item['precio'] * $item['cantidad'], 2, ',', '.'); ?></p>
                                </div>
                                <div class="col-md-1 text-end">
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                                        <button type="submit" name="eliminar" class="btn btn-link btn-eliminar p-0">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="col-md-4">
                    <div class="total-section">
                        <h4>Resumen del Pedido</h4>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total:</strong>
                            <strong>$<?php echo number_format($total, 2, ',', '.'); ?></strong>
                        </div>
                        <a href="index.php" class="btn btn-outline-primary w-100 mb-2">
                            <i class="bi bi-arrow-left"></i> Seguir Comprando
                        </a>
                        
                        <?php if ($cliente_logueado): ?>
                            <a href="checkout.php" class="btn btn-success w-100">
                                <i class="bi bi-credit-card"></i> Proceder con la compra
                            </a>
                        <?php else: ?>
                            <button class="btn btn-success w-100" disabled title="Debes iniciar sesión para continuar">
                                <i class="bi bi-credit-card"></i> Proceder con la compra
                            </button>
                            <div class="text-center mt-2">
                                <small class="text-muted">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Inicia sesión para continuar
                                </small>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 