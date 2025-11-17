<?php
// backend/guardar_contacto.php

require "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'] ?? '';
    $comentarios = $_POST['comentarios'] ?? '';

    if ($email === '' || $comentarios === '') {
        header("Location: /crochetmonts/contacto.php?error=1");
        exit;
    }

    $pdo = getPDO();

    $stmt = $pdo->prepare("INSERT INTO contactos (email, comentarios) VALUES (?, ?)");
    $stmt->execute([$email, $comentarios]);

    header("Location: /crochetmonts/contacto.php?ok=1");
    exit;
}
?>
