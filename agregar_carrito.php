<?php
session_start();

// Verificar si la solicitud es POST y tiene datos JSON
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener los datos JSON del cuerpo de la solicitud
    $json = file_get_contents('php://input');
    $datos = json_decode($json, true);

    // Verificar que los datos necesarios estén presentes
    if (isset($datos['codigo']) && isset($datos['descripcion']) && isset($datos['precio']) && isset($datos['cantidad'])) {
        // Inicializar el carrito si no existe
        if (!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = array();
        }

        $codigo = $datos['codigo'];
        $cantidad = intval($datos['cantidad']);

        // Verificar si el producto ya está en el carrito
        if (isset($_SESSION['carrito'][$codigo])) {
            // Actualizar la cantidad si el producto ya existe
            $_SESSION['carrito'][$codigo]['cantidad'] += $cantidad;
        } else {
            // Agregar nuevo producto al carrito
            $_SESSION['carrito'][$codigo] = array(
                'codigo' => $datos['codigo'],
                'descripcion' => $datos['descripcion'],
                'precio' => floatval($datos['precio']),
                'cantidad' => $cantidad
            );
        }

        // Enviar respuesta exitosa
        echo json_encode(['success' => true]);
    } else {
        // Enviar respuesta de error si faltan datos
        echo json_encode(['success' => false, 'error' => 'Datos incompletos']);
    }
} else {
    // Enviar respuesta de error si no es una solicitud POST
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
}
?> 