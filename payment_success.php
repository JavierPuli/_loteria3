<?php
session_start();
require_once 'includes/header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card text-center">
                <div class="card-header bg-success text-white">
                    <h3>¡Pago completado con éxito!</h3>
                </div>
                <div class="card-body">
                    <h5 class="card-title">Gracias por tu compra.</h5>
                    <p class="card-text">Hemos recibido tu pago y tu pedido se está procesando.</p>
                    <p class="card-text">En breve recibirás una confirmación por correo electrónico.</p>
                    <a href="Index.php" class="btn btn-primary mt-3">Volver a la página principal</a>
                </div>
                <div class="card-footer text-muted">
                    Lotería Nacional
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>
