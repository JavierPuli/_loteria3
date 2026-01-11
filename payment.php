<?php
session_start();
require_once 'includes/header.php';
require_once 'config.php';

// --- Guardar datos de envío del formulario en la sesión ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitizar y guardar los datos del formulario en un array
    $shipping_address = [
        'nombre' => filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING),
        'email' => filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL),
        'telefono' => filter_input(INPUT_POST, 'telefono', FILTER_SANITIZE_STRING),
        'direccion' => filter_input(INPUT_POST, 'direccion', FILTER_SANITIZE_STRING),
        'ciudad' => filter_input(INPUT_POST, 'ciudad', FILTER_SANITIZE_STRING),
        'provincia' => filter_input(INPUT_POST, 'provincia', FILTER_SANITIZE_STRING),
        'codigo_postal' => filter_input(INPUT_POST, 'codigo_postal', FILTER_SANITIZE_STRING)
    ];
    
    // Validar que los campos esenciales no estén vacíos
    if ($shipping_address['nombre'] && $shipping_address['email'] && $shipping_address['direccion']) {
        $_SESSION['shipping_address'] = $shipping_address;
    } else {
        // Si faltan datos, redirigir de vuelta al checkout con un error
        // (En un futuro se podría añadir un mensaje de error)
        header('Location: checkout.php');
        exit;
    }
}

// Si no hay datos de envío en la sesión (p.ej. acceso directo a la URL), volver al checkout
if (!isset($_SESSION['shipping_address'])) {
    header('Location: checkout.php');
    exit;
}

// --- Lógica para calcular el total del carrito ---
// Asumo que el total se puede calcular desde $_SESSION['cart']
// Si ya tienes el total en una variable de sesión, úsala directamente.
$total = 0;
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        // Asumo que cada item tiene 'precio' y 'cantidad'
        $total += $item['precio'] * $item['cantidad'];
    }
}

// Si el carrito está vacío, redirigir
if ($total <= 0) {
    header('Location: index.php');
    exit;
}
// Guardar el total en la sesión para usarlo en los scripts de la API
$_SESSION['paypal_total'] = $total;
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header text-center">
                    <h3>Confirmar y Pagar</h3>
                </div>
                <div class="card-body">
                    <p>Total a pagar: <strong><?php echo number_format($total, 2, ',', '.'); ?> €</strong></p>
                    <p>Por favor, completa tu pago a través de PayPal.</p>
                    
                    <!-- Contenedor para el botón de PayPal -->
                    <div id="paypal-button-container" class="mt-4"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SDK de PayPal -->
<script src="https://www.paypal.com/sdk/js?client-id=<?php echo PAYPAL_CLIENT_ID; ?>&currency=<?php echo CURRENCY; ?>"></script>

<script>
    paypal.Buttons({
        // --- createOrder: Se ejecuta cuando el usuario hace clic en el botón de PayPal ---
        createOrder: function(data, actions) {
            // Llama a nuestro script del servidor para crear la orden
            return fetch('api/create_order.php', {
                method: 'post'
            }).then(function(res) {
                return res.json();
            }).then(function(orderData) {
                return orderData.id; // Devuelve el ID de la orden de PayPal
            });
        },

        // --- onApprove: Se ejecuta cuando el usuario aprueba el pago en la ventana de PayPal ---
        onApprove: function(data, actions) {
            // Llama a nuestro script del servidor para capturar el pago
            return fetch('api/capture_order.php', {
                method: 'post',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    orderID: data.orderID
                })
            }).then(function(res) {
                return res.json();
            }).then(function(orderData) {
                // Comprobar si el pago se completó con éxito
                if (orderData.status === 'COMPLETED') {
                    // Redirigir a la página de éxito
                    window.location.href = 'payment_success.php';
                } else {
                    // Manejar otros estados o errores
                    alert('El pago no se pudo completar. Por favor, inténtalo de nuevo.');
                    console.error('Error en la captura del pago:', orderData);
                }
            }).catch(function(error) {
                console.error('Error en onApprove:', error);
                alert('Ha ocurrido un error inesperado. Por favor, contacta con soporte.');
            });
        },

        // --- onError: Maneja errores que ocurren en el flujo de pago ---
        onError: function(err) {
            console.error('Error de PayPal:', err);
            alert('Ha ocurrido un error con el pago de PayPal. Por favor, recarga la página e inténtalo de nuevo.');
        },
        
        // --- onCancel: Se ejecuta si el usuario cierra la ventana de pago ---
        onCancel: function (data) {
            console.log('Pago cancelado por el usuario. Order ID:', data.orderID);
        }
    }).render('#paypal-button-container'); // Renderiza el botón en el div con id "paypal-button-container"
</script>

<?php
require_once 'includes/footer.php';
?>