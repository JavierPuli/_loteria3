<?php
session_start();
require '../includes/db3.php';

// Verificar si el usuario es administrador
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol_usuario'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// Obtener todos los sorteos para el selector
try {
    $sorteos_stmt = $conexion->query("SELECT id, nombre, fecha_sorteo FROM sorteos ORDER BY fecha_sorteo DESC");
    $sorteos = $sorteos_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al obtener los sorteos: " . $e->getMessage());
}

require '../includes/header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1 class="mb-4">Añadir Nuevo Décimo</h1>

            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($_SESSION['success_message']); unset($_SESSION['success_message']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($_SESSION['error_message']); unset($_SESSION['error_message']); ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    Introduce los datos del nuevo décimo
                </div>
                <div class="card-body">
                    <form action="process_add_decimo.php" method="POST">
                        <div class="mb-3">
                            <label for="id_sorteo" class="form-label">Sorteo</label>
                            <select class="form-select" id="id_sorteo" name="id_sorteo" required>
                                <option value="">Selecciona un sorteo</option>
                                <?php foreach ($sorteos as $sorteo): ?>
                                    <option value="<?php echo htmlspecialchars($sorteo['id']); ?>">
                                        <?php echo htmlspecialchars($sorteo['nombre'] . ' - ' . date("d/m/Y", strtotime($sorteo['fecha_sorteo']))); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="numero" class="form-label">Número del Décimo</label>
                            <input type="text" class="form-control" id="numero" name="numero" pattern="\d{5}" title="El número debe contener 5 dígitos" required>
                        </div>
                        <div class="mb-3">
                            <label for="cantidad_total" class="form-label">Cantidad de Décimos</label>
                            <input type="number" class="form-control" id="cantidad_total" name="cantidad_total" min="1" value="1" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Añadir Décimo</button>
                        <a href="gestionar_decimos.php" class="btn btn-secondary">Volver a la Gestión</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require '../includes/footer.php'; ?>