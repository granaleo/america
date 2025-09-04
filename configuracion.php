<?php
session_start();

// Conectar a la base de datos usando la conexión universal
require_once 'conexion.php';
$conexion_obj = new Conexion();
$conexion = $conexion_obj->getConexion();

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Procesar formulario de configuración
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mensaje = '';
    $tipo_mensaje = '';
    
    if (isset($_POST['guardar_opciones_visualizacion'])) {
        // Guardar opciones de visualización
        if (isset($_POST['opciones']) && is_array($_POST['opciones'])) {
            $actualizaciones = 0;
            foreach ($_POST['opciones'] as $nombre => $valor) {
                $sql_update = "UPDATE opciones_visualizacion SET valor = ? WHERE nombre = ?";
                $stmt = $conexion->prepare($sql_update);
                $valor_boolean = $valor == '1' ? 1 : 0;
                $stmt->bind_param("is", $valor_boolean, $nombre);
                if ($stmt->execute()) {
                    $actualizaciones++;
                }
            }
            $mensaje = "Opciones de visualización guardadas exitosamente. Se actualizaron $actualizaciones opciones.";
            $tipo_mensaje = 'success';
        } else {
            $mensaje = 'Error: No se recibieron opciones para guardar';
            $tipo_mensaje = 'danger';
        }
    } elseif (isset($_POST['guardar_configuracion'])) {
        // Debug: Ver qué se está enviando
        error_log("POST data: " . print_r($_POST, true));
        
        // Procesar configuraciones generales
        if (isset($_POST['config']) && is_array($_POST['config'])) {
            $actualizaciones = 0;
            $errores = [];
            
            foreach ($_POST['config'] as $clave => $valor) {
                $sql_update = "UPDATE configuracion SET valor = ? WHERE clave = ?";
                $stmt = $conexion->prepare($sql_update);
                
                if ($stmt === false) {
                    $errores[] = "Error preparando consulta para $clave: " . $conexion->error;
                    continue;
                }
                
                $stmt->bind_param("ss", $valor, $clave);
                
                if ($stmt->execute()) {
                    $actualizaciones++;
                } else {
                    $errores[] = "Error ejecutando consulta para $clave: " . $stmt->error;
                }
                
                $stmt->close();
            }
            
            if (empty($errores)) {
                $mensaje = "Configuración general guardada exitosamente. Se actualizaron $actualizaciones configuraciones.";
                $tipo_mensaje = 'success';
            } else {
                $mensaje = "Configuración guardada con algunos errores. Errores: " . implode(", ", $errores);
                $tipo_mensaje = 'warning';
            }
        } else {
            $mensaje = 'Error: No se recibieron configuraciones para guardar';
            $tipo_mensaje = 'danger';
        }
    }
}

// Crear tabla de configuración si no existe
$sql_crear_tabla = "CREATE TABLE IF NOT EXISTS configuracion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    clave VARCHAR(100) NOT NULL UNIQUE,
    valor TEXT,
    descripcion VARCHAR(255),
    tipo ENUM('texto', 'numero', 'booleano', 'email', 'url') DEFAULT 'texto',
    categoria VARCHAR(50) DEFAULT 'general',
    fecha_modificacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conexion->query($sql_crear_tabla) === FALSE) {
    echo "Error creando tabla de configuración: " . $conexion->error;
}

