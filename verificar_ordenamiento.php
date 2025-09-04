<?php
echo "<h2>Verificación Simple del Ordenamiento</h2>";

try {
    require_once 'conexion.php';
    $conexion = new Conexion();
    $db = $conexion->getConexion();
    
    echo "<h3>1. Consulta con ordenamiento personalizado:</h3>";
    
    $sql = "SELECT id, descripcion, nivel_aparicion FROM articulos 
            ORDER BY 
                CASE nivel_aparicion 
                    WHEN 1 THEN 1 
                    WHEN 2 THEN 2 
                    WHEN 3 THEN 3 
                    WHEN 0 THEN 4 
                    ELSE 5 
                END ASC,
                descripcion ASC 
            LIMIT 10";
    
    echo "<pre>" . htmlspecialchars($sql) . "</pre>";
    
    $resultado = $db->query($sql);
    
    if ($resultado && $resultado->num_rows > 0) {
        echo "<h3>2. Resultado (primeros 10 productos):</h3>";
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr style='background-color: #f0f0f0;'>";
        echo "<th>#</th><th>ID</th><th>Descripción</th><th>Nivel</th>";
        echo "</tr>";
        
        $contador = 1;
        $nivel_actual = null;
        
        while ($producto = $resultado->fetch_assoc()) {
            $nivel = $producto['nivel_aparicion'];
            $nivel_nombre = ['General', 'Ofertas', 'Destacados', 'Más Productos'][$nivel];
            
            // Color de fondo por nivel
            $bg_color = '';
            if ($nivel_actual !== $nivel) {
                $nivel_actual = $nivel;
                switch ($nivel) {
                    case 1: $bg_color = 'background-color: #ffe6e6;'; break;
                    case 2: $bg_color = 'background-color: #fff3cd;'; break;
                    case 3: $bg_color = 'background-color: #d1ecf1;'; break;
                    case 0: $bg_color = 'background-color: #e2e3e5;'; break;
                }
            }
            
            echo "<tr style='$bg_color'>";
            echo "<td>$contador</td>";
            echo "<td>{$producto['id']}</td>";
            echo "<td>{$producto['descripcion']}</td>";
            echo "<td><strong>$nivel ($nivel_nombre)</strong></td>";
            echo "</tr>";
            
            $contador++;
        }
        
        echo "</table>";
        
        echo "<h3>3. Verificación de niveles:</h3>";
        $sql_check = "SELECT nivel_aparicion, COUNT(*) as total FROM articulos GROUP BY nivel_aparicion ORDER BY nivel_aparicion";
        $result_check = $db->query($sql_check);
        
        echo "<p><strong>Productos por nivel:</strong></p>";
        while ($row = $result_check->fetch_assoc()) {
            $nivel = $row['nivel_aparicion'];
            $nombre = ['General', 'Ofertas', 'Destacados', 'Más Productos'][$nivel];
            echo "<p>• Nivel $nivel ($nombre): {$row['total']} productos</p>";
        }
        
    } else {
        echo "<p style='color: red;'>❌ No se encontraron productos</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<h3>Enlaces:</h3>";
echo "<p><a href='admin_productos.php' target='_blank'>🔗 Gestión de Productos</a></p>";
echo "<p><a href='admin_productos.php?debug=1' target='_blank'>🔗 Gestión de Productos (con debug)</a></p>";
echo "<p><a href='debug_ordenamiento.php' target='_blank'>🔗 Debug Completo</a></p>";
?> 