<?php
session_start();
require_once 'funciones_clientes.php';

// Incluir funciones de opciones de visualización
require_once 'opciones_visualizacion.php';

// Inicializar el carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = array();
}

    // Obtener teléfono de contacto desde la base de datos
    $telefono_contacto = '11 34772996'; // Valor por defecto
    try {
        require_once 'conexion.php';
        $conexion = new Conexion();
        $mysqli = $conexion->getConexion();
        
        $sql = "SELECT valor FROM configuracion WHERE clave = 'telefono_contacto'";
        $resultado = $mysqli->query($sql);
        if ($resultado && $resultado->num_rows > 0) {
            $row = $resultado->fetch_assoc();
            $telefono_contacto = $row['valor'];
        }
        $conexion->cerrarConexion();
    } catch (Exception $e) {
        // Si hay error, usar valor por defecto
        $telefono_contacto = '+54 11 1234-5678';
    }

// Limpiar el número de teléfono para WhatsApp (solo números)
$telefono_whatsapp = preg_replace('/[^0-9]/', '', $telefono_contacto);

// Verificar si el cliente está logueado
$cliente_logueado = ClienteManager::clienteLogueado();
$cliente = null;
if ($cliente_logueado) {
    $cliente = ClienteManager::obtenerClienteLogueado();
}

