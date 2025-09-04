<?php
require_once 'conexion.php';

class ClienteManager {
    private $conexion;
    
    public function __construct() {
        $conexion_obj = new Conexion();
        $this->conexion = $conexion_obj->getConexion();
    }
    
    /**
     * Registrar un nuevo cliente
     */
    public function registrarCliente($datos) {
        try {
            // Verificar si el email ya existe
            $stmt = $this->conexion->prepare("SELECT id FROM clientes WHERE email = ?");
            $stmt->bind_param("s", $datos['email']);
            $stmt->execute();
            $resultado = $stmt->get_result();
            
            if ($resultado->num_rows > 0) {
                return ['success' => false, 'message' => 'El email ya está registrado'];
            }
            
            // Hash de la contraseña
            $password_hash = password_hash($datos['password'], PASSWORD_DEFAULT);
            
            // Generar token de verificación
            $token_verificacion = bin2hex(random_bytes(32));
            
            // Insertar cliente
            $stmt = $this->conexion->prepare("
                INSERT INTO clientes (nombre, apellido, email, password, telefono, direccion, ciudad, provincia, codigo_postal, token_verificacion) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->bind_param("ssssssssss", 
                $datos['nombre'],
                $datos['apellido'],
                $datos['email'],
                $password_hash,
                $datos['telefono'],
                $datos['direccion'],
                $datos['ciudad'],
                $datos['provincia'],
                $datos['codigo_postal'],
                $token_verificacion
            );
            
            if ($stmt->execute()) {
                $cliente_id = $this->conexion->insert_id;
                
                // Crear dirección predeterminada
                if (!empty($datos['direccion'])) {
                    $this->crearDireccion($cliente_id, $datos);
                }
                
                return ['success' => true, 'cliente_id' => $cliente_id, 'message' => 'Cliente registrado exitosamente'];
            } else {
                return ['success' => false, 'message' => 'Error al registrar el cliente'];
            }
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Login de cliente
     */
    public function loginCliente($email, $password) {
        try {
            $stmt = $this->conexion->prepare("SELECT id, nombre, apellido, email, password, activo FROM clientes WHERE email = ?");
            if ($stmt === false) {
                return ['success' => false, 'message' => 'Error en la base de datos'];
            }
            
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $resultado = $stmt->get_result();
            
            if ($resultado->num_rows === 0) {
                return ['success' => false, 'message' => 'Email o contraseña incorrectos'];
            }
            
            $cliente = $resultado->fetch_assoc();
            
            if (!$cliente['activo']) {
                return ['success' => false, 'message' => 'Tu cuenta está desactivada'];
            }
            
            if (password_verify($password, $cliente['password'])) {
                // Actualizar último acceso
                $stmt = $this->conexion->prepare("UPDATE clientes SET ultimo_acceso = NOW() WHERE id = ?");
                $stmt->bind_param("i", $cliente['id']);
                $stmt->execute();
                
                return [
                    'success' => true, 
                    'cliente' => [
                        'id' => $cliente['id'],
                        'nombre' => $cliente['nombre'],
                        'apellido' => $cliente['apellido'],
                        'email' => $cliente['email']
                    ]
                ];
            } else {
                return ['success' => false, 'message' => 'Email o contraseña incorrectos'];
            }
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Obtener cliente por ID
     */
    public function obtenerCliente($id) {
        try {
            $stmt = $this->conexion->prepare("SELECT id, nombre, apellido, email, telefono, direccion, ciudad, provincia, codigo_postal FROM clientes WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $resultado = $stmt->get_result();
            
            if ($resultado->num_rows > 0) {
                return $resultado->fetch_assoc();
            }
            
            return null;
            
        } catch (Exception $e) {
            return null;
        }
    }
    
    /**
     * Crear dirección para cliente
     */
    private function crearDireccion($cliente_id, $datos) {
        try {
            $stmt = $this->conexion->prepare("
                INSERT INTO direcciones_clientes (cliente_id, tipo, nombre_direccion, direccion, ciudad, provincia, codigo_postal, telefono, predeterminada) 
                VALUES (?, 'casa', 'Dirección Principal', ?, ?, ?, ?, ?, 1)
            ");
            
            $stmt->bind_param("isssss", 
                $cliente_id,
                $datos['direccion'],
                $datos['ciudad'],
                $datos['provincia'],
                $datos['codigo_postal'],
                $datos['telefono']
            );
            
            return $stmt->execute();
            
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Obtener direcciones de un cliente
     */
    public function obtenerDirecciones($cliente_id) {
        try {
            $stmt = $this->conexion->prepare("SELECT * FROM direcciones_clientes WHERE cliente_id = ? ORDER BY predeterminada DESC, fecha_creacion ASC");
            $stmt->bind_param("i", $cliente_id);
            $stmt->execute();
            $resultado = $stmt->get_result();
            
            $direcciones = [];
            while ($row = $resultado->fetch_assoc()) {
                $direcciones[] = $row;
            }
            
            return $direcciones;
            
        } catch (Exception $e) {
            return [];
        }
    }
    
    /**
     * Verificar si el cliente está logueado
     */
    public static function clienteLogueado() {
        return isset($_SESSION['cliente_id']);
    }
    
    /**
     * Obtener datos del cliente logueado
     */
    public static function obtenerClienteLogueado() {
        if (self::clienteLogueado()) {
            $manager = new self();
            return $manager->obtenerCliente($_SESSION['cliente_id']);
        }
        return null;
    }
    
    /**
     * Cerrar sesión del cliente
     */
    public static function logout() {
        unset($_SESSION['cliente_id']);
        unset($_SESSION['cliente_nombre']);
        unset($_SESSION['cliente_email']);
        session_destroy();
    }
}

// Funciones de utilidad
function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validarPassword($password) {
    return strlen($password) >= 6;
}

function sanitizarInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Construir URL absoluta para redirecciones
 */
function construirUrlAbsoluta($ruta_relativa = 'index.php') {
    // Detectar protocolo
    $protocol = 'http';
    if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
        $protocol = 'https';
    } elseif (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
        $protocol = 'https';
    }
    
    // Obtener host
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    
    // Obtener ruta base del script actual
    $script_name = $_SERVER['SCRIPT_NAME'] ?? '';
    $base_path = dirname($script_name);
    
    // Construir URL base
    if ($base_path === '/' || $base_path === '\\' || $base_path === '.') {
        // Si estamos en la raíz del servidor web
        $base_url = $protocol . '://' . $host;
    } else {
        // Si estamos en un subdirectorio
        $base_url = $protocol . '://' . $host . $base_path;
        
        // Remover slash final si existe
        $base_url = rtrim($base_url, '/');
    }
    
    // Construir URL final
    $url_final = $base_url . '/' . ltrim($ruta_relativa, '/');
    
    return $url_final;
}
?>
