<?php
session_start();

// Verificar si se ha enviado un producto para eliminar
if (isset($_GET['id'])) {
    $id_numero = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if ($id_numero && isset($_SESSION['cart'][$id_numero])) {
        // Eliminar el producto del carrito
        unset($_SESSION['cart'][$id_numero]);
    }
}

// Redirigir de vuelta al carrito
header('Location: carrito.php');
exit;
