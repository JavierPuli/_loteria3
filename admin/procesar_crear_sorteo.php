<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Incluir la conexión a la base de datos
include '../includes/db3.php';

// 1. Verificar que el método sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../Index.php');
    exit;
}

// 2. Verificar que el usuario sea administrador
if (!isset($_SESSION['rol_usuario']) || $_SESSION['rol_usuario'] !== 'admin') {
    // Si no es admin, redirigir
    header('Location: ../Index.php');
    exit;
}

// 3. Recoger y validar datos del formulario
$nombre = trim($_POST['nombre'] ?? '');
$descripcion = trim($_POST['descripcion'] ?? '');
$fecha_sorteo = $_POST['fecha_sorteo'] ?? '';
$precio = $_POST['precio'] ?? 0;

// Validaciones básicas
if (empty($nombre) || empty($fecha_sorteo) || !is_numeric($precio) || $precio < 0) {
    $_SESSION['error_crear_sorteo'] = "Datos inválidos. Por favor, complete todos los campos requeridos.";
    header('Location: crear_sorteo.php');
    exit;
}

// 4. Insertar en la base de datos
try {
    $conexion->beginTransaction();

    $sql = "INSERT INTO sorteos (nombre, descripcion, fecha_sorteo, precio) VALUES (:nombre, :descripcion, :fecha_sorteo, :precio)";
    
    $stmt = $conexion->prepare($sql);
    
    $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
    $stmt->bindParam(':descripcion', $descripcion, PDO::PARAM_STR);
    $stmt->bindParam(':fecha_sorteo', $fecha_sorteo, PDO::PARAM_STR);
    $stmt->bindParam(':precio', $precio, PDO::PARAM_STR); 
    
    $stmt->execute();
    
    $id_sorteo = $conexion->lastInsertId();

    $sql_abonados = "SELECT numero, cantidad_total FROM abonados";
    $stmt_abonados = $conexion->query($sql_abonados);
    $abonados = $stmt_abonados->fetchAll(PDO::FETCH_ASSOC);

    $sql_insert_numero = "INSERT INTO numeros (id_sorteo, numero, cantidad_total) VALUES (:id_sorteo, :numero, :cantidad_total)";
    $stmt_insert_numero = $conexion->prepare($sql_insert_numero);

    foreach ($abonados as $abonado) {
        $stmt_insert_numero->bindParam(':id_sorteo', $id_sorteo, PDO::PARAM_INT);
        $stmt_insert_numero->bindParam(':numero', $abonado['numero'], PDO::PARAM_STR);
        $stmt_insert_numero->bindParam(':cantidad_total', $abonado['cantidad_total'], PDO::PARAM_INT);
        $stmt_insert_numero->execute();
    }

    $conexion->commit();

    // Guardar mensaje de éxito en la sesión
    $_SESSION['success_message'] = "Sorteo '" . htmlspecialchars($nombre) . "' creado exitosamente y números de abonados añadidos.";

    // Redirigir a una página de éxito o al listado de sorteos
    header('Location: ../loteria_nacional.php'); // Redirigimos a la página principal de lotería
    exit;

} catch (PDOException $e) {
    $conexion->rollBack();
    // Manejo de errores de base de datos
    error_log("Error al crear sorteo: " . $e->getMessage());
    $_SESSION['error_crear_sorteo'] = "Error en la base de datos al crear el sorteo. Inténtelo de nuevo.";
    header('Location: crear_sorteo.php');
    exit;
}

// Cerrar conexión
$conexion = null;
?>
