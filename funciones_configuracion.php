<?php
/**
 * Funciones para manejar las configuraciones del sitio
 */

function obtenerConfiguracion($clave, $valor_por_defecto = null) {
    require_once 'conexion.php';
    $conexion_obj = new Conexion();
    $conexion = $conexion_obj->getConexion();
    
    if ($conexion->connect_error) {
        return $valor_por_defecto;
    }
    
    $sql = "SELECT valor FROM configuracion WHERE clave = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $clave);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    if ($resultado->num_rows > 0) {
        $row = $resultado->fetch_assoc();
        return $row['valor'];
    }
    
    return $valor_por_defecto;
}

function mostrarElemento($clave, $valor_por_defecto = '1') {
    $valor = obtenerConfiguracion($clave, $valor_por_defecto);
    return $valor == '1';
}

function obtenerTodasLasConfiguraciones() {
    require_once 'conexion.php';
    $conexion_obj = new Conexion();
    $conexion = $conexion_obj->getConexion();
    $configuraciones = [];
    
    if ($conexion->connect_error) {
        return $configuraciones;
    }
    
    $sql = "SELECT clave, valor FROM configuracion";
    $resultado = $conexion->query($sql);
    
    while ($row = $resultado->fetch_assoc()) {
        $configuraciones[$row['clave']] = $row['valor'];
    }
    
    return $configuraciones;
}

// Funciones específicas para elementos de la página principal
function mostrarPrecios() {
    return mostrarElemento('mostrar_precios', '1');
}

function mostrarOfertasEspeciales() {
    return mostrarElemento('mostrar_ofertas_especiales', '1');
}

function mostrarProductosDestacados() {
    return mostrarElemento('mostrar_productos_destacados', '1');
}

function mostrarMasProductos() {
    return mostrarElemento('mostrar_mas_productos', '1');
}

function mostrarCarritoProductos() {
    return mostrarElemento('mostrar_carrito_productos', '1');
}

function mostrarStockProductos() {
    return mostrarElemento('mostrar_stock_productos', '1');
}

function mostrarCategorias() {
    return mostrarElemento('mostrar_categorias', '1');
}

function mostrarBusqueda() {
    return mostrarElemento('mostrar_busqueda', '1');
}

// Funciones para información de contacto
function obtenerEmailContacto() {
    return obtenerConfiguracion('email_contacto', 'info@americacomputacion.com');
}

function obtenerTelefonoContacto() {
    return obtenerConfiguracion('telefono_contacto', '+54 11 1234-5678');
}

function obtenerDireccionContacto() {
    return obtenerConfiguracion('direccion_contacto', 'Av. Principal 123, Buenos Aires');
}

function obtenerHorariosAtencion() {
    return obtenerConfiguracion('horarios_atencion', 'Lunes a Viernes 9:00 - 18:00');
}

// Funciones para información general del sitio
function obtenerNombreSitio() {
    return obtenerConfiguracion('nombre_sitio', 'América Computación');
}

function obtenerDescripcionSitio() {
    return obtenerConfiguracion('descripcion_sitio', 'Tu tienda de confianza en tecnología');
}
?> 