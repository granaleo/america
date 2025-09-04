<?php
// Script para probar el ordenamiento personalizado de productos
echo "<h2>Test de Ordenamiento - Productos por Nivel</h2>";

try {
    require_once 'conexion.php';
    $conexion = new Conexion();
    $db = $conexion->getConexion();
    
    // Consulta con ordenamiento personalizado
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
            LIMIT 20";
    
    $resultado = $db->query($sql);
    
    if ($resultado && $resultado->num_rows > 0) {
        echo "<h3>Ordenamiento Personalizado (Primeros 20 productos):</h3>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background-color: #f0f0f0;'>";
        echo "<th>ID</th><th>Descripción</th><th>Nivel</th><th>Orden Esperado</th>";
        echo "</tr>";
        
        $nivel_actual = null;
        $contador = 1;
        
        while ($producto = $resultado->fetch_assoc()) {
            $nivel = $producto['nivel_aparicion'];
            $nivel_nombre = ['General', 'Ofertas', 'Destacados', 'Más Productos'][$nivel];
            
            // Cambiar color de fondo cuando cambia el nivel
            $bg_color = '';
            if ($nivel_actual !== $nivel) {
                $nivel_actual = $nivel;
                switch ($nivel) {
                    case 1: $bg_color = 'background-color: #ffe6e6;'; break; // Rojo claro
                    case 2: $bg_color = 'background-color: #fff3cd;'; break; // Amarillo claro
                    case 3: $bg_color = 'background-color: #d1ecf1;'; break; // Azul claro
                    case 0: $bg_color = 'background-color: #e2e3e5;'; break; // Gris claro
                }
            }
            
            echo "<tr style='$bg_color'>";
            echo "<td>{$producto['id']}</td>";
            echo "<td>{$producto['descripcion']}</td>";
            echo "<td><strong>$nivel ($nivel_nombre)</strong></td>";
            echo "<td>$contador</td>";
            echo "</tr>";
            
            $contador++;
        }
        
        echo "</table>";
        
        // Verificar estadísticas por nivel
        echo "<h3>Estadísticas por Nivel:</h3>";
        $niveles = [1, 2, 3, 0];
        $nombres = ['Ofertas (1)', 'Destacados (2)', 'Más Productos (3)', 'General (0)'];
        
        foreach ($niveles as $index => $nivel) {
            $sql_count = "SELECT COUNT(*) as total FROM articulos WHERE nivel_aparicion = $nivel";
            $result_count = $db->query($sql_count);
            $total = $result_count->fetch_assoc()['total'];
            
            echo "<p><strong>{$nombres[$index]}:</strong> $total productos</p>";
        }
        
        // Verificar que el ordenamiento es correcto
        echo "<h3>Verificación del Ordenamiento:</h3>";
        $sql_verify = "SELECT nivel_aparicion, COUNT(*) as total 
                       FROM articulos 
                       GROUP BY nivel_aparicion 
                       ORDER BY 
                           CASE nivel_aparicion 
                               WHEN 1 THEN 1 
                               WHEN 2 THEN 2 
                               WHEN 3 THEN 3 
                               WHEN 0 THEN 4 
                               ELSE 5 
                           END ASC";
        
        $result_verify = $db->query($sql_verify);
        echo "<p><strong>Orden de niveles en la consulta:</strong></p>";
        echo "<ol>";
        while ($row = $result_verify->fetch_assoc()) {
            $nivel = $row['nivel_aparicion'];
            $nombre = ['General', 'Ofertas', 'Destacados', 'Más Productos'][$nivel];
            echo "<li>Nivel $nivel ($nombre): {$row['total']} productos</li>";
        }
        echo "</ol>";
        
    } else {
        echo "<p style='color: orange;'>⚠️ No hay productos para mostrar</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<h3>Enlaces:</h3>";
echo "<p><a href='admin_productos.php' target='_blank'>🔗 Ver Gestión de Productos</a></p>";
echo "<p><a href='test_admin_productos.php' target='_blank'>🔗 Test Completo de Funcionalidad</a></p>";
?> 