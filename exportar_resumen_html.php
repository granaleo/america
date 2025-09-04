<?php
// Exportar resumen ejecutivo usando HTML (compatible con todas las versiones de PHP)
require_once 'conexion.php';

// Obtener parámetros de filtro
$fecha_inicio = $_GET['fecha_inicio'] ?? '';
$fecha_fin = $_GET['fecha_fin'] ?? '';
$estado_filtro = $_GET['estado'] ?? '';
$metodo_pago_filtro = $_GET['metodo_pago'] ?? '';
$busqueda_cliente = $_GET['busqueda'] ?? '';

// Construir consulta con filtros
$where_conditions = ["1=1"];
$params = [];
$types = "";

if (!empty($fecha_inicio)) {
    $where_conditions[] = "fecha_pedido >= ?";
    $params[] = $fecha_inicio . ' 00:00:00';
    $types .= "s";
}

if (!empty($fecha_fin)) {
    $where_conditions[] = "fecha_pedido <= ?";
    $params[] = $fecha_fin . ' 23:59:59';
    $types .= "s";
}

if (!empty($estado_filtro)) {
    if ($estado_filtro === 'entregado') {
        $where_conditions[] = "entregado = 1";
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

try {
    $conexion = obtenerConexion();
    $mysqli = $conexion->getConexion();
    
    // Consulta para estadísticas generales
    $sql_stats = "SELECT 
        COUNT(*) as total_pedidos,
        SUM(CASE WHEN estado = 'pendiente' THEN 1 ELSE 0 END) as pendientes,
        SUM(CASE WHEN estado = 'en_proceso' THEN 1 ELSE 0 END) as en_proceso,
        SUM(CASE WHEN estado = 'completado' THEN 1 ELSE 0 END) as completados,
        SUM(CASE WHEN estado = 'cancelado' THEN 1 ELSE 0 END) as cancelados,
        SUM(CASE WHEN entregado = 1 THEN 1 ELSE 0 END) as entregados,
        SUM(total) as total_ventas,
        AVG(total) as promedio_venta,
        MIN(total) as venta_minima,
        MAX(total) as venta_maxima
    FROM pedidos 
    WHERE $where_clause";
    
    $stmt_stats = $mysqli->prepare($sql_stats);
    if ($types) {
        $stmt_stats->bind_param($types, ...$params);
    }
    $stmt_stats->execute();
    $stats = $stmt_stats->get_result()->fetch_assoc();
    
    // Consulta para métodos de pago
    $sql_metodos = "SELECT 
        metodo_pago,
        COUNT(*) as cantidad,
        SUM(total) as total_metodo
    FROM pedidos 
    WHERE $where_clause
    GROUP BY metodo_pago
    ORDER BY total_metodo DESC";
    
    $stmt_metodos = $mysqli->prepare($sql_metodos);
    if ($types) {
        $stmt_metodos->bind_param($types, ...$params);
    }
    $stmt_metodos->execute();
    $metodos_result = $stmt_metodos->get_result();
    
    // Consulta para ciudades
    $sql_ciudades = "SELECT 
        ciudad,
        COUNT(*) as cantidad,
        SUM(total) as total_ciudad
    FROM pedidos 
    WHERE $where_clause
    GROUP BY ciudad
    ORDER BY total_ciudad DESC
    LIMIT 10";
    
    $stmt_ciudades = $mysqli->prepare($sql_ciudades);
    if ($types) {
        $stmt_ciudades->bind_param($types, ...$params);
    }
    $stmt_ciudades->execute();
    $ciudades_result = $stmt_ciudades->get_result();
    
    // Preparar texto de filtros
    $filtros_texto = [];
    if ($fecha_inicio) $filtros_texto[] = "Desde: " . date('d/m/Y', strtotime($fecha_inicio));
    if ($fecha_fin) $filtros_texto[] = "Hasta: " . date('d/m/Y', strtotime($fecha_fin));
    if ($estado_filtro && $estado_filtro !== 'entregado') $filtros_texto[] = "Estado: " . ucfirst($estado_filtro);
    if ($estado_filtro === 'entregado') $filtros_texto[] = "Entregados: Sí";
    if ($metodo_pago_filtro) $filtros_texto[] = "Método: " . $metodo_pago_filtro;
    if ($busqueda_cliente) $filtros_texto[] = "Cliente: " . $busqueda_cliente;
    
    $filtros_str = !empty($filtros_texto) ? "Filtros: " . implode(" | ", $filtros_texto) : "Todos los pedidos";
    
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
} finally {
    if (isset($stmt_stats)) $stmt_stats->close();
    if (isset($stmt_metodos)) $stmt_metodos->close();
    if (isset($stmt_ciudades)) $stmt_ciudades->close();
    if (isset($conexion)) $conexion->cerrarConexion();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resumen Ejecutivo - América Computación</title>
    <style>
        @media print {
            body { margin: 0; }
            .no-print { display: none !important; }
            .page-break { page-break-before: always; }
        }
        
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            font-size: 12px;
            line-height: 1.4;
            background-color: #f8f9fa;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #007bff;
            padding-bottom: 20px;
        }
        
        .header h1 {
            margin: 0;
            color: #007bff;
            font-size: 28px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .header h2 {
            margin: 10px 0 0 0;
            color: #666;
            font-size: 20px;
            font-weight: normal;
        }
        
        .filtros {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,123,255,0.3);
        }
        
        .filtros h3 {
            margin: 0 0 15px 0;
            font-size: 18px;
        }
        
        .filtros p {
            margin: 8px 0;
            font-size: 14px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-left: 5px solid #007bff;
            text-align: center;
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card h4 {
            margin: 0 0 15px 0;
            color: #007bff;
            font-size: 16px;
            text-transform: uppercase;
        }
        
        .stat-value {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }
        
        .stat-description {
            color: #666;
            font-size: 12px;
        }
        
        .section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .section h3 {
            margin: 0 0 20px 0;
            color: #007bff;
            font-size: 20px;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 10px;
        }
        
        .table-container {
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        th, td {
            border: 1px solid #dee2e6;
            padding: 12px;
            text-align: left;
        }
        
        th {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            font-weight: bold;
            text-align: center;
        }
        
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        tr:hover {
            background-color: #e9ecef;
        }
        
        .print-button {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 16px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,123,255,0.3);
            transition: all 0.3s ease;
        }
        
        .print-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,123,255,0.4);
        }
        
        .metric-highlight {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .metric-highlight h4 {
            margin: 0 0 10px 0;
            font-size: 18px;
        }
        
        .metric-highlight .value {
            font-size: 32px;
            font-weight: bold;
        }
        
        .chart-placeholder {
            background: #f8f9fa;
            border: 2px dashed #dee2e6;
            padding: 40px;
            text-align: center;
            border-radius: 10px;
            margin: 20px 0;
        }
        
        .chart-placeholder h4 {
            color: #6c757d;
            margin: 0;
        }
        
        .status-indicator {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 8px;
        }
        
        .status-pendiente { background-color: #dc3545; }
        .status-en_proceso { background-color: #ffc107; }
        .status-completado { background-color: #28a745; }
        .status-cancelado { background-color: #6c757d; }
        .status-entregado { background-color: #20c997; }
    </style>
</head>
<body>
    <div class="container">
        <div class="no-print">
            <button class="print-button" onclick="window.print()">
                🖨️ Imprimir / Guardar como PDF
            </button>
            <p style="text-align: center; color: #666; margin-bottom: 30px;">
                <strong>Instrucciones:</strong> Haz clic en el botón para imprimir o usar "Guardar como PDF" en tu navegador.
            </p>
        </div>
        
        <div class="header">
            <h1>Resumen Ejecutivo de Pedidos</h1>
            <h2>AMÉRICA COMPUTACIÓN</h2>
        </div>
        
        <div class="filtros">
            <h3>📊 Información del Reporte</h3>
            <p><strong><?php echo $filtros_str; ?></strong></p>
            <p>Generado el: <?php echo date('d/m/Y H:i:s'); ?></p>
            <p>Período analizado: <?php echo $fecha_inicio ? date('d/m/Y', strtotime($fecha_inicio)) : 'Inicio' ?> - <?php echo $fecha_fin ? date('d/m/Y', strtotime($fecha_fin)) : 'Actual' ?></p>
        </div>
        
        <div class="metric-highlight">
            <h4>🎯 Resumen General</h4>
            <div class="value">$<?php echo number_format($stats['total_ventas'], 2, ',', '.'); ?></div>
            <p>Total de ventas en <?php echo number_format($stats['total_pedidos'], 0, ',', '.'); ?> pedidos</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h4>📦 Total Pedidos</h4>
                <div class="stat-value"><?php echo number_format($stats['total_pedidos'], 0, ',', '.'); ?></div>
                <div class="stat-description">Pedidos procesados</div>
            </div>
            
            <div class="stat-card">
                <h4>💰 Promedio por Pedido</h4>
                <div class="stat-value">$<?php echo number_format($stats['promedio_venta'], 2, ',', '.'); ?></div>
                <div class="stat-description">Valor promedio</div>
            </div>
            
            <div class="stat-card">
                <h4>📈 Venta Máxima</h4>
                <div class="stat-value">$<?php echo number_format($stats['venta_maxima'], 2, ',', '.'); ?></div>
                <div class="stat-description">Pedido más alto</div>
            </div>
            
            <div class="stat-card">
                <h4>📉 Venta Mínima</h4>
                <div class="stat-value">$<?php echo number_format($stats['venta_minima'], 2, ',', '.'); ?></div>
                <div class="stat-description">Pedido más bajo</div>
            </div>
        </div>
        
        <div class="section">
            <h3>📊 Estados de Pedidos</h3>
            <div class="stats-grid">
                <div class="stat-card">
                    <h4><span class="status-indicator status-pendiente"></span>Pendientes</h4>
                    <div class="stat-value"><?php echo number_format($stats['pendientes'], 0, ',', '.'); ?></div>
                    <div class="stat-description">Esperando procesamiento</div>
                </div>
                
                <div class="stat-card">
                    <h4><span class="status-indicator status-en_proceso"></span>En Proceso</h4>
                    <div class="stat-value"><?php echo number_format($stats['en_proceso'], 0, ',', '.'); ?></div>
                    <div class="stat-description">En preparación</div>
                </div>
                
                <div class="stat-card">
                    <h4><span class="status-indicator status-completado"></span>Completados</h4>
                    <div class="stat-value"><?php echo number_format($stats['completados'], 0, ',', '.'); ?></div>
                    <div class="stat-description">Listos para entrega</div>
                </div>
                
                <div class="stat-card">
                    <h4><span class="status-indicator status-entregado"></span>Entregados</h4>
                    <div class="stat-value"><?php echo number_format($stats['entregados'], 0, ',', '.'); ?></div>
                    <div class="stat-description">Entregados al cliente</div>
                </div>
                
                <div class="stat-card">
                    <h4><span class="status-indicator status-cancelado"></span>Cancelados</h4>
                    <div class="stat-value"><?php echo number_format($stats['cancelados'], 0, ',', '.'); ?></div>
                    <div class="stat-description">Pedidos cancelados</div>
                </div>
            </div>
        </div>
        
        <div class="section">
            <h3>💳 Métodos de Pago</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Método de Pago</th>
                            <th>Cantidad de Pedidos</th>
                            <th>Total Facturado</th>
                            <th>Porcentaje</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $metodos_result->data_seek(0);
                        while ($metodo = $metodos_result->fetch_assoc()): 
                            $porcentaje = $stats['total_ventas'] > 0 ? ($metodo['total_metodo'] / $stats['total_ventas']) * 100 : 0;
                        ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($metodo['metodo_pago']); ?></strong></td>
                            <td style="text-align: center;"><?php echo number_format($metodo['cantidad'], 0, ',', '.'); ?></td>
                            <td style="text-align: right; font-weight: bold;">$<?php echo number_format($metodo['total_metodo'], 2, ',', '.'); ?></td>
                            <td style="text-align: center;"><?php echo number_format($porcentaje, 1, ',', '.'); ?>%</td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="section">
            <h3>🏙️ Top 10 Ciudades</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Ciudad</th>
                            <th>Cantidad de Pedidos</th>
                            <th>Total Facturado</th>
                            <th>Promedio por Pedido</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $ciudades_result->data_seek(0);
                        while ($ciudad = $ciudades_result->fetch_assoc()): 
                            $promedio = $ciudad['cantidad'] > 0 ? $ciudad['total_ciudad'] / $ciudad['cantidad'] : 0;
                        ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($ciudad['ciudad']); ?></strong></td>
                            <td style="text-align: center;"><?php echo number_format($ciudad['cantidad'], 0, ',', '.'); ?></td>
                            <td style="text-align: right; font-weight: bold;">$<?php echo number_format($ciudad['total_ciudad'], 2, ',', '.'); ?></td>
                            <td style="text-align: right;">$<?php echo number_format($promedio, 2, ',', '.'); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="chart-placeholder">
            <h4>📈 Gráficos y Análisis Visual</h4>
            <p>Los gráficos se pueden generar usando herramientas como Excel, Google Sheets o software de BI</p>
        </div>
        
        <div class="no-print" style="margin-top: 30px; text-align: center; color: #666;">
            <p><strong>Reporte generado automáticamente</strong></p>
            <p>América Computación - Sistema de Gestión de Pedidos</p>
            <p>Fecha de generación: <?php echo date('d/m/Y H:i:s'); ?></p>
        </div>
    </div>
    
    <script>
        // Auto-print después de 1 segundo si se solicita
        setTimeout(function() {
            if (window.location.search.includes('autoprint=1')) {
                window.print();
            }
        }, 1000);
    </script>
</body>
</html>
