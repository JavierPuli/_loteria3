<?php
session_start();
require_once '../config.php';

// Incluir la función para obtener el token, ya que es necesaria también aquí
// En una aplicación más grande, esto estaría en un archivo de helpers.
function get_paypal_access_token($client_id, $client_secret, $url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url . '/v1/oauth2/token');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, 'grant_type=client_credentials');
    curl_setopt($ch, CURLOPT_USERPWD, $client_id . ':' . $client_secret);
    $headers = array();
    $headers[] = 'Accept: application/json';
    $headers[] = 'Accept-Language: en_US';
    $headers[] = 'Content-Type: application/x-www-form-urlencoded';
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    $result = curl_exec($ch);
    if (curl_errno($ch)) {
        error_log('Error en cURL para obtener token: ' . curl_error($ch));
        curl_close($ch);
        return null;
    }
    curl_close($ch);
    $json_result = json_decode($result);
    return isset($json_result->access_token) ? $json_result->access_token : null;
}

// --- Lógica principal ---
header('Content-Type: application/json');

// Obtener el cuerpo de la solicitud (enviado como JSON desde el cliente)
$json_data = file_get_contents('php://input');
$data = json_decode($json_data);

$order_id = isset($data->orderID) ? $data->orderID : null;

if (!$order_id) {
    http_response_code(400);
    echo json_encode(['error' => 'No se proporcionó el ID de la orden.']);
    exit;
}

$access_token = get_paypal_access_token(PAYPAL_CLIENT_ID, PAYPAL_CLIENT_SECRET, PAYPAL_API_BASE_URL);

if (!$access_token) {
    http_response_code(500);
    echo json_encode(['error' => 'No se pudo obtener el token de autenticación de PayPal.']);
    exit;
}

// URL para capturar la orden
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, PAYPAL_API_BASE_URL . '/v2/checkout/orders/' . $order_id . '/capture');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
// Se envía un cuerpo vacío según la documentación de la API para la captura
curl_setopt($ch, CURLOPT_POSTFIELDS, '{}'); 

$headers = array();
$headers[] = 'Content-Type: application/json';
$headers[] = 'Authorization: Bearer ' . $access_token;
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

$result = curl_exec($ch);
$http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {
    http_response_code(500);
    error_log('Error en cURL para capturar orden: ' . curl_error($ch));
    echo json_encode(['error' => 'Error al comunicarse con PayPal.']);
    curl_close($ch);
    exit;
}

curl_close($ch);
$response_data = json_decode($result, true);

    // Si el pago se ha completado, procesar la venta en la base de datos
    if (isset($response_data['status']) && $response_data['status'] === 'COMPLETED') {
        include_once '../includes/db.php';

        $shipping_address = isset($_SESSION['shipping_address']) ? $_SESSION['shipping_address'] : null;
        $cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
        $total_paid = isset($_SESSION['paypal_total']) ? $_SESSION['paypal_total'] : 0;
        $user_id = isset($_SESSION['id_usuario']) ? $_SESSION['id_usuario'] : null;
        $paypal_order_id = $response_data['id'];

        $conexion->beginTransaction();

        try {
            // Insertar en la tabla de ventas
            $nombre_cliente = $shipping_address['nombre'] ?? 'No disponible';
            $correo_cliente = $shipping_address['email'] ?? 'No disponible';
            $direccion_envio = sprintf(
                "%s, %s, %s, %s",
                $shipping_address['direccion'] ?? '',
                $shipping_address['ciudad'] ?? '',
                $shipping_address['provincia'] ?? '',
                $shipping_address['codigo_postal'] ?? ''
            );
            $detalles_compra = json_encode($cart_items);

            $stmt = $conexion->prepare("INSERT INTO ventas (id_usuario, nombre_cliente, correo_cliente, detalles_compra, total, direccion_envio, paypal_order_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $nombre_cliente, $correo_cliente, $detalles_compra, $total_paid, $direccion_envio, $paypal_order_id]);

            // Actualizar la cantidad de números vendidos
            $stmt_update = $conexion->prepare("UPDATE numeros SET cantidad_vendida = cantidad_vendida + ? WHERE id = ?");
            foreach ($cart_items as $id_numero => $item) {
                $stmt_update->execute([$item['cantidad'], $id_numero]);
            }

            $conexion->commit();

            // Limpiar el carrito y la información de envío de la sesión
            unset($_SESSION['cart']);
            unset($_SESSION['paypal_total']);
            unset($_SESSION['shipping_address']);

        } catch (Exception $e) {
            $conexion->rollBack();
            // Log del error para depuración
            error_log("Error en la transacción de la base de datos: " . $e->getMessage());
            // No enviar el mensaje de error al cliente por seguridad
            http_response_code(500);
            echo json_encode(['error' => 'Hubo un problema al procesar su pedido. Por favor, contacte a soporte.']);
            exit;
        }
    }

// Devolver la respuesta de PayPal al cliente para que pueda redirigir
http_response_code($http_status);
echo $result;
