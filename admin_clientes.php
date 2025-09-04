<?php
session_start();
require_once 'conexion.php';
require_once 'funciones_clientes.php';

// Conectar a la base de datos
try {
    $conexion_obj = new Conexion();
    $conexion = $conexion_obj->getConexion();
    
    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}

// Parámetros de paginación y filtros
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$por_pagina = 20;
$offset = ($pagina - 1) * $por_pagina;

// Filtros
$busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';
$filtro_activo = isset($_GET['activo']) ? $_GET['activo'] : '';
$orden = isset($_GET['orden']) ? $_GET['orden'] : 'fecha_registro';
$direccion = isset($_GET['direccion']) ? $_GET['direccion'] : 'DESC';

// Construir consulta con filtros
$where_conditions = [];
$params = [];
$types = '';

if (!empty($busqueda)) {
    $where_conditions[] = "(nombre LIKE ? OR apellido LIKE ? OR email LIKE ? OR telefono LIKE ?)";
    $busqueda_param = "%$busqueda%";
    $params[] = $busqueda_param;
    $params[] = $busqueda_param;
    $params[] = $busqueda_param;
    $params[] = $busqueda_param;
    $types .= 'ssss';
}

if ($filtro_activo !== '') {
    $where_conditions[] = "activo = ?";
    $params[] = $filtro_activo;
    $types .= 'i';
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Verificar si las tablas necesarias existen
$check_clientes = $conexion->query("SHOW TABLES LIKE 'clientes'");
$check_pedidos = $conexion->query("SHOW TABLES LIKE 'pedidos'");

if ($check_clientes->num_rows === 0) {
    // Intentar crear la tabla automáticamente
    $sql_create = file_get_contents('crear_tabla_clientes_mejorado.sql');
    if ($sql_create === false) {
        die("Error: No se pudo leer el archivo crear_tabla_clientes_mejorado.sql");
    }
    
    // Ejecutar las consultas SQL
    $queries = explode(';', $sql_create);
    foreach ($queries as $query) {
        $query = trim($query);
        if (!empty($query) && !preg_match('/^(--|\/\*)/', $query)) {
            if (!$conexion->query($query)) {
                die("Error al crear tabla: " . $conexion->error . "<br>Query: " . $query);
            }
        }
    }
    
    // Verificar que la tabla se creó correctamente
    $check_clientes_again = $conexion->query("SHOW TABLES LIKE 'clientes'");
    if ($check_clientes_again->num_rows === 0) {
        die("Error: No se pudo crear la tabla 'clientes'");
    }
    
    // Insertar algunos datos de ejemplo
    $sql_insert = "INSERT INTO clientes (nombre, apellido, email, password, telefono, direccion, ciudad, provincia, codigo_postal, activo, verificado) VALUES 
    ('Juan', 'Pérez', 'juan.perez@email.com', '" . password_hash('123456', PASSWORD_DEFAULT) . "', '11-1234-5678', 'Av. Corrientes 1234', 'Buenos Aires', 'Buenos Aires', '1043', 1, 1),
    ('María', 'González', 'maria.gonzalez@email.com', '" . password_hash('123456', PASSWORD_DEFAULT) . "', '11-2345-6789', 'Calle Florida 567', 'Buenos Aires', 'Buenos Aires', '1005', 1, 1),
    ('Carlos', 'López', 'carlos.lopez@email.com', '" . password_hash('123456', PASSWORD_DEFAULT) . "', '11-3456-7890', 'Av. Santa Fe 890', 'Buenos Aires', 'Buenos Aires', '1059', 0, 0),
    ('Ana', 'Martínez', 'ana.martinez@email.com', '" . password_hash('123456', PASSWORD_DEFAULT) . "', '11-4567-8901', 'Calle Lavalle 234', 'Buenos Aires', 'Buenos Aires', '1047', 1, 1),
    ('Roberto', 'Fernández', 'roberto.fernandez@email.com', '" . password_hash('123456', PASSWORD_DEFAULT) . "', '11-5678-9012', 'Av. Córdoba 456', 'Buenos Aires', 'Buenos Aires', '1054', 1, 0)";
    
    $conexion->query($sql_insert);
}

// Si la tabla pedidos no existe, usar una consulta más simple
$pedidos_existe = $check_pedidos->num_rows > 0;

// Consulta para contar total de registros
$sql_count = "SELECT COUNT(*) as total FROM clientes $where_clause";
$stmt_count = $conexion->prepare($sql_count);
if ($stmt_count === false) {
    die("Error al preparar consulta de conteo: " . $conexion->error);
}
if (!empty($params)) {
    $stmt_count->bind_param($types, ...$params);
}
$stmt_count->execute();
$total_registros = $stmt_count->get_result()->fetch_assoc()['total'];
$total_paginas = ceil($total_registros / $por_pagina);

// Consulta principal
if ($pedidos_existe) {
    $sql = "SELECT 
                c.*,
                COUNT(p.id) as total_pedidos,
                SUM(p.total) as total_gastado,
                MAX(p.fecha_pedido) as ultima_compra
            FROM clientes c
            LEFT JOIN pedidos p ON c.id = p.cliente_id
            $where_clause
            GROUP BY c.id
            ORDER BY $orden $direccion
            LIMIT ? OFFSET ?";
} else {
    $sql = "SELECT 
                c.*,
                0 as total_pedidos,
                0 as total_gastado,
                NULL as ultima_compra
            FROM clientes c
            $where_clause
            ORDER BY $orden $direccion
            LIMIT ? OFFSET ?";
}

$stmt = $conexion->prepare($sql);
if ($stmt === false) {
    die("Error al preparar consulta principal: " . $conexion->error);
}
$params[] = $por_pagina;
$params[] = $offset;
$types .= 'ii';
$stmt->bind_param($types, ...$params);
$stmt->execute();
$resultado = $stmt->get_result();

// Estadísticas generales
$sql_stats = "SELECT 
    COUNT(*) as total_clientes,
    COUNT(CASE WHEN activo = 1 THEN 1 END) as clientes_activos,
    COUNT(CASE WHEN activo = 0 THEN 1 END) as clientes_inactivos,
    COUNT(CASE WHEN DATE(fecha_registro) = CURDATE() THEN 1 END) as nuevos_hoy,
    COUNT(CASE WHEN DATE(fecha_registro) >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) THEN 1 END) as nuevos_semana,
    COUNT(CASE WHEN DATE(fecha_registro) >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) THEN 1 END) as nuevos_mes
