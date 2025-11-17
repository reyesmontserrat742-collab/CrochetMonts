<?php
// backend/actualizar_estado.php

require "db.php";
require "session_check.php";

$pdo = getPDO();

$id_detalle = $_POST['detalle_id'] ?? 0;
$accion = $_POST['accion'] ?? '';

if (!$id_detalle || ($accion !== "recibido" && $accion !== "devuelto")) {
    header("Location: /crochetmonts/mis_compras.php?error=1");
    exit;
}

$stmt = $pdo->prepare("UPDATE detalle_venta SET estado = ? WHERE id = ?");
$stmt->execute([$accion, $id_detalle]);

header("Location: /crochetmonts/mis_compras.php?updated=1");
exit;
?>
