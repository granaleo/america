<?php
class Conexion {
    // Configuración para servidor local (XAMPP)
    private $host_local = "localhost";
    private $usuario_local = "root";
    private $password_local = "";
    private $base_datos_local = "america";
    
    // Configuración para servidor web (cambiar según tu hosting)
    private $host_web = "10.0.15.14"; // Cambiar por el host de tu hosting
    private $usuario_web = "americacomp_user";   // Cambiar por el usuario de tu hosting
    private $password_web = "Lower777!";      // Cambiar por la contraseña de tu hosting
    private $base_datos_web = "americacomp_db"; // Cambiar por el nombre de la BD en tu hosting
    
    private $conexion;

    public function __construct() {
        try {
            // Detectar si estamos en servidor local o web
            $is_local = false;
            
            // Verificar si estamos ejecutando desde CLI
            if (php_sapi_name() === 'cli') {
                // Si es CLI, asumir que es local
                $is_local = true;
            } else {
                // Verificar variables de servidor
                if (isset($_SERVER['SERVER_NAME']) && ($_SERVER['SERVER_NAME'] === 'localhost' || $_SERVER['SERVER_NAME'] === '127.0.0.1')) {
                    $is_local = true;
                } elseif (isset($_SERVER['HTTP_HOST']) && strpos($_SERVER['HTTP_HOST'], 'localhost') !== false) {
                    $is_local = true;
                }
            }
            
            if ($is_local) {
                // Servidor local
                $this->conexion = new mysqli($this->host_local, $this->usuario_local, $this->password_local, $this->base_datos_local);
            } else {
                // Servidor web
                $this->conexion = new mysqli($this->host_web, $this->usuario_web, $this->password_web, $this->base_datos_web);
            }
            
            if ($this->conexion->connect_error) {
                throw new Exception("Error de conexión: " . $this->conexion->connect_error);
            }
            
            // Configurar codificación UTF-8 completa
            $this->conexion->set_charset("utf8mb4");
            
            // Configurar collation y charset de la base de datos
            $this->conexion->query("SET NAMES utf8mb4");
            $this->conexion->query("SET CHARACTER SET utf8mb4");
            $this->conexion->query("SET collation_connection = 'utf8mb4_unicode_ci'");
            
        } catch (Exception $e) {
            die("Error: " . $e->getMessage());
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
}

// Función global para obtener conexión (compatibilidad con archivos existentes)
function obtenerConexion() {
    return new Conexion();
}
?> 