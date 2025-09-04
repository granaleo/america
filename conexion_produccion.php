<?php
/**
 * Archivo de conexión para el servidor de producción
 * Este archivo debe configurarse con las credenciales correctas del servidor
 */

class ConexionProduccion {
    private $host;
    private $usuario;
    private $password;
    private $base_datos;
    private $conexion;
    
    public function __construct() {
        // Detectar si estamos en desarrollo local o en producción
        if ($_SERVER['HTTP_HOST'] === 'localhost' || strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false) {
            // Entorno local (XAMPP)
            $this->host = "localhost";
            $this->usuario = "root";
            $this->password = "";
            $this->base_datos = "america";
        } else {
            // Entorno de producción
            $this->host = "10.0.15.14"; // Cambiar por el host correcto del servidor
            $this->usuario = "americacomp_user"; // Cambiar por el usuario correcto
            $this->password = "Lower777!"; // Cambiar por la contraseña correcta
            $this->base_datos = "americacomp_db"; // Cambiar por el nombre correcto de la BD
        }
        
        try {
            $this->conexion = new mysqli($this->host, $this->usuario, $this->password, $this->base_datos);
            
            if ($this->conexion->connect_error) {
                throw new Exception("Error de conexión: " . $this->conexion->connect_error);
            }
            
            $this->conexion->set_charset("utf8");
        } catch (Exception $e) {
            // En producción, no mostrar errores detallados por seguridad
            error_log("Error de conexión a BD: " . $e->getMessage());
            die("Error de conexión a la base de datos. Contacte al administrador.");
        }
    }
    
    public function getConexion() {
        return $this->conexion;
    }
    
    public function cerrarConexion() {
        if ($this->conexion) {
            $this->conexion->close();
        }
    }
    
    public function getInfoConexion() {
        return [
            'host' => $this->host,
            'usuario' => $this->usuario,
            'base_datos' => $this->base_datos,
            'entorno' => ($_SERVER['HTTP_HOST'] === 'localhost') ? 'local' : 'produccion'
        ];
    }
}

// Función helper para obtener conexión según el entorno
function obtenerConexion() {
    static $conexion = null;
    
    if ($conexion === null) {
        // Intentar usar la clase de producción primero
        if (class_exists('ConexionProduccion')) {
            $conexion = new ConexionProduccion();
        } else {
            // Fallback a la clase original
            require_once 'conexion.php';
            $conexion = new Conexion();
        }
    }
    
    return $conexion;
}

// Función helper para obtener mysqli directamente
function obtenerMysqli() {
    $conexion = obtenerConexion();
    return $conexion->getConexion();
}
?>
