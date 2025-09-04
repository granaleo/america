<?php
session_start();

echo "<h2>Debug del Carrito de Compras</h2>";

echo "<h3>1. Información de la sesión:</h3>";
echo "<p><strong>ID de sesión:</strong> " . session_id() . "</p>";
echo "<p><strong>Estado de sesión:</strong> " . (session_status() == PHP_SESSION_ACTIVE ? 'Activa' : 'Inactiva') . "</p>";

echo "<h3>2. Contenido del carrito:</h3>";

if (isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])) {
    echo "<p style='color: green;'>✅ Carrito encontrado en sesión</p>";
    echo "<p><strong>Número de productos:</strong> " . count($_SESSION['carrito']) . "</p>";
    
    echo "<h4>Estructura completa del carrito:</h4>";
    echo "<pre style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; overflow-x: auto;'>";
    echo htmlspecialchars(print_r($_SESSION['carrito'], true));
    echo "</pre>";
    
    echo "<h4>Análisis detallado de cada producto:</h4>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 15px 0;'>";
    echo "<tr style='background-color: #f0f0f0;'>";
    echo "<th>Clave</th><th>Código</th><th>Descripción</th><th>Precio</th><th>Cantidad</th><th>Campos Disponibles</th>";
    echo "</tr>";
    
    foreach ($_SESSION['carrito'] as $clave => $item) {
        echo "<tr>";
        echo "<td><strong>{$clave}</strong></td>";
        echo "<td>" . (isset($item['codigo']) ? htmlspecialchars($item['codigo']) : '<span style="color: red;">❌ NO DEFINIDO</span>') . "</td>";
        echo "<td>" . (isset($item['descripcion']) ? htmlspecialchars($item['descripcion']) : '<span style="color: red;">❌ NO DEFINIDO</span>') . "</td>";
        echo "<td>" . (isset($item['precio']) ? '$' . number_format($item['precio'], 2, ',', '.') : '<span style="color: red;">❌ NO DEFINIDO</span>') . "</td>";
        echo "<td>" . (isset($item['cantidad']) ? $item['cantidad'] : '<span style="color: red;">❌ NO DEFINIDO</span>') . "</td>";
        echo "<td>";
        if (is_array($item)) {
            echo "<ul style='margin: 0; padding-left: 20px;'>";
            foreach ($item as $campo => $valor) {
                $tipo = gettype($valor);
                echo "<li><strong>{$campo}:</strong> {$valor} ({$tipo})</li>";
            }
            echo "</ul>";
        } else {
            echo "No es un array";
        }
        echo "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<h4>Verificación del campo 'codigo':</h4>";
    foreach ($_SESSION['carrito'] as $clave => $item) {
        echo "<p><strong>Producto con clave '{$clave}':</strong></p>";
        echo "<ul>";
        echo "<li>¿Existe 'codigo'? " . (isset($item['codigo']) ? '✅ Sí' : '❌ No') . "</li>";
        if (isset($item['codigo'])) {
            echo "<li>Valor de 'codigo': '" . htmlspecialchars($item['codigo']) . "'</li>";
            echo "<li>¿Está vacío? " . (empty($item['codigo']) ? '✅ Sí' : '❌ No') . "</li>";
            echo "<li>¿Es null? " . (is_null($item['codigo']) ? '✅ Sí' : '❌ No') . "</li>";
        }
        echo "</ul>";
    }
    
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

echo "<h3>3. Prueba de agregar producto al carrito:</h3>";

// Formulario para agregar un producto de prueba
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
    
    $codigo = $_POST['codigo_prueba'];
    
    $producto_prueba = [
        'codigo' => $codigo,
        'descripcion' => $_POST['descripcion_prueba'],
        'precio' => (float)$_POST['precio_prueba'],
        'cantidad' => (int)$_POST['cantidad_prueba']
    ];
    
    $_SESSION['carrito'][$codigo] = $producto_prueba;
    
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

echo "<h3>4. Enlaces de prueba:</h3>";
echo "<p><a href='carrito.php' target='_blank'>🔗 Página del Carrito</a></p>";
echo "<p><a href='index.php' target='_blank'>🔗 Página Principal</a></p>";
echo "<p><a href='agregar_carrito.php' target='_blank'>🔗 Script de Agregar al Carrito</a></p>";

echo "<h3>5. Instrucciones para probar:</h3>";
echo "<ol>";
echo "<li>Agregar un producto de prueba usando el formulario de arriba</li>";
echo "<li>Verificar que el campo 'codigo' esté presente en el carrito</li>";
echo "<li>Ir a carrito.php para ver si se muestra el código</li>";
echo "<li>Si no funciona, revisar la estructura del carrito en este debug</li>";
echo "</ol>";
?>
