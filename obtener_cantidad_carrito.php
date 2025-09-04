<?php
session_start();

$cantidad = 0;
if (isset($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $item) {
        $cantidad += $item['cantidad'];
    }
}

header('Content-Type: application/json');
echo json_encode(['cantidad' => $cantidad]);
?> 