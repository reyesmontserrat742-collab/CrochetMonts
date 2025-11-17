<?php
require_once __DIR__ . '/backend/usuario.php';

$error = '';
$ok = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $pass   = trim($_POST['password'] ?? '');

    if ($nombre === '' || $email === '' || $pass === '') {
        $error = 'Todos los campos son obligatorios.';
    } else {
        if (registrarUsuario($nombre, $email, $pass)) {
            $ok = 'Registro exitoso. Ahora puedes iniciar sesión.';
        } else {
            $error = 'No se pudo registrar. ¿Tal vez el correo ya está usado?';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - CrochetMonts</title>
</head>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>

<main class="main-auth">
    <h1>Crear cuenta</h1>

    <?php if ($error): ?>
        <p class="mensaje-error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if ($ok): ?>
        <p class="mensaje-ok"><?= htmlspecialchars($ok) ?></p>
    <?php endif; ?>

    <form method="POST" class="form-auth">
        <label>
            Nombre:
            <input type="text" name="nombre" required>
        </label>
        <label>
            Correo electrónico:
            <input type="email" name="email" required>
        </label>
        <label>
            Contraseña:
            <input type="password" name="password" required>
        </label>
        <button type="submit" class="btn-primario">Registrarme</button>
    </form>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
