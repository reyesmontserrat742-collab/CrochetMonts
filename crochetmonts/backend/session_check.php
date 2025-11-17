<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: /crochetmonts/login.php');
    exit;
}

$inactividad_max = 60; // segundos
if (isset($_SESSION['ultimo_movimiento']) && (time() - $_SESSION['ultimo_movimiento']) > $inactividad_max) {
    session_unset();
    session_destroy();
    header('Location: /crochetmonts/login.php?expirada=1');
    exit;
}

$_SESSION['ultimo_movimiento'] = time(); // refresca tiempo
