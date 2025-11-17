<?php
require_once __DIR__ . '/../backend/usuario.php';

if (!esAdmin()) {
    header("Location: /crochetmonts/index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin</title>
</head>
<body>

<?php include __DIR__ . '/../partials/header.php'; ?>

<main class="main-productos">
    <h1>Panel de Administración</h1>

    <p>Bienvenido, <?= htmlspecialchars($_SESSION['usuario_nombre']) ?>.</p>
    
    <ul>
        <li><a class="btn-primario" href="/crochetmonts/admin/productos.php">Gestionar productos</a></li>
        <li><a class="btn-primario" href="/crochetmonts/admin/compras.php">Ver todas las compras</a></li>
        <li><a class="btn-primario" href="/crochetmonts/admin/usuarios.php">Gestionar usuarios</a></li>
    </ul>
</main>

<?php include __DIR__ . '/../partials/footer.php'; ?>

</body>
</html>
