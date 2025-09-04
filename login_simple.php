<?php
session_start();

// Si ya está logueado, redirigir directamente
if (isset($_SESSION['cliente_id'])) {
    header('Location: index.php');
    exit();
}

$mensaje = '';
$tipo_mensaje = '';

// Procesar login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $mensaje = 'Por favor completa todos los campos';
        $tipo_mensaje = 'danger';
    } else {
        // Conectar a la base de datos
        try {
            require_once 'conexion.php';
            $conexion = new Conexion();
            $mysqli = $conexion->getConexion();
            
            // Buscar cliente por email
            $stmt = $mysqli->prepare("SELECT id, nombre, apellido, email, password, activo FROM clientes WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $resultado = $stmt->get_result();
            
            if ($resultado->num_rows === 0) {
                $mensaje = 'Email o contraseña incorrectos';
                $tipo_mensaje = 'danger';
            } else {
                $cliente = $resultado->fetch_assoc();
                
                if (!$cliente['activo']) {
                    $mensaje = 'Tu cuenta está desactivada';
                    $tipo_mensaje = 'danger';
                } elseif (password_verify($password, $cliente['password'])) {
                    // Login exitoso - crear sesión
                    $_SESSION['cliente_id'] = $cliente['id'];
                    $_SESSION['cliente_nombre'] = $cliente['nombre'];
                    $_SESSION['cliente_email'] = $cliente['email'];
                    
                    // Actualizar último acceso
                    $stmt = $mysqli->prepare("UPDATE clientes SET ultimo_acceso = NOW() WHERE id = ?");
                    $stmt->bind_param("i", $cliente['id']);
                    $stmt->execute();
                    
                    // Redirigir
                    $redirect = $_GET['redirect'] ?? 'index.php';
                    header('Location: ' . $redirect);
                    exit();
                } else {
                    $mensaje = 'Email o contraseña incorrectos';
                    $tipo_mensaje = 'danger';
                }
            }
            
            $conexion->cerrarConexion();
            
        } catch (Exception $e) {
            $mensaje = 'Error de conexión: ' . $e->getMessage();
            $tipo_mensaje = 'danger';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Simple - América Computación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 400px;
            width: 100%;
            margin: 0 auto;
        }
        .login-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        .login-body {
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
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            width: 100%;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="login-container">
                    <div class="login-header">
                        <i class="bi bi-laptop" style="font-size: 3rem;"></i>
                        <h2 class="mt-3 mb-0">América Computación</h2>
                        <p class="mb-0">Iniciar Sesión</p>
                    </div>
                    
                    <div class="login-body">
                        <?php if ($mensaje): ?>
                            <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible fade show" role="alert">
                                <?php echo htmlspecialchars($mensaje); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    <i class="bi bi-envelope me-2"></i>Email
                                </label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" 
                                       placeholder="tu@email.com" required>
                            </div>
                            
                            <div class="mb-4">
                                <label for="password" class="form-label">
                                    <i class="bi bi-lock me-2"></i>Contraseña
                                </label>
                                <input type="password" class="form-control" id="password" name="password" 
                                       placeholder="Tu contraseña" required>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-login">
                                <i class="bi bi-box-arrow-in-right me-2"></i>
                                Iniciar Sesión
                            </button>
                        </form>
                        
                        <div class="text-center mt-4">
                            <p class="mb-2">
                                ¿No tienes cuenta? 
                                <a href="registro.php" class="text-decoration-none">Registrarse</a>
                            </p>
                            <a href="index.php" class="text-decoration-none">
                                <i class="bi bi-house me-1"></i>Volver al inicio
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
