<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$sql = "SELECT * FROM usuarios WHERE email = :e LIMIT 1";

require_once __DIR__ . '/db.php';

function registrarUsuario($nombre, $email, $passwordPlano) {
    $pdo = getPDO();

    $hash = password_hash($passwordPlano, PASSWORD_BCRYPT);

    $sql = "INSERT INTO usuarios (nombre, email, password, rol)
            VALUES (:n, :e, :p, 'cliente')";
    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute([
            ':n' => $nombre,
            ':e' => $email,
            ':p' => $hash
        ]);
        return true;
    } catch (PDOException $e) {
        return false; // correo duplicado, etc
    }
}

function loginUsuario($email, $passwordPlano) {
    $pdo = getPDO();

    $sql = "SELECT * FROM usuarios WHERE email = :e LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':e' => $email]);
    $user = $stmt->fetch();

    if ($user && password_verify($passwordPlano, $user['password'])) {
        $_SESSION['usuario_id']    = $user['id'];
        $_SESSION['usuario_nombre'] = $user['nombre'];
        $_SESSION['usuario_email']  = $user['email'];
        $_SESSION['usuario_rol']    = $user['rol'];
        return true;
    }

    return false;
}

function usuarioActual() {
    if (isset($_SESSION['usuario_id'])) {
        return [
            'id'     => $_SESSION['usuario_id'],
            'nombre' => $_SESSION['usuario_nombre'],
            'email'  => $_SESSION['usuario_email'],
            'rol'    => $_SESSION['usuario_rol'] ?? 'cliente',
        ];
    }
    return null;
}

function estaLogueado() {
    return isset($_SESSION['usuario_id']);
}

function esAdmin() {
    return isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] === 'admin';
}
