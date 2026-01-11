<?php
session_start();
require 'includes/db3.php';

// Comprobar si el usuario está logueado
$usuarioLogueado = isset($_SESSION['id_usuario']);
if ($usuarioLogueado) {
    $nombreUsuario = $_SESSION['nombre_usuario'];
    $rolUsuario = $_SESSION['rol_usuario'];
}
require 'includes/header.php';
?>

    <!-- Contenido Principal -->
    <main>
        <!-- Sección de Bienvenida  -->
        <header class="hero-section text-white text-center">
            <div class="container">
                <?php if ($usuarioLogueado): ?>
                    <h1 class="display-3 fw-bold">¡Bienvenido de nuevo, <?php echo htmlspecialchars($nombreUsuario); ?>!</h1>
                    <p class="lead col-lg-8 mx-auto">Tu suerte te espera. Revisa los últimos sorteos y participa para ganar.</p>
                    <?php if ($rolUsuario == 'admin'): ?>
                        <div class="alert alert-info mt-4 col-lg-8 mx-auto">
                            <strong>Modo Administrador:</strong> Tienes acceso a funciones especiales de gestión.
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <h1 class="display-3 fw-bold">Primer Premio Del Gordo de Navidad</h1>
                    <p class="lead col-lg-8 mx-auto">Primer Premio Del Gordo de Navidad vendido aqui</p>
                <?php endif; ?>
            </div>
        </header>

        <!-- Sección de Sorteos Populares -->
        <section class="py-5">
            <div class="container">
                <h2 class="text-center mb-5">Sorteos Más Populares</h2>
                <div class="row g-4">
                    <!-- Sorteo 1 -->
                    <div class="col-md-6">
                        <div class="card h-100 shadow-sm text-center">
                            <div class="card-body py-5">
                                <h5 class="card-title">Loteria Nacional</h5>
                                <p class="card-text">Juega todas las semanas para ganar grandes premios</p>
<a href="loteria_nacional.php" class="btn btn-outline-primary">Jugar Ahora</a>
                            </div>
                            <div class="card-footer text-muted">

                            </div>
                        </div>
                    </div>
                    <!-- Sorteo 2 -->
                    <div class="col-md-6">
                        <div class="card h-100 shadow-sm text-center">
                            <div class="card-body py-5">
                                <h5 class="card-title">Sorteo Semanal</h5>
                                <p class="card-text">Acumula botes millonarios cada semana. ¿Serás tú el próximo ganador?</p>
                                <a href="https://www.loteriasyapuestas.es/es" class="btn btn-outline-primary" target="_blank" rel="noopener noreferrer">Jugar Ahora</a>
                            </div>
                            <div class="card-footer text-muted">
            
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

<?php require 'includes/footer.php'; ?>
