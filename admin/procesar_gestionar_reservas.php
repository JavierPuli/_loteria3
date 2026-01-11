<?php
session_start();
require '../includes/db3.php';

// 1. Verificación de seguridad
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol_usuario'] !== 'admin') {
    $_SESSION['manage_error'] = 'Acceso no autorizado.';
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: gestionar_reservas.php');
    exit;
}

// 2. Recoger datos comunes
$action = filter_input(INPUT_POST, 'action', FILTER_SANITIZE_STRING);
$sorteo_id = filter_input(INPUT_POST, 'sorteo_id', FILTER_VALIDATE_INT);
$reserva_id = filter_input(INPUT_POST, 'reserva_id', FILTER_VALIDATE_INT);
$numero_id = filter_input(INPUT_POST, 'numero_id', FILTER_VALIDATE_INT);

// URL de redirección para mantener el filtro
$redirect_url = 'gestionar_reservas.php' . ($sorteo_id ? '?sorteo_id=' . $sorteo_id : '');

if (!$action || !$reserva_id || !$numero_id) {
    $_SESSION['manage_error'] = 'Faltan datos para realizar la operación.';
    header('Location: ' . $redirect_url);
    exit;
}


// 3. Procesar la acción solicitada
try {
    $conexion->beginTransaction();

    if ($action === 'withdraw') {
        $cantidad_a_retirar = filter_input(INPUT_POST, 'cantidad_a_retirar', FILTER_VALIDATE_INT);

        if (!$cantidad_a_retirar || $cantidad_a_retirar <= 0) {
            throw new Exception('La cantidad a retirar debe ser un número positivo.');
        }

        // Bloquear la reserva para evitar concurrencia
        $stmt = $conexion->prepare("SELECT cantidad_reservada, cantidad_retirada FROM numeros_reservados WHERE id = :reserva_id FOR UPDATE");
        $stmt->execute([':reserva_id' => $reserva_id]);
        $reserva = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$reserva) {
            throw new Exception('La reserva no existe.');
        }

        // Validar que no se retire más de lo reservado
        if (($reserva['cantidad_retirada'] + $cantidad_a_retirar) > $reserva['cantidad_reservada']) {
            throw new Exception('No se puede retirar una cantidad mayor a la reservada.');
        }

        // Actualizar la tabla de reservas
        $stmt1 = $conexion->prepare("UPDATE numeros_reservados SET cantidad_retirada = cantidad_retirada + :cantidad WHERE id = :reserva_id");
        $stmt1->execute([':cantidad' => $cantidad_a_retirar, ':reserva_id' => $reserva_id]);


        $_SESSION['manage_success'] = "Se retiraron {$cantidad_a_retirar} décimos correctamente.";

    } elseif ($action === 'cancel') {
        // 1. Obtener los detalles de la reserva ANTES de eliminarla
        $stmt_reserva = $conexion->prepare("SELECT cantidad_reservada, cantidad_retirada FROM numeros_reservados WHERE id = :reserva_id FOR UPDATE");
        $stmt_reserva->execute([':reserva_id' => $reserva_id]);
        $reserva = $stmt_reserva->fetch(PDO::FETCH_ASSOC);

        if (!$reserva) {
            throw new Exception('La reserva no existe o ya ha sido procesada.');
        }

        // 2. Eliminar la reserva
        $stmt_delete = $conexion->prepare("DELETE FROM numeros_reservados WHERE id = :reserva_id");
        $stmt_delete->execute([':reserva_id' => $reserva_id]);

        if ($stmt_delete->rowCount() === 0) {
            throw new Exception('No se pudo eliminar la reserva, puede que ya no exista.');
        }

        // 3. Calcular la cantidad a devolver
        $cantidad_a_devolver = $reserva['cantidad_reservada'] - $reserva['cantidad_retirada'];

        $_SESSION['manage_success'] = 'Reserva cancelada. Los décimos no vendidos han vuelto a estar disponibles.';

    } else {
        throw new Exception('Acción no válida.');
    }

    $conexion->commit();

} catch (Exception $e) {
    if ($conexion->inTransaction()) {
        $conexion->rollBack();
    }
    $_SESSION['manage_error'] = 'Error: ' . $e->getMessage();
}

// Redireccionar
header('Location: ' . $redirect_url);
exit;
?>