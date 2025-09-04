<?php
// Script de prueba para verificar la funcionalidad de admin_productos.php
echo "<h2>Test de Funcionalidad - Gestión de Productos</h2>";

// Verificar conexión a la base de datos
try {
    require_once 'conexion.php';
    $conexion = new Conexion();
    $db = $conexion->getConexion();
    echo "<p style='color: green;'>✅ Conexión a la base de datos exitosa</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error de conexión: " . $e->getMessage() . "</p>";
    exit;
}

// Verificar que la tabla articulos existe
$sql_check = "SHOW TABLES LIKE 'articulos'";
$result = $db->query($sql_check);
if ($result->num_rows > 0) {
    echo "<p style='color: green;'>✅ Tabla 'articulos' existe</p>";
} else {
    echo "<p style='color: red;'>❌ Tabla 'articulos' no existe</p>";
    exit;
}

// Verificar estructura de la tabla
$sql_structure = "DESCRIBE articulos";
$result = $db->query($sql_structure);
$campos_requeridos = ['id', 'descripcion', 'codigo', 'precio1', 'stock', 'nivel_aparicion', 'rubro', 'subrubro', 'tipo_moneda'];
$campos_encontrados = [];

while ($row = $result->fetch_assoc()) {
    $campos_encontrados[] = $row['Field'];
}

$campos_faltantes = array_diff($campos_requeridos, $campos_encontrados);
if (empty($campos_faltantes)) {
    echo "<p style='color: green;'>✅ Todos los campos requeridos están presentes</p>";
} else {
    echo "<p style='color: red;'>❌ Campos faltantes: " . implode(', ', $campos_faltantes) . "</p>";
}

// Verificar que hay productos en la base de datos
$sql_count = "SELECT COUNT(*) as total FROM articulos";
$result = $db->query($sql_count);
$total_productos = $result->fetch_assoc()['total'];

if ($total_productos > 0) {
    echo "<p style='color: green;'>✅ Hay $total_productos productos en la base de datos</p>";
} else {
    echo "<p style='color: orange;'>⚠️ No hay productos en la base de datos</p>";
}

// Verificar estadísticas por nivel
echo "<h3>Estadísticas por Nivel:</h3>";
$niveles = [0, 1, 2, 3];
$nombres_nivel = ['General', 'Ofertas', 'Destacados', 'Más Productos'];

foreach ($niveles as $index => $nivel) {
    $sql_nivel = "SELECT COUNT(*) as total FROM articulos WHERE nivel_aparicion = $nivel";
    $result = $db->query($sql_nivel);
    $total = $result->fetch_assoc()['total'];
    echo "<p>• Nivel $nivel ($nombres_nivel[$index]): $total productos</p>";
}

// Verificar productos con stock
$sql_stock = "SELECT COUNT(*) as total FROM articulos WHERE stock > 0";
$result = $db->query($sql_stock);
$con_stock = $result->fetch_assoc()['total'];

$sql_sin_stock = "SELECT COUNT(*) as total FROM articulos WHERE stock = 0";
$result = $db->query($sql_sin_stock);
$sin_stock = $result->fetch_assoc()['total'];

echo "<h3>Estadísticas de Stock:</h3>";
echo "<p>• Productos con stock: $con_stock</p>";
echo "<p>• Productos sin stock: $sin_stock</p>";

// Verificar rubros únicos
$sql_rubros = "SELECT DISTINCT rubro FROM articulos ORDER BY rubro";
$result = $db->query($sql_rubros);
$rubros = [];
while ($row = $result->fetch_assoc()) {
    $rubros[] = $row['rubro'];
}

echo "<h3>Rubros Disponibles:</h3>";
if (!empty($rubros)) {
    echo "<ul>";
    foreach ($rubros as $rubro) {
        echo "<li>$rubro</li>";
    }
    echo "</ul>";
} else {
    echo "<p style='color: orange;'>⚠️ No hay rubros definidos</p>";
}

// Verificar tipos de moneda
$sql_monedas = "SELECT DISTINCT tipo_moneda FROM articulos ORDER BY tipo_moneda";
$result = $db->query($sql_monedas);
$monedas = [];
while ($row = $result->fetch_assoc()) {
    $monedas[] = $row['tipo_moneda'];
}

echo "<h3>Tipos de Moneda:</h3>";
if (!empty($monedas)) {
    echo "<ul>";
    foreach ($monedas as $moneda) {
        echo "<li>$moneda</li>";
    }
    echo "</ul>";
} else {
    echo "<p style='color: orange;'>⚠️ No hay tipos de moneda definidos</p>";
}

// Verificar archivos requeridos
echo "<h3>Verificación de Archivos:</h3>";
$archivos_requeridos = [
    'conexion.php' => 'Conexión a base de datos',
    'opciones_visualizacion.php' => 'Funciones de visualización',
    'admin_productos.php' => 'Página de gestión de productos'
];

foreach ($archivos_requeridos as $archivo => $descripcion) {
    if (file_exists($archivo)) {
        echo "<p style='color: green;'>✅ $archivo - $descripcion</p>";
    } else {
        echo "<p style='color: red;'>❌ $archivo - $descripcion (NO ENCONTRADO)</p>";
    }
}

echo "<h3>Enlaces de Prueba:</h3>";
echo "<p><a href='admin_productos.php' target='_blank'>🔗 Abrir Gestión de Productos</a></p>";
echo "<p><a href='admin.php' target='_blank'>🔗 Volver al Panel de Administración</a></p>";

echo "<h3>Resumen:</h3>";
echo "<p>Si todos los elementos están marcados con ✅, la página de gestión de productos debería funcionar correctamente.</p>";
echo "<p>Si hay elementos marcados con ❌, es necesario corregirlos antes de usar la funcionalidad.</p>";
?> 