FROM clientes";

$result_stats = $conexion->query($sql_stats);
if ($result_stats === false) {
    die("Error al obtener estadísticas: " . $conexion->error);
}
$stats = $result_stats->fetch_assoc();

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion'])) {
        $cliente_id = (int)$_POST['cliente_id'];
        
        switch ($_POST['accion']) {
            case 'activar':
                $sql_update = "UPDATE clientes SET activo = 1 WHERE id = ?";
                break;
            case 'desactivar':
                $sql_update = "UPDATE clientes SET activo = 0 WHERE id = ?";
                break;
            case 'eliminar':
                $sql_update = "DELETE FROM clientes WHERE id = ?";
                break;
        }
        
        if (isset($sql_update)) {
            $stmt_update = $conexion->prepare($sql_update);
            $stmt_update->bind_param('i', $cliente_id);
            if ($stmt_update->execute()) {
                $mensaje = "Cliente actualizado correctamente";
                $tipo_mensaje = "success";
            } else {
                $mensaje = "Error al actualizar cliente";
                $tipo_mensaje = "danger";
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
    <title>Gestión de Clientes - América Computación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
        }
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
        }
        .btn-action {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
        .search-form {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .pagination-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 20px;
        }
        .status-badge {
            font-size: 0.75rem;
        }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">
                    <i class="bi bi-people text-primary me-2"></i>
                    Gestión de Clientes
                </h1>
                <p class="text-muted mb-0">Administra la base de datos de clientes</p>
            </div>
            <div>
                <a href="admin.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>
                    Volver al Panel
                </a>
            </div>
        </div>

        <!-- Mensajes -->
        <?php if (isset($mensaje)): ?>
            <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible fade show" role="alert">
                <?php echo $mensaje; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Estadísticas -->
        <div class="row mb-4">
            <div class="col-md-2">
                <div class="card stats-card">
                    <div class="card-body text-center">
                        <i class="bi bi-people-fill mb-2" style="font-size: 2rem;"></i>
                        <h4><?php echo number_format($stats['total_clientes']); ?></h4>
                        <small>Total Clientes</small>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stats-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                    <div class="card-body text-center">
                        <i class="bi bi-person-check-fill mb-2" style="font-size: 2rem;"></i>
                        <h4><?php echo number_format($stats['clientes_activos']); ?></h4>
                        <small>Activos</small>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stats-card" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                    <div class="card-body text-center">
                        <i class="bi bi-person-plus-fill mb-2" style="font-size: 2rem;"></i>
                        <h4><?php echo number_format($stats['nuevos_hoy']); ?></h4>
                        <small>Nuevos Hoy</small>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stats-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <div class="card-body text-center">
                        <i class="bi bi-calendar-week-fill mb-2" style="font-size: 2rem;"></i>
                        <h4><?php echo number_format($stats['nuevos_semana']); ?></h4>
                        <small>Nuevos Semana</small>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stats-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <div class="card-body text-center">
                        <i class="bi bi-calendar-month-fill mb-2" style="font-size: 2rem;"></i>
                        <h4><?php echo number_format($stats['nuevos_mes']); ?></h4>
                        <small>Nuevos Mes</small>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stats-card" style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); color: #333;">
                    <div class="card-body text-center">
                        <i class="bi bi-person-x-fill mb-2" style="font-size: 2rem;"></i>
                        <h4><?php echo number_format($stats['clientes_inactivos']); ?></h4>
                        <small>Inactivos</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filtros y Búsqueda -->
        <div class="search-form">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label for="busqueda" class="form-label">Buscar</label>
                    <input type="text" class="form-control" id="busqueda" name="busqueda" 
                           value="<?php echo htmlspecialchars($busqueda); ?>" 
                           placeholder="Nombre, email, teléfono...">
                </div>
                <div class="col-md-2">
                    <label for="activo" class="form-label">Estado</label>
                    <select class="form-select" id="activo" name="activo">
                        <option value="">Todos</option>
                        <option value="1" <?php echo $filtro_activo === '1' ? 'selected' : ''; ?>>Activos</option>
                        <option value="0" <?php echo $filtro_activo === '0' ? 'selected' : ''; ?>>Inactivos</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="orden" class="form-label">Ordenar por</label>
                    <select class="form-select" id="orden" name="orden">
                        <option value="fecha_registro" <?php echo $orden === 'fecha_registro' ? 'selected' : ''; ?>>Fecha Registro</option>
                        <option value="nombre" <?php echo $orden === 'nombre' ? 'selected' : ''; ?>>Nombre</option>
                        <option value="email" <?php echo $orden === 'email' ? 'selected' : ''; ?>>Email</option>
                        <option value="total_pedidos" <?php echo $orden === 'total_pedidos' ? 'selected' : ''; ?>>Total Pedidos</option>
                        <option value="total_gastado" <?php echo $orden === 'total_gastado' ? 'selected' : ''; ?>>Total Gastado</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="direccion" class="form-label">Dirección</label>
                    <select class="form-select" id="direccion" name="direccion">
                        <option value="DESC" <?php echo $direccion === 'DESC' ? 'selected' : ''; ?>>Descendente</option>
                        <option value="ASC" <?php echo $direccion === 'ASC' ? 'selected' : ''; ?>>Ascendente</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bi bi-search me-1"></i> Buscar
                    </button>
                    <a href="admin_clientes.php" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise me-1"></i> Limpiar
                    </a>
                </div>
            </form>
        </div>

        <!-- Tabla de Clientes -->
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-table me-2"></i>
                        Lista de Clientes (<?php echo number_format($total_registros); ?> registros)
                    </h5>
                    <div>
                        <span class="badge bg-primary">Página <?php echo $pagina; ?> de <?php echo $total_paginas; ?></span>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Cliente</th>
                                <th>Contacto</th>
                                <th>Estado</th>
                                <th>Pedidos</th>
                                <th>Total Gastado</th>
                                <th>Última Compra</th>
                                <th>Registro</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($resultado->num_rows > 0): ?>
                                <?php while ($cliente = $resultado->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <span class="badge bg-secondary">#<?php echo $cliente['id']; ?></span>
                                        </td>
                                        <td>
                                            <div>
                                                <strong><?php echo htmlspecialchars($cliente['nombre'] . ' ' . $cliente['apellido']); ?></strong>
                                                <?php if ($cliente['verificado']): ?>
                                                    <i class="bi bi-patch-check-fill text-success ms-1" title="Verificado"></i>
                                                <?php endif; ?>
                                            </div>
                                            <small class="text-muted">
                                                <i class="bi bi-geo-alt me-1"></i>
                                                <?php echo htmlspecialchars($cliente['ciudad'] ?? 'No especificada'); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <div>
                                                <i class="bi bi-envelope me-1"></i>
                                                <a href="mailto:<?php echo htmlspecialchars($cliente['email']); ?>">
                                                    <?php echo htmlspecialchars($cliente['email']); ?>
                                                </a>
                                            </div>
                                            <?php if ($cliente['telefono']): ?>
                                                <div>
                                                    <i class="bi bi-telephone me-1"></i>
                                                    <a href="tel:<?php echo htmlspecialchars($cliente['telefono']); ?>">
                                                        <?php echo htmlspecialchars($cliente['telefono']); ?>
                                                    </a>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($cliente['activo']): ?>
                                                <span class="badge bg-success status-badge">
                                                    <i class="bi bi-check-circle me-1"></i> Activo
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-danger status-badge">
                                                    <i class="bi bi-x-circle me-1"></i> Inactivo
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">
                                                <?php echo $cliente['total_pedidos'] ?: '0'; ?> pedidos
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($cliente['total_gastado']): ?>
                                                <span class="text-success fw-bold">
                                                    $<?php echo number_format($cliente['total_gastado'], 2, ',', '.'); ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">Sin compras</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($cliente['ultima_compra']): ?>
                                                <small>
                                                    <?php echo date('d/m/Y', strtotime($cliente['ultima_compra'])); ?>
                                                </small>
                                            <?php else: ?>
                                                <span class="text-muted">Nunca</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <small>
                                                <?php echo date('d/m/Y', strtotime($cliente['fecha_registro'])); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-sm btn-outline-primary" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#clienteModal<?php echo $cliente['id']; ?>">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <?php if ($cliente['activo']): ?>
                                                    <form method="POST" style="display: inline;">
                                                        <input type="hidden" name="cliente_id" value="<?php echo $cliente['id']; ?>">
                                                        <input type="hidden" name="accion" value="desactivar">
                                                        <button type="submit" class="btn btn-sm btn-outline-warning" 
                                                                onclick="return confirm('¿Desactivar este cliente?')">
                                                            <i class="bi bi-person-x"></i>
                                                        </button>
                                                    </form>
                                                <?php else: ?>
                                                    <form method="POST" style="display: inline;">
                                                        <input type="hidden" name="cliente_id" value="<?php echo $cliente['id']; ?>">
                                                        <input type="hidden" name="accion" value="activar">
                                                        <button type="submit" class="btn btn-sm btn-outline-success">
                                                            <i class="bi bi-person-check"></i>
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="cliente_id" value="<?php echo $cliente['id']; ?>">
                                                    <input type="hidden" name="accion" value="eliminar">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                            onclick="return confirm('¿Eliminar este cliente? Esta acción no se puede deshacer.')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Modal para detalles del cliente -->
                                    <div class="modal fade" id="clienteModal<?php echo $cliente['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">
                                                        <i class="bi bi-person-circle me-2"></i>
                                                        Detalles del Cliente
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <h6>Información Personal</h6>
                                                            <p><strong>Nombre:</strong> <?php echo htmlspecialchars($cliente['nombre'] . ' ' . $cliente['apellido']); ?></p>
                                                            <p><strong>Email:</strong> <?php echo htmlspecialchars($cliente['email']); ?></p>
                                                            <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($cliente['telefono'] ?: 'No especificado'); ?></p>
                                                            <p><strong>Estado:</strong> 
                                                                <?php if ($cliente['activo']): ?>
                                                                    <span class="badge bg-success">Activo</span>
                                                                <?php else: ?>
                                                                    <span class="badge bg-danger">Inactivo</span>
                                                                <?php endif; ?>
                                                            </p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <h6>Dirección</h6>
                                                            <p><strong>Dirección:</strong> <?php echo htmlspecialchars($cliente['direccion'] ?: 'No especificada'); ?></p>
                                                            <p><strong>Ciudad:</strong> <?php echo htmlspecialchars($cliente['ciudad'] ?: 'No especificada'); ?></p>
                                                            <p><strong>Provincia:</strong> <?php echo htmlspecialchars($cliente['provincia'] ?: 'No especificada'); ?></p>
                                                            <p><strong>Código Postal:</strong> <?php echo htmlspecialchars($cliente['codigo_postal'] ?: 'No especificado'); ?></p>
                                                        </div>
                                                    </div>
                                                    
                                                    <hr>
                                                    
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <h6>Estadísticas</h6>
                                                            <p><strong>Total Pedidos:</strong> <?php echo $cliente['total_pedidos'] ?: '0'; ?></p>
                                                            <p><strong>Total Gastado:</strong> 
                                                                <?php if ($cliente['total_gastado']): ?>
                                                                    $<?php echo number_format($cliente['total_gastado'], 2, ',', '.'); ?>
                                                                <?php else: ?>
                                                                    Sin compras
                                                                <?php endif; ?>
                                                            </p>
                                                            <p><strong>Última Compra:</strong> 
                                                                <?php if ($cliente['ultima_compra']): ?>
                                                                    <?php echo date('d/m/Y H:i', strtotime($cliente['ultima_compra'])); ?>
                                                                <?php else: ?>
                                                                    Nunca
                                                                <?php endif; ?>
                                                            </p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <h6>Información de Cuenta</h6>
                                                            <p><strong>Fecha de Registro:</strong> <?php echo date('d/m/Y H:i', strtotime($cliente['fecha_registro'])); ?></p>
                                                            <p><strong>Último Acceso:</strong> 
                                                                <?php if ($cliente['ultimo_acceso']): ?>
                                                                    <?php echo date('d/m/Y H:i', strtotime($cliente['ultimo_acceso'])); ?>
                                                                <?php else: ?>
                                                                    Nunca
                                                                <?php endif; ?>
                                                            </p>
                                                            <p><strong>Verificado:</strong> 
                                                                <?php if ($cliente['verificado']): ?>
                                                                    <span class="badge bg-success">Sí</span>
                                                                <?php else: ?>
                                                                    <span class="badge bg-warning">No</span>
                                                                <?php endif; ?>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                                    <a href="admin_pedidos.php?cliente_id=<?php echo $cliente['id']; ?>" class="btn btn-primary">
                                                        <i class="bi bi-cart me-1"></i> Ver Pedidos
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                                        <p class="mt-2 text-muted">No se encontraron clientes</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Paginación -->
        <?php if ($total_paginas > 1): ?>
            <div class="pagination-container">
                <nav aria-label="Paginación de clientes">
                    <ul class="pagination">
                        <?php if ($pagina > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['pagina' => $pagina - 1])); ?>">
                                    <i class="bi bi-chevron-left"></i> Anterior
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <?php for ($i = max(1, $pagina - 2); $i <= min($total_paginas, $pagina + 2); $i++): ?>
                            <li class="page-item <?php echo $i === $pagina ? 'active' : ''; ?>">
                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['pagina' => $i])); ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($pagina < $total_paginas): ?>
                            <li class="page-item">
                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['pagina' => $pagina + 1])); ?>">
                                    Siguiente <i class="bi bi-chevron-right"></i>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
