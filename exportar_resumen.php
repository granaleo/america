<?php
// Exportar resumen ejecutivo de pedidos
require_once 'conexion.php';
require_once 'notas/fpdf.php';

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
    
    // Crear PDF
    $pdf = new FPDF('P', 'mm', 'A4');
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 18);
    
    // Título
    $pdf->Cell(0, 15, 'RESUMEN EJECUTIVO DE PEDIDOS', 0, 1, 'C');
    $pdf->Cell(0, 10, 'AMERICA COMPUTACION', 0, 1, 'C');
    $pdf->Ln(5);
    
    // Información de filtros
    $pdf->SetFont('Arial', 'B', 12);
    $filtros_texto = [];
    if ($fecha_inicio) $filtros_texto[] = "Desde: " . date('d/m/Y', strtotime($fecha_inicio));
    if ($fecha_fin) $filtros_texto[] = "Hasta: " . date('d/m/Y', strtotime($fecha_fin));
    if ($estado_filtro && $estado_filtro !== 'entregado') $filtros_texto[] = "Estado: " . ucfirst($estado_filtro);
    if ($estado_filtro === 'entregado') $filtros_texto[] = "Entregados: Si";
    if ($metodo_pago_filtro) $filtros_texto[] = "Metodo: " . $metodo_pago_filtro;
    if ($busqueda_cliente) $filtros_texto[] = "Cliente: " . $busqueda_cliente;
    
    $filtros_str = !empty($filtros_texto) ? "Filtros: " . implode(" | ", $filtros_texto) : "Todos los pedidos";
    $pdf->Cell(0, 8, $filtros_str, 0, 1, 'L');
    $pdf->Cell(0, 8, 'Generado el: ' . date('d/m/Y H:i:s'), 0, 1, 'L');
    $pdf->Ln(5);
    
    // Estadísticas generales
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->SetFillColor(200, 200, 200);
    $pdf->Cell(0, 10, 'ESTADISTICAS GENERALES', 1, 1, 'C', true);
    $pdf->Ln(2);
    
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(60, 8, 'Total de Pedidos:', 0, 0);
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(0, 8, number_format($stats['total_pedidos'], 0, ',', '.'), 0, 1);
    
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(60, 8, 'Total de Ventas:', 0, 0);
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(0, 8, '$' . number_format($stats['total_ventas'], 2, ',', '.'), 0, 1);
    
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(60, 8, 'Promedio por Pedido:', 0, 0);
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(0, 8, '$' . number_format($stats['promedio_venta'], 2, ',', '.'), 0, 1);
    
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(60, 8, 'Venta Minima:', 0, 0);
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(0, 8, '$' . number_format($stats['venta_minima'], 2, ',', '.'), 0, 1);
    
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(60, 8, 'Venta Maxima:', 0, 0);
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(0, 8, '$' . number_format($stats['venta_maxima'], 2, ',', '.'), 0, 1);
    
    $pdf->Ln(5);
    
    // Estados de pedidos
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->SetFillColor(200, 200, 200);
    $pdf->Cell(0, 10, 'ESTADOS DE PEDIDOS', 1, 1, 'C', true);
    $pdf->Ln(2);
    
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(60, 8, 'Pendientes:', 0, 0);
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(0, 8, number_format($stats['pendientes'], 0, ',', '.'), 0, 1);
    
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(60, 8, 'En Proceso:', 0, 0);
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(0, 8, number_format($stats['en_proceso'], 0, ',', '.'), 0, 1);
    
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(60, 8, 'Completados:', 0, 0);
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(0, 8, number_format($stats['completados'], 0, ',', '.'), 0, 1);
    
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(60, 8, 'Entregados:', 0, 0);
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(0, 8, number_format($stats['entregados'], 0, ',', '.'), 0, 1);
    
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(60, 8, 'Cancelados:', 0, 0);
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(0, 8, number_format($stats['cancelados'], 0, ',', '.'), 0, 1);
    
    $pdf->Ln(5);
    
    // Métodos de pago
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->SetFillColor(200, 200, 200);
    $pdf->Cell(0, 10, 'METODOS DE PAGO', 1, 1, 'C', true);
    $pdf->Ln(2);
    
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(80, 8, 'Metodo', 1, 0, 'C');
    $pdf->Cell(40, 8, 'Cantidad', 1, 0, 'C');
    $pdf->Cell(40, 8, 'Total', 1, 1, 'C');
    
    $pdf->SetFont('Arial', '', 9);
    while ($metodo = $metodos_result->fetch_assoc()) {
        $pdf->Cell(80, 6, $metodo['metodo_pago'], 1, 0, 'L');
        $pdf->Cell(40, 6, number_format($metodo['cantidad'], 0, ',', '.'), 1, 0, 'C');
        $pdf->Cell(40, 6, '$' . number_format($metodo['total_metodo'], 2, ',', '.'), 1, 1, 'R');
    }
    
    $pdf->Ln(5);
    
    // Top 10 ciudades
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->SetFillColor(200, 200, 200);
    $pdf->Cell(0, 10, 'TOP 10 CIUDADES', 1, 1, 'C', true);
    $pdf->Ln(2);
    
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(80, 8, 'Ciudad', 1, 0, 'C');
    $pdf->Cell(40, 8, 'Cantidad', 1, 0, 'C');
    $pdf->Cell(40, 8, 'Total', 1, 1, 'C');
    
    $pdf->SetFont('Arial', '', 9);
    while ($ciudad = $ciudades_result->fetch_assoc()) {
        $pdf->Cell(80, 6, $ciudad['ciudad'], 1, 0, 'L');
        $pdf->Cell(40, 6, number_format($ciudad['cantidad'], 0, ',', '.'), 1, 0, 'C');
        $pdf->Cell(40, 6, '$' . number_format($ciudad['total_ciudad'], 2, ',', '.'), 1, 1, 'R');
    }
    
    // Generar PDF
    $pdf->Output('resumen_pedidos_' . date('Y-m-d') . '.pdf', 'D');
    
} catch (Exception $e) {
    // En caso de error, crear PDF simple
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(0, 10, 'Error generando Resumen', 0, 1, 'C');
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 10, 'Error: ' . $e->getMessage(), 0, 1, 'L');
    $pdf->Cell(0, 10, 'Fecha: ' . date('d/m/Y H:i:s'), 0, 1, 'L');
    $pdf->Output('error_resumen_' . date('Y-m-d') . '.pdf', 'D');
    
} finally {
    if (isset($stmt_stats)) $stmt_stats->close();
    if (isset($stmt_metodos)) $stmt_metodos->close();
    if (isset($stmt_ciudades)) $stmt_ciudades->close();
    if (isset($conexion)) $conexion->cerrarConexion();
}
?>
