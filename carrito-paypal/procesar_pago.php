<?php
session_start();
require 'config/conexion.php';

$json = file_get_contents('php://input');
$datos = json_decode($json, true);

if (is_array($datos) && !empty($_SESSION['carrito'])) {
    $id_transaccion = $datos['id_transaccion'];
    $total = $datos['total'];
    $estado = $datos['estado'];

    // 1. Guardar el registro de la venta exitosa
    $stmt = $pdo->prepare("INSERT INTO ventas (id_transaccion, total, estado) VALUES (?, ?, ?)");
    $stmt->execute([$id_transaccion, $total, $estado]);

    // 2. Descontar las unidades compradas del Stock en la Base de Datos
    foreach ($_SESSION['carrito'] as $id_producto => $item) {
        $cantidad_comprada = $item['cantidad'];
        
        // Restar del stock actual asegurando que no baje de 0
        $stmt_stock = $pdo->prepare("UPDATE productos SET stock = GREATEST(stock - ?, 0) WHERE id = ?");
        $stmt_stock->execute([$cantidad_comprada, $id_producto]);
    }

    // 3. Limpiar el carrito de compras
    unset($_SESSION['carrito']);
    
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error']);
}
?>