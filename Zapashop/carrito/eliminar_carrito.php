<?php
session_start();

if (isset($_GET['indice'])) {
    $indice = intval($_GET['indice']);
    if (isset($_SESSION['carrito'][$indice])) {
        unset($_SESSION['carrito'][$indice]);
        $_SESSION['carrito'] = array_values($_SESSION['carrito']); 
    }
}

header('Location: carrito.php');
exit;
