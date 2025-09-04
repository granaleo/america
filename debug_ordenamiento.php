<?php
// Script de debug para verificar el ordenamiento
echo "<h2>Debug - Ordenamiento de Productos</h2>";

try {
    require_once 'conexion.php';
    $conexion = new Conexion();
    $db = $conexion->getConexion();
    
    // Simular los parámetros de la página admin_productos.php
    $orden = 'nivel_aparicion';
    $direccion = 'ASC';
    $por_pagina = 20;
    $offset = 0;
    $where_clause = "";
    
    echo "<h3>1. Consulta SQL que se está ejecutando:</h3>";
    
    if ($orden === 'nivel_aparicion') {
        $sql = "SELECT * FROM articulos $where_clause 
                ORDER BY 
                    CASE nivel_aparicion 
                        WHEN 1 THEN 1 
                        WHEN 2 THEN 2 
                        WHEN 3 THEN 3 
                        WHEN 0 THEN 4 
                        ELSE 5 
                    END ASC,
                    descripcion ASC 
                LIMIT $por_pagina OFFSET $offset";
    } else {
        $sql = "SELECT * FROM articulos $where_clause ORDER BY $orden $direccion LIMIT $por_pagina OFFSET $offset";
    }
    
    echo "<pre style='background-color: #f8f9fa; padding: 10px; border-radius: 5px;'>";
    echo htmlspecialchars($sql);
    echo "</pre>";
    
    echo "<h3>2. Resultado de la consulta:</h3>";
    
    $resultado = $db->query($sql);
    
    if ($resultado && $resultado->num_rows > 0) {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background-color: #f0f0f0;'>";
        echo "<th>#</th><th>ID</th><th>Descripción</th><th>Nivel</th><th>Orden Esperado</th>";
        echo "</tr>";
        
        $contador = 1;
        $nivel_actual = null;
        
        while ($producto = $resultado->fetch_assoc()) {
            $nivel = $producto['nivel_aparicion'];
            $nivel_nombre = ['General', 'Ofertas', 'Destacados', 'Más Productos'][$nivel];
            
            // Cambiar color de fondo cuando cambia el nivel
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
            echo "<td>$contador</td>";
            echo "</tr>";
            
            $contador++;
        }
        
        echo "</table>";
        
        echo "<h3>3. Verificación del orden:</h3>";
        echo "<p><strong>Orden esperado:</strong> Nivel 1 → Nivel 2 → Nivel 3 → Nivel 0</p>";
        
        // Verificar si el orden es correcto
        $sql_check = "SELECT nivel_aparicion, COUNT(*) as total 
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
        
        $result_check = $db->query($sql_check);
        echo "<p><strong>Distribución por nivel:</strong></p>";
        echo "<ul>";
        while ($row = $result_check->fetch_assoc()) {
            $nivel = $row['nivel_aparicion'];
            $nombre = ['General', 'Ofertas', 'Destacados', 'Más Productos'][$nivel];
            echo "<li>Nivel $nivel ($nombre): {$row['total']} productos</li>";
        }
        echo "</ul>";
        
    } else {
        echo "<p style='color: orange;'>⚠️ No hay productos para mostrar</p>";
    }
    
    echo "<h3>4. Prueba de consulta simple:</h3>";
    $sql_simple = "SELECT id, descripcion, nivel_aparicion FROM articulos ORDER BY id ASC LIMIT 5";
    $result_simple = $db->query($sql_simple);
    
    echo "<p><strong>Primeros 5 productos por ID:</strong></p>";
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>ID</th><th>Descripción</th><th>Nivel</th></tr>";
    while ($row = $result_simple->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['descripcion']}</td>";
        echo "<td>{$row['nivel_aparicion']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<h3>Enlaces:</h3>";
echo "<p><a href='admin_productos.php' target='_blank'>🔗 Ir a Gestión de Productos</a></p>";
echo "<p><a href='test_ordenamiento_productos.php' target='_blank'>🔗 Test de Ordenamiento</a></p>";
?> 