// Insertar configuraciones por defecto si no existen
$configuraciones_default = [
    // Configuración General
    ['nombre_sitio', 'América Computación', 'Nombre del sitio web', 'texto', 'general'],
    ['descripcion_sitio', 'Tu tienda de confianza en tecnología', 'Descripción del sitio', 'texto', 'general'],
    
    // Configuración de Contacto
    ['email_contacto', 'info@americacomputacion.com', 'Email de contacto', 'email', 'contacto'],
    ['telefono_contacto', '+54 11 1234-5678', 'Teléfono de contacto', 'texto', 'contacto'],
    ['direccion_contacto', 'Av. Principal 123, Buenos Aires', 'Dirección física', 'texto', 'contacto'],
    ['horarios_atencion', 'Lunes a Viernes 9:00 - 18:00', 'Horarios de atención', 'texto', 'contacto'],
    
    // Configuración de Pagos
    ['mercadopago_public_key', '', 'Clave pública de MercadoPago', 'texto', 'pagos'],
    ['mercadopago_access_token', '', 'Token de acceso de MercadoPago', 'texto', 'pagos'],
    ['habilitar_efectivo', '1', 'Habilitar pago en efectivo', 'booleano', 'pagos'],
    ['habilitar_transferencia', '1', 'Habilitar transferencia bancaria', 'booleano', 'pagos'],
    
    // Configuración de Redes Sociales
    ['facebook_url', '', 'URL de Facebook', 'url', 'redes'],
    ['instagram_url', '', 'URL de Instagram', 'url', 'redes'],
    ['twitter_url', '', 'URL de Twitter', 'url', 'redes'],
    ['youtube_url', '', 'URL de YouTube', 'url', 'redes'],
    
    // Configuración de Envíos
    ['costo_envio_gratis', '5000', 'Monto mínimo para envío gratis', 'numero', 'envios'],
    ['costo_envio_estandar', '500', 'Costo de envío estándar', 'numero', 'envios'],
    ['tiempo_entrega', '3-5 días hábiles', 'Tiempo de entrega estimado', 'texto', 'envios'],
    
    // Configuración de SEO
    ['meta_keywords', 'computación, tecnología, hardware, software', 'Palabras clave SEO', 'texto', 'seo'],
    ['meta_description', 'América Computación - Tu tienda de confianza en tecnología', 'Descripción meta', 'texto', 'seo'],
    
    // Configuración de Notificaciones
    ['email_notificaciones', 'admin@americacomputacion.com', 'Email para notificaciones', 'email', 'notificaciones'],
    ['habilitar_notificaciones_email', '1', 'Habilitar notificaciones por email', 'booleano', 'notificaciones']
];

foreach ($configuraciones_default as $config) {
    $sql_check = "SELECT id FROM configuracion WHERE clave = ?";
    $stmt = $conexion->prepare($sql_check);
    $stmt->bind_param("s", $config[0]);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 0) {
        $sql_insert = "INSERT INTO configuracion (clave, valor, descripcion, tipo, categoria) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql_insert);
        $stmt->bind_param("sssss", $config[0], $config[1], $config[2], $config[3], $config[4]);
        $stmt->execute();
    }
}

// Obtener todas las configuraciones
$sql_config = "SELECT * FROM configuracion ORDER BY categoria, clave";
$result_config = $conexion->query($sql_config);
$configuraciones = [];
while ($row = $result_config->fetch_assoc()) {
    $configuraciones[$row['categoria']][] = $row;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración - América Computación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .config-section {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        .config-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 15px 15px 0 0;
        }
        .config-body {
            padding: 2rem;
        }
        .form-floating {
            margin-bottom: 1rem;
        }
        .btn-save {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            border: none;
            color: white;
            font-weight: bold;
        }
        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 233, 123, 0.4);
        }
        .nav-pills .nav-link {
            border-radius: 10px;
            margin: 0.25rem;
        }
        .nav-pills .nav-link.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .alert {
            border-radius: 10px;
        }
    </style>
