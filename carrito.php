<?php
session_start();
include 'includes/db3.php';
include 'includes/header.php';

$cart_items = [];
$total_price = 0;

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $id => $item) {
        $subtotal = $item['precio'] * $item['cantidad'];
        $total_price += $subtotal;

        $cart_items[] = [
            'id' => $id,
            'numero' => $item['numero'],
            'precio' => $item['precio'],
            'quantity' => $item['cantidad'],
            'subtotal' => $subtotal
        ];
    }
}
?>

<div class="container mt-5 pt-5">
    <h1 class="mb-4 text-center">Tu Carrito de la Compra</h1>

    <?php if (empty($cart_items)): ?>
        <div class="alert alert-info text-center" role="alert">
            Tu carrito está vacío.
        </div>
    <?php else: ?>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Número</th>
                    <th>Precio Unitario</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['numero']); ?></td>
                        <td><?php echo htmlspecialchars(number_format($item['precio'], 2)); ?>€</td>
                        <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                        <td><?php echo htmlspecialchars(number_format($item['subtotal'], 2)); ?>€</td>
                        <td>
                            <a href="remove_from_cart.php?id=<?php echo $item['id']; ?>" class="btn btn-danger btn-sm">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="table-light">
                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                    <td colspan="2"><strong><?php echo htmlspecialchars(number_format($total_price, 2)); ?>€</strong></td>
                </tr>
            </tfoot>
        </table>
        <div class="text-end mt-4">
            <a href="loteria_nacional.php" class="btn btn-secondary">Seguir Comprando</a>
            <?php if ($usuarioLogueado): ?>
                <a href="checkout.php" class="btn btn-primary ms-2">Finalizar Compra</a>
            <?php else: ?>
                <a href="login.php?redirect_url=carrito.php" class="btn btn-warning ms-2">Inicia Sesión para Comprar</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php
$conexion = null;
include 'includes/footer.php';
?>
