<?php
session_start();
require_once "../db/Conexion.php";

// Verificamos que la petición sea POST y el carrito no esté vacío
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_SESSION['carrito'])) {
    
    $conexion = Conexion::getInstancia();
    $dbh = $conexion->getDbh();
    
    $fk_usuario = $_SESSION['id_usuario']; 
    $carrito = $_SESSION['carrito'];
    
    // Calculamos el total final
    $total = 0;
    foreach ($carrito as $item) {
        $total += floatval($item['precio']) * intval($item['cantidad']);
    }

    try {
        $dbh->beginTransaction();

        // 1. Insertar en la tabla 'pedido'
        $sqlPedido = "INSERT INTO pedido (fk_usuario, total, estado, creada) VALUES (?, ?, 'Pendiente', NOW())";
        $stmt = $dbh->prepare($sqlPedido);
        $stmt->execute([$fk_usuario, $total]);
        
        $fk_orden = $dbh->lastInsertId();

        // 2. Insertar cada producto en la tabla 'item_pedido'
        $sqlItem = "INSERT INTO item_pedido (fk_orden, fk_producto, cantidad) VALUES (?, ?, ?)";
        $stmtItem = $dbh->prepare($sqlItem);

        foreach ($carrito as $id_producto => $item) {
            $stmtItem->execute([
                $fk_orden, 
                $id_producto, 
                $item['cantidad']
            ]);
        }

        $dbh->commit();
        
        // Vaciamos el carrito de la sesión
        unset($_SESSION['carrito']);
        
        // --- DIRECCIÓN CORREGIDA ---
        header("Location: ../../public/cliente_ver_pedidos.php?status=success");
        exit();

    } catch (Exception $e) {
        $dbh->rollBack();
        error_log("Error al procesar la orden: " . $e->getMessage());
        header("Location: ../../public/carrito.php?error=db");
        exit();
    }
} else {
    header("Location: ../../public/cliente_vista.php");
    exit();
}