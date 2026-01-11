<?php
session_start();
require_once '../config.php';

// --- Configuración de logging ---
$log_dir = __DIR__ . '/../logs';
if (!is_dir($log_dir)) {
    mkdir($log_dir, 0755, true);
}
$log_file = $log_dir . '/paypal.log';

// Función para escribir en el log
function write_log($message) {
    global $log_file;
    error_log(date('[Y-m-d H:i:s] ') . $message . "\n", 3, $log_file);
}

write_log('--- Inicio de create_order.php ---');

// Función para obtener el token de acceso de PayPal
function get_paypal_access_token($client_id, $client_secret, $url) {
    global $log_file;
    write_log('Intentando obtener token de acceso...');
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
        write_log('Error en cURL para obtener token: ' . curl_error($ch));
        curl_close($ch);
        return null;
    }
    curl_close($ch);
    write_log('Respuesta de PayPal (token): ' . $result);
    $json_result = json_decode($result);
    if (isset($json_result->access_token)) {
        write_log('Token de acceso obtenido con éxito.');
    } else {
        write_log('Fallo al obtener el token de acceso.');
    }
    return isset($json_result->access_token) ? $json_result->access_token : null;
}

// --- Lógica principal ---
header('Content-Type: application/json');

// Validar que el total está en la sesión
if (!isset($_SESSION['paypal_total']) || $_SESSION['paypal_total'] <= 0) {
    write_log('Error: No se encontró el total del pedido o es inválido. Total: ' . ($_SESSION['paypal_total'] ?? 'No definido'));
    http_response_code(400); // Bad Request
    echo json_encode(['error' => 'No se encontró el total del pedido o es inválido.']);
    exit;
}

$total_amount = $_SESSION['paypal_total'];
write_log('Total del pedido: ' . $total_amount);

$access_token = get_paypal_access_token(PAYPAL_CLIENT_ID, PAYPAL_CLIENT_SECRET, PAYPAL_API_BASE_URL);

if (!$access_token) {
    write_log('Error: No se pudo obtener el token de autenticación de PayPal.');
    http_response_code(500); // Internal Server Error
    echo json_encode(['error' => 'No se pudo obtener el token de autenticación de PayPal.']);
    exit;
}

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, PAYPAL_API_BASE_URL . '/v2/checkout/orders');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);

// Construir el cuerpo de la solicitud para crear la orden
$payload = [
    'intent' => 'CAPTURE',
    'purchase_units' => [[
        'amount' => [
            'currency_code' => CURRENCY,
            'value' => number_format($total_amount, 2, '.', '')
        ]
    ]],
    'application_context' => [
        'return_url' => 'http://localhost/payment_success.php',
        'cancel_url' => 'http://localhost/checkout.php'
    ]
];
write_log('Payload para crear orden: ' . json_encode($payload));
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

$headers = array();
$headers[] = 'Content-Type: application/json';
$headers[] = 'Authorization: Bearer ' . $access_token;
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

$result = curl_exec($ch);

if (curl_errno($ch)) {
    write_log('Error en cURL para crear orden: ' . curl_error($ch));
    http_response_code(500);
    echo json_encode(['error' => 'Error al comunicarse con PayPal.']);
    curl_close($ch);
    exit;
}

$http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

write_log('Respuesta de PayPal (crear orden): ' . $result);
write_log('HTTP Status: ' . $http_status);
write_log('--- Fin de create_order.php ---');

// Devolver la respuesta de PayPal al cliente
http_response_code($http_status);
echo $result;
