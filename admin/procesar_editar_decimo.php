<?php
session_start();
require '../includes/db3.php';

// Verificar si el usuario es administrador
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol_usuario'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_decimo = filter_input(INPUT_POST, 'id_decimo', FILTER_VALIDATE_INT);
    $id_sorteo = filter_input(INPUT_POST, 'id_sorteo', FILTER_VALIDATE_INT);
    $numero = trim($_POST['numero']);
    $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

    if ($id_decimo === false || $id_sorteo === false || empty($numero) || $cantidad === false) {
        $_SESSION['manage_error'] = "Datos inválidos para actualizar el décimo.";
        header('Location: gestionar_decimos.php' . ($id_sorteo ? '?id_sorteo=' . $id_sorteo : ''));
        exit;
    }
    
    // Actualizar el décimo en la base de datos
    $stmt = $conexion->prepare("UPDATE numeros SET numero = :numero, cantidad_total = :cantidad WHERE id = :id_decimo");
    $exito = $stmt->execute([
        'numero' => $numero,
        'cantidad' => $cantidad,
        'id_decimo' => $id_decimo
    ]);

    if ($exito) {
        $_SESSION['manage_success'] = "Décimo actualizado con éxito.";
    } else {
        $_SESSION['manage_error'] = "Error al actualizar el décimo.";
    }

    header('Location: gestionar_decimos.php?id_sorteo=' . $id_sorteo);
    exit;

} else {
    // Redirigir si no es una solicitud POST
    header('Location: gestionar_decimos.php');
    exit;
}
?>
