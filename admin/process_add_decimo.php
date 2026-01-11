<?php
session_start();
require_once __DIR__ . '/../includes/db3.php';
require_once __DIR__ . '/../includes/paths.php';

// Verificar si el usuario es administrador y si el método es POST
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol_usuario'] !== 'admin' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}

// Recoger y validar los datos del formulario
$id_sorteo = filter_input(INPUT_POST, 'id_sorteo', FILTER_VALIDATE_INT);
$numero = filter_input(INPUT_POST, 'numero', FILTER_SANITIZE_STRING);
$cantidad_total = filter_input(INPUT_POST, 'cantidad_total', FILTER_VALIDATE_INT);

// Validar datos
if ($id_sorteo === false || !preg_match('/^\d{5}$/', $numero) || $cantidad_total === false || $cantidad_total < 1) {
    $_SESSION['error_message'] = "Datos inválidos. Por favor, verifica todos los campos.";
    header('Location: add_decimo.php' . ($id_sorteo ? '?id_sorteo=' . $id_sorteo : ''));
    exit;
}

try {
    // Verificar si el número ya existe para este sorteo
    $check_stmt = $conexion->prepare("SELECT id FROM numeros WHERE id_sorteo = :id_sorteo AND numero = :numero");
    $check_stmt->execute([':id_sorteo' => $id_sorteo, ':numero' => $numero]);
    if ($check_stmt->fetch()) {
        $_SESSION['error_message'] = "El número '$numero' ya existe para el sorteo seleccionado.";
        header('Location: add_decimo.php?id_sorteo=' . $id_sorteo);
        exit;
    }

    // Insertar el nuevo décimo
    $stmt = $conexion->prepare("INSERT INTO numeros (id_sorteo, numero, cantidad_total) VALUES (:id_sorteo, :numero, :cantidad_total)");
    $stmt->execute([
        ':id_sorteo' => $id_sorteo,
        ':numero' => $numero,
        ':cantidad_total' => $cantidad_total
    ]);

    $_SESSION['success_message'] = "Décimo añadido con éxito.";
    header('Location: gestionar_decimos.php?id_sorteo=' . $id_sorteo);
    exit;

} catch (PDOException $e) {
    // Manejar cualquier otro error de la base de datos
    $_SESSION['error_message'] = "Error al añadir el décimo: " . $e->getMessage();
    header('Location: add_decimo.php?id_sorteo=' . $id_sorteo);
    exit;
}
?>