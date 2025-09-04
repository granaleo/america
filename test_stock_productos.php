<?php
echo "<h2>Test de Visualización de Stock en Productos</h2>";

try {
    require_once 'conexion.php';
    require_once 'opciones_visualizacion.php';
    
    $conexion = new Conexion();
    $db = $conexion->getConexion();
    
    echo "<h3>1. Verificación de opciones de visualización:</h3>";
    
    // Verificar si se muestra el stock
    $mostrar_stock = mostrarStockProductos();
    echo "<p><strong>¿Se muestra el stock?</strong> " . ($mostrar_stock ? '✅ Sí' : '❌ No') . "</p>";
    
    if (!$mostrar_stock) {
        echo "<p style='color: orange;'>⚠️ El stock está oculto, debería mostrar 'Consultar stock'</p>";
    }
    
    echo "<h3>2. Productos de ejemplo:</h3>";
    
    // Obtener algunos productos para mostrar cómo se verían
    $sql = "SELECT id, descripcion, stock, nivel_aparicion FROM articulos WHERE stock > 0 LIMIT 3";
    $resultado = $db->query($sql);
    
    if ($resultado && $resultado->num_rows > 0) {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background-color: #f0f0f0;'>";
        echo "<th>ID</th><th>Descripción</th><th>Stock Real</th><th>Nivel</th><th>Stock Visible</th><th>Texto Mostrado</th>";
        echo "</tr>";
        
        while ($producto = $resultado->fetch_assoc()) {
            $stock_visible = mostrarStockProductos();
            $texto_stock = $stock_visible ? 
                '<span class="badge bg-success">' . $producto['stock'] . ' unidades</span>' : 
                '<span class="text-muted">Consultar stock</span>';
            
            echo "<tr>";
            echo "<td>{$producto['id']}</td>";
            echo "<td>{$producto['descripcion']}</td>";
            echo "<td>{$producto['stock']}</td>";
            echo "<td>{$producto['nivel_aparicion']}</td>";
            echo "<td>" . ($stock_visible ? 'Sí' : 'No') . "</td>";
            echo "<td>$texto_stock</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    echo "<h3>3. Simulación de tabla de productos:</h3>";
    
    // Simular la tabla que se genera en obtener_productos.php
    echo '<div class="table-responsive">';
    echo '<table class="table table-hover" style="border: 1px solid #dee2e6;">';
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
    
    // Mostrar un producto de ejemplo
    $sql_ejemplo = "SELECT * FROM articulos WHERE stock > 0 LIMIT 1";
    $resultado_ejemplo = $db->query($sql_ejemplo);
    
    if ($resultado_ejemplo && $row = $resultado_ejemplo->fetch_assoc()) {
        echo '<tr>';
        
        // Columna de imagen
        echo '<td class="align-middle">';
        if (!empty($row['foto'])) {
            echo '<img src="images/productos/' . htmlspecialchars($row['foto']) . '" 
                      class="img-thumbnail" 
                      alt="' . htmlspecialchars($row['descripcion']) . '" 
                      style="width: 80px; height: 80px; object-fit: contain;">';
        } else {
            echo '<div class="bg-light text-muted rounded d-flex align-items-center justify-content-center" 
                      style="width: 80px; height: 80px;">
                      <i class="bi bi-image"></i>
                  </div>';
        }
        echo '</td>';
        
        // Columna de descripción
        echo '<td class="align-middle">';
        echo '<h6 class="mb-1">' . htmlspecialchars($row['descripcion']) . '</h6>';
        if (mostrarCodigoProductos()) {
            echo '<small class="text-muted">Código: ' . htmlspecialchars($row['codigo']) . '</small>';
        }
        echo '</td>';
        
        // Columna de precio
        echo '<td class="align-middle">';
        if (mostrarPreciosPorNivel($row['nivel_aparicion'])) {
            echo '<strong class="text-primary">$' . number_format($row['precio1'], 2, ',', '.') . '</strong>';
            echo '<br><small class="text-muted">' . htmlspecialchars($row['tipo_moneda']) . '</small>';
        } else {
            echo '<span class="text-muted">Precio no disponible</span>';
        }
        echo '</td>';
        
        // Columna de stock
        echo '<td class="align-middle">';
        if (mostrarStockProductos()) {
            echo '<span class="badge bg-success">' . $row['stock'] . ' unidades</span>';
        } else {
            echo '<span class="text-muted">Consultar stock</span>';
        }
        echo '</td>';
        
        // Columna de acciones
        echo '<td class="align-middle">';
        if (mostrarCarritoPorNivel($row['nivel_aparicion'])) {
            echo '<div class="d-flex gap-2">';
            echo '<input type="number" class="form-control quantity-input" value="1" min="1" max="' . $row['stock'] . '">';
            echo '<button class="btn btn-primary btn-sm">Agregar</button>';
            echo '</div>';
        } else {
            echo '<a href="#" class="btn btn-outline-primary btn-sm">Ver Detalles</a>';
        }
        echo '</td>';
        
        echo '</tr>';
    }
    
    echo '</tbody>';
    echo '</table>';
    echo '</div>';
    
    echo "<h3>4. Configuración actual:</h3>";
    
    echo "<ul>";
    echo "<li><strong>Mostrar stock:</strong> " . (mostrarStockProductos() ? 'Sí' : 'No') . "</li>";
    echo "<li><strong>Mostrar precios:</strong> " . (mostrarPrecios() ? 'Sí' : 'No') . "</li>";
    echo "<li><strong>Mostrar carrito:</strong> " . (mostrarCarritoProductos() ? 'Sí' : 'No') . "</li>";
    echo "</ul>";
    
    echo "<h3>5. Cambio implementado:</h3>";
    echo "<p><strong>Antes:</strong> <span class='text-muted'>Stock no disponible</span></p>";
    echo "<p><strong>Ahora:</strong> <span class='text-muted'>Consultar stock</span></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<h3>Enlaces:</h3>";
echo "<p><a href='productos.php' target='_blank'>🔗 Página de Productos</a></p>";
echo "<p><a href='obtener_productos.php' target='_blank'>🔗 Script de Obtención de Productos</a></p>";
echo "<p><a href='configuracion.php' target='_blank'>🔗 Configuración del Sitio</a></p>";

echo "<h3>Recomendaciones:</h3>";
echo "<ul>";
echo "<li>El texto 'Consultar stock' es más amigable para el usuario</li>";
echo "<li>Indica que pueden contactar para consultar disponibilidad</li>";
echo "<li>Mantiene la consistencia con otras opciones ocultas</li>";
echo "</ul>";
?>
