<?php
session_start();
include '../includes/db3.php';

// Verificar si el usuario es administrador y si el método es POST
if (!isset($_SESSION['rol_usuario']) || $_SESSION['rol_usuario'] !== 'admin' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit();
}

// Recoger y validar los datos del formulario
$id_sorteo = filter_input(INPUT_POST, 'id_sorteo', FILTER_VALIDATE_INT);
$numero = filter_input(INPUT_POST, 'numero', FILTER_SANITIZE_STRING);
$cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

// Validar que los datos son correctos
if (!$id_sorteo || !$cantidad || $cantidad < 1 || !preg_match('/^\d{5}$/', $numero)) {
    $_SESSION['error_message'] = "Datos inválidos. Asegúrate de que el número tenga 5 dígitos y la cantidad sea correcta.";
    header('Location: anadirloteria.php');
    exit();
}

try {
    $sql = "INSERT INTO numeros (id_sorteo, numero, cantidad_total) VALUES (:id_sorteo, :numero, :cantidad_total)";
    $stmt = $conexion->prepare($sql);

    // Vincular los parámetros
    $stmt->bindParam(':id_sorteo', $id_sorteo, PDO::PARAM_INT);
    $stmt->bindParam(':numero', $numero, PDO::PARAM_STR);
    $stmt->bindParam(':cantidad_total', $cantidad, PDO::PARAM_INT);

    // Ejecutar la consulta
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Décimo añadido correctamente con una cantidad de $cantidad.";
    } else {
        $_SESSION['error_message'] = "Error al añadir el décimo.";
    }
} catch (PDOException $e) {
    if ($e->getCode() == '23000') {
        $_SESSION['error_message'] = "Error: El número '$numero' ya existe para el sorteo seleccionado.";
    } else {
        $_SESSION['error_message'] = "Error de base de datos: " . $e->getMessage();
        // Log del error real para depuración
        error_log("Error en procesar_anadirloteria.php: " . $e->getMessage());
    }
}

// Cerrar la conexión
$conexion = null;

// Redirigir de vuelta a la página del formulario
header('Location: anadirloteria.php');
exit();
?>
