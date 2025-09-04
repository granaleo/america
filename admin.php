<?php
// Habilitar visualización de errores para debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// Conectar a la base de datos
require_once 'conexion.php';

try {
    $conexion_obj = new Conexion();
    $conexion = $conexion_obj->getConexion();
    
    // Verificar conexión
    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }
    
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}

// Obtener estadísticas básicas con manejo de errores
$total_pedidos = 0;
$pedidos_hoy = 0;
$total_productos = 0;
$ventas_mes = 0;

// Verificar si la tabla pedidos existe
$sql_pedidos = "SELECT COUNT(*) as total_pedidos FROM pedidos";
$result_pedidos = $conexion->query($sql_pedidos);
if ($result_pedidos) {
    $total_pedidos = $result_pedidos->fetch_assoc()['total_pedidos'];
    
    // Pedidos de hoy
    $sql_pedidos_hoy = "SELECT COUNT(*) as pedidos_hoy FROM pedidos WHERE DATE(fecha_pedido) = CURDATE()";
    $result_pedidos_hoy = $conexion->query($sql_pedidos_hoy);
    if ($result_pedidos_hoy) {
        $pedidos_hoy = $result_pedidos_hoy->fetch_assoc()['pedidos_hoy'];
    }
    
    // Ventas del mes
    $sql_ventas_mes = "SELECT SUM(total) as ventas_mes FROM pedidos WHERE MONTH(fecha_pedido) = MONTH(CURDATE()) AND YEAR(fecha_pedido) = YEAR(CURDATE())";
    $result_ventas_mes = $conexion->query($sql_ventas_mes);
    if ($result_ventas_mes) {
        $row = $result_ventas_mes->fetch_assoc();
        $ventas_mes = $row['ventas_mes'] ?? 0;
    }
}

