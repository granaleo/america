<?php
session_start();

// Inicializar el carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = array();
}

// Obtener parámetros
$rubro = isset($_GET['rubro']) ? $_GET['rubro'] : '';
$subrubro = isset($_GET['subrubro']) ? $_GET['subrubro'] : '';

// Conectar a la base de datos
$conexion = new mysqli("localhost", "root", "", "america");

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Construir la consulta SQL
$sql = "SELECT * FROM articulos WHERE stock > 0";
$params = array();
$types = "";

if (!empty($rubro)) {
    $sql .= " AND rubro = ?";
    $params[] = $rubro;
    $types .= "s";
}

if (!empty($subrubro)) {
    $sql .= " AND subrubro = ?";
    $params[] = $subrubro;
    $types .= "s";
}

$sql .= " ORDER BY descripcion ASC";

// Preparar y ejecutar la consulta
$stmt = $conexion->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$resultado = $stmt->get_result();

// Mostrar los productos
while ($producto = $resultado->fetch_assoc()): ?>
    <div class="producto-item">
        <div class="d-flex align-items-center">
            <div class="producto-imagen-container" style="width: 100px; margin-right: 15px;">
                <?php if (!empty($producto['foto'])): ?>
                    <img src="images/productos/<?php echo htmlspecialchars($producto['foto']); ?>" 
                         class="producto-imagen" 
                         alt="<?php echo htmlspecialchars($producto['descripcion']); ?>">
                <?php else: ?>
                    <div class="producto-imagen bg-light d-flex align-items-center justify-content-center">
                        <i class="bi bi-image text-muted"></i>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="producto-info">
                <h5 class="mb-1"><?php echo htmlspecialchars($producto['descripcion']); ?></h5>
                <p class="mb-1 text-muted">Código: <?php echo htmlspecialchars($producto['codigo']); ?></p>
            </div>
            
            <div class="producto-precio text-center mx-3">
                <span class="h5 mb-0">
                    $<?php echo number_format($producto['precio1'], 2, ',', '.'); ?> <?php echo $producto['tipo_moneda']; ?>
                </span>
            </div>
            
            <div class="producto-stock text-center mx-3">
                <span class="badge <?php echo $producto['stock'] > 0 ? 'bg-success' : 'bg-danger'; ?>">
                    <?php echo $producto['stock']; ?> disponibles
                </span>
            </div>
            
            <div class="producto-acciones">
                <div class="d-flex align-items-center">
                    <input type="number" class="form-control form-control-sm me-2" 
                           id="cantidad_<?php echo $producto['codigo']; ?>" 
                           value="1" min="1" max="<?php echo $producto['stock']; ?>"
                           style="width: 70px;">
                    <button class="btn btn-primary btn-sm agregar-carrito" 
                            data-id="<?php echo $producto['codigo']; ?>"
                            data-codigo="<?php echo htmlspecialchars($producto['codigo']); ?>"
                            data-descripcion="<?php echo htmlspecialchars($producto['descripcion']); ?>"
                            data-precio="<?php echo $producto['precio1']; ?>">
                        <i class="bi bi-cart-plus"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
<?php endwhile;

$conexion->close();
?> 