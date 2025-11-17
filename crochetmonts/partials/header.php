<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<link rel="stylesheet" href="/crochetmonts/assets/css/estilos.css">
<script src="/crochetmonts/assets/js/main.js"></script>

<nav class="navbar">
    <div class="nav-logo">
        <a href="/crochetmonts/index.php">CrochetMonts 🧶</a>
    </div>

    <ul class="nav-links">
        <li><a href="/crochetmonts/index.php">Inicio</a></li>

        <li class="dropdown">
            <a class="dropbtn">Productos ▼</a>
            <div class="dropdown-content">
                <a href="/crochetmonts/productos.php">Todos</a>
                <a href="/crochetmonts/productos.php?cat=bouquet">Bouquets</a>
                <a href="/crochetmonts/productos.php?cat=amigurumi">Amigurumis</a>
            </div>
        </li>

        <?php if (isset($_SESSION['usuario_id'])): ?>
            <li><a href="/crochetmonts/mis_compras.php">Mis compras</a></li>
            <li class="nav-user">Hola, <?= htmlspecialchars($_SESSION['usuario_nombre']) ?></li>
            <li><a href="/crochetmonts/logout.php">Salir</a></li>
        <?php else: ?>
            <li><a href="/crochetmonts/login.php">Iniciar sesión</a></li>
            <li><a href="/crochetmonts/registro.php">Registrarme</a></li>
        <?php endif; ?>
    </ul>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const btn = document.querySelector('.dropbtn');
    const dropdown = document.querySelector('.dropdown');

    if (btn && dropdown) {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            dropdown.classList.toggle('show');
        });

        document.addEventListener('click', function() {
            dropdown.classList.remove('show');
        });
    }
});
</script>