// Verificar si la tabla productos existe
$sql_productos = "SELECT COUNT(*) as total_productos FROM detalles_pedido";
$result_productos = $conexion->query($sql_productos);
if ($result_productos) {
    $total_productos = $result_productos->fetch_assoc()['total_productos'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - América Computación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .admin-card {
            transition: transform 0.2s, box-shadow 0.2s;
            border: none;
            border-radius: 15px;
        }
        .admin-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
        }
        .stats-card.sales {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        .stats-card.products {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        .stats-card.orders {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }
        .stats-card.today {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }
        .admin-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
        .welcome-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="admin.php">
                <i class="bi bi-gear-fill me-2"></i>
                Panel de Administración
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">
                    <i class="bi bi-house-fill me-1"></i>
                    Ir al Sitio
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <!-- Sección de bienvenida -->
        <div class="welcome-section">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-6 mb-3">
                        <i class="bi bi-gear-fill me-3"></i>
                        Bienvenido al Panel de Administración
                    </h1>
                    <p class="lead mb-0">Gestiona tu tienda América Computación desde un solo lugar</p>
                </div>
                <div class="col-md-4 text-end">
                    <i class="bi bi-shield-check" style="font-size: 4rem; opacity: 0.7;"></i>
                </div>
            </div>
        </div>

        <!-- Estadísticas rápidas -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card stats-card sales h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-currency-dollar admin-icon"></i>
                        <h3 class="card-title">$<?php echo number_format($ventas_mes, 2, ',', '.'); ?></h3>
                        <p class="card-text">Ventas del Mes</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stats-card orders h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-cart-check admin-icon"></i>
                        <h3 class="card-title"><?php echo $total_pedidos; ?></h3>
                        <p class="card-text">Total de Pedidos</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stats-card today h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-calendar-day admin-icon"></i>
                        <h3 class="card-title"><?php echo $pedidos_hoy; ?></h3>
                        <p class="card-text">Pedidos Hoy</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stats-card products h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-box-seam admin-icon"></i>
                        <h3 class="card-title"><?php echo $total_productos; ?></h3>
                        <p class="card-text">Productos</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sección de herramientas administrativas -->
        <div class="row">
            <div class="col-12">
                <h2 class="mb-4">
                    <i class="bi bi-tools me-2"></i>
                    Herramientas de Administración
                </h2>
            </div>
        </div>

        <div class="row">
            <!-- Gestión de Pedidos -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card admin-card h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-cart-check text-primary admin-icon"></i>
                        <h4 class="card-title">Gestión de Pedidos</h4>
                        <p class="card-text">Administra pedidos, estados y seguimiento de ventas.</p>
                        <a href="admin_pedidos.php" class="btn btn-primary btn-lg">
                            <i class="bi bi-arrow-right me-2"></i>
                            Gestionar Pedidos
                        </a>
                    </div>
                </div>
            </div>

            <!-- Gestión de Productos -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card admin-card h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-box-seam text-success admin-icon"></i>
                        <h4 class="card-title">Gestión de Productos</h4>
                        <p class="card-text">Agrega, edita y administra el catálogo de productos.</p>
                        <a href="admin_productos.php" class="btn btn-success btn-lg">
                            <i class="bi bi-arrow-right me-2"></i>
                            Gestionar Productos
                        </a>
                    </div>
                </div>
            </div>

            <!-- Configuración del Sitio -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card admin-card h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-gear text-secondary admin-icon"></i>
                        <h4 class="card-title">Configuración</h4>
                        <p class="card-text">Configura parámetros del sitio, métodos de pago, etc.</p>
                        <a href="configuracion.php" class="btn btn-secondary btn-lg">
                            <i class="bi bi-arrow-right me-2"></i>
                            Gestionar Configuración
                        </a>
                    </div>
                </div>
            </div>

            <!-- Reportes y Estadísticas -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card admin-card h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-graph-up text-info admin-icon"></i>
                        <h4 class="card-title">Reportes y Estadísticas</h4>
                        <p class="card-text">Visualiza reportes de ventas y análisis de datos.</p>
                        <button class="btn btn-info btn-lg" disabled>
                            <i class="bi bi-clock me-2"></i>
                            Próximamente
                        </button>
                    </div>
                </div>
            </div>

            <!-- Gestión de Clientes -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card admin-card h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-people text-warning admin-icon"></i>
                        <h4 class="card-title">Gestión de Clientes</h4>
                        <p class="card-text">Administra información de clientes, historial de compras y estadísticas.</p>
                        <a href="admin_clientes.php" class="btn btn-warning btn-lg">
                            <i class="bi bi-arrow-right me-2"></i>
                            Gestionar Clientes
                        </a>
                    </div>
                </div>
            </div>


            <!-- Inventario -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card admin-card h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-clipboard-data text-danger admin-icon"></i>
                        <h4 class="card-title">Inventario</h4>
                        <p class="card-text">Control de stock, alertas de inventario bajo y más.</p>
                        <button class="btn btn-danger btn-lg" disabled>
                            <i class="bi bi-clock me-2"></i>
                            Próximamente
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Herramientas de Sistema -->
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="mb-4">
                    <i class="bi bi-tools me-2"></i>
                    Herramientas de Sistema
                </h3>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="bi bi-database-gear text-primary" style="font-size: 2rem;"></i>
                        <h5 class="card-title mt-2">Actualizar Base de Datos</h5>
                        <p class="card-text">Relacionar pedidos con clientes y actualizar estructura</p>
                        <a href="actualizar_tabla_pedidos.php" class="btn btn-primary">
                            <i class="bi bi-arrow-clockwise me-1"></i> Ejecutar Actualización
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Accesos Rápidos -->
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="mb-4">
                    <i class="bi bi-lightning me-2"></i>
                    Accesos Rápidos
                </h3>
            </div>
        </div>

        <div class="row">
            <div class="col-md-3 mb-3">
                <a href="index.php" class="btn btn-outline-primary w-100 py-3">
                    <i class="bi bi-house-door me-2"></i>
                    Ver Sitio Web
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="carrito.php" class="btn btn-outline-success w-100 py-3">
                    <i class="bi bi-cart me-2"></i>
                    Ver Carrito
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="contacto.html" class="btn btn-outline-info w-100 py-3">
                    <i class="bi bi-envelope me-2"></i>
                    Página de Contacto
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="servicios.html" class="btn btn-outline-warning w-100 py-3">
                    <i class="bi bi-tools me-2"></i>
                    Página de Servicios
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-light py-4 mt-5">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <h5>América Computación</h5>
                    <p class="mb-0">Panel de Administración</p>
                </div>
                <div class="col-md-6 text-end">
                    <p class="mb-0">
                        <i class="bi bi-shield-check me-2"></i>
                        Sistema Seguro
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 