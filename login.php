<?php
session_start();
require_once 'funciones_clientes.php';

// Si ya está logueado, redirigir
if (ClienteManager::clienteLogueado()) {
    // Usar JavaScript para redirección
    $redirect_js = 'index.php';
} else {
    $mensaje = '';
    $tipo_mensaje = '';
    $redirect_js = '';

    // Procesar login
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = sanitizarInput($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if (empty($email) || empty($password)) {
            $mensaje = 'Por favor completa todos los campos';
            $tipo_mensaje = 'danger';
        } else {
            $manager = new ClienteManager();
            $resultado = $manager->loginCliente($email, $password);
            
            if ($resultado['success']) {
                // Crear sesión del cliente
                $_SESSION['cliente_id'] = $resultado['cliente']['id'];
                $_SESSION['cliente_nombre'] = $resultado['cliente']['nombre'];
                $_SESSION['cliente_email'] = $resultado['cliente']['email'];
                
                // Redirigir usando JavaScript
                $redirect = $_GET['redirect'] ?? 'index.php';
                $mensaje = 'Login exitoso. Redirigiendo...';
                $tipo_mensaje = 'success';
                $redirect_js = $redirect;
            } else {
                $mensaje = $resultado['message'];
                $tipo_mensaje = 'danger';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - América Computación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .login-form {
            max-width: 400px;
            margin: 0 auto;
        }
        .login-card {
            background-color: #f8f9fa;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
        .form-floating {
            margin-bottom: 1rem;
        }
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 0.75rem 2rem;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        }
    </style>
</head>
<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-laptop me-2"></i>
                América Computación
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">
                    <i class="bi bi-house-fill me-1"></i>
                    Inicio
                </a>
                <a class="nav-link" href="registro.php">
                    <i class="bi bi-person-plus me-1"></i>
                    Registrarse
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="login-form">
            <div class="text-center mb-4">
                <h1 class="display-5">
                    <i class="bi bi-box-arrow-in-right text-primary me-3"></i>
                    Iniciar Sesión
                </h1>
                <p class="lead text-muted">Accede a tu cuenta de América Computación</p>
            </div>

            <?php if ($mensaje): ?>
                <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible fade show" role="alert">
                    <?php echo $mensaje; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="login-card">
                <form method="POST" class="needs-validation" novalidate>
                    <div class="form-floating mb-3">
                        <input type="email" class="form-control" id="email" name="email" 
                               placeholder="nombre@ejemplo.com" 
                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                        <label for="email">
                            <i class="bi bi-envelope me-2"></i>
                            Email
                        </label>
                        <div class="invalid-feedback">
                            Por favor ingresa un email válido.
                        </div>
                    </div>

                    <div class="form-floating mb-4">
                        <input type="password" class="form-control" id="password" name="password" 
                               placeholder="Contraseña" required>
                        <label for="password">
                            <i class="bi bi-lock me-2"></i>
                            Contraseña
                        </label>
                        <div class="invalid-feedback">
                            Por favor ingresa tu contraseña.
                        </div>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary btn-login btn-lg">
                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            Iniciar Sesión
                        </button>
                    </div>

                    <div class="text-center">
                        <p class="mb-0">
                            ¿No tienes una cuenta? 
                            <a href="registro.php" class="text-decoration-none">
                                <i class="bi bi-person-plus me-1"></i>
                                Registrarse
                            </a>
                        </p>
                    </div>
                </form>
            </div>

            <!-- Información adicional -->
            <div class="text-center mt-4">
                <div class="row">
                    <div class="col-md-4">
                        <div class="text-muted">
                            <i class="bi bi-shield-check fs-4 d-block mb-2"></i>
                            <small>Seguro</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted">
                            <i class="bi bi-lightning fs-4 d-block mb-2"></i>
                            <small>Rápido</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted">
                            <i class="bi bi-heart fs-4 d-block mb-2"></i>
                            <small>Confiable</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Validación del formulario
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                var forms = document.getElementsByClassName('needs-validation');
                var validation = Array.prototype.filter.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();

        // Redirección automática después del login exitoso
        <?php if ($redirect_js): ?>
        console.log('Redirigiendo a: <?php echo $redirect_js; ?>');
        setTimeout(function() {
            window.location.href = '<?php echo $redirect_js; ?>';
        }, 1000);
        <?php endif; ?>
    </script>
</body>
</html>
