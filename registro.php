<?php
session_start();
require_once 'funciones_clientes.php';

$mensaje = '';
$tipo_mensaje = '';

// Procesar registro
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'nombre' => sanitizarInput($_POST['nombre'] ?? ''),
        'apellido' => sanitizarInput($_POST['apellido'] ?? ''),
        'email' => sanitizarInput($_POST['email'] ?? ''),
        'password' => $_POST['password'] ?? '',
        'password_confirm' => $_POST['password_confirm'] ?? '',
        'telefono' => sanitizarInput($_POST['telefono'] ?? ''),
        'direccion' => sanitizarInput($_POST['direccion'] ?? ''),
        'ciudad' => sanitizarInput($_POST['ciudad'] ?? ''),
        'provincia' => sanitizarInput($_POST['provincia'] ?? ''),
        'codigo_postal' => sanitizarInput($_POST['codigo_postal'] ?? '')
    ];
    
    // Validaciones
    $errores = [];
    
    if (empty($datos['nombre'])) $errores[] = 'El nombre es obligatorio';
    if (empty($datos['apellido'])) $errores[] = 'El apellido es obligatorio';
    if (empty($datos['email'])) $errores[] = 'El email es obligatorio';
    if (!validarEmail($datos['email'])) $errores[] = 'El email no es válido';
    if (empty($datos['password'])) $errores[] = 'La contraseña es obligatoria';
    if (!validarPassword($datos['password'])) $errores[] = 'La contraseña debe tener al menos 6 caracteres';
    if ($datos['password'] !== $datos['password_confirm']) $errores[] = 'Las contraseñas no coinciden';
    
    if (empty($errores)) {
        $manager = new ClienteManager();
        $resultado = $manager->registrarCliente($datos);
        
        if ($resultado['success']) {
            $mensaje = '¡Registro exitoso! Ya puedes iniciar sesión.';
            $tipo_mensaje = 'success';
            
            // Redirigir al login después de 2 segundos
            header("refresh:2;url=" . construirUrlAbsoluta('login.php'));
        } else {
            $mensaje = $resultado['message'];
            $tipo_mensaje = 'danger';
        }
    } else {
        $mensaje = implode('<br>', $errores);
        $tipo_mensaje = 'danger';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - América Computación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .registro-form {
            max-width: 600px;
            margin: 0 auto;
        }
        .form-section {
            background-color: #f8f9fa;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }
        .password-requirements {
            font-size: 0.875rem;
            color: #6c757d;
            margin-top: 0.5rem;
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
                <a class="nav-link" href="login.php">
                    <i class="bi bi-box-arrow-in-right me-1"></i>
                    Iniciar Sesión
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="registro-form">
            <div class="text-center mb-4">
                <h1 class="display-5">
                    <i class="bi bi-person-plus text-primary me-3"></i>
                    Crear Cuenta
                </h1>
                <p class="lead text-muted">Únete a América Computación y disfruta de nuestros productos</p>
            </div>

            <?php if ($mensaje): ?>
                <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible fade show" role="alert">
                    <?php echo $mensaje; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST" class="needs-validation" novalidate>
                <!-- Información Personal -->
                <div class="form-section">
                    <h4 class="mb-3">
                        <i class="bi bi-person text-primary me-2"></i>
                        Información Personal
                    </h4>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nombre" class="form-label">Nombre *</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" 
                                   value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>" required>
                            <div class="invalid-feedback">
                                Por favor ingresa tu nombre.
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="apellido" class="form-label">Apellido *</label>
                            <input type="text" class="form-control" id="apellido" name="apellido" 
                                   value="<?php echo htmlspecialchars($_POST['apellido'] ?? ''); ?>" required>
                            <div class="invalid-feedback">
                                Por favor ingresa tu apellido.
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                            <div class="invalid-feedback">
                                Por favor ingresa un email válido.
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="tel" class="form-control" id="telefono" name="telefono" 
                                   value="<?php echo htmlspecialchars($_POST['telefono'] ?? ''); ?>">
                        </div>
                    </div>
                </div>

                <!-- Seguridad -->
                <div class="form-section">
                    <h4 class="mb-3">
                        <i class="bi bi-shield-lock text-primary me-2"></i>
                        Seguridad
                    </h4>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Contraseña *</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                            <div class="password-requirements">
                                <i class="bi bi-info-circle me-1"></i>
                                Mínimo 6 caracteres
                            </div>
                            <div class="invalid-feedback">
                                Por favor ingresa una contraseña válida.
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="password_confirm" class="form-label">Confirmar Contraseña *</label>
                            <input type="password" class="form-control" id="password_confirm" name="password_confirm" required>
                            <div class="invalid-feedback">
                                Las contraseñas no coinciden.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dirección -->
                <div class="form-section">
                    <h4 class="mb-3">
                        <i class="bi bi-geo-alt text-primary me-2"></i>
                        Dirección de Envío
                    </h4>
                    
                    <div class="mb-3">
                        <label for="direccion" class="form-label">Dirección</label>
                        <input type="text" class="form-control" id="direccion" name="direccion" 
                               value="<?php echo htmlspecialchars($_POST['direccion'] ?? ''); ?>">
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="ciudad" class="form-label">Ciudad</label>
                            <input type="text" class="form-control" id="ciudad" name="ciudad" 
                                   value="<?php echo htmlspecialchars($_POST['ciudad'] ?? ''); ?>">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="provincia" class="form-label">Provincia</label>
                            <input type="text" class="form-control" id="provincia" name="provincia" 
                                   value="<?php echo htmlspecialchars($_POST['provincia'] ?? ''); ?>">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="codigo_postal" class="form-label">Código Postal</label>
                            <input type="text" class="form-control" id="codigo_postal" name="codigo_postal" 
                                   value="<?php echo htmlspecialchars($_POST['codigo_postal'] ?? ''); ?>">
                        </div>
                    </div>
                </div>

                <!-- Botones -->
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-person-plus me-2"></i>
                        Crear Cuenta
                    </button>
                    
                    <div class="text-center mt-3">
                        <p class="mb-0">
                            ¿Ya tienes una cuenta? 
                            <a href="login.php" class="text-decoration-none">
                                <i class="bi bi-box-arrow-in-right me-1"></i>
                                Iniciar Sesión
                            </a>
                        </p>
                    </div>
                </div>
            </form>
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

        // Validación de contraseñas
        document.getElementById('password_confirm').addEventListener('input', function() {
            var password = document.getElementById('password').value;
            var confirm = this.value;
            
            if (password !== confirm) {
                this.setCustomValidity('Las contraseñas no coinciden');
            } else {
                this.setCustomValidity('');
            }
        });
    </script>
</body>
</html>
