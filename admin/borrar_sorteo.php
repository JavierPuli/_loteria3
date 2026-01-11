<?php
session_start();
require '../includes/db3.php';

// Verificar si el usuario es administrador
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol_usuario'] !== 'admin') {
    // Guardar mensaje de error y redirigir
    $_SESSION['manage_error'] = 'Acceso denegado. Debes ser administrador.';
    header('Location: ../login.php');
    exit;
}

// Validar que se haya proporcionado un ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['manage_error'] = 'No se ha especificado un sorteo para eliminar.';
    header('Location: gestionar_sorteos.php');
    exit;
}

$id_sorteo = $_GET['id'];

// Iniciar transacción para garantizar la integridad de los datos
$conexion->beginTransaction();

try {
    // 1. Eliminar los décimos asociados al sorteo
    $stmt_delete_numeros = $conexion->prepare("DELETE FROM numeros WHERE id_sorteo = :id_sorteo");
    $stmt_delete_numeros->execute([':id_sorteo' => $id_sorteo]);

    // 2. Eliminar el sorteo
    $stmt_delete_sorteo = $conexion->prepare("DELETE FROM sorteos WHERE id = :id_sorteo");
    $stmt_delete_sorteo->execute([':id_sorteo' => $id_sorteo]);
    
    // Verificar si el sorteo fue realmente eliminado
    if ($stmt_delete_sorteo->rowCount() > 0) {
        // Confirmar la transacción
        $conexion->commit();
        $_SESSION['manage_success'] = 'El sorteo y todos sus décimos asociados han sido eliminados correctamente.';
    } else {
        // Si no se afectaron filas, el sorteo no existía. Revertir.
        $conexion->rollBack();
        $_SESSION['manage_error'] = 'No se encontró el sorteo especificado. No se realizaron cambios.';
    }

} catch (PDOException $e) {
    // En caso de error, revertir la transacción
    $conexion->rollBack();
    error_log("Error al eliminar sorteo: " . $e->getMessage());
    $_SESSION['manage_error'] = 'Ocurrió un error al intentar eliminar el sorteo. Por favor, inténtalo de nuevo.';
}

// Redirigir de vuelta a la página de gestión
header('Location: gestionar_sorteos.php');
exit;
?>
