<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/paths.php';
require_once __DIR__ . '/db3.php';

// -- Lógica del Tema --
// 1. Lee la cookie del tema.
$theme = $_COOKIE['theme'] ?? 'light'; // Predeterminado a 'light' si no existe

// 2. Valida que el valor sea 'light' o 'dark'.
if ($theme !== 'light' && $theme !== 'dark') {
    $theme = 'light'; 
}

// 3. Prepara las clases CSS que se inyectarán en el HTML.
$bodyClass = $theme . '-theme';
$navbarClass = 'navbar-' . $theme;


// Inicializar variables de sesión para el header
$usuarioLogueado = isset($_SESSION['id_usuario']);
$nombreUsuario = $_SESSION['nombre_usuario'] ?? '';
$rolUsuario = $_SESSION['rol_usuario'] ?? '';

// Obtener el número de pedidos pendientes si el usuario es admin
$pedidos_pendientes = 0;
if ($rolUsuario == 'admin') {
    $stmt = $conexion->query("SELECT COUNT(*) as count FROM ventas WHERE enviado = 'no'");
    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
    $pedidos_pendientes = $resultado['count'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loterías Pulido - Tu Suerte Comienza Aquí</title>
    <link rel="icon" href="<?php echo BASE_URL; ?>img/favicon.png" type="image/png">

    <!-- Bootstrap CSS Local -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>bootstrap/css/bootstrap.min.css">
    
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>css/index.css">

    <!-- Estilos para la cabecera -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>css/header.css">

    <!-- Estilos para el pie de página -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>css/footer.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>css/theme.css">
</head>
<body class="<?php echo htmlspecialchars($bodyClass); ?>">

    <!-- Barra de Navegación -->
    <nav id="main-navbar" class="navbar navbar-expand-lg fixed-top <?php echo htmlspecialchars($navbarClass); ?>">
        <div class="container">
            <a class="navbar-brand" href="<?php echo BASE_URL; ?>Index.php">
                Loterías Pulido
            </a>
            <button id="theme-toggle" class="ms-2">
            </button>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>loteria_nacional.php">Lotería Nacional</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center" href="<?php echo BASE_URL; ?>carrito.php">
                            <img src="<?php echo BASE_URL; ?>img/carrito.png" alt="Carrito" height="20" class="me-1">
                            Carrito 
                            <span class="badge bg-secondary ms-1">
                                <?php 
                                    $cart_count = 0;
                                    if (!empty($_SESSION['cart'])) {
                                        foreach ($_SESSION['cart'] as $item) {
                                            if (isset($item['cantidad'])) {
                                                $cart_count += $item['cantidad'];
                                            }
                                        }
                                    }
                                    echo $cart_count;
                                ?>
                            </span>
                        </a>
                    </li>
                    <?php if (isset($usuarioLogueado) && $usuarioLogueado): ?>
                        <!-- Menú para usuarios logueados -->
                        
                        <?php if ($rolUsuario == 'admin'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo BASE_URL; ?>admin_panel.php">
                                    Panel de Admin
                                    <?php if ($pedidos_pendientes > 0): ?>
                                        <span class="badge bg-danger rounded-pill ms-1"><?php echo $pedidos_pendientes; ?></span>
                                    <?php endif; ?>
                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo BASE_URL; ?>mis_pedidos.php">Mis Pedidos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo BASE_URL; ?>logout.php">Cerrar Sesión</a>
                        </li>
                    <?php else: ?>
                        <!-- Menú para visitantes -->
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo BASE_URL; ?>login.php">Iniciar Sesión</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-primary text-white" href="<?php echo BASE_URL; ?>register.php">Registrarse</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="main-content">