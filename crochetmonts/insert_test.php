<?php
require 'backend/db.php';
$pdo = getPDO();

$sql = "INSERT INTO productos (nombre, precio) VALUES ('Bouquet prueba', 150)";
$pdo->query($sql);

echo "Producto insertado correctamente";
