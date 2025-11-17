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
        <a href="/crochetmonts/productos.php">Comprar</a>
        <a href="/crochetmonts/mis_compras.php">Mis compras</a>
    </div>
</li>

<script>
    // Abrir/cerrar el menú al hacer clic
    document.querySelector('.dropbtn').addEventListener('click', function(e) {
        e.stopPropagation(); 
        this.parentElement.classList.toggle('show');
    });

    // Cerrar al hacer clic fuera
    document.addEventListener('click', function(e) {
        const dropdown = document.querySelector('.dropdown');
        if (!dropdown.contains(e.target)) {
            dropdown.classList.remove('show');
        }
    });
</script>


        <li><a href="/crochetmonts/contacto.php">Contacto</a></li>

        <?php if (isset($_SESSION['usuario_id'])): ?>
            <li class="user-name">Hola, <?= htmlspecialchars($_SESSION['usuario_nombre']) ?> 💜</li>
            <li><a href="/crochetmonts/logout.php">Cerrar sesión</a></li>
        <?php else: ?>
            <li><a href="/crochetmonts/login.php">Acceder</a></li>
        <?php endif; ?>
    </ul>
</nav>
