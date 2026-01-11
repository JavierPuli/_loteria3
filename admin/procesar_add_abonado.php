<?php
session_start();
include '../includes/db3.php';

if (!isset($_SESSION['rol_usuario']) || $_SESSION['rol_usuario'] !== 'admin' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

$numero = filter_input(INPUT_POST, 'numero', FILTER_SANITIZE_STRING);
$cantidad_total = filter_input(INPUT_POST, 'cantidad_total', FILTER_VALIDATE_INT);

if (!$cantidad_total || $cantidad_total < 1 || !preg_match('/^\d{5}$/', $numero)) {
    $_SESSION['error_message'] = "Datos inválidos. Asegúrate de que el número tenga 5 dígitos y la cantidad sea correcta.";
    header('Location: add_abonado.php');
    exit();
}

try {
    $sql = "INSERT INTO abonados (numero, cantidad_total) VALUES (:numero, :cantidad_total)";
    $stmt = $conexion->prepare($sql);

    $stmt->bindParam(':numero', $numero, PDO::PARAM_STR);
    $stmt->bindParam(':cantidad_total', $cantidad_total, PDO::PARAM_INT);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Abonado añadido correctamente.";
    } else {
        $_SESSION['error_message'] = "Error al añadir el abonado.";
    }
} catch (PDOException $e) {
    if ($e->getCode() == '23000') {
        $_SESSION['error_message'] = "Error: El número '$numero' ya existe en la tabla de abonados.";
    } else {
        $_SESSION['error_message'] = "Error de base de datos: " . $e->getMessage();
        error_log("Error en procesar_add_abonado.php: " . $e->getMessage());
    }
}

$conexion = null;

header('Location: add_abonado.php');
exit();
?>
