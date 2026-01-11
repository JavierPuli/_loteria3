<?php
session_start();
require_once __DIR__ . '/../includes/db3.php'; 
require_once __DIR__ . '/../includes/paths.php';

// Verificar si el usuario es administrador
if (!isset($_SESSION['rol_usuario']) || $_SESSION['rol_usuario'] !== 'admin') {
    header('Location: ' . BASE_URL . 'index.php');
    exit();
}

// Obtener los sorteos para el formulario usando PDO
try {
    $stmt = $conexion->query("SELECT id, nombre FROM sorteos ORDER BY fecha_sorteo DESC");
    $sorteos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error de base de datos: " . $e->getMessage());
    $sorteos = []; // Dejar el array vacío para que el formulario no falle
}

include __DIR__ . '/../includes/header.php';
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h1 class="mb-4">Añadir Nuevos Décimos</h1>

            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="alert alert-success">
                    <?php 
                        echo $_SESSION['success_message']; 
                        unset($_SESSION['success_message']);
                    ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="alert alert-danger">
                    <?php 
                        echo $_SESSION['error_message']; 
                        unset($_SESSION['error_message']);
                    ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    Introduce los datos del décimo
                </div>
                <div class="card-body">
                    <form action="procesar_anadirloteria.php" method="POST">
                        <div class="mb-3">
                            <label for="id_sorteo" class="form-label">Sorteo</label>
                            <select class="form-select" id="id_sorteo" name="id_sorteo" required>
                                <option value="">Selecciona un sorteo</option>
                                <?php if (!empty($sorteos)): ?>
                                    <?php foreach ($sorteos as $sorteo): ?>
                                        <option value="<?php echo htmlspecialchars($sorteo['id']); ?>">
                                            <?php echo htmlspecialchars($sorteo['nombre']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="numero" class="form-label">Número del Décimo</label>
                            <input type="text" class="form-control" id="numero" name="numero" pattern="\d{5}" title="El número debe contener 5 dígitos" required>
                        </div>
                        <div class="mb-3">
                            <label for="cantidad" class="form-label">Cantidad de Décimos</label>
                            <input type="number" class="form-control" id="cantidad" name="cantidad" min="1" value="1" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Añadir Décimo</button>
                        <a href="<?php echo BASE_URL; ?>index.php" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>