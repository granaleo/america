<?php
// Exportar pedidos a PDF usando HTML (compatible con todas las versiones de PHP)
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

// Consulta para obtener pedidos con filtros
$sql = "SELECT 
    p.id,
    p.fecha_pedido,
    p.nombre,
    p.email,
    p.telefono,
    p.direccion,
    p.ciudad,
    p.provincia,
    p.codigo_postal,
    p.metodo_pago,
    p.total,
    p.estado,
    p.entregado,
    COUNT(dp.id) as total_productos
FROM pedidos p
LEFT JOIN detalles_pedido dp ON p.id = dp.pedido_id
WHERE $where_clause
GROUP BY p.id
ORDER BY p.fecha_pedido DESC";

try {
    $conexion = obtenerConexion();
    $mysqli = $conexion->getConexion();
    
    $stmt = $mysqli->prepare($sql);
    if ($types) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    // Preparar datos para el HTML
    $pedidos = [];
    $total_general = 0;
    $total_pedidos = 0;
    
    while ($pedido = $resultado->fetch_assoc()) {
        $pedidos[] = $pedido;
        $total_general += $pedido['total'];
        $total_pedidos++;
    }
    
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
    if (isset($stmt)) $stmt->close();
    if (isset($conexion)) $conexion->cerrarConexion();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Pedidos - América Computación</title>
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
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        
        .header h1 {
            margin: 0;
            color: #333;
            font-size: 24px;
        }
        
        .header h2 {
            margin: 5px 0;
            color: #666;
            font-size: 18px;
        }
        
        .filtros {
            background-color: #f5f5f5;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            border-left: 4px solid #007bff;
        }
        
        .filtros p {
            margin: 5px 0;
            font-weight: bold;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 10px;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
        }
        
        th {
            background-color: #007bff;
            color: white;
            font-weight: bold;
            text-align: center;
        }
        
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .total-row {
            background-color: #ffd700 !important;
            font-weight: bold;
            text-align: center;
        }
        
        .total-row td {
            border: 2px solid #333;
        }
        
        .estado-pendiente { color: #dc3545; font-weight: bold; }
        .estado-en_proceso { color: #ffc107; font-weight: bold; }
        .estado-completado { color: #28a745; font-weight: bold; }
        .estado-cancelado { color: #6c757d; font-weight: bold; }
        
        .entregado-si { color: #28a745; font-weight: bold; }
        .entregado-no { color: #dc3545; }
        
        .print-button {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-bottom: 20px;
        }
        
        .print-button:hover {
            background-color: #0056b3;
        }
        
        .resumen {
            background-color: #e9ecef;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .resumen h3 {
            margin-top: 0;
            color: #495057;
        }
        
        .resumen-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .resumen-item {
            background-color: white;
            padding: 10px;
            border-radius: 5px;
            border-left: 4px solid #007bff;
        }
        
        .resumen-item strong {
            color: #007bff;
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button class="print-button" onclick="window.print()">
            🖨️ Imprimir / Guardar como PDF
        </button>
        <p><strong>Instrucciones:</strong> Haz clic en el botón para imprimir o usar "Guardar como PDF" en tu navegador.</p>
    </div>
    
    <div class="header">
        <h1>REPORTE DE PEDIDOS</h1>
        <h2>AMÉRICA COMPUTACIÓN</h2>
    </div>
    
    <div class="filtros">
        <p><?php echo $filtros_str; ?></p>
        <p>Generado el: <?php echo date('d/m/Y H:i:s'); ?></p>
        <p>Total de pedidos: <?php echo number_format($total_pedidos, 0, ',', '.'); ?></p>
    </div>
    
    <div class="resumen">
        <h3>📊 Resumen Ejecutivo</h3>
        <div class="resumen-grid">
            <div class="resumen-item">
                <strong>Total de Pedidos:</strong><br>
                <?php echo number_format($total_pedidos, 0, ',', '.'); ?>
            </div>
            <div class="resumen-item">
                <strong>Total de Ventas:</strong><br>
                $<?php echo number_format($total_general, 2, ',', '.'); ?>
            </div>
            <div class="resumen-item">
                <strong>Promedio por Pedido:</strong><br>
                $<?php echo $total_pedidos > 0 ? number_format($total_general / $total_pedidos, 2, ',', '.') : '0.00'; ?>
            </div>
            <div class="resumen-item">
                <strong>Fecha de Reporte:</strong><br>
                <?php echo date('d/m/Y'); ?>
            </div>
        </div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Dirección</th>
                <th>Ciudad</th>
                <th>Provincia</th>
                <th>CP</th>
                <th>Método Pago</th>
                <th>Total</th>
                <th>Estado</th>
                <th>Entregado</th>
                <th>Productos</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pedidos as $pedido): ?>
            <tr>
                <td><?php echo $pedido['id']; ?></td>
                <td><?php echo date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])); ?></td>
                <td><?php echo htmlspecialchars($pedido['nombre']); ?></td>
                <td><?php echo htmlspecialchars($pedido['email']); ?></td>
                <td><?php echo htmlspecialchars($pedido['telefono']); ?></td>
                <td><?php echo htmlspecialchars($pedido['direccion']); ?></td>
                <td><?php echo htmlspecialchars($pedido['ciudad']); ?></td>
                <td><?php echo htmlspecialchars($pedido['provincia']); ?></td>
                <td><?php echo htmlspecialchars($pedido['codigo_postal']); ?></td>
                <td><?php echo htmlspecialchars($pedido['metodo_pago']); ?></td>
                <td style="text-align: right; font-weight: bold;">
                    $<?php echo number_format($pedido['total'], 2, ',', '.'); ?>
                </td>
                <td class="estado-<?php echo $pedido['estado']; ?>">
                    <?php echo ucfirst($pedido['estado']); ?>
                </td>
                <td class="entregado-<?php echo $pedido['entregado'] ? 'si' : 'no'; ?>">
                    <?php echo $pedido['entregado'] ? 'Sí' : 'No'; ?>
                </td>
                <td style="text-align: center;"><?php echo $pedido['total_productos']; ?></td>
            </tr>
            <?php endforeach; ?>
            
            <tr class="total-row">
                <td colspan="10"><strong>TOTALES:</strong></td>
                <td style="text-align: right; font-weight: bold;">
                    <strong>$<?php echo number_format($total_general, 2, ',', '.'); ?></strong>
                </td>
                <td colspan="2"></td>
                <td style="text-align: center; font-weight: bold;">
                    <strong><?php echo $total_pedidos; ?> pedidos</strong>
                </td>
            </tr>
        </tbody>
    </table>
    
    <div class="no-print" style="margin-top: 30px; text-align: center; color: #666;">
        <p><strong>Reporte generado automáticamente</strong></p>
        <p>América Computación - Sistema de Gestión de Pedidos</p>
    </div>
    
    <script>
        // Auto-print después de 1 segundo
        setTimeout(function() {
            if (window.location.search.includes('autoprint=1')) {
                window.print();
            }
        }, 1000);
    </script>
</body>
</html>
