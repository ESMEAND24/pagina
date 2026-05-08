<?php
session_start();

$action     = $_GET['action'] ?? '';
$product_id = $_GET['id'] ?? '';
$nombre     = $_GET['nombre'] ?? '';
$precio     = $_GET['precio'] ?? 0;
$imagen     = $_GET['imagen'] ?? '';
$qty        = isset($_GET['qty']) ? intval($_GET['qty']) : 1;

if (!empty($action) && !empty($product_id)) {
    if (!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = [];
    }

    switch ($action) {
        case 'add':
            if (array_key_exists($product_id, $_SESSION['carrito'])) {
                $_SESSION['carrito'][$product_id]['cantidad'] += 1;
            } else {
                $_SESSION['carrito'][$product_id] = [
                    'id'       => $product_id,
                    'nombre'   => $nombre,
                    'precio'   => floatval($precio),
                    'cantidad' => 1,
                    'imagen'   => $imagen
                ];
            }
            break;

        case 'update':
            if (isset($_SESSION['carrito'][$product_id])) {
                $_SESSION['carrito'][$product_id]['cantidad'] = ($qty > 0) ? $qty : 1;
            }
            break;

        case 'remove':
            if (isset($_SESSION['carrito'][$product_id])) {
                unset($_SESSION['carrito'][$product_id]);
            }
            break;
    }
}

// Redirección automática al carrito
header("Location: ../../public/carrito.php");
exit();