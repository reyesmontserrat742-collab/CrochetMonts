<?php
// backend/procesar_compra.php

require "db.php";
require "session_check.php"; // Protegido con sesión

$pdo = getPDO();

// Validar que haya productos seleccionados
if (!isset($_POST['productos'])) {
    header("Location: /crochetmonts/productos.php?error=noproductos");
    exit;
}

$productos = $_POST['productos'];
$total = 0;

// Calcular total leyendo precios reales de BD
foreach ($productos as $id => $data) {
    if (isset($data['seleccionado'])) {
        $cantidad = (int)$data['cantidad'];

        $stmt = $pdo->prepare("SELECT precio FROM productos WHERE id = ?");
        $stmt->execute([$id]);
        $prod = $stmt->fetch();

        if (!$prod) continue;

        $precio = $prod['precio'];
        $subtotal = $precio * $cantidad;
        $total += $subtotal;
    }
}

// Insertar en tabla ventas
$stmt = $pdo->prepare("INSERT INTO ventas (usuario_id, total) VALUES (?, ?)");
$stmt->execute([$_SESSION['usuario_id'], $total]);
$venta_id = $pdo->lastInsertId();

// Insertar detalle de venta
foreach ($productos as $id => $data) {
    if (isset($data['seleccionado'])) {
        $cantidad = (int)$data['cantidad'];

        $stmt = $pdo->prepare("SELECT precio FROM productos WHERE id = ?");
        $stmt->execute([$id]);
        $prod = $stmt->fetch();

        if (!$prod) continue;

        $precio = $prod['precio'];
        $subtotal = $precio * $cantidad;

        $stmt2 = $pdo->prepare("INSERT INTO detalle_venta 
        (venta_id, producto_id, cantidad, precio_unitario, subtotal, estado)
        VALUES (?, ?, ?, ?, ?, 'pendiente')");

        $stmt2->execute([$venta_id, $id, $cantidad, $precio, $subtotal]);
    }
}

header("Location: /crochetmonts/mis_compras.php?ok=1");
exit;
?>
