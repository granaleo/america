<?php
// Incluir funciones de opciones de visualización
require_once 'opciones_visualizacion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicios - América Computación</title>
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
            .company-name {
                font-size: 1.5rem;
                text-align: center;
                margin-top: 10px;
            }
        }
        .logo-container img {
            max-width: 100%;
            height: auto;
            transform: translateZ(0);
        }
        .contact-info {
            font-size: 0.85rem;
            margin: 0;
        }
        .contact-info i {
            color: #007bff;
            margin-right: 5px;
            width: 16px;
        }
        .social-links {
            margin-top: 5px;
        }
        .social-links a {
            color: #333;
            font-size: 1.1rem;
            margin-right: 8px;
            transition: color 0.3s;
        }
        .social-links a:hover {
            color: #007bff;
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
        .top-bar {
            background-color: #e9ecef;
            padding: 5px 0;
            font-size: 0.85rem;
        }
        .top-bar i {
            color: #007bff;
            margin-right: 5px;
        }
        .top-bar .contact-item {
            margin-right: 15px;
            white-space: nowrap;
        }
        .company-name {
            font-size: 2.2rem;
            font-weight: 700;
            color: #007bff;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .company-name span {
            color: #333;
        }
        .service-card {
            transition: transform 0.3s;
            margin-bottom: 20px;
            height: 100%;
            border: none;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
        }
        .service-card:hover {
            transform: translateY(-5px);
        }
        .service-image {
            height: 200px;
            object-fit: cover;
        }
        .service-icon {
            font-size: 2.5rem;
            color: #007bff;
            margin-bottom: 15px;
        }
        .section-title {
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
            margin-bottom: 30px;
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
                        <a class="nav-link" href="productos.php">Productos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="servicios.html">Servicios</a>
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

    <!-- Sección Principal -->
    <main class="container my-5">
        <h2 class="text-center section-title">Nuestros Servicios</h2>
        <div class="row">
            <!-- Servicio 1 -->
            <div class="col-md-4">
                <div class="card service-card">
                    <div class="card-body text-center">
                        <i class="bi bi-laptop service-icon"></i>
                        <h5 class="card-title">Reparación de PC y Notebooks</h5>
                        <p class="card-text">Servicio técnico especializado para computadoras y notebooks de todas las marcas. Reparación de hardware y software.</p>
                        <a href="#" class="btn btn-primary">Consultar</a>
                    </div>
                </div>
            </div>
            <!-- Servicio 2 -->
            <div class="col-md-4">
                <div class="card service-card">
                    <div class="card-body text-center">
                        <i class="bi bi-printer service-icon"></i>
                        <h5 class="card-title">Reparación de Impresoras</h5>
                        <p class="card-text">Servicio técnico especializado para impresoras de todas las marcas. Reparación y mantenimiento.</p>
                        <a href="#" class="btn btn-primary">Consultar</a>
                    </div>
                </div>
            </div>
            <!-- Servicio 3 -->
            <div class="col-md-4">
                <div class="card service-card">
                    <div class="card-body text-center">
                        <i class="bi bi-code-square service-icon"></i>
                        <h5 class="card-title">Páginas y Sistemas Web</h5>
                        <p class="card-text">Desarrollo de páginas web profesionales y sistemas web a medida para tu negocio. Soluciones digitales personalizadas.</p>
                        <a href="#" class="btn btn-primary">Consultar</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Servicios Adicionales -->
        <h2 class="text-center section-title mt-5">Servicios Adicionales</h2>
        <div class="row">
            <!-- Servicio Adicional 1 -->
            <div class="col-md-3">
                <div class="card service-card">
                    <div class="card-body text-center">
                        <i class="bi bi-tools service-icon"></i>
                        <h6 class="card-title">Mantenimientos</h6>
                        <p class="card-text small">Servicio completo de mantenimiento preventivo y correctivo. Incluye limpieza, optimización y diagnóstico.</p>
                        <a href="#" class="btn btn-sm btn-outline-primary">Consultar</a>
                    </div>
                </div>
            </div>
            <!-- Servicio Adicional 2 -->
            <div class="col-md-3">
                <div class="card service-card">
                    <div class="card-body text-center">
                        <i class="bi bi-shield-check service-icon"></i>
                        <h6 class="card-title">Actualizaciones</h6>
                        <p class="card-text small">Problemas de velocidad. Instalación y configuración de antivirus para proteger tu información.</p>
                        <a href="#" class="btn btn-sm btn-outline-primary">Consultar</a>
                    </div>
                </div>
            </div>
            <!-- Servicio Adicional 3 -->
            <div class="col-md-3">
                <div class="card service-card">
                    <div class="card-body text-center">
                        <i class="bi bi-hdd-network service-icon"></i>
                        <h6 class="card-title">Redes y Conectividad</h6>
                        <p class="card-text small">Venta de articulos para redes, routers, puntos de acceso y soluciones de conectividad.</p>
                        <a href="#" class="btn btn-sm btn-outline-primary">Consultar</a>
                    </div>
                </div>
            </div>
            <!-- Servicio Adicional 4 -->
            <div class="col-md-3">
                <div class="card service-card">
                    <div class="card-body text-center">
                        <i class="bi bi-gear service-icon"></i>
                        <h6 class="card-title">Asesoría Técnica</h6>
                        <p class="card-text small">Asesoramiento personalizado para la compra y actualizaciòn de equipos y soluciones tecnológicas.</p>
                        <a href="#" class="btn btn-sm btn-outline-primary">Consultar</a>
                    </div>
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
                    Teléfono: (XXX) XXX-XXXX</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 