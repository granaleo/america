<?php
session_start();
require_once 'conexion.php';
require_once 'opciones_visualizacion.php';

try {
    $conexion = new Conexion();
    $db = $conexion->getConexion();

    // Obtener parámetros
    $rubro = isset($_GET['rubro']) ? $_GET['rubro'] : '';
    $subrubro = isset($_GET['subrubro']) ? $_GET['subrubro'] : '';
    $busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';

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

    if (!empty($busqueda)) {
        $busqueda = "%" . $busqueda . "%";
        $sql .= " AND (descripcion LIKE ? OR codigo LIKE ? OR rubro LIKE ? OR subrubro LIKE ?)";
        $params = array_merge($params, [$busqueda, $busqueda, $busqueda, $busqueda]);
        $types .= "ssss";
    }

    $sql .= " ORDER BY CASE WHEN nivel_aparicion = 0 THEN 1 ELSE 0 END, nivel_aparicion ASC, descripcion ASC";

    // Preparar y ejecutar la consulta
    $stmt = $db->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        echo '<div class="table-responsive">';
        echo '<table class="table table-hover">';
        echo '<thead class="table-light">';
        echo '<tr>';
        echo '<th style="width: 100px">Imagen</th>';
        echo '<th>Descripción</th>';
        echo '<th>Precio</th>';
        echo '<th>Stock</th>';
        echo '<th style="width: 200px">Acciones</th>';
        echo '</tr>';
        echo '</thead>';
        echo '<tbody>';

        while($producto = $resultado->fetch_assoc()) {
            echo '<tr>';
            // Columna de imagen
            echo '<td class="align-middle">';
            echo '<img src="images/productos/' . htmlspecialchars($producto['foto']) . '" 
                      class="img-thumbnail" 
                      alt="' . htmlspecialchars($producto['descripcion']) . '" 
                      style="width: 80px; height: 80px; object-fit: contain;">';
            echo '</td>';
            
            // Columna de descripción
            echo '<td class="align-middle">';
            echo '<h6 class="mb-1">' . htmlspecialchars($producto['descripcion']) . '</h6>';
            if (mostrarCodigoProductos()) {
                echo '<small class="text-muted">Código: ' . htmlspecialchars($producto['codigo']) . '</small>';
            }
            echo '</td>';
            
            // Columna de precio
            echo '<td class="align-middle">';
            if (mostrarPreciosPorNivel($producto['nivel_aparicion'])) {
                echo '<strong class="text-primary">$' . number_format($producto['precio1'], 2, ',', '.') . '</strong>';
                echo '<br><small class="text-muted">' . htmlspecialchars($producto['tipo_moneda']) . '</small>';
            } else {
                echo '<span class="text-muted">Precio no disponible</span>';
            }
            echo '</td>';
            
            // Columna de stock
            echo '<td class="align-middle">';
            if (mostrarStockProductos()) {
                echo '<span class="badge bg-success">' . $producto['stock'] . ' unidades</span>';
            } else {
                echo '<span class="text-muted">Consultar stock</span>';
            }
            echo '</td>';
            
            // Columna de acciones
            echo '<td class="align-middle">';
            if (mostrarCarritoPorNivel($producto['nivel_aparicion'])) {
                echo '<div class="d-flex gap-2">';
                // Input de cantidad
                echo '<div class="input-group input-group-sm" style="width: 100px;">';
                echo '<input type="number" 
                             id="cantidad_' . $producto['id'] . '" 
                             class="form-control form-control-sm quantity-input" 
                             value="1" 
                             min="1" 
                             max="' . $producto['stock'] . '">';
                echo '</div>';
                
                // Botón agregar al carrito
                echo '<button type="button" 
                             class="btn btn-sm btn-danger agregar-carrito" 
                             data-id="' . $producto['id'] . '"
                             data-codigo="' . htmlspecialchars($producto['codigo']) . '"
                             data-descripcion="' . htmlspecialchars($producto['descripcion']) . '"
                             data-precio="' . $producto['precio1'] . '">
                        <i class="bi bi-cart-plus"></i>
                    </button>';
                
                // Botón ver detalles
                echo '<a href="#" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye"></i>
                    </a>';
                echo '</div>';
            } else {
                // Solo botón ver detalles si no se muestra el carrito o no se muestran precios
                echo '<a href="#" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye"></i>
                    </a>';
            }
            echo '</td>';
            
            echo '</tr>';
        }
        
        echo '</tbody>';
        echo '</table>';
        echo '</div>';
    } else {
        echo '<div class="alert alert-info">No se encontraron productos</div>';
    }

    $conexion->cerrarConexion();
} catch (Exception $e) {
    echo '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
}
?>

<style>
.table {
    margin-bottom: 0;
}

.table th {
    font-size: 0.9rem;
    font-weight: 600;
    background-color: #f8f9fa;
}

.table td {
    font-size: 0.9rem;
    vertical-align: middle;
}

.quantity-input {
    width: 70px;
    text-align: center;
}

.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

.badge {
    font-size: 0.8rem;
    padding: 0.35em 0.65em;
}

.img-thumbnail {
    padding: 0.25rem;
    background-color: #fff;
    border: 1px solid #dee2e6;
    border-radius: 0.25rem;
    max-width: 100%;
    height: auto;
}

@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.8rem;
    }
    
    .btn-sm {
        padding: 0.2rem 0.4rem;
        font-size: 0.8rem;
    }
    
    .quantity-input {
        width: 60px;
    }
}
</style>

<script>
function validateQuantity(input) {
    const min = parseInt(input.min);
    const max = parseInt(input.max);
    let value = parseInt(input.value);
    
    if (isNaN(value) || value < min) {
        value = min;
    } else if (value > max) {
        value = max;
    }
    
    input.value = value;
}

function incrementQuantity(id) {
    const input = document.getElementById('cantidad_' + id);
    const max = parseInt(input.max);
    let value = parseInt(input.value);
    
    if (value < max) {
        input.value = value + 1;
    }
}

function decrementQuantity(id) {
    const input = document.getElementById('cantidad_' + id);
    const min = parseInt(input.min);
    let value = parseInt(input.value);
    
    if (value > min) {
        input.value = value - 1;
    }
}
</script> 