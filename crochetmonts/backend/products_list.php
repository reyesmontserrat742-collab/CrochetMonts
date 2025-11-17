<?php
require __DIR__ . '/db.php';

header('Content-Type: application/json; charset=utf-8');

try {
  $pdo = getPDO();
  $stmt = $pdo->query("SELECT * FROM products WHERE is_active = 1 OR is_active IS NULL");
  $products = $stmt->fetchAll();
  echo json_encode(['ok' => true, 'products' => $products]);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
