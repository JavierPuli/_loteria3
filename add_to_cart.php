<?php
session_start();
include 'includes/db3.php'; 

// Inicializar el carrito si no existe
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Limpiar mensajes de error antiguos
unset($_SESSION['cart_error']);

// Verificar si se ha enviado un producto para añadir
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_numero'])) {
    $id_numero = filter_input(INPUT_POST, 'id_numero', FILTER_VALIDATE_INT);
    $quantity_to_add = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);

    if ($id_numero && $quantity_to_add > 0) {
        try {
            // Obtener los detalles del número y el precio del sorteo
            $stmt = $conexion->prepare(
                "SELECT n.numero, n.cantidad_total, n.cantidad_reservada, n.cantidad_vendida, s.precio, s.nombre as nombre_sorteo
                 FROM numeros n
                 JOIN sorteos s ON n.id_sorteo = s.id
                 WHERE n.id = :id"
            );
            $stmt->bindParam(':id', $id_numero, PDO::PARAM_INT);
            $stmt->execute();
            $numero_info = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($numero_info) {
                // Cantidad disponible real
                $available_quantity = $numero_info['cantidad_total'] - $numero_info['cantidad_vendida'] - $numero_info['cantidad_reservada'];

                // Cantidad actual en el carrito para este número
                $quantity_in_cart = isset($_SESSION['cart'][$id_numero]) ? $_SESSION['cart'][$id_numero]['cantidad'] : 0;
                
                $total_requested = $quantity_in_cart + $quantity_to_add;

                // Comprobar si hay suficiente stock
                if ($total_requested <= $available_quantity) {
                    // Si hay stock, se actualiza o se añade el producto al carrito
                    $_SESSION['cart'][$id_numero] = [
                        'cantidad' => $total_requested,
                        'precio' => $numero_info['precio'],
                        'numero' => $numero_info['numero'],
                        'nombre_sorteo' => $numero_info['nombre_sorteo']
                    ];
                } else {
                    // Si no hay stock, se guarda un mensaje de error
                    $stock_left = $available_quantity - $quantity_in_cart;
                    $_SESSION['cart_error'] = "No hay suficiente stock. Solo puedes añadir $stock_left décimos más del número " . $numero_info['numero'] . ".";
                }
            } else {
                $_SESSION['cart_error'] = "El número seleccionado no existe.";
            }
        } catch (PDOException $e) {
            $_SESSION['cart_error'] = "Error al verificar el stock. Inténtalo de nuevo.";
            error_log("Error en add_to_cart.php: " . $e->getMessage());
        }
    }
}

// Redirigir de vuelta a la página de origen o a una por defecto
$redirect_url = $_SERVER['HTTP_REFERER'] ?? 'loteria_nacional.php';
header('Location: ' . $redirect_url);
exit;
