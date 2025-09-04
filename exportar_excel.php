<?php
// Exportar pedidos a Excel (formato CSV que se abre perfectamente en Excel)
require_once 'conexion.php';

// Configurar headers para descarga
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="pedidos_' . date('Y-m-d') . '.csv"');
header('Cache-Control: max-age=0');

// Agregar BOM para que Excel reconozca UTF-8 correctamente
echo "\xEF\xBB\xBF";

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
    
    // Función mejorada para escapar campos CSV
    function escapeCSV($field) {
        // Convertir a string si no lo es
        $field = (string)$field;
        
        // Limpiar caracteres problemáticos
        $field = str_replace(["\r", "\n", "\t"], [' ', ' ', ' '], $field);
        
        // Si el campo contiene punto y coma, comillas dobles o saltos de línea, envolver en comillas
        if (strpos($field, ';') !== false || strpos($field, '"') !== false || strpos($field, "\n") !== false) {
            // Escapar comillas dobles duplicándolas
            $field = str_replace('"', '""', $field);
            // Envolver en comillas dobles
            $field = '"' . $field . '"';
        }
        
        return $field;
    }
    
    // Escribir encabezados con formato mejorado
    $headers = [
        'ID',
        'Fecha',
        'Cliente',
        'Email',
        'Telefono',
        'Direccion',
        'Ciudad',
        'Provincia',
        'Codigo_Postal',
        'Metodo_Pago',
        'Total',
        'Estado',
        'Entregado',
        'Total_Productos'
    ];
    
    // Escribir encabezados usando punto y coma como separador
    echo implode(';', $headers) . "\n";
    
    // Escribir datos
    $total_general = 0;
    $total_pedidos = 0;
    
    while ($pedido = $resultado->fetch_assoc()) {
        // Preparar cada campo con el formato correcto
        $row = [
            $pedido['id'], // ID numérico
            date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])), // Fecha formateada
            escapeCSV($pedido['nombre']), // Nombre del cliente
            escapeCSV($pedido['email']), // Email
            escapeCSV($pedido['telefono']), // Teléfono
            escapeCSV($pedido['direccion']), // Dirección
            escapeCSV($pedido['ciudad']), // Ciudad
            escapeCSV($pedido['provincia']), // Provincia
            escapeCSV($pedido['codigo_postal']), // Código postal
            escapeCSV($pedido['metodo_pago']), // Método de pago
            number_format($pedido['total'], 2, '.', ''), // Total sin símbolo de moneda
            ucfirst($pedido['estado']), // Estado capitalizado
            $pedido['entregado'] ? 'Si' : 'No', // Entregado como Si/No
            $pedido['total_productos'] // Total de productos
        ];
        
        // Escribir la fila usando punto y coma como separador
        echo implode(';', $row) . "\n";
        
        $total_general += $pedido['total'];
        $total_pedidos++;
    }
    
    // Escribir línea de totales
    echo "\n";
    echo "TOTALES;" . date('d/m/Y H:i:s') . ";;;;;" . $total_pedidos . " pedidos;;$" . number_format($total_general, 2, '.', '') . ";;" . $total_pedidos . " productos\n";
    
} catch (Exception $e) {
    // En caso de error, mostrar mensaje
    echo "Error generando reporte: " . $e->getMessage() . "\n";
    echo "Fecha: " . date('d/m/Y H:i:s') . "\n";
    
} finally {
    if (isset($stmt)) $stmt->close();
    if (isset($conexion)) $conexion->cerrarConexion();
}
?>
