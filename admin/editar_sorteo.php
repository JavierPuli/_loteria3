<?php
session_start();
require '../includes/db3.php';
require '../includes/header.php';

// Verificar si el usuario es administrador
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol_usuario'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// Validar que se haya proporcionado un ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['manage_error'] = 'No se ha especificado un sorteo para editar.';
    header('Location: gestionar_sorteos.php');
    exit;
}

$id_sorteo = $_GET['id'];

// Obtener los datos del sorteo
$stmt = $conexion->prepare("SELECT * FROM sorteos WHERE id = :id");
$stmt->execute([':id' => $id_sorteo]);
$sorteo = $stmt->fetch(PDO::FETCH_ASSOC);

// Si no se encuentra el sorteo, redirigir
if (!$sorteo) {
    $_SESSION['manage_error'] = 'El sorteo que intentas editar no existe.';
    header('Location: gestionar_sorteos.php');
    exit;
}
?>

<div class="container mt-5">
    <h2>Editar Sorteo</h2>
    <p>Modifica los detalles del sorteo y guarda los cambios.</p>

    <div class="card">
        <div class="card-body">
            <form action="procesar_editar_sorteo.php" method="POST">
                <!-- Campo oculto para el ID del sorteo -->
                <input type="hidden" name="id_sorteo" value="<?php echo htmlspecialchars($sorteo['id']); ?>">

                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre del Sorteo</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($sorteo['nombre']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?php echo htmlspecialchars($sorteo['descripcion']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="fecha_sorteo" class="form-label">Fecha del Sorteo</label>
                    <input type="date" class="form-control" id="fecha_sorteo" name="fecha_sorteo" value="<?php echo htmlspecialchars($sorteo['fecha_sorteo']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="precio" class="form-label">Precio (€)</label>
                    <input type="number" step="0.01" class="form-control" id="precio" name="precio" value="<?php echo htmlspecialchars($sorteo['precio']); ?>" required>
                </div>

                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                <a href="gestionar_sorteos.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>

<?php require '../includes/footer.php'; ?>
