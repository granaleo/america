<?php
/**
 * Funciones simples para autenticación
 * Sin dependencias complejas, funciona en cualquier servidor
 */

/**
 * Verificar si el usuario está logueado
 */
function usuarioLogueado() {
    return isset($_SESSION['cliente_id']);
}

/**
 * Obtener datos del usuario logueado
 */
function obtenerUsuarioLogueado() {
    if (!usuarioLogueado()) {
        return null;
    }
    
    try {
        require_once 'conexion.php';
        $conexion = new Conexion();
        $mysqli = $conexion->getConexion();
        
        $stmt = $mysqli->prepare("SELECT id, nombre, apellido, email, telefono, direccion, ciudad, provincia, codigo_postal FROM clientes WHERE id = ?");
        $stmt->bind_param("i", $_SESSION['cliente_id']);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        if ($resultado->num_rows > 0) {
            return $resultado->fetch_assoc();
        }
        
        $conexion->cerrarConexion();
        return null;
        
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Registrar un nuevo usuario
 */
function registrarUsuario($datos) {
    try {
        require_once 'conexion.php';
        $conexion = new Conexion();
        $mysqli = $conexion->getConexion();
        
        // Verificar si el email ya existe
        $stmt = $mysqli->prepare("SELECT id FROM clientes WHERE email = ?");
        $stmt->bind_param("s", $datos['email']);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        if ($resultado->num_rows > 0) {
            return ['success' => false, 'message' => 'El email ya está registrado'];
        }
        
        // Hash de la contraseña
        $password_hash = password_hash($datos['password'], PASSWORD_DEFAULT);
        
        // Insertar cliente
        $stmt = $mysqli->prepare("
            INSERT INTO clientes (nombre, apellido, email, password, telefono, direccion, ciudad, provincia, codigo_postal) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->bind_param("sssssssss", 
            $datos['nombre'],
            $datos['apellido'],
            $datos['email'],
            $password_hash,
            $datos['telefono'],
            $datos['direccion'],
            $datos['ciudad'],
            $datos['provincia'],
            $datos['codigo_postal']
        );
        
        if ($stmt->execute()) {
            $conexion->cerrarConexion();
            return ['success' => true, 'message' => 'Usuario registrado exitosamente'];
        } else {
            $conexion->cerrarConexion();
            return ['success' => false, 'message' => 'Error al registrar el usuario'];
        }
        
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
    }
}

/**
 * Validar email
 */
function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Validar contraseña
 */
function validarPassword($password) {
    return strlen($password) >= 6;
}

/**
 * Sanitizar input
 */
function sanitizarInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}
?>
