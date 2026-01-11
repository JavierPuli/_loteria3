<?php
include 'includes/header.php';

// Verificar si el usuario es admin
if (!isset($_SESSION['rol_usuario']) || $_SESSION['rol_usuario'] !== 'admin') {
    // Si no es admin, redirigir a la página de inicio
    header('Location: Index.php');
    exit;
}
?>

<div class="container mt-5">
    <h2>Panel de Administración</h2>
    <p>Selecciona una de las siguientes opciones para gestionar el sitio:</p>
    <hr>
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Añadir Lotería</h5>
                    <p class="card-text">Añade nuevos números de lotería a un sorteo existente.</p>
                    <a href="admin/add_decimo.php" class="btn btn-primary">Ir a Añadir Lotería</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Crear Sorteo</h5>
                    <p class="card-text">Crea un nuevo sorteo, como el de Navidad o El Niño.</p>
                    <a href="admin/crear_sorteo.php" class="btn btn-primary">Ir a Crear Sorteo</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Gestionar Sorteos</h5>
                    <p class="card-text">Edita o elimina los sorteos existentes.</p>
                    <a href="admin/gestionar_sorteos.php" class="btn btn-primary">Ir a Gestionar Sorteos</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Gestionar Décimos</h5>
                    <p class="card-text">Edita o elimina los décimos de lotería.</p>
                    <a href="admin/gestionar_decimos.php" class="btn btn-primary">Ir a Gestionar Décimos</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Reservar Números</h5>
                    <p class="card-text">Reserva números de lotería para clientes.</p>
                    <a href="admin/reservar_numeros.php" class="btn btn-primary">Ir a Reservar Números</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Gestionar Reservas</h5>
                    <p class="card-text">Gestiona las reservas de números de lotería.</p>
                    <a href="admin/gestionar_reservas.php" class="btn btn-primary">Ir a Gestionar Reservas</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Añadir Abonados</h5>
                    <p class="card-text">Añade nuevos abonados al sistema.</p>
                    <a href="admin/add_abonado.php" class="btn btn-primary">Ir a Añadir Abonados</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Gestionar Abonados</h5>
                    <p class="card-text">Gestiona los abonados existentes.</p>
                    <a href="admin/gestionar_abonados.php" class="btn btn-primary">Ir a Gestionar Abonados</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Enviar Pedidos</h5>
                        <p class="card-text">Gestiona los pedidos pendientes de envío.</p>
                        <a href="admin/enviar_pedidos.php" class="btn btn-primary">
                            Ir a Enviar Pedidos
                        </a>
                    </div>
                    <?php if ($pedidos_pendientes > 0): ?>
                        <span class="badge bg-danger rounded-pill" style="font-size: 1.5rem;"><?php echo $pedidos_pendientes; ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include 'includes/footer.php';
?>
