<?php
session_start();
require '../includes/db3.php';
// Sustituye esto con tus credenciales de la API de PayPal
define('PAYPAL_CLIENT_ID', 'AfrdwffIw_0AUHrVIuL8pjkQ5fldKTMU52Tqchmoyl56PJMVn6GKyaVB4Kl5Shk-UNY4U7geXzFtYVIo');
define('PAYPAL_CLIENT_SECRET', 'ELSCcjBFbtXeo7FSlmpW_jO6pcIvQWoPtT7gLEqkpgFwZnIf_Oau1hL5DO-CcE1PHbMT8XvMYmksMUM9');

// URL del entorno de PayPal. Cambiar a https://api.paypal.com para producción
define('PAYPAL_API_BASE_URL', 'https://api.sandbox.paypal.com');

// Configuración de la moneda
define('CURRENCY', 'EUR');

// Configuración del servidor de correo
define('SMTP_HOST', 'smtp.office365.com');
define('SMTP_AUTH', true);
define('SMTP_USERNAME', 'loteriaspulido1@outlook.com');
define('SMTP_PASSWORD', ''); 
define('SMTP_PORT', 587);
define('SMTP_FROM_EMAIL', 'no-reply@pulidoloterias.com');
define('SMTP_FROM_NAME', 'Loterías Pulido');
require '../lib/PHPMailer/src/PHPMailer.php';
require '../lib/PHPMailer/src/SMTP.php';
require '../lib/PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Verificar si el usuario es administrador
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol_usuario'] !== 'admin') {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'enviar') {
    $id_venta = filter_input(INPUT_POST, 'id_venta', FILTER_VALIDATE_INT);

    if ($id_venta) {
        try {
            // Obtener datos de la venta
            $venta_stmt = $conexion->prepare("SELECT * FROM ventas WHERE id_venta = :id_venta");
            $venta_stmt->bindParam(':id_venta', $id_venta, PDO::PARAM_INT);
            $venta_stmt->execute();
            $venta = $venta_stmt->fetch(PDO::FETCH_ASSOC);

            if ($venta) {
                // Actualizar estado del pedido
                $stmt = $conexion->prepare("UPDATE ventas SET enviado = 'si' WHERE id_venta = :id_venta");
                $stmt->bindParam(':id_venta', $id_venta, PDO::PARAM_INT);
                $stmt->execute();

                // Enviar correo de confirmación
                if (SMTP_PASSWORD !== 'TU_CONTRASENA_DE_APLICACION_O_CUENTA') {
                    $mail = new PHPMailer(true);
                    try {
                        $mail->SMTPDebug = SMTP::DEBUG_OFF;
                        $mail->isSMTP();
                        $mail->Host = 'smtp.gmail.com';
                        $mail->SMTPAuth =  true;
                        $mail->Username = 'javierpulidoalcon@gmail.com';
                        $mail->Password = 'ktaj nivf fqaj unra';
                        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                        $mail->Port = 587;

                        // Remitente y destinatario
                        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
                        $mail->addAddress($venta['correo_cliente'], $venta['nombre_cliente']);

                        // Contenido del correo
                        $mail->isHTML(true);
                        $mail->Subject = 'Tu pedido ha sido enviado';
                        $detalles_compra = json_decode($venta['detalles_compra'], true);
                        if (json_last_error() === JSON_ERROR_NONE) {
                            $cuerpo_correo = '<h1>¡Tu pedido ha sido enviado!</h1>';
                            $cuerpo_correo .= '<p>Hola ' . htmlspecialchars($venta['nombre_cliente']) . ',</p>';
                            $cuerpo_correo .= '<p>Te informamos de que tu pedido #' . $id_venta . ' ha sido enviado y está en camino.</p>';
                            $cuerpo_correo .= '<h2>Detalles del pedido:</h2><ul>';

                            foreach ($detalles_compra as $detalle) {
                                $cuerpo_correo .= '<li>Número: ' . htmlspecialchars($detalle['numero']) . ' - Cantidad: ' . htmlspecialchars($detalle['cantidad']) . '</li>';
                            }

                            $cuerpo_correo .= '</ul>';
                            $cuerpo_correo .= '<p>Gracias por tu compra.</p>';
                            $mail->Body = $cuerpo_correo;
                            $mail->AltBody = 'Tu pedido #' . $id_venta . ' ha sido enviado.';

                            $mail->send();
                            $_SESSION['envio_success'] = "El pedido #$id_venta ha sido marcado como enviado y se ha notificado al cliente.";
                        } else {
                            $_SESSION['envio_error'] = "El pedido #$id_venta se marcó como enviado, pero no se pudo enviar el correo porque los detalles de la compra están corruptos.";
                        }
                    } catch (Exception $e) {
                    
                        $_SESSION['envio_error'] = "El pedido #$id_venta se marcó como enviado, pero hubo un error al enviar el correo de notificación: {$mail->ErrorInfo}";
                       
                        file_put_contents('logs/mailer_errors.log', date('Y-m-d H:i:s') . " - Error: {$mail->ErrorInfo}\n", FILE_APPEND);
                    }
                } else {
                    $_SESSION['envio_error'] = "El pedido #$id_venta se marcó como enviado, pero no se pudo notificar al cliente por correo porque la configuración de envío de correos no está completa. Por favor, revisa la contraseña de SMTP en el archivo de configuración.";
                }
            } else {
                $_SESSION['envio_error'] = "No se encontró el pedido.";
            }

        } catch (PDOException $e) {
            $_SESSION['envio_error'] = "Error al actualizar el pedido: " . $e->getMessage();
        }
    } else {
        $_SESSION['envio_error'] = "ID de venta no válido.";
    }
}

header('Location: enviar_pedidos.php');
exit;
?>
