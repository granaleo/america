<?php
echo "<h2>Test de Filtros - Admin Productos</h2>";

try {
    require_once 'conexion.php';
    $conexion = new Conexion();
    $db = $conexion->getConexion();
    
    echo "<h3>1. Prueba de filtros básicos:</h3>";
    
    // Simular filtros
    $filtros = [
        'busqueda' => 'test',
        'rubro_filtro' => 'Computadoras',
        'nivel_filtro' => '1',
        'stock_filtro' => 'disponible'
    ];
    
    foreach ($filtros as $nombre => $valor) {
        echo "<p><strong>$nombre:</strong> " . ($valor ?: 'vacío') . "</p>";
    }
    
    echo "<h3>2. Construcción de WHERE clause:</h3>";
    
    $where_conditions = [];
    $params = [];
    $tipos = "";
    
    if (!empty($filtros['busqueda'])) {
        $where_conditions[] = "(descripcion LIKE ? OR codigo LIKE ?)";
        $params[] = "%{$filtros['busqueda']}%";
        $params[] = "%{$filtros['busqueda']}%";
        $tipos .= "ss";
    }
    
    if (!empty($filtros['rubro_filtro'])) {
        $where_conditions[] = "rubro = ?";
        $params[] = $filtros['rubro_filtro'];
        $tipos .= "s";
    }
    
    if (!empty($filtros['nivel_filtro'])) {
        $where_conditions[] = "nivel_aparicion = ?";
        $params[] = $filtros['nivel_filtro'];
        $tipos .= "i";
    }
    
    if (!empty($filtros['stock_filtro'])) {
        if ($filtros['stock_filtro'] === 'disponible') {
            $where_conditions[] = "stock > 0";
        } elseif ($filtros['stock_filtro'] === 'agotado') {
            $where_conditions[] = "stock = 0";
        }
    }
    
    $where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";
    
    echo "<p><strong>WHERE clause:</strong> " . htmlspecialchars($where_clause) . "</p>";
    echo "<p><strong>Parámetros:</strong> " . implode(", ", $params) . "</p>";
    echo "<p><strong>Tipos:</strong> $tipos</p>";
    
    echo "<h3>3. Prueba de consulta con filtros:</h3>";
    
    $sql = "SELECT COUNT(*) as total FROM articulos $where_clause";
    echo "<p><strong>SQL Count:</strong> " . htmlspecialchars($sql) . "</p>";
    
    if (!empty($params)) {
        $stmt = $db->prepare($sql);
        if (!$stmt) {
            throw new Exception("Error preparando consulta: " . $db->error);
        }
        echo "<p>✅ Consulta preparada correctamente</p>";
        
        $stmt->bind_param($tipos, ...$params);
        echo "<p>✅ Parámetros vinculados correctamente</p>";
        
        if (!$stmt->execute()) {
            throw new Exception("Error ejecutando consulta: " . $stmt->error);
        }
        echo "<p>✅ Consulta ejecutada correctamente</p>";
        
        $result = $stmt->get_result();
        $total = $result->fetch_assoc()['total'];
        echo "<p><strong>Total de productos con filtros:</strong> $total</p>";
        
    } else {
        $result = $db->query($sql);
        if (!$result) {
            throw new Exception("Error en consulta: " . $db->error);
        }
        $total = $result->fetch_assoc()['total'];
        echo "<p><strong>Total de productos:</strong> $total</p>";
    }
    
    echo "<h3>4. Prueba de consulta principal con ordenamiento:</h3>";
    
    $orden = 'nivel_aparicion';
    $por_pagina = 5;
    $offset = 0;
    
    if ($orden === 'nivel_aparicion') {
        $sql_main = "SELECT id, descripcion, nivel_aparicion, rubro FROM articulos $where_clause 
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
    }
    
    echo "<p><strong>SQL Main:</strong> " . htmlspecialchars($sql_main) . "</p>";
    
    if (!empty($params)) {
        $stmt_main = $db->prepare($sql_main);
        if (!$stmt_main) {
            throw new Exception("Error preparando consulta principal: " . $db->error);
        }
        echo "<p>✅ Consulta principal preparada correctamente</p>";
        
        $stmt_main->bind_param($tipos, ...$params);
        echo "<p>✅ Parámetros vinculados correctamente</p>";
        
        if (!$stmt_main->execute()) {
            throw new Exception("Error ejecutando consulta principal: " . $stmt_main->error);
        }
        echo "<p>✅ Consulta principal ejecutada correctamente</p>";
        
        $result_main = $stmt_main->get_result();
        
        if ($result_main && $result_main->num_rows > 0) {
            echo "<p><strong>Productos encontrados:</strong></p>";
            echo "<table border='1' style='border-collapse: collapse;'>";
            echo "<tr><th>ID</th><th>Descripción</th><th>Nivel</th><th>Rubro</th></tr>";
            
            while ($row = $result_main->fetch_assoc()) {
                echo "<tr>";
                echo "<td>{$row['id']}</td>";
                echo "<td>{$row['descripcion']}</td>";
                echo "<td>{$row['nivel_aparicion']}</td>";
                echo "<td>{$row['rubro']}</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No se encontraron productos con los filtros aplicados</p>";
        }
        
    } else {
        $result_main = $db->query($sql_main);
        if (!$result_main) {
            throw new Exception("Error en consulta principal: " . $db->error);
        }
        
        if ($result_main->num_rows > 0) {
            echo "<p><strong>Productos encontrados:</strong></p>";
            echo "<table border='1' style='border-collapse: collapse;'>";
            echo "<tr><th>ID</th><th>Descripción</th><th>Nivel</th><th>Rubro</th></tr>";
            
            while ($row = $result_main->fetch_assoc()) {
                echo "<tr>";
                echo "<td>{$row['id']}</td>";
                echo "<td>{$row['descripcion']}</td>";
                echo "<td>{$row['nivel_aparicion']}</td>";
                echo "<td>{$row['rubro']}</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No se encontraron productos</p>";
        }
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<h3>Enlaces:</h3>";
echo "<p><a href='admin_productos.php' target='_blank'>🔗 Gestión de Productos</a></p>";
echo "<p><a href='verificar_ordenamiento.php' target='_blank'>🔗 Verificar Ordenamiento</a></p>";
?>
