<?php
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
define('SMTP_PASSWORD', 'ocwjkslbvtmaewnx');
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls');
define('SMTP_FROM_EMAIL', 'loteriaspulido1@outlook.com');
define('SMTP_FROM_NAME', 'Loterías Pulido');
