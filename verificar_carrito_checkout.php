<?php
echo "<h2>Verificación del Carrito en Checkout</h2>";

echo "<h3>1. Información de la sesión actual:</h3>";

// Iniciar sesión si no está iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

echo "<p><strong>ID de sesión:</strong> " . session_id() . "</p>";
echo "<p><strong>Estado de sesión:</strong> " . (session_status() == PHP_SESSION_ACTIVE ? 'Activa' : 'Inactiva') . "</p>";

echo "<h3>2. Contenido del carrito en sesión:</h3>";

if (isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])) {
    echo "<p style='color: green;'>✅ Carrito encontrado en sesión</p>";
    echo "<p><strong>Número de productos:</strong> " . count($_SESSION['carrito']) . "</p>";
    
    echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 15px 0;'>";
    echo "<tr style='background-color: #f0f0f0;'>";
    echo "<th>Índice</th><th>Código</th><th>Descripción</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th>";
    echo "</tr>";
    
    foreach ($_SESSION['carrito'] as $index => $item) {
        echo "<tr>";
        echo "<td>{$index}</td>";
        echo "<td><strong>{$item['codigo']}</strong></td>";
        echo "<td>{$item['descripcion']}</td>";
        echo "<td>\${$item['precio']}</td>";
        echo "<td>{$item['cantidad']}</td>";
        echo "<td>\$" . number_format($item['precio'] * $item['cantidad'], 2, ',', '.') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Calcular total
    $total = 0;
    foreach ($_SESSION['carrito'] as $item) {
        $total += $item['precio'] * $item['cantidad'];
    }
    echo "<p><strong>Total del carrito:</strong> \$" . number_format($total, 2, ',', '.') . "</p>";
    
} else {
    echo "<p style='color: orange;'>⚠️ No hay carrito en la sesión o está vacío</p>";
    
    // Mostrar todas las variables de sesión para debugging
    echo "<h4>Variables de sesión disponibles:</h4>";
    if (!empty($_SESSION)) {
        echo "<ul>";
        foreach ($_SESSION as $key => $value) {
            if (is_array($value)) {
                echo "<li><strong>{$key}:</strong> Array con " . count($value) . " elementos</li>";
            } else {
                echo "<li><strong>{$key}:</strong> " . htmlspecialchars($value) . "</li>";
            }
        }
        echo "</ul>";
    } else {
        echo "<p>No hay variables de sesión</p>";
    }
}

echo "<h3>3. Simulación del formulario de checkout:</h3>";

// Simular los campos ocultos que se enviarían desde checkout.php
if (isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])) {
    echo "<p><strong>Campos ocultos que se enviarían:</strong></p>";
    echo "<div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 15px 0;'>";
    
    foreach ($_SESSION['carrito'] as $item) {
        echo "<p><code>&lt;input type=\"hidden\" name=\"productos[]\" value=\"{$item['codigo']}\"&gt;</code></p>";
        echo "<p><code>&lt;input type=\"hidden\" name=\"cantidades[]\" value=\"{$item['cantidad']}\"&gt;</code></p>";
    }
    
    echo "</div>";
    
    echo "<p><strong>Datos POST que se enviarían a procesar_pago.php:</strong></p>";
    echo "<pre style='background-color: #e9ecef; padding: 10px; border-radius: 3px; overflow-x: auto;'>";
    echo "POST data:\n";
    echo "productos[] = " . implode(', ', array_column($_SESSION['carrito'], 'codigo')) . "\n";
    echo "cantidades[] = " . implode(', ', array_column($_SESSION['carrito'], 'cantidad')) . "\n";
    echo "nombre = [nombre del cliente]\n";
    echo "email = [email del cliente]\n";
    echo "telefono = [teléfono del cliente]\n";
    echo "direccion = [dirección del cliente]\n";
    echo "ciudad = [ciudad del cliente]\n";
    echo "provincia = [provincia del cliente]\n";
    echo "codigo_postal = [código postal del cliente]\n";
    echo "metodo_pago = [método de pago]";
    echo "</pre>";
    
} else {
    echo "<p style='color: red;'>❌ No se puede simular el formulario sin carrito</p>";
}

echo "<h3>4. Verificación de la estructura del carrito:</h3>";

