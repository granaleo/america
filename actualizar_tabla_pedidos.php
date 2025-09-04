<?php
// Script para actualizar la tabla pedidos y agregar relación con clientes
require_once 'conexion.php';

try {
    $conexion_obj = new Conexion();
    $conexion = $conexion_obj->getConexion();
    
    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }
    
    echo "<h2>Actualizando tabla de pedidos...</h2>";
    
    // 1. Verificar si la tabla pedidos existe
    $check_pedidos = $conexion->query("SHOW TABLES LIKE 'pedidos'");
    if ($check_pedidos->num_rows === 0) {
        echo "<p style='color: red;'>❌ La tabla 'pedidos' no existe. Creando tabla...</p>";
        
        // Crear tabla pedidos con cliente_id
        $sql_create = "CREATE TABLE pedidos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            cliente_id INT NULL,
            nombre VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
            email VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
            telefono VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
            direccion VARCHAR(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
            ciudad VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
            provincia VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
            codigo_postal VARCHAR(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
            metodo_pago VARCHAR(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
            total DECIMAL(10,2) NOT NULL,
            estado ENUM('pendiente', 'en_proceso', 'completado', 'cancelado') DEFAULT 'pendiente',
            entregado BOOLEAN DEFAULT FALSE,
            fecha_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE SET NULL,
            INDEX idx_cliente_id (cliente_id),
            INDEX idx_email (email),
            INDEX idx_fecha (fecha_pedido)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        if ($conexion->query($sql_create)) {
            echo "<p style='color: green;'>✅ Tabla 'pedidos' creada exitosamente con campo cliente_id</p>";
        } else {
            die("<p style='color: red;'>❌ Error al crear tabla: " . $conexion->error . "</p>");
        }
    } else {
        echo "<p style='color: green;'>✅ Tabla 'pedidos' encontrada</p>";
        
        // 2. Verificar si el campo cliente_id ya existe
        $check_column = $conexion->query("SHOW COLUMNS FROM pedidos LIKE 'cliente_id'");
        if ($check_column->num_rows === 0) {
            echo "<p style='color: orange;'>⚠️ Campo cliente_id no existe. Agregando...</p>";
            
            // Agregar campo cliente_id
            $sql_add_column = "ALTER TABLE pedidos ADD COLUMN cliente_id INT NULL AFTER id";
            if ($conexion->query($sql_add_column)) {
                echo "<p style='color: green;'>✅ Campo cliente_id agregado exitosamente</p>";
                
                // Agregar índice y foreign key
                $sql_add_index = "ALTER TABLE pedidos ADD INDEX idx_cliente_id (cliente_id)";
                $conexion->query($sql_add_index);
                
                $sql_add_fk = "ALTER TABLE pedidos ADD CONSTRAINT fk_pedidos_cliente 
                              FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE SET NULL";
                $conexion->query($sql_add_fk);
                
                echo "<p style='color: green;'>✅ Índice y foreign key agregados</p>";
            } else {
                die("<p style='color: red;'>❌ Error al agregar campo: " . $conexion->error . "</p>");
            }
        } else {
            echo "<p style='color: green;'>✅ Campo cliente_id ya existe</p>";
        }
    }
    
    // 3. Verificar si la tabla clientes existe
    $check_clientes = $conexion->query("SHOW TABLES LIKE 'clientes'");
    if ($check_clientes->num_rows === 0) {
        echo "<p style='color: red;'>❌ La tabla 'clientes' no existe. Creando...</p>";
        
        // Crear tabla clientes
        $sql_create_clientes = "CREATE TABLE clientes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nombre VARCHAR(100) NOT NULL,
            apellido VARCHAR(100) NOT NULL,
            email VARCHAR(150) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            telefono VARCHAR(20) DEFAULT NULL,
            direccion TEXT DEFAULT NULL,
            ciudad VARCHAR(100) DEFAULT NULL,
            provincia VARCHAR(100) DEFAULT NULL,
            codigo_postal VARCHAR(10) DEFAULT NULL,
            fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
            ultimo_acceso DATETIME DEFAULT NULL,
            activo TINYINT(1) DEFAULT 1,
            verificado TINYINT(1) DEFAULT 0,
            token_verificacion VARCHAR(255) DEFAULT NULL,
            INDEX idx_email (email),
            INDEX idx_activo (activo)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        if ($conexion->query($sql_create_clientes)) {
            echo "<p style='color: green;'>✅ Tabla 'clientes' creada exitosamente</p>";
        } else {
            die("<p style='color: red;'>❌ Error al crear tabla clientes: " . $conexion->error . "</p>");
        }
    } else {
        echo "<p style='color: green;'>✅ Tabla 'clientes' encontrada</p>";
    }
    
    // 4. Relacionar pedidos existentes con clientes por email
    echo "<p style='color: blue;'>🔄 Relacionando pedidos existentes con clientes...</p>";
    
    $sql_update = "UPDATE pedidos p 
                   INNER JOIN clientes c ON p.email = c.email 
                   SET p.cliente_id = c.id 
                   WHERE p.cliente_id IS NULL";
    
    $result = $conexion->query($sql_update);
    if ($result !== false) {
        $affected_rows = $conexion->affected_rows;
        echo "<p style='color: green;'>✅ Se relacionaron $affected_rows pedidos con clientes</p>";
    } else {
        echo "<p style='color: orange;'>⚠️ No se pudieron relacionar pedidos: " . $conexion->error . "</p>";
    }
    
    // 5. Crear clientes automáticamente para pedidos sin cliente
    echo "<p style='color: blue;'>🔄 Creando clientes para pedidos sin relación...</p>";
    
    $sql_insert_clientes = "INSERT INTO clientes (nombre, apellido, email, password, telefono, direccion, ciudad, provincia, codigo_postal, activo, verificado)
                           SELECT 
                               SUBSTRING_INDEX(nombre, ' ', 1) as nombre,
                               SUBSTRING_INDEX(nombre, ' ', -1) as apellido,
                               email,
                               '" . password_hash('cliente_temporal', PASSWORD_DEFAULT) . "' as password,
                               telefono,
                               direccion,
                               ciudad,
                               provincia,
                               codigo_postal,
                               1 as activo,
                               0 as verificado
                           FROM pedidos 
                           WHERE cliente_id IS NULL 
                           AND email NOT IN (SELECT email FROM clientes)";
    
    $result = $conexion->query($sql_insert_clientes);
    if ($result !== false) {
        $affected_rows = $conexion->affected_rows;
        echo "<p style='color: green;'>✅ Se crearon $affected_rows clientes nuevos</p>";
        
        // Ahora relacionar estos nuevos clientes
        $sql_update_new = "UPDATE pedidos p 
                          INNER JOIN clientes c ON p.email = c.email 
                          SET p.cliente_id = c.id 
                          WHERE p.cliente_id IS NULL";
        
        $result = $conexion->query($sql_update_new);
        if ($result !== false) {
            $affected_rows = $conexion->affected_rows;
            echo "<p style='color: green;'>✅ Se relacionaron $affected_rows pedidos adicionales</p>";
        }
    } else {
        echo "<p style='color: orange;'>⚠️ No se pudieron crear clientes: " . $conexion->error . "</p>";
    }
    
    // 6. Mostrar estadísticas finales
    echo "<h3>📊 Estadísticas Finales:</h3>";
    
    $sql_stats = "SELECT 
        COUNT(*) as total_pedidos,
        COUNT(cliente_id) as pedidos_con_cliente,
        COUNT(*) - COUNT(cliente_id) as pedidos_sin_cliente
    FROM pedidos";
    
    $result = $conexion->query($sql_stats);
    if ($result) {
        $stats = $result->fetch_assoc();
        echo "<p><strong>Total de pedidos:</strong> " . $stats['total_pedidos'] . "</p>";
        echo "<p><strong>Pedidos con cliente:</strong> " . $stats['pedidos_con_cliente'] . "</p>";
        echo "<p><strong>Pedidos sin cliente:</strong> " . $stats['pedidos_sin_cliente'] . "</p>";
    }
    
    // 7. Mostrar algunos ejemplos de relaciones
    echo "<h3>🔗 Ejemplos de Relaciones:</h3>";
    
    $sql_examples = "SELECT 
        p.id as pedido_id,
        p.nombre as pedido_nombre,
        p.email as pedido_email,
        c.id as cliente_id,
        CONCAT(c.nombre, ' ', c.apellido) as cliente_nombre
    FROM pedidos p
    LEFT JOIN clientes c ON p.cliente_id = c.id
    ORDER BY p.fecha_pedido DESC
    LIMIT 5";
    
    $result = $conexion->query($sql_examples);
    if ($result && $result->num_rows > 0) {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>Pedido ID</th><th>Nombre Pedido</th><th>Email</th><th>Cliente ID</th><th>Nombre Cliente</th></tr>";
        
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['pedido_id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['pedido_nombre']) . "</td>";
            echo "<td>" . htmlspecialchars($row['pedido_email']) . "</td>";
            echo "<td>" . ($row['cliente_id'] ?: 'Sin cliente') . "</td>";
            echo "<td>" . htmlspecialchars($row['cliente_nombre'] ?: 'Sin cliente') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    echo "<h2 style='color: green;'>✅ ¡Actualización completada exitosamente!</h2>";
    echo "<p><a href='admin_clientes.php'>Ir a Gestión de Clientes</a> | <a href='admin_pedidos.php'>Ir a Gestión de Pedidos</a></p>";
    
} catch (Exception $e) {
    die("<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>");
}
?>
