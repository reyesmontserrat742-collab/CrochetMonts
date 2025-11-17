<?php
require_once __DIR__ . '/backend/usuario.php';
require_once __DIR__ . '/backend/producto.php';

$categoria = isset($_GET['cat']) ? $_GET['cat'] : null;
$productos = obtenerProductos($categoria);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CrochetMonts - Productos</title>
</head>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>

<main class="main-productos">
    <h1>Nuestros productos</h1>

    <div class="grid-productos">
        <?php foreach ($productos as $prod): ?>
            <div class="card-producto">
                <?php if (!empty($prod['imagen'])): ?>
                    <img src="/crochetmonts/assets/img/<?= htmlspecialchars($prod['imagen']) ?>"
                         alt="<?= htmlspecialchars($prod['nombre']) ?>">
                <?php endif; ?>

                <h3><?= htmlspecialchars($prod['nombre']) ?></h3>
                <p class="descripcion"><?= htmlspecialchars($prod['descripcion']) ?></p>
                <p class="precio">$<?= number_format($prod['precio'], 2) ?></p>

                <?php if (estaLogueado()): ?>
                    <form action="/crochetmonts/mis_compras.php" method="POST">
                        <input type="hidden" name="id_producto" value="<?= $prod['id'] ?>">
                        <label>
                            Cantidad:
                            <input type="number" name="cantidad" min="1" value="1" required>
                        </label>
                        <button type="submit" class="btn-primario">Comprar</button>
                    </form>
                <?php else: ?>
                    <p class="nota-login">Inicia sesión para comprar 💕</p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
