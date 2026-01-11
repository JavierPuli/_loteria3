<?php
session_start();
require '../includes/db3.php';

// Verificar si el usuario es administrador y si el método es POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['id_usuario']) || $_SESSION['rol_usuario'] !== 'admin') {
    $_SESSION['manage_error'] = 'Acceso no autorizado.';
    // Si no es admin pero la sesión está iniciada, redirige a la gestión, si no a login.
    header('Location: ' . (isset($_SESSION['id_usuario']) ? 'gestionar_sorteos.php' : '../login.php'));
    exit;
}

// Recoger y validar los datos del formulario
$id_sorteo = $_POST['id_sorteo'] ?? null;
$nombre = $_POST['nombre'] ?? '';
$descripcion = $_POST['descripcion'] ?? ''; 
$fecha_sorteo = $_POST['fecha_sorteo'] ?? '';
$precio = $_POST['precio'] ?? null; 

// Validar que los datos necesarios no estén vacíos
if (empty($id_sorteo) || empty($nombre) || empty($fecha_sorteo) || is_null($precio)) {
    $_SESSION['manage_error'] = 'Los campos nombre, fecha y precio son obligatorios.';
    // Si el ID de sorteo está disponible, redirigir de vuelta al formulario de edición
    if ($id_sorteo) {
        header("Location: editar_sorteo.php?id=" . $id_sorteo);
    } else {
        header("Location: gestionar_sorteos.php");
    }
    exit;
}

try {
    // Preparar la consulta SQL para actualizar el sorteo
    $sql = "UPDATE sorteos SET 
                nombre = :nombre, 
                descripcion = :descripcion,
                fecha_sorteo = :fecha_sorteo, 
                precio = :precio
            WHERE id = :id_sorteo";
    
    $stmt = $conexion->prepare($sql);
    
    // Vincular los parámetros
    $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
    $stmt->bindParam(':descripcion', $descripcion, PDO::PARAM_STR);
    $stmt->bindParam(':fecha_sorteo', $fecha_sorteo, PDO::PARAM_STR);
    $stmt->bindParam(':precio', $precio);
    $stmt->bindParam(':id_sorteo', $id_sorteo, PDO::PARAM_INT);
    
    // Ejecutar la consulta
    if ($stmt->execute()) {
        $_SESSION['manage_success'] = 'El sorteo ha sido actualizado correctamente.';
    } else {
        $_SESSION['manage_error'] = 'No se pudo actualizar el sorteo. Inténtalo de nuevo.';
    }

} catch (PDOException $e) {
    error_log("Error al actualizar sorteo: " . $e->getMessage());
    $_SESSION['manage_error'] = 'Ocurrió un error al procesar la solicitud.';
}

// Redirigir de vuelta a la página de gestión
header('Location: gestionar_sorteos.php');
exit;
?>
