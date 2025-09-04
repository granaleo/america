<?php
// Conectar a la base de datos
$conexion = new mysqli("localhost", "root", "", "america");

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Crear tabla de opciones de visualización
$sql_crear_tabla = "CREATE TABLE IF NOT EXISTS opciones_visualizacion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    descripcion VARCHAR(255),
    valor BOOLEAN DEFAULT 1,
    categoria VARCHAR(50) DEFAULT 'general',
    fecha_modificacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conexion->query($sql_crear_tabla) === TRUE) {
    echo "Tabla opciones_visualizacion creada exitosamente<br>";
} else {
    echo "Error creando tabla: " . $conexion->error . "<br>";
}

// Insertar opciones por defecto
$opciones_default = [
    // Opciones de productos
    ['mostrar_precios', 'Mostrar precios en productos', 1, 'productos'],
    ['mostrar_precios_ofertas', 'Mostrar precios en ofertas especiales (Nivel 1)', 1, 'productos'],
    ['mostrar_precios_destacados', 'Mostrar precios en productos destacados (Nivel 2)', 1, 'productos'],
    ['mostrar_precios_mas_productos', 'Mostrar precios en más productos (Nivel 3)', 1, 'productos'],
    ['mostrar_ofertas_especiales', 'Mostrar ofertas especiales', 1, 'productos'],
    ['mostrar_productos_destacados', 'Mostrar productos destacados', 1, 'productos'],
    ['mostrar_mas_productos', 'Mostrar sección "Más productos"', 1, 'productos'],
    ['mostrar_stock_productos', 'Mostrar stock disponible en productos', 1, 'productos'],
    ['mostrar_categorias', 'Mostrar categorías de productos', 1, 'productos'],
    
    // Opciones de carrito
    ['mostrar_carrito_productos', 'Mostrar botón de carrito en productos', 1, 'carrito'],
    ['mostrar_carrito_header', 'Mostrar carrito en el header', 1, 'carrito'],
    ['mostrar_contador_carrito', 'Mostrar contador de items en carrito', 1, 'carrito'],
    
    // Opciones de navegación
    ['mostrar_busqueda', 'Mostrar barra de búsqueda', 1, 'navegacion'],
    ['mostrar_menu_categorias', 'Mostrar menú de categorías', 1, 'navegacion'],
    
    // Opciones de información
    ['mostrar_descripcion_productos', 'Mostrar descripción de productos', 1, 'informacion'],
    ['mostrar_codigo_productos', 'Mostrar código de productos', 0, 'informacion'],
    ['mostrar_fecha_productos', 'Mostrar fecha de productos', 0, 'informacion'],
    
    // Opciones de contacto
    ['mostrar_contacto_header', 'Mostrar información de contacto en header', 1, 'contacto'],
    ['mostrar_redes_sociales', 'Mostrar redes sociales', 1, 'contacto'],
    ['mostrar_horarios', 'Mostrar horarios de atención', 1, 'contacto']
];

foreach ($opciones_default as $opcion) {
    $sql_check = "SELECT id FROM opciones_visualizacion WHERE nombre = ?";
    $stmt = $conexion->prepare($sql_check);
    $stmt->bind_param("s", $opcion[0]);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 0) {
        $sql_insert = "INSERT INTO opciones_visualizacion (nombre, descripcion, valor, categoria) VALUES (?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql_insert);
        $stmt->bind_param("ssis", $opcion[0], $opcion[1], $opcion[2], $opcion[3]);
        
        if ($stmt->execute()) {
            echo "Opción '{$opcion[0]}' insertada correctamente<br>";
        } else {
            echo "Error insertando opción '{$opcion[0]}': " . $stmt->error . "<br>";
        }
    } else {
        echo "Opción '{$opcion[0]}' ya existe<br>";
    }
}

echo "<br>Proceso completado. <a href='configuracion.php'>Ir a Configuración</a>";
?> 