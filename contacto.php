<?php
// Incluir funciones de opciones de visualización
require_once 'opciones_visualizacion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - América Computación</title>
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
        .contact-card {
            transition: transform 0.3s;
            margin-bottom: 20px;
            height: 100%;
            border: none;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
        }
        .contact-card:hover {
            transform: translateY(-5px);
        }
        .contact-icon {
            font-size: 2.5rem;
            color: #007bff;
            margin-bottom: 15px;
        }
        .section-title {
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }
        .map-container {
            height: 400px;
            margin-bottom: 30px;
        }
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.25);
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
                        <a class="nav-link" href="servicios.html">Servicios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="nosotros.html">Sobre Nosotros</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="contacto.html">Contacto</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Sección Principal -->
    <main class="container my-5">
        <h2 class="text-center section-title">Contacto</h2>
        
        <!-- Información de Contacto -->
        <div class="row mb-5">
            <div class="col-md-4">
                <div class="card contact-card">
                    <div class="card-body text-center">
                        <i class="bi bi-geo-alt contact-icon"></i>
                        <h5 class="card-title">Dirección</h5>
                        <p class="card-text">Av. Juan Domingo Peròn 2854<br>Valentìn Alsina, Lanus</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card contact-card">
                    <div class="card-body text-center">
                        <i class="bi bi-telephone contact-icon"></i>
                        <h5 class="card-title">Teléfonos</h5>
                        <p class="card-text">
                            Fijo: 4228-5288<br>
                            WhatsApp: 11 3477-2996<br>
                            (Solo mensajes)
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card contact-card">
                    <div class="card-body text-center">
                        <i class="bi bi-envelope contact-icon"></i>
                        <h5 class="card-title">Email</h5>
                        <p class="card-text">
                            ventas@americacomputacion.com.ar<br>
                            administracion@americacomputacion.com.ar<br>
                            soporte@americacomputacion.com.ar
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mapa y Formulario -->
        <div class="row">
            <!-- Mapa -->
            <div class="col-md-6">
                <div class="map-container">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3280.123456789012!2d-58.41412345678901!3d-34.71234567890123!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x95bccd3c5c5c5c5c%3A0x1234567890abcdef!2sAv.%20Juan%20Domingo%20Per%C3%B3n%202854%2C%20Valent%C3%ADn%20Alsina%2C%20Lan%C3%BAs%2C%20Provincia%20de%20Buenos%20Aires!5e0!3m2!1ses-419!2sar!4v1635789876543!5m2!1ses-419!2sar" 
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy">
                    </iframe>
                </div>
            </div>
            <!-- Formulario de Contacto -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Envíanos un mensaje</h4>
                        <form>
                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre</label>
                                <input type="text" class="form-control" id="nombre" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input type="tel" class="form-control" id="telefono">
                            </div>
                            <div class="mb-3">
                                <label for="mensaje" class="form-label">Mensaje</label>
                                <textarea class="form-control" id="mensaje" rows="4" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Enviar Mensaje</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Redes Sociales -->
        <div class="row mt-5">
            <div class="col-12 text-center">
                <h3 class="mb-4">Síguenos en redes sociales</h3>
                <div class="social-links">
                    <a href="#" target="_blank" class="btn btn-outline-primary mx-2">
                        <i class="bi bi-facebook"></i> Facebook
                    </a>
                    <a href="#" target="_blank" class="btn btn-outline-primary mx-2">
                        <i class="bi bi-instagram"></i> Instagram
                    </a>
                    <a href="#" target="_blank" class="btn btn-outline-primary mx-2">
                        <i class="bi bi-whatsapp"></i> WhatsApp
                    </a>
                    <a href="#" target="_blank" class="btn btn-outline-primary mx-2">
                        <i class="bi bi-youtube"></i> YouTube
                    </a>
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
                    WhatsApp: 11 3477-2996</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 