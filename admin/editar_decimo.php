<?php
session_start();
require '../includes/db3.php';
require '../includes/header.php';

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

// Obtener datos del décimo
$stmt = $conexion->prepare("SELECT *, cantidad_total as cantidad FROM numeros WHERE id = :id");
$stmt->execute(['id' => $id_decimo]);
$decimo = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$decimo) {
    $_SESSION['manage_error'] = "No se encontró el décimo.";
    header('Location: gestionar_decimos.php');
    exit;
}
?>

<div class="container mt-5">
    <h2>Editar Décimo</h2>

    <form action="procesar_editar_decimo.php" method="POST">
        <input type="hidden" name="id_decimo" value="<?php echo htmlspecialchars($decimo['id']); ?>">
        <input type="hidden" name="id_sorteo" value="<?php echo htmlspecialchars($decimo['id_sorteo']); ?>">
        
        <div class="mb-3">
            <label for="numero" class="form-label">Número</label>
            <input type="text" class="form-control" id="numero" name="numero" value="<?php echo htmlspecialchars($decimo['numero']); ?>" required>
        </div>

        <div class="mb-3">
            <label for="cantidad" class="form-label">Cantidad</label>
            <input type="number" class="form-control" id="cantidad" name="cantidad" value="<?php echo htmlspecialchars($decimo['cantidad']); ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
        <a href="gestionar_decimos.php?id_sorteo=<?php echo htmlspecialchars($decimo['id_sorteo']); ?>" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php require '../includes/footer.php'; ?>
