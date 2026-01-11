<?php
session_start();
// Si el carrito está vacío, redirigir a la página de lotería, ya que no hay nada que comprar.
if (empty($_SESSION['cart'])) {
    header('Location: loteria_nacional.php');
    exit;
}
require_once 'includes/header.php';
?>

<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h2>Finalizar Compra</h2>
            <p>Por favor, completa tus datos para realizar el pedido.</p>
            <hr>

            <form action="payment.php" method="POST">
                <h4 class="mb-3">Dirección de Envío</h4>
                
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre Completo</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" placeholder="" required>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="telefono" class="form-label">Teléfono de Contacto</label>
                        <input type="tel" class="form-control" id="telefono" name="telefono" placeholder="" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="direccion" class="form-label">Dirección (Calle, número, piso, puerta...)</label>
                    <input type="text" class="form-control" id="direccion" name="direccion" placeholder="" required>
                </div>

                <div class="row">
                    <div class="col-md-5 mb-3">
                        <label for="ciudad" class="form-label">Ciudad</label>
                        <input type="text" class="form-control" id="ciudad" name="ciudad" placeholder="" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="provincia" class="form-label">Provincia</label>
                        <input type="text" class="form-control" id="provincia" name="provincia" placeholder="" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="codigo_postal" class="form-label">Código Postal</label>
                        <input type="text" class="form-control" id="codigo_postal" name="codigo_postal" placeholder="" required>
                    </div>
                </div>

                <hr class="my-4">

                <h4 class="mb-3">Método de Pago</h4>
                <div class="my-3">
                    <div class="form-check">
                        <input id="paypal" name="metodo_pago" type="radio" class="form-check-input" value="paypal" checked disabled>
                        <label class="form-check-label" for="paypal">PayPal (Único método disponible)</label>
                    </div>
                </div>

                <hr class="my-4">
                
                <button class="w-100 btn btn-primary btn-lg" type="submit">Continuar a PayPal</button>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
