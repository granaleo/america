<?php
session_start();
require_once 'funciones_simples.php';

// Si ya está logueado, redirigir
if (usuarioLogueado()) {
    header('Location: index.php');
    exit();
}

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
        $resultado = registrarUsuario($datos);
        
        if ($resultado['success']) {
            $mensaje = '¡Registro exitoso! Ya puedes iniciar sesión.';
            $tipo_mensaje = 'success';
            
            // Redirigir al login después de 2 segundos
            header("refresh:2;url=login_simple.php");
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
    <title>Registro Simple - América Computación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }
        .registro-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 600px;
            margin: 0 auto;
        }
        .registro-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        .registro-body {
            padding: 2rem;
        }
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-registro {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            width: 100%;
        }
        .btn-registro:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="registro-container">
            <div class="registro-header">
                <i class="bi bi-person-plus" style="font-size: 3rem;"></i>
                <h2 class="mt-3 mb-0">América Computación</h2>
                <p class="mb-0">Crear Cuenta</p>
            </div>
            
            <div class="registro-body">
                <?php if ($mensaje): ?>
                    <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible fade show" role="alert">
                        <?php echo $mensaje; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nombre" class="form-label">Nombre *</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" 
                                   value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="apellido" class="form-label">Apellido *</label>
                            <input type="text" class="form-control" id="apellido" name="apellido" 
                                   value="<?php echo htmlspecialchars($_POST['apellido'] ?? ''); ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="tel" class="form-control" id="telefono" name="telefono" 
                                   value="<?php echo htmlspecialchars($_POST['telefono'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Contraseña *</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                            <small class="text-muted">Mínimo 6 caracteres</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password_confirm" class="form-label">Confirmar Contraseña *</label>
                            <input type="password" class="form-control" id="password_confirm" name="password_confirm" required>
                        </div>
                    </div>
                    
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
                    
                    <button type="submit" class="btn btn-primary btn-registro">
                        <i class="bi bi-person-plus me-2"></i>
                        Crear Cuenta
                    </button>
                </form>
                
                <div class="text-center mt-4">
                    <p class="mb-0">
                        ¿Ya tienes cuenta? 
                        <a href="login_simple.php" class="text-decoration-none">Iniciar Sesión</a>
                    </p>
                    <a href="index.php" class="text-decoration-none">
                        <i class="bi bi-house me-1"></i>Volver al inicio
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
