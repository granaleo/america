<?php
require_once 'conexion.php';
session_start();

// Conectar a la base de datos usando la conexión universal
$conexion = new Conexion();
$mysqli = $conexion->getConexion();

// Verificar conexión
if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

// Obtener parámetros de filtro
$fecha_inicio = isset($_GET['fecha_inicio']) ? $_GET['fecha_inicio'] : date('Y-m-d', strtotime('-30 days'));
$fecha_fin = isset($_GET['fecha_fin']) ? $_GET['fecha_fin'] : date('Y-m-d');
$estado_filtro = isset($_GET['estado']) ? $_GET['estado'] : '';
$metodo_pago_filtro = isset($_GET['metodo_pago']) ? $_GET['metodo_pago'] : '';
$busqueda_cliente = isset($_GET['busqueda']) ? $_GET['busqueda'] : '';

// Construir consulta con filtros
$where_conditions = ["DATE(fecha_pedido) BETWEEN ? AND ?"];
$params = [$fecha_inicio, $fecha_fin];
$types = "ss";

if (!empty($estado_filtro)) {
    // Manejo especial para el filtro de entregados
    if ($estado_filtro === 'entregado') {
        $where_conditions[] = "entregado = 1";
        // No agregar parámetro para este caso especial
    } else {
        $where_conditions[] = "estado = ?";
        $params[] = $estado_filtro;
        $types .= "s";
    }
}

if (!empty($metodo_pago_filtro)) {
    $where_conditions[] = "metodo_pago = ?";
    $params[] = $metodo_pago_filtro;
    $types .= "s";
}

if (!empty($busqueda_cliente)) {
    $where_conditions[] = "(nombre LIKE ? OR email LIKE ?)";
    $busqueda_param = "%$busqueda_cliente%";
    $params[] = $busqueda_param;
    $params[] = $busqueda_param;
    $types .= "ss";
}

$where_clause = implode(" AND ", $where_conditions);

// Consulta para estadísticas
$sql_stats = "SELECT 
    COUNT(*) as total_pedidos,
    SUM(CASE WHEN estado = 'pendiente' THEN 1 ELSE 0 END) as pendientes,
    SUM(CASE WHEN estado = 'en_proceso' THEN 1 ELSE 0 END) as en_proceso,
    SUM(CASE WHEN estado = 'completado' THEN 1 ELSE 0 END) as completados,
    SUM(CASE WHEN estado = 'cancelado' THEN 1 ELSE 0 END) as cancelados,
    SUM(CASE WHEN entregado = 1 THEN 1 ELSE 0 END) as entregados,
    SUM(total) as total_ventas
FROM pedidos 
WHERE $where_clause";

$stmt_stats = $mysqli->prepare($sql_stats);
$stmt_stats->bind_param($types, ...$params);
$stmt_stats->execute();
$stats = $stmt_stats->get_result()->fetch_assoc();

// Consulta para los pedidos
$sql = "SELECT * FROM pedidos WHERE $where_clause ORDER BY fecha_pedido DESC";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$resultado = $stmt->get_result();

