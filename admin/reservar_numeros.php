<?php
session_start();
require '../includes/db3.php';
require '../includes/header.php';

// Verificar si el usuario es administrador
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol_usuario'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// 1. Obtener todos los sorteos para el filtro
$sorteos_stmt = $conexion->query("SELECT * FROM sorteos ORDER BY fecha_sorteo DESC");
$sorteos = $sorteos_stmt->fetchAll(PDO::FETCH_ASSOC);

// 2. Determinar el sorteo seleccionado
$selected_sorteo_id = null;
if (isset($_GET['sorteo_id']) && !empty($_GET['sorteo_id'])) {
    $selected_sorteo_id = $_GET['sorteo_id'];
} else {
    // Si no hay sorteo seleccionado, usar el más reciente
    if (!empty($sorteos)) {
        $selected_sorteo_id = $sorteos[0]['id'];
    }
}

// 3. Obtener los números del sorteo seleccionado
$numeros_del_sorteo = [];
if ($selected_sorteo_id) {
    $numeros_stmt = $conexion->prepare("SELECT * FROM numeros WHERE id_sorteo = :id_sorteo ORDER BY numero ASC");
    $numeros_stmt->execute(['id_sorteo' => $selected_sorteo_id]);
    $numeros_del_sorteo = $numeros_stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<div class="container mt-5">
    <h2>Reservar Números de Lotería</h2>
    <p>Desde aquí puedes reservar una cantidad específica de décimos para un número de lotería determinado.</p>

    <?php if (isset($_SESSION['reserve_error'])): ?>
        <div class="alert alert-danger">
            <strong>Error:</strong> <?php echo htmlspecialchars($_SESSION['reserve_error']); ?>
        </div>
        <?php unset($_SESSION['reserve_error']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['reserve_success'])): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($_SESSION['reserve_success']); ?>
        </div>
        <?php unset($_SESSION['reserve_success']); ?>
    <?php endif; ?>

    <!-- Filtro de Sorteos -->
    <div class="row justify-content-center mb-4">
        <div class="col-md-8">
            <form action="reservar_numeros.php" method="GET" class="d-flex align-items-center">
                <label for="sorteo_id" class="form-label me-3 mb-0">Selecciona un Sorteo:</label>
                <select name="sorteo_id" id="sorteo_id" class="form-select me-2" onchange="this.form.submit()">
                    <option value="">Selecciona un sorteo</option>
                    <?php foreach ($sorteos as $sorteo): ?>
                        <option value="<?php echo $sorteo['id']; ?>" <?php echo ($sorteo['id'] == $selected_sorteo_id) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($sorteo['nombre']); ?> (<?php echo date("d/m/Y", strtotime($sorteo['fecha_sorteo'])); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <noscript><button type="submit" class="btn btn-primary">Filtrar</button></noscript>
            </form>
        </div>
    </div>

    <!-- Lista de Números -->
    <?php if ($selected_sorteo_id && !empty($numeros_del_sorteo)): ?>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Número</th>
                    <th>Cantidad Total</th>
                    <th>Cantidad Disponible</th>
                    <th>Cliente</th>
                    <th>Cantidad</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($numeros_del_sorteo as $numero): ?>
                    <tr>
                        <form action="procesar_reservar_numeros.php" method="POST" class="d-flex align-items-center">
                            <td><strong><?php echo htmlspecialchars($numero['numero']); ?></strong></td>
                            <td><?php echo $numero['cantidad_total']; ?></td>
                            <td class="<?php echo $numero['cantidad_disponible'] > 0 ? 'text-success' : 'text-danger'; ?>">
                                <strong><?php echo $numero['cantidad_disponible']; ?></strong>
                            </td>
                            <td>
                                <input type="hidden" name="id_numero" value="<?php echo $numero['id']; ?>">
                                <input type="hidden" name="sorteo_id" value="<?php echo $selected_sorteo_id; ?>">
                                <input type="text" name="cliente_nombre" class="form-control" placeholder="Nombre del cliente" required>
                            </td>
                            <td>
                                <input type="number" name="cantidad" class="form-control" min="1" max="<?php echo $numero['cantidad_disponible']; ?>" required>
                            </td>
                            <td>
                                <button type="submit" class="btn btn-warning btn-sm" <?php echo $numero['cantidad_disponible'] <= 0 ? 'disabled' : ''; ?>>
                                    Reservar
                                </button>
                            </td>
                        </form>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php elseif ($selected_sorteo_id): ?>
        <div class="alert alert-info">No hay números definidos para este sorteo.</div>
    <?php else: ?>
        <div class="alert alert-info">Por favor, selecciona un sorteo para ver los números.</div>
    <?php endif; ?>
</div>

<?php require '../includes/footer.php'; ?>
