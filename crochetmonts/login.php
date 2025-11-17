<?php
require_once __DIR__ . '/backend/usuario.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = trim($_POST['password'] ?? '');

    if (loginUsuario($email, $pass)) {
        header("Location: /crochetmonts/index.php");
        exit;
    } else {
        $error = 'Correo o contraseña incorrectos.';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión - CrochetMonts</title>
</head>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>

<main class="main-auth">
    <h1>Iniciar sesión</h1>

    <?php if ($error): ?>
        <p class="mensaje-error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" class="form-auth">
        <label>
            Correo electrónico:
            <input type="email" name="email" required>
        </label>
        <label>
            Contraseña:
            <input type="password" name="password" required>
        </label>
        <button type="submit" class="btn-primario">Entrar</button>
    </form>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
