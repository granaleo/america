<?php
// Exportar pedidos a PDF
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
    
    // Crear PDF
    $pdf = new FPDF('L', 'mm', 'A4'); // Orientación horizontal
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 16);
    
    // Título
    $pdf->Cell(0, 10, 'REPORTE DE PEDIDOS - AMERICA COMPUTACION', 0, 1, 'C');
    $pdf->Ln(5);
    
    // Información de filtros
    $pdf->SetFont('Arial', 'B', 10);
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
    
    // Encabezados de tabla
    $pdf->SetFont('Arial', 'B', 8);
    $pdf->SetFillColor(200, 200, 200);
    
    $pdf->Cell(15, 8, 'ID', 1, 0, 'C', true);
    $pdf->Cell(25, 8, 'Fecha', 1, 0, 'C', true);
    $pdf->Cell(40, 8, 'Cliente', 1, 0, 'C', true);
    $pdf->Cell(40, 8, 'Email', 1, 0, 'C', true);
    $pdf->Cell(25, 8, 'Telefono', 1, 0, 'C', true);
    $pdf->Cell(50, 8, 'Direccion', 1, 0, 'C', true);
    $pdf->Cell(25, 8, 'Ciudad', 1, 0, 'C', true);
    $pdf->Cell(25, 8, 'Provincia', 1, 0, 'C', true);
    $pdf->Cell(20, 8, 'CP', 1, 0, 'C', true);
    $pdf->Cell(25, 8, 'Metodo Pago', 1, 0, 'C', true);
    $pdf->Cell(25, 8, 'Total', 1, 0, 'C', true);
    $pdf->Cell(25, 8, 'Estado', 1, 0, 'C', true);
    $pdf->Cell(20, 8, 'Entregado', 1, 0, 'C', true);
    $pdf->Cell(25, 8, 'Productos', 1, 1, 'C', true);
    
    // Datos
    $pdf->SetFont('Arial', '', 7);
    $total_general = 0;
    $total_pedidos = 0;
    
    while ($pedido = $resultado->fetch_assoc()) {
        $pdf->Cell(15, 6, $pedido['id'], 1, 0, 'C');
        $pdf->Cell(25, 6, date('d/m/Y', strtotime($pedido['fecha_pedido'])), 1, 0, 'C');
        $pdf->Cell(40, 6, substr($pedido['nombre'], 0, 20), 1, 0, 'L');
        $pdf->Cell(40, 6, substr($pedido['email'], 0, 25), 1, 0, 'L');
        $pdf->Cell(25, 6, $pedido['telefono'], 1, 0, 'C');
        $pdf->Cell(50, 6, substr($pedido['direccion'], 0, 30), 1, 0, 'L');
        $pdf->Cell(25, 6, substr($pedido['ciudad'], 0, 15), 1, 0, 'L');
        $pdf->Cell(25, 6, substr($pedido['provincia'], 0, 15), 1, 0, 'L');
        $pdf->Cell(20, 6, $pedido['codigo_postal'], 1, 0, 'C');
        $pdf->Cell(25, 6, substr($pedido['metodo_pago'], 0, 15), 1, 0, 'C');
        $pdf->Cell(25, 6, '$' . number_format($pedido['total'], 2, ',', '.'), 1, 0, 'R');
        $pdf->Cell(25, 6, ucfirst($pedido['estado']), 1, 0, 'C');
        $pdf->Cell(20, 6, $pedido['entregado'] ? 'Si' : 'No', 1, 0, 'C');
        $pdf->Cell(25, 6, $pedido['total_productos'], 1, 1, 'C');
        
        $total_general += $pedido['total'];
        $total_pedidos++;
    }
    
    // Totales
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetFillColor(255, 255, 0);
    $pdf->Cell(0, 8, '', 0, 1);
    $pdf->Cell(0, 8, 'TOTALES: ' . $total_pedidos . ' pedidos - $' . number_format($total_general, 2, ',', '.'), 1, 1, 'C', true);
    
    // Generar PDF
    $pdf->Output('pedidos_' . date('Y-m-d') . '.pdf', 'D');
    
} catch (Exception $e) {
    // En caso de error, crear PDF simple
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(0, 10, 'Error generando PDF', 0, 1, 'C');
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 10, 'Error: ' . $e->getMessage(), 0, 1, 'L');
    $pdf->Cell(0, 10, 'Fecha: ' . date('d/m/Y H:i:s'), 0, 1, 'L');
    $pdf->Output('error_pedidos_' . date('Y-m-d') . '.pdf', 'D');
    
} finally {
    if (isset($stmt)) $stmt->close();
    if (isset($conexion)) $conexion->cerrarConexion();
}
?>
