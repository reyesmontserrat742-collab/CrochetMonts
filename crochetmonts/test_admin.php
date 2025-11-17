<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/backend/db.php';

$pdo = getPDO();

$stmt = $pdo->prepare("SELECT id, nombre, email, password, rol FROM usuarios WHERE email = :e");
$stmt->execute([':e' => 'admin@cm.com']);
$user = $stmt->fetch();

echo "<pre>";
echo "Fila encontrada en la BD:\n";
var_dump($user);
echo "\n\nResultado de password_verify('admin123'):\n";

if ($user) {
    var_dump(password_verify('admin123', $user['password']));
} else {
    echo "No se encontró ningun usuario con ese correo.\n";
}
echo "</pre>";