// Obtener métodos de pago únicos para el filtro
$sql_metodos = "SELECT DISTINCT metodo_pago FROM pedidos WHERE metodo_pago IS NOT NULL AND metodo_pago != '' ORDER BY metodo_pago";
$result_metodos = $mysqli->query($sql_metodos);
$metodos_pago = [];
while ($row = $result_metodos->fetch_assoc()) {
    $metodos_pago[] = $row['metodo_pago'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administración de Pedidos - América Computación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .pedido-row {
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .pedido-row:hover {
            background-color: #f8f9fa;
        }
        .estado-badge {
            font-size: 0.8em;
            padding: 0.35em 0.65em;
        }
        .modal-lg {
            max-width: 800px;
        }
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        .stats-card:active {
            transform: translateY(-2px);
        }
        .stats-card .card-body {
            padding: 1.5rem;
        }
        .stats-number {
            font-size: 2rem;
            font-weight: bold;
        }
        .stats-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        .stats-card:hover::before {
            left: 100%;
        }
        .stats-card.active {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
        }
        .stats-card.active::after {
            content: '✓';
            position: absolute;
            top: 10px;
            right: 15px;
            background: rgba(255,255,255,0.9);
            color: #28a745;
            width: 25px;
            height: 25px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
        }
        .filter-section {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        .navbar-brand {
            font-weight: bold;
        }
        .table th {
            background-color: #f8f9fa;
            border-top: none;
        }
    </style>
</head>
<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="admin.php">
                <i class="bi bi-cart-check me-2"></i>
                Administración de Pedidos
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="admin.php">
                    <i class="bi bi-arrow-left me-1"></i>
                    Volver al Panel
                </a>
                <a class="nav-link" href="index.php">
                    <i class="bi bi-house me-1"></i>
                    Inicio
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <!-- Estadísticas -->
        <div class="row mb-4">
            <div class="col-md-2">
                <div class="stats-card" onclick="filtrarPorEstado('todos')" style="cursor: pointer;" title="Mostrar todos los pedidos">
                    <div class="card-body text-center">
                        <i class="bi bi-cart-check mb-2" style="font-size: 2rem;"></i>
                        <div class="stats-number"><?php echo $stats['total_pedidos']; ?></div>
                        <div>Total Pedidos</div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="stats-card" onclick="filtrarPorEstado('pendiente')" style="cursor: pointer;" title="Filtrar por pedidos pendientes">
                    <div class="card-body text-center">
                        <i class="bi bi-clock-history mb-2" style="font-size: 2rem;"></i>
                        <div class="stats-number"><?php echo $stats['pendientes']; ?></div>
                        <div>Pendientes</div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="stats-card" onclick="filtrarPorEstado('en_proceso')" style="cursor: pointer;" title="Filtrar por pedidos en proceso">
                    <div class="card-body text-center">
                        <i class="bi bi-gear-fill mb-2" style="font-size: 2rem;"></i>
                        <div class="stats-number"><?php echo $stats['en_proceso']; ?></div>
                        <div>En Proceso</div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="stats-card" onclick="filtrarPorEstado('completado')" style="cursor: pointer;" title="Filtrar por pedidos completados">
                    <div class="card-body text-center">
                        <i class="bi bi-check-circle mb-2" style="font-size: 2rem;"></i>
                        <div class="stats-number"><?php echo $stats['completados']; ?></div>
                        <div>Completados</div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="stats-card" onclick="filtrarPorEstado('entregado')" style="cursor: pointer;" title="Filtrar por pedidos entregados">
                    <div class="card-body text-center">
                        <i class="bi bi-truck mb-2" style="font-size: 2rem;"></i>
                        <div class="stats-number"><?php echo $stats['entregados']; ?></div>
                        <div>Entregados</div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="stats-card">
                    <div class="card-body text-center">
                        <i class="bi bi-currency-dollar mb-2" style="font-size: 2rem;"></i>
                        <div class="stats-number">$<?php echo number_format($stats['total_ventas'], 0, ',', '.'); ?></div>
                        <div>Total Ventas</div>
                    </div>
                </div>
            </div>
            
        </div>

        <!-- Información sobre Estados -->
        <div class="alert alert-light border-info mb-3" role="alert">
            <div class="row">
                <div class="col-md-6">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        <strong>Completado:</strong> Pedido preparado y listo para entrega
                    </small>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">
                        <i class="bi bi-truck me-1"></i>
                        <strong>Entregado:</strong> Pedido que ya fue entregado al cliente
                    </small>
                </div>
            </div>
        </div>

        <!-- Indicador de Filtro Activo -->
        <?php if ($estado_filtro): ?>
        <div class="alert alert-info alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-funnel-fill me-2"></i>
            <strong>Filtro activo:</strong> 
            <?php 
            switch($estado_filtro) {
                case 'pendiente': echo 'Pedidos Pendientes'; break;
                case 'en_proceso': echo 'Pedidos En Proceso'; break;
                case 'completado': echo 'Pedidos Completados'; break;
                case 'cancelado': echo 'Pedidos Cancelados'; break;
                case 'entregado': echo 'Pedidos Entregados'; break;
                default: echo ucfirst($estado_filtro);
            }
            ?>
            <a href="admin_pedidos.php" class="btn btn-sm btn-outline-info ms-2">
                <i class="bi bi-x-circle me-1"></i>Limpiar Filtro
            </a>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <!-- Filtros -->
        <div class="filter-section">
            <div class="card-body">
                <h5 class="mb-3"><i class="bi bi-funnel me-2"></i>Filtros de Búsqueda</h5>
                <form method="GET" class="row g-3">
                    <div class="col-md-2">
                        <label for="fecha_inicio" class="form-label">Fecha Inicio</label>
                        <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" 
                               value="<?php echo $fecha_inicio; ?>">
                    </div>
                    <div class="col-md-2">
                        <label for="fecha_fin" class="form-label">Fecha Fin</label>
                        <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" 
                               value="<?php echo $fecha_fin; ?>">
                    </div>
                    <div class="col-md-2">
                        <label for="estado" class="form-label">Estado</label>
                        <select class="form-select" id="estado" name="estado">
                            <option value="">Todos los estados</option>
                            <option value="pendiente" <?php echo $estado_filtro === 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                            <option value="en_proceso" <?php echo $estado_filtro === 'en_proceso' ? 'selected' : ''; ?>>En Proceso</option>
                            <option value="completado" <?php echo $estado_filtro === 'completado' ? 'selected' : ''; ?>>Completado</option>
                            <option value="cancelado" <?php echo $estado_filtro === 'cancelado' ? 'selected' : ''; ?>>Cancelado</option>
                            <option value="entregado" <?php echo $estado_filtro === 'entregado' ? 'selected' : ''; ?>>Entregados</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="metodo_pago" class="form-label">Método Pago</label>
                        <select class="form-select" id="metodo_pago" name="metodo_pago">
                            <option value="">Todos los métodos</option>
                            <?php foreach ($metodos_pago as $metodo): ?>
                                <option value="<?php echo htmlspecialchars($metodo); ?>" 
                                        <?php echo $metodo_pago_filtro === $metodo ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($metodo); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="busqueda" class="form-label">Buscar Cliente</label>
                        <input type="text" class="form-control" id="busqueda" name="busqueda" 
                               placeholder="Nombre o email" value="<?php echo htmlspecialchars($busqueda_cliente); ?>">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="bi bi-search"></i> Filtrar
                        </button>
                        <a href="admin_pedidos.php" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-clockwise"></i>
                        </a>
                    </div>
                </form>
                
                <!-- Botones de Exportación -->
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-success" onclick="exportarExcel()">
                                <i class="bi bi-file-earmark-excel me-2"></i>Exportar a Excel
                            </button>
                            <button type="button" class="btn btn-danger" onclick="exportarPDF()">
                                <i class="bi bi-file-earmark-pdf me-2"></i>Exportar a PDF
                            </button>
                            <button type="button" class="btn btn-info" onclick="exportarResumen()">
                                <i class="bi bi-graph-up me-2"></i>Exportar Resumen
                            </button>
                        </div>
                        <small class="text-muted">
                            <i class="bi bi-info-circle me-1"></i>
                            La exportación incluirá solo los pedidos filtrados actualmente
                        </small>
                    </div>
                </div>
                </form>
            </div>
        </div>

        <!-- Tabla de pedidos -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i>Lista de Pedidos</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Fecha</th>
                                <th>Cliente</th>
                                <th>Contacto</th>
                                <th>Total</th>
                                <th>Método de Pago</th>
                                <th>Estado</th>
                                <th>Entregado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($resultado->num_rows > 0): ?>
                                <?php while ($pedido = $resultado->fetch_assoc()): ?>
                                    <tr class="pedido-row" data-bs-toggle="modal" data-bs-target="#pedidoModal" 
                                        data-pedido-id="<?php echo $pedido['id']; ?>">
                                        <td><strong>#<?php echo $pedido['id']; ?></strong></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])); ?></td>
                                        <td>
                                            <div><strong><?php echo htmlspecialchars($pedido['nombre']); ?></strong></div>
                                            <small class="text-muted"><?php echo htmlspecialchars($pedido['ciudad']); ?>, <?php echo htmlspecialchars($pedido['provincia']); ?></small>
                                        </td>
                                        <td>
                                            <div><i class="bi bi-envelope me-1"></i><?php echo htmlspecialchars($pedido['email']); ?></div>
                                            <div><i class="bi bi-telephone me-1"></i><?php echo htmlspecialchars($pedido['telefono']); ?></div>
                                        </td>
                                        <td><strong>$<?php echo number_format($pedido['total'], 2, ',', '.'); ?></strong></td>
                                        <td>
                                            <span class="badge bg-info"><?php echo htmlspecialchars($pedido['metodo_pago']); ?></span>
                                        </td>
                                        <td>
                                            <span class="badge estado-badge bg-<?php 
                                                switch($pedido['estado']) {
                                                    case 'pendiente':
                                                        echo 'warning';
                                                        break;
                                                    case 'en_proceso':
                                                        echo 'info';
                                                        break;
                                                    case 'completado':
                                                        echo 'success';
                                                        break;
                                                    case 'cancelado':
                                                        echo 'danger';
                                                        break;
                                                    default:
                                                        echo 'secondary';
                                                }
                                            ?>">
                                                <?php echo ucfirst($pedido['estado']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($pedido['entregado']): ?>
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle-fill me-1"></i>Entregado
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">
                                                    <i class="bi bi-x-circle-fill me-1"></i>NO
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" onclick="event.stopPropagation(); cargarDetallePedido(<?php echo $pedido['id']; ?>)">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                        <div class="mt-2">No se encontraron pedidos con los filtros aplicados</div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Detalle del Pedido -->
    <div class="modal fade" id="pedidoModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-cart-check me-2"></i>
                        Detalle del Pedido #<span id="modalPedidoId"></span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6><i class="bi bi-person me-2"></i>Información del Cliente</h6>
                            <p class="mb-1"><strong>Nombre:</strong> <span id="modalClienteNombre"></span></p>
                            <p class="mb-1"><strong>Email:</strong> <span id="modalClienteEmail"></span></p>
                            <p class="mb-1"><strong>Teléfono:</strong> <span id="modalClienteTelefono"></span></p>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="bi bi-geo-alt me-2"></i>Dirección de Entrega</h6>
                            <p class="mb-1"><span id="modalClienteDireccion"></span></p>
                            <p class="mb-1"><span id="modalClienteCiudad"></span></p>
                            <p class="mb-1"><span id="modalClienteCP"></span></p>
                        </div>
                    </div>

                    <h6><i class="bi bi-box-seam me-2"></i>Productos</h6>
                    <div class="table-responsive mb-4">
                        <table class="table table-sm table-striped">
                            <thead class="table-light">
                                <tr>
                                    <th>Código</th>
                                    <th>Descripción</th>
                                    <th>Cantidad</th>
                                    <th>Precio</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="modalProductos">
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="4" class="text-end"><strong>Total:</strong></td>
                                    <td><strong id="modalTotal"></strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="bi bi-gear me-2"></i>Estado del Pedido</h6>
                            <select class="form-select" id="modalEstado">
                                <option value="pendiente">Pendiente</option>
                                <option value="en_proceso">En Proceso</option>
                                <option value="completado">Completado</option>
                                <option value="cancelado">Cancelado</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="bi bi-check-circle me-2"></i>Entregado</h6>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="modalEntregado">
                                <label class="form-check-label" for="modalEntregado">Marcar como entregado</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>Cerrar
                    </button>
                    <button type="button" class="btn btn-primary" id="guardarCambios">
                        <i class="bi bi-check-circle me-1"></i>Guardar Cambios
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const pedidoModal = document.getElementById('pedidoModal');
            
            // Evento cuando se abre el modal
            pedidoModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const pedidoId = button.getAttribute('data-pedido-id');
                console.log('Modal abriéndose para pedido:', pedidoId);
                
                if (pedidoId) {
                    // Cargar datos cuando se abre el modal
                    setTimeout(() => {
                        cargarDetallePedido(pedidoId);
                    }, 100);
                }
            });
            
            // Función para cargar el detalle del pedido
            window.cargarDetallePedido = function(pedidoId) {
                console.log('Cargando detalles del pedido:', pedidoId);
                
                // Mostrar indicador de carga
                document.getElementById('modalPedidoId').textContent = 'Cargando...';
                document.getElementById('modalClienteNombre').textContent = 'Cargando...';
                document.getElementById('modalClienteEmail').textContent = 'Cargando...';
                document.getElementById('modalClienteTelefono').textContent = 'Cargando...';
                document.getElementById('modalClienteDireccion').textContent = 'Cargando...';
                document.getElementById('modalClienteCiudad').textContent = 'Cargando...';
                document.getElementById('modalClienteCP').textContent = 'Cargando...';
                document.getElementById('modalTotal').textContent = 'Cargando...';
                
                // Limpiar tabla de productos
                document.getElementById('modalProductos').innerHTML = '<tr><td colspan="5" class="text-center">Cargando...</td></tr>';
                
                fetch(`obtener_pedido.php?id=${pedidoId}`)
                    .then(response => {
                        console.log('Respuesta del servidor:', response);
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('Datos recibidos:', data);
                        
                        if (data.error) {
                            throw new Error(data.error);
                        }
                        
                        if (!data.pedido) {
                            throw new Error('No se recibieron datos del pedido');
                        }
                        
                        // Actualizar información del modal
                        document.getElementById('modalPedidoId').textContent = data.pedido.id;
                        document.getElementById('modalClienteNombre').textContent = data.pedido.nombre || 'No disponible';
                        document.getElementById('modalClienteEmail').textContent = data.pedido.email || 'No disponible';
                        document.getElementById('modalClienteTelefono').textContent = data.pedido.telefono || 'No disponible';
                        document.getElementById('modalClienteDireccion').textContent = data.pedido.direccion || 'No disponible';
                        document.getElementById('modalClienteCiudad').textContent = data.pedido.ciudad || 'No disponible';
                        document.getElementById('modalClienteCP').textContent = data.pedido.codigo_postal || 'No disponible';
                        document.getElementById('modalEstado').value = data.pedido.estado || 'pendiente';
                        document.getElementById('modalEntregado').checked = (data.pedido.entregado == 1);
                        document.getElementById('modalTotal').textContent = `$${parseFloat(data.pedido.total || 0).toLocaleString('es-AR', {minimumFractionDigits: 2})}`;

                        // Limpiar y llenar tabla de productos
                        const tbody = document.getElementById('modalProductos');
                        tbody.innerHTML = '';
                        
                        if (data.detalles && data.detalles.length > 0) {
                            data.detalles.forEach(detalle => {
                                tbody.innerHTML += `
                                    <tr>
                                        <td><code>${detalle.producto_id || 'N/A'}</code></td>
                                        <td>${detalle.descripcion || 'Sin descripción'}</td>
                                        <td><span class="badge bg-secondary">${detalle.cantidad || 0}</span></td>
                                        <td>$${parseFloat(detalle.precio || 0).toLocaleString('es-AR', {minimumFractionDigits: 2})}</td>
                                        <td><strong>$${parseFloat((detalle.precio || 0) * (detalle.cantidad || 0)).toLocaleString('es-AR', {minimumFractionDigits: 2})}</strong></td>
                                    </tr>
                                `;
                            });
                        } else {
                            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">No hay productos en este pedido</td></tr>';
                        }
                        
                        console.log('Modal actualizado exitosamente');
                    })
                    .catch(error => {
                        console.error('Error al cargar detalles:', error);
                        
                        // Mostrar mensaje de error en el modal
                        document.getElementById('modalPedidoId').textContent = 'Error';
                        document.getElementById('modalClienteNombre').textContent = 'Error al cargar';
                        document.getElementById('modalClienteEmail').textContent = 'Error al cargar';
                        document.getElementById('modalClienteTelefono').textContent = 'Error al cargar';
                        document.getElementById('modalClienteDireccion').textContent = 'Error al cargar';
                        document.getElementById('modalClienteCiudad').textContent = 'Error al cargar';
                        document.getElementById('modalClienteCP').textContent = 'Error al cargar';
                        document.getElementById('modalTotal').textContent = 'Error al cargar';
                        document.getElementById('modalProductos').innerHTML = '<tr><td colspan="5" class="text-center text-danger">Error al cargar los productos</td></tr>';
                        
                        alert('Error al cargar los detalles del pedido: ' + error.message);
                    });
            };

            // Manejar cambios en el checkbox de entregado
            document.getElementById('modalEntregado').addEventListener('change', function() {
                if (this.checked) {
                    document.getElementById('modalEstado').value = 'completado';
                }
            });

            // Manejar cambios en el estado
            document.getElementById('modalEstado').addEventListener('change', function() {
                if (this.value === 'completado') {
                    document.getElementById('modalEntregado').checked = true;
                }
            });

            // Función para filtrar por estado al hacer clic en los cuadros de estadísticas
            window.filtrarPorEstado = function(estado) {
                console.log('Filtrando por estado:', estado);
                
                // Mostrar mensaje informativo
                let mensaje = '';
                switch(estado) {
                    case 'todos':
                        mensaje = 'Mostrando todos los pedidos';
                        break;
                    case 'pendiente':
                        mensaje = 'Filtrando por pedidos pendientes';
                        break;
                    case 'en_proceso':
                        mensaje = 'Filtrando por pedidos en proceso';
                        break;
                    case 'completado':
                        mensaje = 'Filtrando por pedidos completados';
                        break;
                    case 'entregado':
                        mensaje = 'Filtrando por pedidos entregados';
                        break;
                }
                
                // Mostrar notificación temporal
                const notificacion = document.createElement('div');
                notificacion.className = 'alert alert-info alert-dismissible fade show position-fixed';
                notificacion.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
                notificacion.innerHTML = `
                    <i class="bi bi-info-circle me-2"></i>
                    ${mensaje}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                document.body.appendChild(notificacion);
                
                // Remover notificación después de 3 segundos
                setTimeout(() => {
                    if (notificacion.parentNode) {
                        notificacion.remove();
                    }
                }, 3000);
                
                // Actualizar el select de estado
                if (estado === 'entregado') {
                    // Para entregados, usar un valor especial que el PHP pueda reconocer
                    document.getElementById('estado').value = 'entregado';
                } else {
                    document.getElementById('estado').value = estado === 'todos' ? '' : estado;
                }
                
                // Aplicar el filtro
                document.querySelector('form[method="GET"]').submit();
            };

            // Resaltar el cuadro de estadísticas correspondiente al filtro activo
            document.addEventListener('DOMContentLoaded', function() {
                const estadoFiltro = '<?php echo $estado_filtro; ?>';
                if (estadoFiltro) {
                    // Encontrar y resaltar el cuadro correspondiente
                    const cuadros = document.querySelectorAll('.stats-card[onclick*="filtrarPorEstado"]');
                    cuadros.forEach(cuadro => {
                        if (cuadro.onclick.toString().includes(estadoFiltro)) {
                            cuadro.classList.add('active');
                        }
                    });
                }
            });

            // Función para exportar a Excel
            window.exportarExcel = function() {
                const form = document.querySelector('form[method="GET"]');
                const formData = new FormData(form);
                const params = new URLSearchParams(formData);
                
                // Mostrar indicador de carga
                const btn = event.target;
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Generando Excel...';
                btn.disabled = true;
                
                // Crear URL con parámetros de filtro (usar archivo con tabulaciones)
                const url = `exportar_excel_tab.php?${params.toString()}`;
                
                // Descargar archivo
                const link = document.createElement('a');
                link.href = url;
                link.download = `pedidos_${new Date().toISOString().split('T')[0]}.xls`;
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                
                // Restaurar botón
                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }, 2000);
            };

            // Función para exportar a PDF
            window.exportarPDF = function() {
                const form = document.querySelector('form[method="GET"]');
                const formData = new FormData(form);
                const params = new URLSearchParams(formData);
                
                // Mostrar indicador de carga
                const btn = event.target;
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Generando PDF...';
                btn.disabled = true;
                
                // Crear URL con parámetros de filtro
                const url = `exportar_pdf_html.php?${params.toString()}`;
                
                // Abrir en nueva ventana para descarga
                window.open(url, '_blank');
                
                // Restaurar botón
                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }, 2000);
            };

            // Función para exportar resumen
            window.exportarResumen = function() {
                const form = document.querySelector('form[method="GET"]');
                const formData = new FormData(form);
                const params = new URLSearchParams(formData);
                
                // Mostrar indicador de carga
                const btn = event.target;
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Generando Resumen...';
                btn.disabled = true;
                
                // Crear URL con parámetros de filtro
                const url = `exportar_resumen_html.php?${params.toString()}`;
                
                // Abrir en nueva ventana para descarga
                window.open(url, '_blank');
                
                // Restaurar botón
                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }, 2000);
            };

            // Manejar guardado de cambios
            document.getElementById('guardarCambios').addEventListener('click', function() {
                const pedidoId = document.getElementById('modalPedidoId').textContent;
                const estado = document.getElementById('modalEstado').value;
                const entregado = document.getElementById('modalEntregado').checked ? 1 : 0;

                // Mostrar indicador de carga
                this.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Guardando...';
                this.disabled = true;

                fetch('actualizar_pedido.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        id: pedidoId,
                        estado: estado,
                        entregado: entregado
                    })
                })
                .then(response => {
                    console.log('Respuesta del servidor:', response);
                    
                    // Verificar si la respuesta es exitosa
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    
                    // Verificar el tipo de contenido
                    const contentType = response.headers.get('content-type');
                    if (!contentType || !contentType.includes('application/json')) {
                        throw new Error('La respuesta del servidor no es JSON válido');
                    }
                    
                    return response.json();
                })
                .then(data => {
                    console.log('Datos recibidos:', data);
                    
                    if (data.success) {
                        // Mostrar mensaje de éxito con información adicional
                        const alertDiv = document.createElement('div');
                        alertDiv.className = 'alert alert-success alert-dismissible fade show';
                        alertDiv.innerHTML = `
                            <i class="bi bi-check-circle me-2"></i>
                            <strong>Pedido actualizado exitosamente</strong><br>
                            <small class="text-muted">
                                ${data.message || 'Pedido actualizado correctamente'}
                            </small>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        `;
                        
                        // Insertar el mensaje al inicio del contenedor principal de forma segura
                        const container = document.querySelector('.container-fluid');
                        if (container) {
                            container.insertBefore(alertDiv, container.firstChild);
                        }
                        
                        // Recargar la página después de un breve delay
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    } else {
                        console.error('Error del servidor:', data);
                        alert('Error al actualizar el pedido: ' + (data.error || 'Error desconocido'));
                    }
                })
                .catch(error => {
                    console.error('Error completo:', error);
                    
                    // Mostrar error más detallado
                    let mensajeError = 'Error de conexión al actualizar el pedido';
                    if (error.message.includes('JSON')) {
                        mensajeError = 'Error: La respuesta del servidor no es válida';
                    } else if (error.message.includes('HTTP')) {
                        mensajeError = 'Error del servidor: ' + error.message;
                    }
                    
                    alert(mensajeError + '\n\nRevisa la consola para más detalles.');
                })
                .finally(() => {
                    // Restaurar botón
                    this.innerHTML = '<i class="bi bi-check-circle me-1"></i>Guardar Cambios';
                    this.disabled = false;
                });
            });
        });
    </script>
</body>
</html> 