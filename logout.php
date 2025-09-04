<?php
session_start();
require_once 'funciones_clientes.php';

// Cerrar sesión del cliente
ClienteManager::logout();

// Intentar redirección con header primero
if (!headers_sent()) {
    header('Location: index.php');
    exit;
} else {
    // Si headers ya fueron enviados, usar JavaScript
    $redirect_js = true;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cerrando Sesión - América Computación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="text-center">
            <div class="spinner-border text-primary mb-3" role="status">
                <span class="visually-hidden">Cerrando sesión...</span>
            </div>
            <h4>Cerrando sesión...</h4>
            <p class="text-muted">Serás redirigido al inicio en unos segundos.</p>
            <a href="index.php" class="btn btn-primary">Ir al Inicio</a>
        </div>
    </div>

    <script>
        // Redirección automática si el header() falló
        <?php if (isset($redirect_js)): ?>
        setTimeout(function() {
            window.location.href = 'index.php';
        }, 1000);
        <?php endif; ?>
    </script>
</body>
</html>