</head>
<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="admin.php">
                <i class="bi bi-gear-fill me-2"></i>
                Configuración
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="admin.php">
                    <i class="bi bi-arrow-left me-1"></i>
                    Volver al Panel
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <!-- Mensaje de confirmación -->
        <?php if (isset($mensaje)): ?>
            <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                <?php echo $mensaje; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">
                    <i class="bi bi-gear-fill me-3"></i>
                    Configuración del Sistema
                </h1>
                <p class="lead text-muted">Gestiona todos los parámetros de tu tienda desde un solo lugar</p>
                <div class="mb-3">
                    <a href="verificar_opciones.php" class="btn btn-outline-info btn-sm">
                        <i class="bi bi-bug"></i> Verificar Opciones
                    </a>
                    <a href="crear_tabla_opciones.php" class="btn btn-outline-warning btn-sm">
                        <i class="bi bi-database"></i> Crear Tabla
                    </a>
                    <a href="actualizar_opciones_precios.php" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-currency-dollar"></i> Actualizar Precios
                    </a>
                    <a href="limpiar_opciones_eliminadas.php" class="btn btn-outline-warning btn-sm">
                        <i class="bi bi-trash"></i> Limpiar Opciones
                    </a>
                    <a href="documentacion_precios_nivel.php" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-book"></i> Documentación
                    </a>
                    <a href="test_opciones.php" class="btn btn-outline-success btn-sm">
                        <i class="bi bi-play"></i> Test Opciones
                    </a>
                </div>
            </div>
        </div>

        <!-- Navegación por pestañas -->
        <div class="row">
            <div class="col-12">
                <ul class="nav nav-pills mb-4" id="configTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="general-tab" data-bs-toggle="pill" data-bs-target="#general" type="button" role="tab">
                            <i class="bi bi-gear me-2"></i>General
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="mostrar-tab" data-bs-toggle="pill" data-bs-target="#mostrar" type="button" role="tab">
                            <i class="bi bi-eye me-2"></i>Mostrar
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="contacto-tab" data-bs-toggle="pill" data-bs-target="#contacto" type="button" role="tab">
                            <i class="bi bi-envelope me-2"></i>Contacto
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pagos-tab" data-bs-toggle="pill" data-bs-target="#pagos" type="button" role="tab">
                            <i class="bi bi-credit-card me-2"></i>Pagos
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="redes-tab" data-bs-toggle="pill" data-bs-target="#redes" type="button" role="tab">
                            <i class="bi bi-share me-2"></i>Redes Sociales
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="envios-tab" data-bs-toggle="pill" data-bs-target="#envios" type="button" role="tab">
                            <i class="bi bi-truck me-2"></i>Envíos
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="seo-tab" data-bs-toggle="pill" data-bs-target="#seo" type="button" role="tab">
                            <i class="bi bi-search me-2"></i>SEO
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="notificaciones-tab" data-bs-toggle="pill" data-bs-target="#notificaciones" type="button" role="tab">
                            <i class="bi bi-bell me-2"></i>Notificaciones
                        </button>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Contenido de las pestañas -->
        <div class="tab-content" id="configTabsContent">
            <!-- Pestaña General -->
            <div class="tab-pane fade show active" id="general" role="tabpanel">
                <div class="config-section">
                    <div class="config-header">
                        <h3><i class="bi bi-gear me-2"></i>Configuración General</h3>
                        <p class="mb-0">Configuración básica del sitio web</p>
                    </div>
                    <div class="config-body">
                        <form method="POST">
                            <?php if (isset($configuraciones['general'])): ?>
                                <?php foreach ($configuraciones['general'] as $config): ?>
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="<?php echo $config['clave']; ?>" 
                                               name="config[<?php echo $config['clave']; ?>]" 
                                               value="<?php echo htmlspecialchars($config['valor']); ?>"
                                               placeholder="<?php echo $config['descripcion']; ?>">
                                        <label for="<?php echo $config['clave']; ?>"><?php echo $config['descripcion']; ?></label>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <button type="submit" name="guardar_configuracion" class="btn btn-save btn-lg">
                                <i class="bi bi-check-circle me-2"></i>Guardar Configuración General
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Pestaña Mostrar -->
            <div class="tab-pane fade" id="mostrar" role="tabpanel">
                <div class="config-section">
                    <div class="config-header">
                        <h3><i class="bi bi-eye me-2"></i>Configuración de Visualización</h3>
                        <p class="mb-0">Controla qué elementos se muestran en la página principal</p>
                    </div>
                    <div class="config-body">
                        <form method="POST">
                            <?php
                            // Obtener opciones de visualización
                            $sql_opciones = "SELECT * FROM opciones_visualizacion ORDER BY categoria, nombre";
                            $result_opciones = $conexion->query($sql_opciones);
                            $opciones_por_categoria = [];
                            
                            while ($opcion = $result_opciones->fetch_assoc()) {
                                $opciones_por_categoria[$opcion['categoria']][] = $opcion;
                            }
                            
                            // Crear array con todas las opciones para el formulario
                            $todas_las_opciones = [];
                            foreach ($opciones_por_categoria as $categoria => $opciones) {
                                foreach ($opciones as $opcion) {
                                    $todas_las_opciones[$opcion['nombre']] = $opcion['valor'];
                                }
                            }
                            ?>
                            
                            <div class="row">
                                <!-- Precios por Nivel -->
                                <div class="col-md-6 mb-4">
                                    <h5 class="mb-3 text-danger">
                                        <i class="bi bi-currency-dollar me-2"></i>Precios por Nivel
                                    </h5>
                                    <?php if (isset($opciones_por_categoria['productos'])): ?>
                                        <?php foreach ($opciones_por_categoria['productos'] as $opcion): ?>
                                            <?php if (strpos($opcion['nombre'], 'mostrar_precios_') === 0): ?>
                                                <div class="form-check form-switch mb-3">
                                                    <input class="form-check-input opcion-checkbox" type="checkbox" 
                                                           id="<?php echo $opcion['nombre']; ?>" 
                                                           data-nombre="<?php echo $opcion['nombre']; ?>"
                                                           <?php echo $opcion['valor'] ? 'checked' : ''; ?>>
                                                    <input type="hidden" name="opciones[<?php echo $opcion['nombre']; ?>]" 
                                                           id="hidden_<?php echo $opcion['nombre']; ?>" 
                                                           value="<?php echo $opcion['valor'] ? '1' : '0'; ?>">
                                                    <label class="form-check-label" for="<?php echo $opcion['nombre']; ?>">
                                                        <?php echo $opcion['descripcion']; ?>
                                                    </label>
                                                </div>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Productos -->
                                <div class="col-md-6 mb-4">
                                    <h5 class="mb-3 text-primary">
                                        <i class="bi bi-box-seam me-2"></i>Productos
                                    </h5>
                                    <?php if (isset($opciones_por_categoria['productos'])): ?>
                                        <?php foreach ($opciones_por_categoria['productos'] as $opcion): ?>
                                            <?php if (strpos($opcion['nombre'], 'mostrar_precios_') !== 0): ?>
                                                <div class="form-check form-switch mb-3">
                                                    <input class="form-check-input opcion-checkbox" type="checkbox" 
                                                           id="<?php echo $opcion['nombre']; ?>" 
                                                           data-nombre="<?php echo $opcion['nombre']; ?>"
                                                           <?php echo $opcion['valor'] ? 'checked' : ''; ?>>
                                                    <input type="hidden" name="opciones[<?php echo $opcion['nombre']; ?>]" 
                                                           id="hidden_<?php echo $opcion['nombre']; ?>" 
                                                           value="<?php echo $opcion['valor'] ? '1' : '0'; ?>">
                                                    <label class="form-check-label" for="<?php echo $opcion['nombre']; ?>">
                                                        <?php echo $opcion['descripcion']; ?>
                                                    </label>
                                                </div>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Carrito -->
                                <div class="col-md-6 mb-4">
                                    <h5 class="mb-3 text-success">
                                        <i class="bi bi-cart me-2"></i>Carrito
                                    </h5>
                                    <?php if (isset($opciones_por_categoria['carrito'])): ?>
                                        <?php foreach ($opciones_por_categoria['carrito'] as $opcion): ?>
                                            <div class="form-check form-switch mb-3">
                                                <input class="form-check-input opcion-checkbox" type="checkbox" 
                                                       id="<?php echo $opcion['nombre']; ?>" 
                                                       data-nombre="<?php echo $opcion['nombre']; ?>"
                                                       <?php echo $opcion['valor'] ? 'checked' : ''; ?>>
                                                <input type="hidden" name="opciones[<?php echo $opcion['nombre']; ?>]" 
                                                       id="hidden_<?php echo $opcion['nombre']; ?>" 
                                                       value="<?php echo $opcion['valor'] ? '1' : '0'; ?>">
                                                <label class="form-check-label" for="<?php echo $opcion['nombre']; ?>">
                                                    <?php echo $opcion['descripcion']; ?>
                                                </label>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Navegación -->
                                <div class="col-md-6 mb-4">
                                    <h5 class="mb-3 text-info">
                                        <i class="bi bi-compass me-2"></i>Navegación
                                    </h5>
                                    <?php if (isset($opciones_por_categoria['navegacion'])): ?>
                                        <?php foreach ($opciones_por_categoria['navegacion'] as $opcion): ?>
                                            <div class="form-check form-switch mb-3">
                                                <input class="form-check-input opcion-checkbox" type="checkbox" 
                                                       id="<?php echo $opcion['nombre']; ?>" 
                                                       data-nombre="<?php echo $opcion['nombre']; ?>"
                                                       <?php echo $opcion['valor'] ? 'checked' : ''; ?>>
                                                <input type="hidden" name="opciones[<?php echo $opcion['nombre']; ?>]" 
                                                       id="hidden_<?php echo $opcion['nombre']; ?>" 
                                                       value="<?php echo $opcion['valor'] ? '1' : '0'; ?>">
                                                <label class="form-check-label" for="<?php echo $opcion['nombre']; ?>">
                                                    <?php echo $opcion['descripcion']; ?>
                                                </label>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Información -->
                                <div class="col-md-6 mb-4">
                                    <h5 class="mb-3 text-warning">
                                        <i class="bi bi-info-circle me-2"></i>Información
                                    </h5>
                                    <?php if (isset($opciones_por_categoria['informacion'])): ?>
                                        <?php foreach ($opciones_por_categoria['informacion'] as $opcion): ?>
                                            <div class="form-check form-switch mb-3">
                                                <input class="form-check-input opcion-checkbox" type="checkbox" 
                                                       id="<?php echo $opcion['nombre']; ?>" 
                                                       data-nombre="<?php echo $opcion['nombre']; ?>"
                                                       <?php echo $opcion['valor'] ? 'checked' : ''; ?>>
                                                <input type="hidden" name="opciones[<?php echo $opcion['nombre']; ?>]" 
                                                       id="hidden_<?php echo $opcion['nombre']; ?>" 
                                                       value="<?php echo $opcion['valor'] ? '1' : '0'; ?>">
                                                <label class="form-check-label" for="<?php echo $opcion['nombre']; ?>">
                                                    <?php echo $opcion['descripcion']; ?>
                                                </label>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Contacto -->
                                <div class="col-md-6 mb-4">
                                    <h5 class="mb-3 text-secondary">
                                        <i class="bi bi-envelope me-2"></i>Contacto
                                    </h5>
                                    <?php if (isset($opciones_por_categoria['contacto'])): ?>
                                        <?php foreach ($opciones_por_categoria['contacto'] as $opcion): ?>
                                            <div class="form-check form-switch mb-3">
                                                <input class="form-check-input opcion-checkbox" type="checkbox" 
                                                       id="<?php echo $opcion['nombre']; ?>" 
                                                       data-nombre="<?php echo $opcion['nombre']; ?>"
                                                       <?php echo $opcion['valor'] ? 'checked' : ''; ?>>
                                                <input type="hidden" name="opciones[<?php echo $opcion['nombre']; ?>]" 
                                                       id="hidden_<?php echo $opcion['nombre']; ?>" 
                                                       value="<?php echo $opcion['valor'] ? '1' : '0'; ?>">
                                                <label class="form-check-label" for="<?php echo $opcion['nombre']; ?>">
                                                    <?php echo $opcion['descripcion']; ?>
                                                </label>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <button type="submit" name="guardar_opciones_visualizacion" class="btn btn-save btn-lg">
                                    <i class="bi bi-check-circle me-2"></i>Guardar Opciones de Visualización
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Pestaña Contacto -->
            <div class="tab-pane fade" id="contacto" role="tabpanel">
                <div class="config-section">
                    <div class="config-header">
                        <h3><i class="bi bi-envelope me-2"></i>Información de Contacto</h3>
                        <p class="mb-0">Datos de contacto que se mostrarán en el sitio</p>
                    </div>
                    <div class="config-body">
                        <form method="POST">
                            <?php if (isset($configuraciones['contacto'])): ?>
                                <?php foreach ($configuraciones['contacto'] as $config): ?>
                                    <div class="form-floating">
                                        <input type="<?php echo $config['tipo'] === 'email' ? 'email' : 'text'; ?>" 
                                               class="form-control" id="<?php echo $config['clave']; ?>" 
                                               name="config[<?php echo $config['clave']; ?>]" 
                                               value="<?php echo htmlspecialchars($config['valor']); ?>"
                                               placeholder="<?php echo $config['descripcion']; ?>">
                                        <label for="<?php echo $config['clave']; ?>"><?php echo $config['descripcion']; ?></label>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <button type="submit" name="guardar_configuracion" class="btn btn-save btn-lg">
                                <i class="bi bi-check-circle me-2"></i>Guardar Información de Contacto
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Pestaña Pagos -->
            <div class="tab-pane fade" id="pagos" role="tabpanel">
                <div class="config-section">
                    <div class="config-header">
                        <h3><i class="bi bi-credit-card me-2"></i>Configuración de Pagos</h3>
                        <p class="mb-0">Configura los métodos de pago disponibles</p>
                    </div>
                    <div class="config-body">
                        <form method="POST">
                            <?php if (isset($configuraciones['pagos'])): ?>
                                <?php foreach ($configuraciones['pagos'] as $config): ?>
                                    <?php if ($config['tipo'] === 'booleano'): ?>
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" 
                                                   id="<?php echo $config['clave']; ?>" 
                                                   name="config[<?php echo $config['clave']; ?>]" 
                                                   value="1" <?php echo $config['valor'] == '1' ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="<?php echo $config['clave']; ?>">
                                                <?php echo $config['descripcion']; ?>
                                            </label>
                                        </div>
                                    <?php else: ?>
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="<?php echo $config['clave']; ?>" 
                                                   name="config[<?php echo $config['clave']; ?>]" 
                                                   value="<?php echo htmlspecialchars($config['valor']); ?>"
                                                   placeholder="<?php echo $config['descripcion']; ?>">
                                            <label for="<?php echo $config['clave']; ?>"><?php echo $config['descripcion']; ?></label>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <button type="submit" name="guardar_configuracion" class="btn btn-save btn-lg">
                                <i class="bi bi-check-circle me-2"></i>Guardar Configuración de Pagos
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Pestaña Redes Sociales -->
            <div class="tab-pane fade" id="redes" role="tabpanel">
                <div class="config-section">
                    <div class="config-header">
                        <h3><i class="bi bi-share me-2"></i>Redes Sociales</h3>
                        <p class="mb-0">Enlaces a tus redes sociales</p>
                    </div>
                    <div class="config-body">
                        <form method="POST">
                            <?php if (isset($configuraciones['redes'])): ?>
                                <?php foreach ($configuraciones['redes'] as $config): ?>
                                    <div class="form-floating">
                                        <input type="url" class="form-control" id="<?php echo $config['clave']; ?>" 
                                               name="config[<?php echo $config['clave']; ?>]" 
                                               value="<?php echo htmlspecialchars($config['valor']); ?>"
                                               placeholder="<?php echo $config['descripcion']; ?>">
                                        <label for="<?php echo $config['clave']; ?>"><?php echo $config['descripcion']; ?></label>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <button type="submit" name="guardar_configuracion" class="btn btn-save btn-lg">
                                <i class="bi bi-check-circle me-2"></i>Guardar Redes Sociales
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Pestaña Envíos -->
            <div class="tab-pane fade" id="envios" role="tabpanel">
                <div class="config-section">
                    <div class="config-header">
                        <h3><i class="bi bi-truck me-2"></i>Configuración de Envíos</h3>
                        <p class="mb-0">Configura los parámetros de envío</p>
                    </div>
                    <div class="config-body">
                        <form method="POST">
                            <?php if (isset($configuraciones['envios'])): ?>
                                <?php foreach ($configuraciones['envios'] as $config): ?>
                                    <div class="form-floating">
                                        <input type="<?php echo $config['tipo'] === 'numero' ? 'number' : 'text'; ?>" 
                                               class="form-control" id="<?php echo $config['clave']; ?>" 
                                               name="config[<?php echo $config['clave']; ?>]" 
                                               value="<?php echo htmlspecialchars($config['valor']); ?>"
                                               placeholder="<?php echo $config['descripcion']; ?>">
                                        <label for="<?php echo $config['clave']; ?>"><?php echo $config['descripcion']; ?></label>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <button type="submit" name="guardar_configuracion" class="btn btn-save btn-lg">
                                <i class="bi bi-check-circle me-2"></i>Guardar Configuración de Envíos
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Pestaña SEO -->
            <div class="tab-pane fade" id="seo" role="tabpanel">
                <div class="config-section">
                    <div class="config-header">
                        <h3><i class="bi bi-search me-2"></i>Configuración SEO</h3>
                        <p class="mb-0">Optimización para motores de búsqueda</p>
                    </div>
                    <div class="config-body">
                        <form method="POST">
                            <?php if (isset($configuraciones['seo'])): ?>
                                <?php foreach ($configuraciones['seo'] as $config): ?>
                                    <div class="form-floating">
                                        <textarea class="form-control" id="<?php echo $config['clave']; ?>" 
                                                  name="config[<?php echo $config['clave']; ?>]" 
                                                  placeholder="<?php echo $config['descripcion']; ?>" 
                                                  style="height: 100px"><?php echo htmlspecialchars($config['valor']); ?></textarea>
                                        <label for="<?php echo $config['clave']; ?>"><?php echo $config['descripcion']; ?></label>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <button type="submit" name="guardar_configuracion" class="btn btn-save btn-lg">
                                <i class="bi bi-check-circle me-2"></i>Guardar Configuración SEO
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Pestaña Notificaciones -->
            <div class="tab-pane fade" id="notificaciones" role="tabpanel">
                <div class="config-section">
                    <div class="config-header">
                        <h3><i class="bi bi-bell me-2"></i>Configuración de Notificaciones</h3>
                        <p class="mb-0">Configura las notificaciones del sistema</p>
                    </div>
                    <div class="config-body">
                        <form method="POST">
                            <?php if (isset($configuraciones['notificaciones'])): ?>
                                <?php foreach ($configuraciones['notificaciones'] as $config): ?>
                                    <?php if ($config['tipo'] === 'booleano'): ?>
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" 
                                                   id="<?php echo $config['clave']; ?>" 
                                                   name="config[<?php echo $config['clave']; ?>]" 
                                                   value="1" <?php echo $config['valor'] == '1' ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="<?php echo $config['clave']; ?>">
                                                <?php echo $config['descripcion']; ?>
                                            </label>
                                        </div>
                                    <?php else: ?>
                                        <div class="form-floating">
                                            <input type="email" class="form-control" id="<?php echo $config['clave']; ?>" 
                                                   name="config[<?php echo $config['clave']; ?>]" 
                                                   value="<?php echo htmlspecialchars($config['valor']); ?>"
                                                   placeholder="<?php echo $config['descripcion']; ?>">
                                            <label for="<?php echo $config['clave']; ?>"><?php echo $config['descripcion']; ?></label>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <button type="submit" name="guardar_configuracion" class="btn btn-save btn-lg">
                                <i class="bi bi-check-circle me-2"></i>Guardar Configuración de Notificaciones
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Manejar cambios en los checkboxes de opciones
        document.addEventListener('DOMContentLoaded', function() {
            const checkboxes = document.querySelectorAll('.opcion-checkbox');
            
            checkboxes.forEach(function(checkbox) {
                checkbox.addEventListener('change', function() {
                    const nombre = this.getAttribute('data-nombre');
                    const hiddenInput = document.getElementById('hidden_' + nombre);
                    
                    if (this.checked) {
                        hiddenInput.value = '1';
                    } else {
                        hiddenInput.value = '0';
                    }
                });
            });
        });
    </script>
    
    <?php
    // Cerrar conexión
    if (isset($conexion_obj)) {
        $conexion_obj->cerrarConexion();
    }
    ?>
</body>
</html> 