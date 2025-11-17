<?php
require 'backend/db.php';

try {
    $pdo = getPDO();
    echo "✅ Conexión exitosa a la base de datos en la Laptop B";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
