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
    if (!empty($sorteos)) {
        $selected_sorteo_id = $sorteos[0]['id'];
    }
}

// 3. Obtener las reservas para el sorteo seleccionado
$reservas = [];
if ($selected_sorteo_id) {
    $reservas_stmt = $conexion->prepare("
        SELECT
            nr.id as reserva_id,
            nr.nombre_cliente,
            nr.cantidad_reservada,
            nr.cantidad_retirada,
            nr.fecha_reserva,
            n.id as numero_id,
            n.numero as numero_loteria,
            s.nombre as nombre_sorteo
        FROM numeros_reservados nr
        JOIN numeros n ON nr.id_numero = n.id
        JOIN sorteos s ON n.id_sorteo = s.id
        WHERE s.id = :id_sorteo
        ORDER BY nr.fecha_reserva DESC
    ");
    $reservas_stmt->execute([':id_sorteo' => $selected_sorteo_id]);
    $reservas = $reservas_stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<div class="container mt-5">
    <h2>Gestionar Reservas</h2>
    <p>Aquí puedes administrar las reservas existentes, confirmar la retirada de décimos o cancelarlas.</p>

    <?php if (isset($_SESSION['manage_error'])): ?>
        <div class="alert alert-danger">
            <strong>Error:</strong> <?php echo htmlspecialchars($_SESSION['manage_error']); ?>
        </div>
        <?php unset($_SESSION['manage_error']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['manage_success'])): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($_SESSION['manage_success']); ?>
        </div>
        <?php unset($_SESSION['manage_success']); ?>
    <?php endif; ?>

    <!-- Filtro de Sorteos -->
    <div class="row justify-content-center mb-4">
        <div class="col-md-8">
            <form action="gestionar_reservas.php" method="GET" class="d-flex align-items-center">
                <label for="sorteo_id" class="form-label me-3 mb-0">Filtrar por Sorteo:</label>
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

    <!-- Tabla de Reservas -->
    <?php if (!empty($reservas)): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Número</th>
                        <th>Fecha Reserva</th>
                        <th>Cant. Reservada</th>
                        <th>Cant. Retirada</th>
                        <th>Acción: Retirar Décimos</th>
                        <th>Acción: Cancelar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservas as $reserva): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($reserva['nombre_cliente']); ?></td>
                            <td><strong><?php echo htmlspecialchars($reserva['numero_loteria']); ?></strong></td>
                            <td><?php echo date("d/m/Y H:i", strtotime($reserva['fecha_reserva'])); ?></td>
                            <td><?php echo $reserva['cantidad_reservada']; ?></td>
                            <td><?php echo $reserva['cantidad_retirada']; ?></td>
                            <td>
                                <?php $cantidad_pendiente = $reserva['cantidad_reservada'] - $reserva['cantidad_retirada']; ?>
                                <?php if ($cantidad_pendiente > 0): ?>
                                    <form action="procesar_gestionar_reservas.php" method="POST" class="d-flex">
                                        <input type="hidden" name="action" value="withdraw">
                                        <input type="hidden" name="reserva_id" value="<?php echo $reserva['reserva_id']; ?>">
                                        <input type="hidden" name="numero_id" value="<?php echo $reserva['numero_id']; ?>">
                                        <input type="hidden" name="sorteo_id" value="<?php echo $selected_sorteo_id; ?>">
                                        <input type="number" name="cantidad_a_retirar" class="form-control form-control-sm me-2" min="1" max="<?php echo $cantidad_pendiente; ?>" required>
                                        <button type="submit" class="btn btn-success btn-sm">Retirar</button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-success">Completado</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form action="procesar_gestionar_reservas.php" method="POST" onsubmit="return confirm('¿Estás seguro de que quieres cancelar esta reserva? Los números volverán a estar disponibles.');">
                                    <input type="hidden" name="action" value="cancel">
                                    <input type="hidden" name="reserva_id" value="<?php echo $reserva['reserva_id']; ?>">
                                    <input type="hidden" name="numero_id" value="<?php echo $reserva['numero_id']; ?>">
                                    <input type="hidden" name="cantidad_reservada" value="<?php echo $reserva['cantidad_reservada']; ?>">
                                    <input type="hidden" name="sorteo_id" value="<?php echo $selected_sorteo_id; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Cancelar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php elseif ($selected_sorteo_id): ?>
        <div class="alert alert-info">No hay reservas para el sorteo seleccionado.</div>
    <?php else: ?>
        <div class="alert alert-info">Selecciona un sorteo para ver las reservas.</div>
    <?php endif; ?>
</div>

<?php require '../includes/footer.php'; ?>