// El carrito ahora se maneja completamente por JavaScript
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>América Computación</title>
    <!-- Precargar recursos críticos -->
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" as="style">
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" as="style">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .header {
            background-image: url('images/marquesina.jpg');
            background-size: 100% auto;
            background-position: center;
            background-repeat: no-repeat;
            padding: 5px 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            position: relative;
            min-height: 60px;
            margin-bottom: 0;
        }
        @media (min-width: 768px) {
            .header {
                background-size: cover;
                min-height: 120px;
                padding: 10px 0;
            }
        }
        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(255, 255, 255, 0.5);
            z-index: 1;
        }
        .header .container {
            position: relative;
            z-index: 2;
        }
        .logo-container {
            max-width: 120px;
            transform: translateZ(0);
        }
        @media (max-width: 767px) {
            .logo-container {
                max-width: 60px;
                margin: 0 auto;
            }
            .header .row {
                justify-content: center;
            }
        }
        .logo-container img {
            max-width: 100%;
            height: auto;
            transform: translateZ(0);
        }
        .navbar {
            margin-top: 0;
            padding: 0;
            border-top: 1px solid #dee2e6;
        }
        .navbar-nav {
            margin: 0 auto;
            display: flex;
            justify-content: center;
        }
        .navbar-nav .nav-link {
            font-weight: 700;
            padding: 5px 12px;
            font-size: 0.95rem;
            transition: color 0.3s;
        }
        .navbar-nav .nav-link:hover {
            color: #007bff;
        }
        .section-title {
            position: relative;
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 15px;
        }
        
        .section-title::before {
            content: '';
            position: absolute;
            left: 50%;
            bottom: 0;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(to right, #007bff, #00bcd4);
            border-radius: 3px;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: -5px;
            transform: translateX(-50%);
            width: 40px;
            height: 3px;
            background: linear-gradient(to right, #00bcd4, #007bff);
            border-radius: 3px;
        }

        .section-title i {
            color: #007bff;
            margin-right: 10px;
        }
        .precio-normal {
            text-decoration: line-through;
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        .precio-oferta {
            font-size: 1.2rem;
            font-weight: bold;
            color: #dc3545;
            margin-bottom: 1rem;
        }
        .carrito-float {
            position: fixed;
            bottom: 25px;
            left: 25px;
            background: #007bff;
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            text-align: center;
            font-size: 24px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            cursor: pointer;
        }
        
        .carrito-float::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.4s ease, height 0.4s ease;
        }
        
        .carrito-float:hover {
            background: #0056b3;
            transform: scale(1.05);
        }
        
        .carrito-float:hover::before {
            width: 100%;
            height: 100%;
        }
        
        .carrito-float:active {
            transform: scale(0.98);
            transition: transform 0.1s;
        }
        
        .carrito-float.bounce {
            animation: carritoBounce 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        
        .carrito-float.pulse {
            animation: carritoPulse 1.5s ease-in-out infinite;
        }
        
        .carrito-float.wave {
            animation: carritoWave 0.6s ease-out;
        }
        
        .carrito-float.rotate {
            animation: carritoRotate 0.4s ease-in-out;
        }
        
        .carrito-cantidad {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 25px;
            height: 25px;
            font-size: 12px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid white;
            z-index: 1001;
        }
        
        .carrito-cantidad.has-items {
            background: linear-gradient(145deg, #dc3545, #e74c3c);
            box-shadow: 0 4px 16px rgba(220, 53, 69, 0.6);
            transform: scale(1.1);
            animation: contadorPulse 2s ease-in-out infinite;
        }
        
        /* Sistema de Notificaciones */
        .notifications-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            max-width: 400px;
        }
        
        .notification {
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            margin-bottom: 10px;
            padding: 16px 20px;
            border-left: 4px solid;
            transform: translateX(100%);
            opacity: 0;
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            position: relative;
            overflow: hidden;
        }
        
        .notification.show {
            transform: translateX(0);
            opacity: 1;
        }
        
        .notification.hide {
            transform: translateX(100%);
            opacity: 0;
        }
        
        .notification.success {
            border-left-color: #28a745;
            background: linear-gradient(135deg, #f8fff9 0%, #e8f5e8 100%);
        }
        
        .notification.error {
            border-left-color: #dc3545;
            background: linear-gradient(135deg, #fff8f8 0%, #ffe8e8 100%);
        }
        
        .notification.info {
            border-left-color: #17a2b8;
            background: linear-gradient(135deg, #f8fdff 0%, #e8f5f8 100%);
        }
        
        .notification.warning {
            border-left-color: #ffc107;
            background: linear-gradient(135deg, #fffef8 0%, #fef8e8 100%);
        }
        
        .notification-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        
        .notification-title {
            font-weight: 600;
            font-size: 14px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .notification-close {
            background: none;
            border: none;
            color: #999;
            cursor: pointer;
            padding: 2px;
            border-radius: 4px;
            transition: all 0.2s ease;
            font-size: 16px;
            line-height: 1;
        }
        
        .notification-close:hover {
            background: rgba(0,0,0,0.1);
            color: #666;
        }
        
        .notification-message {
            color: #666;
            font-size: 13px;
            line-height: 1.4;
            margin: 0;
        }
        
        .notification-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            background: rgba(0,0,0,0.1);
            width: 100%;
            overflow: hidden;
        }
        
        .notification-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #007bff, #0056b3);
            width: 100%;
            transform: translateX(-100%);
            transition: transform linear;
        }
        
        .notification.success .notification-progress-bar {
            background: linear-gradient(90deg, #28a745, #1e7e34);
        }
        
        .notification.error .notification-progress-bar {
            background: linear-gradient(90deg, #dc3545, #c82333);
        }
        
        .notification.info .notification-progress-bar {
            background: linear-gradient(90deg, #17a2b8, #138496);
        }
        
        .notification.warning .notification-progress-bar {
            background: linear-gradient(90deg, #ffc107, #e0a800);
        }
        
        /* Animaciones adicionales */
        @keyframes notificationBounce {
            0%, 20%, 53%, 80%, 100% {
                transform: translateX(0);
            }
            40%, 43% {
                transform: translateX(-10px);
            }
            70% {
                transform: translateX(-5px);
            }
            90% {
                transform: translateX(-2px);
            }
        }
        
        .notification.bounce {
            animation: notificationBounce 0.6s ease;
        }
        
        /* Animaciones del carrito */
        @keyframes carritoBounce {
            0%, 20%, 53%, 80%, 100% {
                transform: translate3d(0, 0, 0);
            }
            40%, 43% {
                transform: translate3d(0, -6px, 0);
            }
            70% {
                transform: translate3d(0, -3px, 0);
            }
            90% {
                transform: translate3d(0, -1px, 0);
            }
        }
        
        @keyframes carritoPulse {
            0% {
                box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3), 0 2px 8px rgba(0,0,0,0.1);
            }
            50% {
                box-shadow: 0 4px 20px rgba(40, 167, 69, 0.5), 0 2px 8px rgba(0,0,0,0.1);
            }
            100% {
                box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3), 0 2px 8px rgba(0,0,0,0.1);
            }
        }
        
        @keyframes carritoWave {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.08);
            }
            100% {
                transform: scale(1);
            }
        }
        
        @keyframes carritoRotate {
            0% {
                transform: rotate(0deg);
            }
            25% {
                transform: rotate(-5deg);
            }
            75% {
                transform: rotate(5deg);
            }
            100% {
                transform: rotate(0deg);
            }
        }
        
        @keyframes contadorFloat {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-3px);
            }
        }
        
        @keyframes contadorPulse {
            0%, 100% {
                box-shadow: 0 4px 16px rgba(220, 53, 69, 0.6);
            }
            50% {
                box-shadow: 0 6px 20px rgba(220, 53, 69, 0.8);
            }
        }
        
        /* Efecto de ondas al hacer clic */
        .carrito-float.ripple {
            position: relative;
        }
        
        .carrito-float.ripple::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.6);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            animation: rippleEffect 0.6s ease-out;
        }
        
        @keyframes rippleEffect {
            0% {
                width: 0;
                height: 0;
                opacity: 1;
            }
            100% {
                width: 100px;
                height: 100px;
                opacity: 0;
            }
        }
        .product-card {
            height: 100%;
            transition: transform 0.2s;
        }
        .product-card:hover {
            transform: translateY(-5px);
        }
        .product-image, .destacado-image, .secondary-product-image {
            height: 100px;
            object-fit: contain;
            padding: 8px;
        }
        .product-title, .card-title {
            font-size: 0.85rem;
            height: 2.6em;
        }
        .product-price, .precio-normal, .precio-oferta, .precio-destacado {
            font-size: 0.95rem;
        }
        .product-code, .card-text, .especificaciones {
            font-size: 0.75rem;
        }
        .btn-add-cart, .btn-lg {
            font-size: 0.85rem;
            padding: 0.3rem 0.6rem;
        }
        .input-group-text, .form-control {
            font-size: 0.85rem;
            padding: 0.3rem 0.6rem;
        }
        .card-body {
            padding: 0.75rem;
        }
        .stock-badge {
            position: absolute;
            top: 5px;
            right: 5px;
            z-index: 1;
        }
        .quantity-control {
            max-width: 100px;
        }
        .destacado-card {
            height: 100%;
            transition: transform 0.2s;
        }
        .destacado-card:hover {
            transform: translateY(-5px);
        }
        .secondary-product-card {
            height: 100%;
            transition: transform 0.2s;
        }
        .secondary-product-card:hover {
            transform: translateY(-5px);
        }
        .card {
            margin-bottom: 1rem;
        }
        .input-group {
            margin-bottom: 0.5rem !important;
        }
    </style>
</head>
<body>
    <!-- Encabezado Principal -->
    <header class="header">
        <div class="container">
            <div class="row align-items-center">
                <!-- Logo -->
                <div class="col-md-4">
                    <div class="logo-container">
                        <img src="images/isologo.png" alt="América Computación" class="img-fluid" loading="eager">
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Menú de Navegación -->
    <nav class="navbar navbar-expand-lg bg-light">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="productos.php">Productos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="servicios.html">Servicios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="nosotros.html">Sobre Nosotros</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contacto.html">Contacto</a>
                    </li>
                </ul>
                
                <!-- Enlaces de cliente -->
                <ul class="navbar-nav ms-auto">
                    <?php if ($cliente_logueado): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i>
                                <?php echo htmlspecialchars($cliente['nombre']); ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="carrito.php">
                                    <i class="bi bi-cart me-2"></i>Mi Carrito
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php">
                                    <i class="bi bi-box-arrow-right me-2"></i>Cerrar Sesión
                                </a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Iniciar Sesión
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="registro.php">
                                <i class="bi bi-person-plus me-1"></i>Registrarse
                            </a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="carrito.php">
                            <i class="bi bi-cart me-1"></i>Carrito
                            <?php if (!empty($_SESSION['carrito'])): ?>
                                <span class="badge bg-danger"><?php echo count($_SESSION['carrito']); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Sección de Ofertas -->
    <?php if (mostrarOfertasEspeciales()): ?>
    <section class="ofertas-section py-5">
        <div class="container">
            <h2 class="text-center section-title">
                <i class="bi bi-tag-fill"></i> OFERTAS ESPECIALES
            </h2>
            <div class="row">
                <?php
                // Mostrar errores para depuración
                ini_set('display_errors', 1);
                ini_set('display_startup_errors', 1);
                error_reporting(E_ALL);

                try {
                    // Verificar si el archivo existe
                    if (!file_exists('conexion.php')) {
                        throw new Exception("El archivo conexion.php no existe en el directorio actual");
                    }

                    require_once 'conexion.php';
                    $conexion = new Conexion();
                    $db = $conexion->getConexion();

                    $sql = "SELECT * FROM articulos WHERE nivel_aparicion = 1 ORDER BY id LIMIT 3";
                    $resultado = $db->query($sql);

                    if ($resultado === false) {
                        throw new Exception("Error en la consulta: " . $db->error);
                    }

                    if ($resultado->num_rows > 0) {
                        while($producto = $resultado->fetch_assoc()) {
                            echo '<div class="col-md-4">
                                    <div class="card destacado-card">
                                        <img src="images/productos/' . $producto['foto'] . '" class="card-img-top destacado-image" alt="' . $producto['descripcion'] . '" loading="lazy">
                                        <div class="card-body">
                                            <h4 class="card-title">' . $producto['descripcion'] . '</h4>
                                            ' . (mostrarRubros() ? '<p class="card-text">' . $producto['rubro'] . ' - ' . $producto['subrubro'] . '</p>' : '') . '
                                            <div class="especificaciones">
                                                ' . (mostrarStockProductos() ? '<p><i class="bi bi-check-circle-fill"></i> Stock: ' . $producto['stock'] . ' unidades</p>' : '') . '
                                            </div>
                                            ' . (mostrarPreciosOfertas() ? '<p class="precio-normal">Precio normal: $' . number_format($producto['precio1']*1.15, 2, ',', '.') . ' ' . $producto['tipo_moneda'] . '</p>
                                            <p class="precio-oferta">¡OFERTA! $' . number_format($producto['precio1'], 2, ',', '.') . ' ' . $producto['tipo_moneda'] . '</p>' : '') . '
                                            ' . (mostrarCarritoPorNivel(1) ? '<div class="mb-3">
                                                <div class="input-group mb-2">
                                                    <span class="input-group-text">Cantidad:</span>
                                                    <input type="number" id="cantidad_' . $producto['id'] . '" value="1" min="1" max="' . $producto['stock'] . '" class="form-control quantity-input" style="max-width: 100px;">
                                                </div>
                                                <button type="button" class="btn btn-danger btn-lg w-100 mb-2 agregar-carrito" 
                                                        data-id="' . $producto['id'] . '"
                                                        data-codigo="' . htmlspecialchars($producto['codigo']) . '"
                                                        data-descripcion="' . htmlspecialchars($producto['descripcion']) . '"
                                                        data-precio="' . $producto['precio1'] . '">
                                                    <i class="bi bi-cart-plus"></i> Agregar al Carrito
                                                </button>
                                            </div>' : '') . '
                                            <a href="#" class="btn btn-outline-primary btn-lg w-100">Ver Detalles</a>
                                        </div>
                                    </div>
                                </div>';
                        }
                    } else {
                        echo '<div class="col-12"><p class="text-center">No hay productos destacados disponibles</p></div>';
                    }

                    $conexion->cerrarConexion();
                } catch (Exception $e) {
                    echo '<div class="col-12"><p class="text-center text-danger">Error: ' . $e->getMessage() . '</p></div>';
                }
                ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Sección de Productos Destacados -->
    <?php if (mostrarProductosDestacados()): ?>
    <section class="destacados-section py-5">
        <div class="container">
            <h2 class="text-center section-title">
                <i class="bi bi-star-fill"></i> PRODUCTOS DESTACADOS
            </h2>
            <div class="row">
                <?php
                try {
                    require_once 'conexion.php';
                    $conexion = new Conexion();
                    $db = $conexion->getConexion();

                    $sql = "SELECT * FROM articulos WHERE nivel_aparicion = 2 ORDER BY id LIMIT 6";
                    $resultado = $db->query($sql);

                    if ($resultado === false) {
                        throw new Exception("Error en la consulta: " . $db->error);
                    }

                    if ($resultado->num_rows > 0) {
                        while($producto = $resultado->fetch_assoc()) {
                            echo '<div class="col-md-4">
                                    <div class="card destacado-card">
                                        <img src="images/productos/' . $producto['foto'] . '" class="card-img-top destacado-image" alt="' . $producto['descripcion'] . '" loading="lazy">
                                        <div class="card-body">
                                            <h4 class="card-title">' . $producto['descripcion'] . '</h4>
                                            ' . (mostrarRubros() ? '<p class="card-text">' . $producto['rubro'] . ' - ' . $producto['subrubro'] . '</p>' : '') . '
                                            <div class="especificaciones">
                                                ' . (mostrarStockProductos() ? '<p><i class="bi bi-check-circle-fill"></i> Stock: ' . $producto['stock'] . ' unidades</p>' : '') . '
                                            </div>
                                            ' . (mostrarPreciosDestacados() ? '<p class="precio-destacado">$' . number_format($producto['precio1'], 2, ',', '.') . ' ' . $producto['tipo_moneda'] . '</p>' : '') . '
                                            ' . (mostrarCarritoPorNivel(2) ? '<div class="mb-3">
                                                <div class="input-group mb-2">
                                                    <span class="input-group-text">Cantidad:</span>
                                                    <input type="number" id="cantidad_' . $producto['id'] . '" value="1" min="1" max="' . $producto['stock'] . '" class="form-control quantity-input" style="max-width: 100px;">
                                                </div>
                                                <button type="button" class="btn btn-danger btn-lg w-100 mb-2 agregar-carrito" 
                                                        data-id="' . $producto['id'] . '"
                                                        data-codigo="' . htmlspecialchars($producto['codigo']) . '"
                                                        data-descripcion="' . htmlspecialchars($producto['descripcion']) . '"
                                                        data-precio="' . $producto['precio1'] . '">
                                                    <i class="bi bi-cart-plus"></i> Agregar al Carrito
                                                </button>
                                            </div>' : '') . '
                                            <a href="#" class="btn btn-outline-primary btn-lg w-100">Ver Detalles</a>
                                        </div>
                                    </div>
                                </div>';
                        }
                    } else {
                        echo '<div class="col-12"><p class="text-center">No hay productos destacados disponibles</p></div>';
                    }

                    $conexion->cerrarConexion();
                } catch (Exception $e) {
                    echo '<div class="col-12"><p class="text-center text-danger">Error: ' . $e->getMessage() . '</p></div>';
                }
                ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Sección Principal -->
    <main class="container my-5">
        <!-- Productos Secundarios -->
        <?php if (mostrarMasProductos()): ?>
        <h2 class="text-center section-title">Más Productos</h2>
        <div class="row">
            <?php
            try {
                require_once 'conexion.php';
                $conexion = new Conexion();
                $db = $conexion->getConexion();

                $sql = "SELECT * FROM articulos WHERE nivel_aparicion = 3 ORDER BY id";
                $resultado = $db->query($sql);

                if ($resultado === false) {
                    throw new Exception("Error en la consulta: " . $db->error);
                }

                if ($resultado->num_rows > 0) {
                    while($producto = $resultado->fetch_assoc()) {
                        echo '<div class="col-md-3">
                                <div class="card secondary-product-card">
                                    <img src="images/productos/' . $producto['foto'] . '" class="card-img-top secondary-product-image" alt="' . $producto['descripcion'] . '" loading="lazy">
                                    <div class="card-body">
                                        <h6 class="card-title">' . $producto['descripcion'] . '</h6>
                                        ' . (mostrarRubros() ? '<p class="card-text small">' . $producto['rubro'] . ' - ' . $producto['subrubro'] . '</p>' : '') . '
                                        ' . (mostrarPreciosMasProductos() ? '<p class="card-text"><strong>Precio: $' . number_format($producto['precio1'], 2, ',', '.') . ' ' . $producto['tipo_moneda'] . '</strong></p>' : '') . '
                                        ' . (mostrarCarritoPorNivel(3) ? '<div class="mb-2">
                                            <div class="input-group mb-2">
                                                <span class="input-group-text">Cantidad:</span>
                                                <input type="number" id="cantidad_' . $producto['id'] . '" value="1" min="1" max="' . $producto['stock'] . '" class="form-control quantity-input" style="max-width: 100px;">
                                            </div>
                                            <button type="button" class="btn btn-danger btn-sm w-100 mb-2 agregar-carrito" 
                                                    data-id="' . $producto['id'] . '"
                                                    data-codigo="' . htmlspecialchars($producto['codigo']) . '"
                                                    data-descripcion="' . htmlspecialchars($producto['descripcion']) . '"
                                                    data-precio="' . $producto['precio1'] . '">
                                                <i class="bi bi-cart-plus"></i> Agregar al Carrito
                                            </button>
                                        </div>' : '') . '
                                        <div class="d-flex justify-content-between align-items-center">
                                            ' . (mostrarStockProductos() ? '<small class="text-muted">Stock: ' . $producto['stock'] . '</small>' : '<small class="text-muted"></small>') . '
                                            <a href="#" class="btn btn-sm btn-outline-primary">Ver Detalles</a>
                                        </div>
                                    </div>
                                </div>
                            </div>';
                    }
                } else {
                    echo '<div class="col-12"><p class="text-center">No hay productos disponibles</p></div>';
                }

                $conexion->cerrarConexion();
            } catch (Exception $e) {
                echo '<div class="col-12"><p class="text-center text-danger">Error: ' . $e->getMessage() . '</p></div>';
            }
            ?>
        </div>
        <?php endif; ?>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>América Computación</h5>
                    <p><?php echo obtenerDescripcionSitio(); ?></p>
                </div>
                <div class="col-md-6 text-md-end">
                    <h5>Contacto</h5>
                    <p>Email: ventas@americacomputacion.com.ar<br>
                    Teléfono: 4228-5288<br>
                    Whatsapp: 11 3477-2996</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Botón flotante de WhatsApp -->
   
    <!-- Botón flotante del Carrito -->
    <?php if (mostrarCarritoHeader()): ?>
    <a href="carrito.php" class="carrito-float" target="_blank">
        <i class="bi bi-cart3"></i>
        <?php if (mostrarContadorCarrito()): ?>
        <span class="carrito-cantidad" id="carritoCantidad"><?php echo count($_SESSION['carrito']); ?></span>
        <?php endif; ?>
    </a>
    <?php endif; ?>
    
    <!-- Contenedor de Notificaciones -->
    <div class="notifications-container" id="notificationsContainer"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sistema de Notificaciones
        class NotificationSystem {
            constructor() {
                this.container = document.getElementById('notificationsContainer');
                this.notifications = [];
                this.counter = 0;
            }

            // Crear y mostrar una notificación
            show(type, title, message, duration = 5000) {
                const id = `notification-${++this.counter}`;
                const notification = this.createNotification(id, type, title, message);
                
                this.container.appendChild(notification);
                this.notifications.push({ id, element: notification, timer: null });
                
                // Mostrar con animación
                setTimeout(() => {
                    notification.classList.add('show');
                    notification.classList.add('bounce');
                }, 100);
                
                // Barra de progreso
                const progressBar = notification.querySelector('.notification-progress-bar');
                if (progressBar) {
                    setTimeout(() => {
                        progressBar.style.transform = 'translateX(0)';
                    }, 200);
                }
                
                // Auto-cierre
                if (duration > 0) {
                    const timer = setTimeout(() => {
                        this.hide(id);
                    }, duration);
                    
                    // Guardar el timer para poder cancelarlo
                    const notificationObj = this.notifications.find(n => n.id === id);
                    if (notificationObj) {
                        notificationObj.timer = timer;
                    }
                }
                
                return id;
            }
            
            // Crear elemento de notificación
            createNotification(id, type, title, message) {
                const notification = document.createElement('div');
                notification.className = `notification ${type}`;
                notification.id = id;
                
                const icon = this.getIcon(type);
                
                notification.innerHTML = `
                    <div class="notification-header">
                        <div class="notification-title">
                            ${icon} ${title}
                        </div>
                        <button class="notification-close" onclick="notificationSystem.hide('${id}')">
                            <i class="bi bi-x"></i>
                        </button>
                    </div>
                    <p class="notification-message">${message}</p>
                    <div class="notification-progress">
                        <div class="notification-progress-bar"></div>
                    </div>
                `;
                
                return notification;
            }
            
            // Obtener icono según el tipo
            getIcon(type) {
                const icons = {
                    success: '<i class="bi bi-check-circle-fill" style="color: #28a745;"></i>',
                    error: '<i class="bi bi-x-circle-fill" style="color: #dc3545;"></i>',
                    warning: '<i class="bi bi-exclamation-triangle-fill" style="color: #ffc107;"></i>',
                    info: '<i class="bi bi-info-circle-fill" style="color: #17a2b8;"></i>'
                };
                return icons[type] || icons.info;
            }
            
            // Ocultar notificación
            hide(id) {
                const notificationObj = this.notifications.find(n => n.id === id);
                if (!notificationObj) return;
                
                // Cancelar timer si existe
                if (notificationObj.timer) {
                    clearTimeout(notificationObj.timer);
                }
                
                const element = notificationObj.element;
                element.classList.add('hide');
                
                // Remover después de la animación
                setTimeout(() => {
                    if (element.parentNode) {
                        element.parentNode.removeChild(element);
                    }
                    this.notifications = this.notifications.filter(n => n.id !== id);
                }, 300);
            }
            
            // Ocultar todas las notificaciones
            hideAll() {
                this.notifications.forEach(n => this.hide(n.id));
            }
            
            // Notificaciones predefinidas
            success(title, message, duration) {
                return this.show('success', title, message, duration);
            }
            
            error(title, message, duration) {
                return this.show('error', title, message, duration);
            }
            
            warning(title, message, duration) {
                return this.show('warning', title, message, duration);
            }
            
            info(title, message, duration) {
                return this.show('info', title, message, duration);
            }
        }

        // Inicializar sistema de notificaciones
        const notificationSystem = new NotificationSystem();

        document.addEventListener('DOMContentLoaded', function() {
            // Manejar clic en botones de agregar al carrito
            document.querySelectorAll('.agregar-carrito').forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.dataset.id;
                    const codigo = this.dataset.codigo;
                    const descripcion = this.dataset.descripcion;
                    const precio = parseFloat(this.dataset.precio);
                    const cantidad = parseInt(document.getElementById('cantidad_' + id).value);

                    // Validar cantidad
                    if (cantidad < 1 || cantidad > 99) {
                        notificationSystem.warning(
                            'Cantidad Inválida',
                            'Por favor, ingrese una cantidad válida entre 1 y 99.',
                            4000
                        );
                        return;
                    }

                    // Mostrar notificación de carga
                    const loadingId = notificationSystem.info(
                        'Agregando al Carrito',
                        'Procesando su solicitud...',
                        0 // Sin auto-cierre
                    );

                    // Enviar al carrito
                    fetch('agregar_carrito.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            id: id,
                            codigo: codigo,
                            descripcion: descripcion,
                            precio: precio,
                            cantidad: cantidad
                        })
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Error en la respuesta del servidor');
                        }
                        return response.json();
                    })
                    .then(data => {
                        // Ocultar notificación de carga
                        notificationSystem.hide(loadingId);
                        
                        if (data.success) {
                            // Notificación de éxito
                            notificationSystem.success(
                                '¡Producto Agregado!',
                                `"${descripcion}" se agregó al carrito exitosamente.`,
                                4000
                            );
                            
                            // Resetear cantidad
                            document.getElementById('cantidad_' + id).value = 1;
                            
                            // Actualizar contador del carrito
                            actualizarContadorCarrito();
                            
                            // Animación del botón del carrito
                            const carritoFloat = document.querySelector('.carrito-float');
                            if (carritoFloat) {
                                // Secuencia de animaciones
                                carritoFloat.classList.add('bounce');
                                setTimeout(() => {
                                    carritoFloat.classList.remove('bounce');
                                    carritoFloat.classList.add('wave');
                                }, 600);
                                setTimeout(() => {
                                    carritoFloat.classList.remove('wave');
                                    carritoFloat.classList.add('pulse');
                                }, 1400);
                                setTimeout(() => {
                                    carritoFloat.classList.remove('pulse');
                                }, 3400);
                            }
                        } else {
                            notificationSystem.error(
                                'Error al Agregar',
                                data.error || 'Error al agregar el producto al carrito.',
                                5000
                            );
                        }
                    })
                    .catch(error => {
                        // Ocultar notificación de carga
                        notificationSystem.hide(loadingId);
                        
                        console.error('Error:', error);
                        notificationSystem.error(
                            'Error de Conexión',
                            'Error al agregar el producto al carrito. Por favor, intente nuevamente.',
                            5000
                        );
                    });
                });
            });

            // Validar inputs de cantidad
            document.querySelectorAll('.quantity-input').forEach(input => {
                input.addEventListener('change', function() {
                    if (this.value < 1) this.value = 1;
                    if (this.value > 99) this.value = 99;
                });
                
                // Validación en tiempo real
                input.addEventListener('input', function() {
                    const value = parseInt(this.value);
                    if (value < 1 || value > 99) {
                        this.style.borderColor = '#dc3545';
                        this.style.boxShadow = '0 0 0 0.2rem rgba(220, 53, 69, 0.25)';
                    } else {
                        this.style.borderColor = '';
                        this.style.boxShadow = '';
                    }
                });
            });

            // Función para actualizar el contador del carrito
            function actualizarContadorCarrito() {
                console.log('Actualizando contador del carrito...');
                fetch('obtener_cantidad_carrito.php')
                    .then(response => response.json())
                    .then(data => {
                        console.log('Respuesta del servidor:', data);
                        const contador = document.getElementById('carritoCantidad');
                        if (contador) {
                            console.log('Contador encontrado, cantidad:', data.cantidad);
                            // Animación del contador
                            contador.style.transform = 'scale(1.3)';
                            contador.textContent = data.cantidad;
                            
                            // Agregar clase para indicar que hay productos
                            if (data.cantidad > 0) {
                                contador.classList.add('has-items');
                                contador.style.display = 'flex';
                            } else {
                                contador.classList.remove('has-items');
                                contador.style.display = 'none';
                            }
                            
                            setTimeout(() => {
                                contador.style.transform = 'scale(1)';
                            }, 300);
                        } else {
                            console.error('Contador no encontrado en el DOM');
                        }
                    })
                    .catch(error => {
                        console.error('Error al actualizar contador:', error);
                    });
            }
            
            // Mostrar notificación de bienvenida
            setTimeout(() => {
                notificationSystem.info(
                    '¡Bienvenido a América Computación!',
                    'Explora nuestros productos y ofertas especiales.',
                    3000
                );
            }, 1000);
            
            // Actualizar contador del carrito al cargar la página
            actualizarContadorCarrito();
            
            // Event listener para el carrito flotante
            const carritoFloat = document.querySelector('.carrito-float');
            if (carritoFloat) {
                carritoFloat.addEventListener('click', function() {
                    // Efecto de ondas
                    this.classList.add('ripple');
                    setTimeout(() => {
                        this.classList.remove('ripple');
                    }, 600);
                    
                    // Animación de rotación
                    this.classList.add('rotate');
                    setTimeout(() => {
                        this.classList.remove('rotate');
                    }, 500);
                });
            }
        });
    </script>

    <!-- Botón flotante de WhatsApp -->
    <div class="whatsapp-float">
        <a href="https://wa.me/<?php echo $telefono_whatsapp; ?>?text=Hola! Quisiera consultar sobre sus productos." 
           target="_blank" 
           class="whatsapp-button"
           title="Contactar por WhatsApp">
            <i class="bi bi-whatsapp"></i>
        </a>
    </div>

    <style>
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
        }
        
        .whatsapp-button {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            background-color: #25d366;
            color: white;
            border-radius: 50%;
            text-decoration: none;
            font-size: 30px;
            box-shadow: 0 4px 12px rgba(37, 211, 102, 0.4);
            transition: all 0.3s ease;
            animation: pulse 2s infinite;
        }
        
        .whatsapp-button:hover {
            background-color: #128c7e;
            color: white;
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(37, 211, 102, 0.6);
        }
        
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.7);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(37, 211, 102, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(37, 211, 102, 0);
            }
        }
        
        /* Responsive para móviles */
        @media (max-width: 768px) {
            .whatsapp-float {
                bottom: 20px;
                right: 20px;
            }
            
            .whatsapp-button {
                width: 50px;
                height: 50px;
                font-size: 25px;
            }
        }
    </style>
</body>
</html>
