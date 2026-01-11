<?php
session_start();
require '../includes/db3.php';

// Verificar si el usuario es administrador
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol_usuario'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['manage_error'] = "ID de décimo no válido.";
    header('Location: gestionar_decimos.php');
    exit;
}

$id_decimo = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id_decimo === false) {
    $_SESSION['manage_error'] = "ID de décimo no válido.";
    header('Location: gestionar_decimos.php');
    exit;
}

// Obtener el id_sorteo para la redirección
$stmt = $conexion->prepare("SELECT id_sorteo FROM numeros WHERE id = :id_decimo");
$stmt->execute(['id_decimo' => $id_decimo]);
$resultado = $stmt->fetch(PDO::FETCH_ASSOC);
$id_sorteo = $resultado ? $resultado['id_sorteo'] : null;

// Borrar el décimo
$delete_stmt = $conexion->prepare("DELETE FROM numeros WHERE id = :id_decimo");
$exito = $delete_stmt->execute(['id_decimo' => $id_decimo]);

if ($exito) {
    $_SESSION['manage_success'] = "Décimo eliminado con éxito.";
} else {
    $_SESSION['manage_error'] = "Error al eliminar el décimo.";
}

// Redirigir a la página de gestión de décimos con el sorteo seleccionado
if ($id_sorteo) {
    header('Location: gestionar_decimos.php?id_sorteo=' . $id_sorteo);
} else {
    header('Location: gestionar_decimos.php');
}
exit;
?>
