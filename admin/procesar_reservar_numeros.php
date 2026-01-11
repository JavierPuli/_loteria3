<?php
session_start();
require '../includes/db3.php';

// 1. Verificación de seguridad y de datos
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol_usuario'] !== 'admin') {
    $_SESSION['reserve_error'] = 'Acceso no autorizado.';
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: reservar_numeros.php');
    exit;
}

// Recoger y validar los datos del formulario
$id_numero = filter_input(INPUT_POST, 'id_numero', FILTER_VALIDATE_INT);
$cliente_nombre = trim(filter_input(INPUT_POST, 'cliente_nombre', FILTER_SANITIZE_STRING));
$cantidad_a_reservar = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);
$sorteo_id = filter_input(INPUT_POST, 'sorteo_id', FILTER_VALIDATE_INT);

// Construir la URL de redirección para mantener el filtro del sorteo
$redirect_url = 'reservar_numeros.php' . ($sorteo_id ? '?sorteo_id=' . $sorteo_id : '');

if (!$id_numero || empty($cliente_nombre) || !$cantidad_a_reservar || $cantidad_a_reservar <= 0) {
    $_SESSION['reserve_error'] = 'Datos inválidos. Por favor, complete todos los campos correctamente.';
    header('Location: ' . $redirect_url);
    exit;
}

// 2. Lógica de base de datos con transacciones
try {
    $conexion->beginTransaction();

    // Obtener el número y bloquear la fila para evitar concurrencia 
    $stmt = $conexion->prepare("SELECT cantidad_disponible FROM numeros WHERE id = :id_numero FOR UPDATE");
    $stmt->execute([':id_numero' => $id_numero]);
    $numero = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$numero) {
        throw new Exception('El número de lotería no existe.');
    }

    // Comprobar si hay suficiente cantidad disponible
    if ($numero['cantidad_disponible'] < $cantidad_a_reservar) {
        throw new Exception('No hay suficiente cantidad disponible para reservar. Disponibles: ' . $numero['cantidad_disponible']);
    }

    // Insertar el registro en la tabla 'numeros_reservados'
    $insert_stmt = $conexion->prepare(
        "INSERT INTO numeros_reservados (id_numero, nombre_cliente, cantidad_reservada) VALUES (:id_numero, :nombre_cliente, :cantidad)"
    );
    $insert_stmt->execute([
        ':id_numero' => $id_numero,
        ':nombre_cliente' => $cliente_nombre,
        ':cantidad' => $cantidad_a_reservar
    ]);

    // Si todo ha ido bien, confirmar la transacción
    $conexion->commit();

    $_SESSION['reserve_success'] = "Se han reservado {$cantidad_a_reservar} décimos para {$cliente_nombre} correctamente.";

} catch (Exception $e) {
    // Si algo falla, revertir la transacción
    if ($conexion->inTransaction()) {
        $conexion->rollBack();
    }
    $_SESSION['reserve_error'] = 'Error al procesar la reserva: ' . $e->getMessage();
}

// 3. Redireccionar de vuelta a la página de reservas
header('Location: ' . $redirect_url);
exit;
?>
