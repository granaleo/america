<?php
session_start();
require_once 'vendor/autoload.php';

// Configuración de Mercado Pago
MercadoPago\SDK::setAccessToken('TU_ACCESS_TOKEN');

// Crear preferencia
$preference = new MercadoPago\Preference();

// Configurar items
$items = array();
foreach ($_SESSION['carrito'] as $item) {
    $item_mp = new MercadoPago\Item();
    $item_mp->title = $item['descripcion'];
    $item_mp->quantity = $item['cantidad'];
    $item_mp->unit_price = $item['precio'];
    $items[] = $item_mp;
}

$preference->items = $items;

// Configurar pagador
$payer = new MercadoPago\Payer();
$payer->name = $_POST['nombre'];
$payer->email = $_POST['email'];
$preference->payer = $payer;

// URLs de retorno
$preference->back_urls = array(
    "success" => "https://tudominio.com/success",
    "failure" => "https://tudominio.com/failure",
    "pending" => "https://tudominio.com/pending"
);

// Auto retorno
$preference->auto_return = "approved";

// Guardar preferencia
$preference->save();

// Devolver ID de preferencia
echo json_encode(array('id' => $preference->id));
?> 