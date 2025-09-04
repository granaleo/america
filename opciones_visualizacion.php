<?php
/**
 * Funciones para manejar las opciones de visualización
 */

function obtenerOpcionVisualizacion($nombre, $valor_por_defecto = true) {
    try {
        require_once 'conexion.php';
        $conexion = new Conexion();
        $mysqli = $conexion->getConexion();
        
        $sql = "SELECT valor FROM opciones_visualizacion WHERE nombre = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("s", $nombre);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        if ($resultado->num_rows > 0) {
            $row = $resultado->fetch_assoc();
            $stmt->close();
            $conexion->cerrarConexion();
            return (bool)$row['valor'];
        }
        
        $stmt->close();
        $conexion->cerrarConexion();
        return $valor_por_defecto;
    } catch (Exception $e) {
        return $valor_por_defecto;
    }
}

function obtenerTodasLasOpciones() {
    try {
        require_once 'conexion.php';
        $conexion = new Conexion();
        $mysqli = $conexion->getConexion();
        $opciones = [];
        
        $sql = "SELECT nombre, valor FROM opciones_visualizacion";
        $resultado = $mysqli->query($sql);
        
        if ($resultado) {
            while ($row = $resultado->fetch_assoc()) {
                $opciones[$row['nombre']] = (bool)$row['valor'];
            }
        }
        
        $conexion->cerrarConexion();
        return $opciones;
    } catch (Exception $e) {
        return [];
    }
}

// Funciones específicas para elementos de la página principal
function mostrarPrecios() {
    return obtenerOpcionVisualizacion('mostrar_precios', true);
}

// Funciones específicas para precios por nivel
function mostrarPreciosOfertas() {
    return obtenerOpcionVisualizacion('mostrar_precios_ofertas', true);
}

function mostrarPreciosDestacados() {
    return obtenerOpcionVisualizacion('mostrar_precios_destacados', true);
}

function mostrarPreciosMasProductos() {
    return obtenerOpcionVisualizacion('mostrar_precios_mas_productos', true);
}

function mostrarOfertasEspeciales() {
    return obtenerOpcionVisualizacion('mostrar_ofertas_especiales', true);
}

function mostrarProductosDestacados() {
    return obtenerOpcionVisualizacion('mostrar_productos_destacados', true);
}

function mostrarMasProductos() {
    return obtenerOpcionVisualizacion('mostrar_mas_productos', true);
}

function mostrarStockProductos() {
    return obtenerOpcionVisualizacion('mostrar_stock_productos', true);
}

function mostrarCategorias() {
    return obtenerOpcionVisualizacion('mostrar_categorias', true);
}

// Funciones para carrito
function mostrarCarritoProductos() {
    return obtenerOpcionVisualizacion('mostrar_carrito_productos', true);
}

function mostrarCarritoHeader() {
    return obtenerOpcionVisualizacion('mostrar_carrito_header', true);
}

function mostrarContadorCarrito() {
    return obtenerOpcionVisualizacion('mostrar_contador_carrito', true);
}

// Funciones para navegación
function mostrarBusqueda() {
    return obtenerOpcionVisualizacion('mostrar_busqueda', true);
}

function mostrarMenuCategorias() {
    return obtenerOpcionVisualizacion('mostrar_menu_categorias', true);
}

function mostrarRubros() {
    return obtenerOpcionVisualizacion('mostrar_rubros', true);
}

// Funciones para información
function mostrarDescripcionProductos() {
    return obtenerOpcionVisualizacion('mostrar_descripcion_productos', true);
}

function mostrarCodigoProductos() {
    return obtenerOpcionVisualizacion('mostrar_codigo_productos', false);
}

function mostrarFechaProductos() {
    return obtenerOpcionVisualizacion('mostrar_fecha_productos', false);
}

// Funciones para contacto
function mostrarContactoHeader() {
    return obtenerOpcionVisualizacion('mostrar_contacto_header', true);
}

function mostrarRedesSociales() {
    return obtenerOpcionVisualizacion('mostrar_redes_sociales', true);
}

function mostrarHorarios() {
    return obtenerOpcionVisualizacion('mostrar_horarios', true);
}

function obtenerDescripcionSitio() {
    try {
        require_once 'conexion.php';
        $conexion = new Conexion();
        $mysqli = $conexion->getConexion();
        
        $sql = "SELECT valor FROM configuracion WHERE clave = 'descripcion_sitio'";
        $resultado = $mysqli->query($sql);
        
        if ($resultado && $resultado->num_rows > 0) {
            $row = $resultado->fetch_assoc();
            $conexion->cerrarConexion();
            return $row['valor'] ?: 'Confianza en tecnología';
        }
        
        $conexion->cerrarConexion();
        return 'Confianza en tecnología'; // Valor por defecto
    } catch (Exception $e) {
        return 'Confianza en tecnología'; // Valor por defecto
    }
}

// Función helper para mostrar elementos condicionalmente
function mostrarSi($opcion, $contenido) {
    if ($opcion) {
        echo $contenido;
    }
}

// Función helper para clases CSS condicionales
function claseSi($opcion, $clase_si, $clase_no = '') {
    return $opcion ? $clase_si : $clase_no;
}

// Función helper para mostrar precios según el nivel
function mostrarPreciosPorNivel($nivel) {
    switch ($nivel) {
        case 1:
            return mostrarPreciosOfertas();
        case 2:
            return mostrarPreciosDestacados();
        case 3:
            return mostrarPreciosMasProductos();
        case 0:
        default:
            return mostrarPrecios(); // Usar la opción general para productos de nivel 0
    }
}

// Función helper para mostrar carrito según el nivel (solo si se muestran precios)
function mostrarCarritoPorNivel($nivel) {
    return mostrarPreciosPorNivel($nivel) && mostrarCarritoProductos();
}
?> 