if (isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])) {
    $errores_estructura = [];
    
    foreach ($_SESSION['carrito'] as $index => $item) {
        $errores_item = [];
        
        // Verificar campos requeridos
        if (!isset($item['codigo']) || empty($item['codigo'])) {
            $errores_item[] = "Campo 'codigo' faltante o vacío";
        }
        
        if (!isset($item['descripcion']) || empty($item['descripcion'])) {
            $errores_item[] = "Campo 'descripcion' faltante o vacío";
        }
        
        if (!isset($item['precio']) || !is_numeric($item['precio'])) {
            $errores_item[] = "Campo 'precio' faltante o no es numérico";
        }
        
        if (!isset($item['cantidad']) || !is_numeric($item['cantidad']) || $item['cantidad'] <= 0) {
            $errores_item[] = "Campo 'cantidad' faltante, no es numérico o es <= 0";
        }
        
        if (!empty($errores_item)) {
            $errores_estructura[] = "Producto {$index}: " . implode(', ', $errores_item);
        }
    }
    
    if (empty($errores_estructura)) {
        echo "<p style='color: green;'>✅ Estructura del carrito es correcta</p>";
    } else {
        echo "<p style='color: red;'>❌ Errores en la estructura del carrito:</p>";
        echo "<ul>";
        foreach ($errores_estructura as $error) {
            echo "<li>{$error}</li>";
        }
        echo "</ul>";
    }
}

echo "<h3>5. Prueba de agregar producto al carrito:</h3>";

// Formulario para agregar un producto de prueba al carrito
echo "<form method='POST' style='background-color: #e9ecef; padding: 20px; border-radius: 5px; margin: 20px 0;'>";
echo "<h4>Agregar Producto de Prueba al Carrito:</h4>";
echo "<div style='margin-bottom: 15px;'>";
echo "<label for='codigo_prueba'><strong>Código del producto:</strong></label><br>";
echo "<input type='text' name='codigo_prueba' id='codigo_prueba' value='TEST001' required style='width: 200px; padding: 5px;'>";
echo "</div>";
echo "<div style='margin-bottom: 15px;'>";
echo "<label for='descripcion_prueba'><strong>Descripción:</strong></label><br>";
echo "<input type='text' name='descripcion_prueba' id='descripcion_prueba' value='Producto de Prueba' required style='width: 300px; padding: 5px;'>";
echo "</div>";
echo "<div style='margin-bottom: 15px;'>";
echo "<label for='precio_prueba'><strong>Precio:</strong></label><br>";
echo "<input type='number' name='precio_prueba' id='precio_prueba' value='100.00' step='0.01' min='0' required style='width: 150px; padding: 5px;'>";
echo "</div>";
echo "<div style='margin-bottom: 15px;'>";
echo "<label for='cantidad_prueba'><strong>Cantidad:</strong></label><br>";
echo "<input type='number' name='cantidad_prueba' id='cantidad_prueba' value='1' min='1' required style='width: 100px; padding: 5px;'>";
echo "</div>";
echo "<button type='submit' name='agregar_prueba' style='background-color: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin-right: 10px;'>Agregar al Carrito</button>";
echo "<button type='submit' name='limpiar_carrito' style='background-color: #dc3545; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;'>Limpiar Carrito</button>";
echo "</form>";

// Procesar formulario
if (isset($_POST['agregar_prueba'])) {
    if (!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = [];
    }
    
    $producto_prueba = [
        'codigo' => $_POST['codigo_prueba'],
        'descripcion' => $_POST['descripcion_prueba'],
        'precio' => (float)$_POST['precio_prueba'],
        'cantidad' => (int)$_POST['cantidad_prueba']
    ];
    
    $_SESSION['carrito'][] = $producto_prueba;
    
    echo "<div style='background-color: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 15px 0;'>";
    echo "<p>✅ Producto agregado al carrito exitosamente</p>";
    echo "<p><strong>Recarga la página para ver el carrito actualizado</strong></p>";
    echo "</div>";
}

if (isset($_POST['limpiar_carrito'])) {
    unset($_SESSION['carrito']);
    echo "<div style='background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin: 15px 0;'>";
    echo "<p>🗑️ Carrito limpiado exitosamente</p>";
    echo "<p><strong>Recarga la página para ver el carrito vacío</strong></p>";
    echo "</div>";
}

echo "<h3>6. Enlaces de prueba:</h3>";
echo "<p><a href='checkout.php' target='_blank'>🔗 Página de Checkout</a></p>";
echo "<p><a href='debug_stock_checkout.php' target='_blank'>🔗 Debug de Stock en Checkout</a></p>";
echo "<p><a href='verificar_checkout_stock.php' target='_blank'>🔗 Verificación del Checkout</a></p>";
echo "<p><a href='admin_productos.php' target='_blank'>🔗 Administración de Productos</a></p>";

echo "<h3>7. Instrucciones para probar:</h3>";
echo "<ol>";
echo "<li>Agregar productos al carrito usando el formulario de arriba</li>";
echo "<li>Ir a checkout.php para ver el formulario de compra</li>";
echo "<li>Completar el checkout y enviar a procesar_pago.php</li>";
echo "<li>Verificar en el código fuente de la página de confirmación los comentarios HTML de debugging</li>";
echo "<li>Verificar en admin_productos.php si el stock se actualizó</li>";
echo "</ol>";
?>
