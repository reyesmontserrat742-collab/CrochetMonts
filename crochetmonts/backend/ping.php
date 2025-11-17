<?php
require 'db.php';
try {
  $pdo = getPDO();
  $c = $pdo->query("SELECT COUNT(*) AS c FROM products")->fetch()['c'];
  echo "Conexión exitosa a BD remota: $c productos";
} catch (Throwable $e) {
  echo "Error: " . $e->getMessage();
}
