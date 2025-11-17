<?php
require_once __DIR__ . '/backend/usuario.php';
require_once __DIR__ . '/backend/producto.php';

if (!estaLogueado()) {
    header("Location: /crochetmonts/login.php");
    exit;
}

$user = usuarioActual();

// Manejar peticiones POST (eliminar compra o registrar compra nueva)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1) Eliminar una compra existente
    if (isset($_POST['accion']) && $_POST['accion'] === 'eliminar' && isset($_POST['id_compra'])) {
        $idCompra = (int) $_POST['id_compra'];

        if ($idCompra > 0) {
            eliminarCompraUsuario($idCompra, $user['id']);
        }

        // Redirigir para evitar reenvío de formulario
        header("Location: /crochetmonts/mis_compras.php");
        exit;
    }

    // 2) Registrar compra nueva que viene desde productos.php
    if (isset($_POST['id_producto'], $_POST['cantidad'])) {
        $idProducto = (int) $_POST['id_producto'];
        $cantidad   = (int) $_POST['cantidad'];

        if ($idProducto > 0 && $cantidad > 0) {
            registrarCompra($user['id'], $idProducto, $cantidad);
        }

        header("Location: /crochetmonts/mis_compras.php");
        exit;
    }
}

// Obtener compras del usuario
$compras = obtenerComprasUsuario($user['id']);

// Calcular totales
$totalGeneral  = 0;
$totalCantidad = 0;

foreach ($compras as $c) {
    $totalGeneral  += $c['total'];     // suma de dinero
    $totalCantidad += $c['cantidad'];  // suma de piezas
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CrochetMonts - Mis compras</title>
</head>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>

<main class="main-compras">
    <h1>Mis compras</h1>

    <?php if (empty($compras)): ?>
        <p>Aún no has comprado nada 💔, ¡visita el catálogo!</p>
        <a class="btn-primario" href="/crochetmonts/productos.php">Ir a productos</a>
    <?php else: ?>
        <table class="tabla-compras">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio unitario</th>
                    <th>Total</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($compras as $c): ?>
                    <tr>
                        <td><?= htmlspecialchars($c['fecha']) ?></td>
                        <td><?= htmlspecialchars($c['nombre']) ?></td>
                        <td><?= (int) $c['cantidad'] ?></td>
                        <td>$<?= number_format($c['precio'], 2) ?></td>
                        <td>$<?= number_format($c['total'], 2) ?></td>
                        <td>
                            <form method="post" style="display:inline;">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="id_compra" value="<?= (int) $c['id_compra'] ?>">
                                <button type="submit" class="btn-secundario"
                                        onclick="return confirm('¿Eliminar este producto de tu lista de compras?');">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Resumen de pago -->
        <section class="resumen" style="width: 92%; margin: 20px auto;">
            <h3>Resumen de pago</h3>
            <p>Total de productos: <strong><?= $totalCantidad ?></strong></p>
            <p>Monto total: <strong>$<?= number_format($totalGeneral, 2) ?></strong></p>

            <!-- Botón de pago simulado -->
            <button class="btn-primario" type="button" onclick="mostrarPagoExitoso()">
                Pagar ahora 💳
            </button>
            <p style="font-size: 0.85rem; color:#6b687c; margin-top:6px;">
                (Simulación de pago. En una versión futura aquí podrías conectar PayPal, tarjeta, etc.)
            </p>
        </section>
    <?php endif; ?>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>

<script>
function mostrarPagoExitoso() {
    alert('¡Pago realizado con éxito! 🧶✨\n(Este es solo un pago simulado.)');
}
</script>

</body>
</html>
