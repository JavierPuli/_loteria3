<?php
// Incluir el header para mantener la consistencia de la página
include 'includes/header.php';

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['id_usuario'])) {
    // Si no ha iniciado sesión, redirigir a la página de login
    header('Location: login.php');
    exit;
}

// Obtener el ID del usuario de la sesión
$id_usuario = $_SESSION['id_usuario'];

// Consultar los pedidos del usuario en la base de datos
$stmt = $conexion->prepare("SELECT id_venta, detalles_compra, total, fecha_compra, enviado FROM ventas WHERE id_usuario = ? ORDER BY fecha_compra DESC");
$stmt->execute([$id_usuario]);
$pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="container mt-5">
    <h2>Mis Pedidos</h2>
    <p>Aquí puedes ver el historial de tus pedidos y su estado.</p>
    <hr>

    <?php if (empty($pedidos)): ?>
        <div class="alert alert-info" role="alert">
            Todavía no has realizado ningún pedido.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">ID Pedido</th>
                        <th scope="col">Fecha</th>
                        <th scope="col">Detalles</th>
                        <th scope="col">Total</th>
                        <th scope="col">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pedidos as $pedido): ?>
                        <tr>
                            <th scope="row"><?php echo htmlspecialchars($pedido['id_venta']); ?></th>
                            <td><?php echo htmlspecialchars(date("d/m/Y H:i", strtotime($pedido['fecha_compra']))); ?></td>
                            <td>
                                <?php
                                $detalles = json_decode($pedido['detalles_compra'], true);
                                if ($detalles) {
                                    echo "<ul>";
                                    foreach ($detalles as $detalle) {
                                        echo "<li>" . htmlspecialchars($detalle['nombre_sorteo']) . " - Número: " . htmlspecialchars($detalle['numero']) . " - Cantidad: " . htmlspecialchars($detalle['cantidad']) . "</li>";
                                    }
                                    echo "</ul>";
                                } else {
                                    echo "No hay detalles disponibles.";
                                }
                                ?>
                            </td>
                            <td><?php echo htmlspecialchars(number_format($pedido['total'], 2)); ?>€</td>
                            <td>
                                <?php if ($pedido['enviado'] == 'si'): ?>
                                    <span class="badge bg-success">Enviado</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">Pendiente</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php
// Incluir el footer
include 'includes/footer.php';
?>
