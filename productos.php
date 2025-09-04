<?php
session_start();

// Incluir funciones de opciones de visualización
require_once 'opciones_visualizacion.php';

// Inicializar el carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = array();
}

// Conectar a la base de datos
require_once 'conexion.php';
$conexion = new Conexion();
$mysqli = $conexion->getConexion();

// Obtener el término de búsqueda
$busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';

// Obtener productos con búsqueda
$sql = "SELECT * FROM productos WHERE 1=1";
if (!empty($busqueda)) {
    $busqueda = $mysqli->real_escape_string($busqueda);
    $sql .= " AND (descripcion LIKE '%$busqueda%' OR codigo LIKE '%$busqueda%' OR rubro LIKE '%$busqueda%' OR subrubro LIKE '%$busqueda%')";
}
$sql .= " ORDER BY descripcion ASC";
$resultado = $mysqli->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>América Computación - Productos</title>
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
        .rubro-item {
            cursor: pointer;
            padding: 10px;
            border-bottom: 1px solid #dee2e6;
            transition: background-color 0.3s;
        }
        .rubro-item:hover {
            background-color: #f8f9fa;
        }
        .subrubro-item {
            cursor: pointer;
            padding: 8px 15px;
            border-bottom: 1px solid #dee2e6;
            transition: background-color 0.3s;
            display: none;
        }
        .subrubro-item:hover {
            background-color: #e9ecef;
        }
        .product-card {
            transition: transform 0.3s;
            margin-bottom: 50px;
            height: 100%;
            border: none;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            max-width: 100%;
            margin-left: auto;
            margin-right: auto;
        }
        .product-card:hover {
            transform: translateY(-5px);
        }
        .product-image {
            height: 180px;
            object-fit: cover;
        }
        .product-card .card-body {
            padding: 1rem;
        }
        .product-card .card-title {
            font-size: 1rem;
            margin-bottom: 0.5rem;
            line-height: 1.3;
        }
        .product-card .card-text {
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        .precio-producto {
            font-size: 1.1rem;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 0.5rem;
        }
        .stock-info {
            font-size: 0.85rem;
            color: #6c757d;
            margin-bottom: 0.5rem;
        }
        .product-card .btn {
            padding: 0.375rem 0.75rem;
            font-size: 0.9rem;
            width: 100%;
        }
        .active-rubro {
            background-color: #e9ecef;
            font-weight: bold;
        }
        .active-subrubro {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color: #25d366;
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            text-align: center;
            font-size: 30px;
            box-shadow: 2px 2px 3px rgba(0,0,0,0.2);
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        .whatsapp-float:hover {
            background-color: #128C7E;
            color: white;
            transform: scale(1.1);
        }
        .whatsapp-float span {
            display: none;
        }
        .quantity-input {
            width: 60px;
            text-align: center;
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
            text-decoration: none;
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
            box-shadow: 0 4px 16px rgba(220, 69, 69, 0.6);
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
                        <a class="nav-link" href="index.php">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="productos.php">Productos</a>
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
            </div>
        </div>
    </nav>

    <!-- Buscador -->
    <?php if (mostrarBusqueda()): ?>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="mb-4">
                    <div class="input-group">
                        <input type="text" id="busqueda-input" class="form-control" placeholder="Buscar productos..." value="<?php echo htmlspecialchars($busqueda); ?>">
                        <button class="btn btn-primary" type="button" id="btn-buscar">
                            <i class="bi bi-search"></i> Buscar
                        </button>
                        <button class="btn btn-outline-secondary" type="button" id="btn-limpiar" style="display: none;">
                            <i class="bi bi-x-lg"></i> Limpiar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Contenido Principal -->
    <main class="container my-5">
        <h2 class="text-center section-title">
            <i class="bi bi-box-seam"></i>
            Nuestros Productos
        </h2>
        

        
        <div class="row">
            <!-- Menú de Rubros y Subrubros -->
            <?php if (mostrarMenuCategorias() && mostrarRubros()): ?>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Rubros</h5>
                    </div>
                    <div class="card-body p-0">
                        <?php
                        try {
                            require_once 'conexion.php';
                            $conexion = new Conexion();
                            $db = $conexion->getConexion();

                            // Obtener rubros únicos
                            $sql_rubros = "SELECT DISTINCT a.rubro, r.rubro_descrip 
                                          FROM articulos a 
                                          LEFT JOIN rubros r ON a.rubro = r.rubro_id 
                                          WHERE a.stock > 0
                                          ORDER BY COALESCE(r.rubro_descrip, a.rubro) ASC";
                            $resultado_rubros = $db->query($sql_rubros);

                            if ($resultado_rubros === false) {
                                echo '<div class="alert alert-danger">Error en la consulta: ' . $db->error . '</div>';
                            } else if ($resultado_rubros->num_rows > 0) {
                                while($rubro = $resultado_rubros->fetch_assoc()) {
                                    echo '<div class="rubro-item" data-rubro="' . htmlspecialchars($rubro['rubro']) . '">
                                            <i class="bi bi-chevron-right"></i> ' . htmlspecialchars($rubro['rubro_descrip'] ?? $rubro['rubro']) . '
                                          </div>';
                                    
                                    // Obtener subrubros para este rubro
                                    $sql_subrubros = "SELECT DISTINCT subrubro FROM articulos WHERE rubro = ? ORDER BY subrubro";
                                    $stmt = $db->prepare($sql_subrubros);
                                    if ($stmt === false) {
                                        echo '<div class="alert alert-danger">Error en la preparación de la consulta: ' . $db->error . '</div>';
                                        continue;
                                    }
                                    $stmt->bind_param("s", $rubro['rubro']);
                                    if (!$stmt->execute()) {
                                        echo '<div class="alert alert-danger">Error al ejecutar la consulta: ' . $stmt->error . '</div>';
                                        continue;
                                    }
                                    $resultado_subrubros = $stmt->get_result();

                                    while($subrubro = $resultado_subrubros->fetch_assoc()) {
                                        echo '<div class="subrubro-item" data-rubro="' . htmlspecialchars($rubro['rubro']) . '" 
                                                  data-subrubro="' . htmlspecialchars($subrubro['subrubro']) . '">
                                                ' . htmlspecialchars($subrubro['subrubro']) . '
                                            </div>';
                                    }
                                }
                            } else {
                                echo '<div class="alert alert-info">No hay rubros disponibles</div>';
                            }

                            $conexion->cerrarConexion();
                        } catch (Exception $e) {
                            echo '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
                        }
                        ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Lista de Productos -->
            <div class="<?php echo (mostrarMenuCategorias() && mostrarRubros()) ? 'col-md-9' : 'col-md-12'; ?>">
                <div id="productos-container" class="row">
                    <!-- Los productos se cargarán aquí dinámicamente -->
                </div>
            </div>
        </div>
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
    <a href="https://wa.me/5491134772996" class="whatsapp-float" target="_blank">
        <i class="bi bi-whatsapp"></i>
    </a>

    <!-- Botón flotante del Carrito -->
    <?php if (mostrarCarritoHeader()): ?>
    <a href="carrito.php" class="carrito-float">
        <i class="bi bi-cart3"></i>
        <?php if (mostrarContadorCarrito()): ?>
        <span class="carrito-cantidad" id="carritoCantidad">
            <?php
            $totalItems = 0;
            if (isset($_SESSION['carrito'])) {
                foreach ($_SESSION['carrito'] as $item) {
                    $totalItems += $item['cantidad'];
                }
            }
            echo $totalItems;
            ?>
        </span>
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
            const busquedaInput = document.getElementById('busqueda-input');
            const btnBuscar = document.getElementById('btn-buscar');
            const btnLimpiar = document.getElementById('btn-limpiar');
            let timeoutId;

            // Función para realizar la búsqueda
            function realizarBusqueda() {
                const busqueda = busquedaInput.value.trim();
                
                if (busqueda.length > 0) {
                    // Mostrar spinner mientras se cargan los resultados
                    const container = document.getElementById('productos-container');
                    container.innerHTML = '<div class="col-12 text-center"><div class="spinner-border text-primary" role="status"></div></div>';

                    // Realizar la búsqueda
                    fetch('obtener_productos.php?busqueda=' + encodeURIComponent(busqueda))
                        .then(response => response.text())
                        .then(html => {
                            container.innerHTML = html;
                            agregarEventListenersCarrito();
                        })
                        .catch(error => {
                            container.innerHTML = '<div class="col-12"><div class="alert alert-danger">Error al cargar los productos</div></div>';
                        });
                } else {
                    // Cargar todos los productos
                    cargarProductos('');
                }
            }

            // Event listener para el input de búsqueda
            busquedaInput.addEventListener('input', function() {
                clearTimeout(timeoutId);
                timeoutId = setTimeout(realizarBusqueda, 300); // Esperar 300ms después de que el usuario deje de escribir
                
                // Mostrar/ocultar botón limpiar
                btnLimpiar.style.display = this.value.trim().length > 0 ? 'block' : 'none';
            });

            // Event listener para el botón buscar
            btnBuscar.addEventListener('click', realizarBusqueda);

            // Event listener para el botón limpiar
            btnLimpiar.addEventListener('click', function() {
                busquedaInput.value = '';
                btnLimpiar.style.display = 'none';
                cargarProductos('');
            });

            // Event listener para la tecla Enter
            busquedaInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    realizarBusqueda();
                }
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

            // Función para cargar productos
            function cargarProductos(rubro, subrubro = '') {
                const container = document.getElementById('productos-container');
                container.innerHTML = '<div class="col-12 text-center"><div class="spinner-border text-primary" role="status"></div></div>';

                fetch('obtener_productos.php?rubro=' + encodeURIComponent(rubro) + '&subrubro=' + encodeURIComponent(subrubro))
                    .then(response => response.text())
                    .then(html => {
                        container.innerHTML = html;
                        // Agregar event listeners a los nuevos botones de carrito
                        agregarEventListenersCarrito();
                    })
                    .catch(error => {
                        container.innerHTML = '<div class="col-12"><div class="alert alert-danger">Error al cargar los productos</div></div>';
                    });
            }

            // Función para agregar event listeners a los botones del carrito
            function agregarEventListenersCarrito() {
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
            }

            // Manejar clic en rubro
            document.querySelectorAll('.rubro-item').forEach(item => {
                item.addEventListener('click', function() {
                    const rubro = this.dataset.rubro;
                    
                    // Toggle subrubros
                    const subrubros = document.querySelectorAll(`.subrubro-item[data-rubro="${rubro}"]`);
                    subrubros.forEach(sub => {
                        sub.style.display = sub.style.display === 'none' ? 'block' : 'none';
                    });

                    // Actualizar clases activas
                    document.querySelectorAll('.rubro-item').forEach(r => r.classList.remove('active-rubro'));
                    this.classList.add('active-rubro');
                    document.querySelectorAll('.subrubro-item').forEach(s => s.classList.remove('active-subrubro'));

                    // Cargar todos los productos del rubro
                    cargarProductos(rubro);
                });
            });

            // Manejar clic en subrubro
            document.querySelectorAll('.subrubro-item').forEach(item => {
                item.addEventListener('click', function() {
                    const rubro = this.dataset.rubro;
                    const subrubro = this.dataset.subrubro;

                    // Actualizar clases activas
                    document.querySelectorAll('.subrubro-item').forEach(s => s.classList.remove('active-subrubro'));
                    this.classList.add('active-subrubro');

                    // Cargar productos del rubro y subrubro específicos
                    cargarProductos(rubro, subrubro);
                });
            });
            
            // Mostrar notificación de bienvenida
            setTimeout(() => {
                notificationSystem.info(
                    '¡Bienvenido a Productos!',
                    'Explora nuestro catálogo completo de productos.',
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
</body>
</html>
<?php
$conexion->cerrarConexion();
?> 