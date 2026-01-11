<?php
session_start();
require '../includes/db3.php';
require '../includes/header.php';

// Verificar si el usuario es administrador
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol_usuario'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Obtener las ventas que no han sido enviadas
$ventas_stmt = $conexion->prepare("SELECT * FROM ventas WHERE enviado = 'no' ORDER BY fecha_compra DESC");
$ventas_stmt->execute();
$ventas = $ventas_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-5">
    <h2>Enviar Pedidos</h2>
    <p>Aquí puedes administrar los pedidos pendientes de envío.</p>

    <?php if (isset($_SESSION['envio_error'])): ?>
        <div class="alert alert-danger">
            <strong>Error:</strong> <?php echo htmlspecialchars($_SESSION['envio_error']); ?>
        </div>
        <?php unset($_SESSION['envio_error']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['envio_success'])): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($_SESSION['envio_success']); ?>
        </div>
        <?php unset($_SESSION['envio_success']); ?>
    <?php endif; ?>

    <!-- Tabla de Pedidos Pendientes -->
    <?php if (!empty($ventas)): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID Venta</th>
                        <th>Cliente</th>
                        <th>Correo</th>
                        <th>Dirección de Envío</th>
                        <th>Detalles de Compra</th>
                        <th>Total</th>
                        <th>Fecha</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ventas as $venta): ?>
                        <tr>
                            <td><?php echo $venta['id_venta']; ?></td>
                            <td><?php echo htmlspecialchars($venta['nombre_cliente']); ?></td>
                            <td><?php echo htmlspecialchars($venta['correo_cliente']); ?></td>
                            <td><?php echo htmlspecialchars($venta['direccion_envio']); ?></td>
                            <td>
                                <?php
                                $detalles = json_decode($venta['detalles_compra'], true);
                                if (is_array($detalles)) {
                                    foreach ($detalles as $detalle) {
                                        echo htmlspecialchars($detalle['numero']) . ' (Cant: ' . htmlspecialchars($detalle['cantidad']) . ')<br>';
                                    }
                                }
                                ?>
                            </td>
                            <td><?php echo htmlspecialchars($venta['total']); ?>€</td>
                            <td><?php echo date("d/m/Y H:i", strtotime($venta['fecha_compra'])); ?></td>
                            <td>
                                <form action="procesar_enviar_pedido.php" method="POST" onsubmit="return confirm('¿Estás seguro de que quieres marcar este pedido como enviado?');">
                                    <input type="hidden" name="action" value="enviar">
                                    <input type="hidden" name="id_venta" value="<?php echo $venta['id_venta']; ?>">
                                    <button type="submit" class="btn btn-success btn-sm">Enviar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info">No hay pedidos pendientes de envío.</div>
    <?php endif; ?>
</div>

<?php require '../includes/footer.php'; ?>
