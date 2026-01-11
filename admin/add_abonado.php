<?php
session_start();
include '../includes/db3.php'; 

if (!isset($_SESSION['rol_usuario']) || $_SESSION['rol_usuario'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

include '../includes/header.php';
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h1 class="mb-4">Añadir Abonado</h1>

            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="alert alert-success">
                    <?php 
                        echo $_SESSION['success_message']; 
                        unset($_SESSION['success_message']);
                    ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="alert alert-danger">
                    <?php 
                        echo $_SESSION['error_message']; 
                        unset($_SESSION['error_message']);
                    ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    Introduce los datos del abonado
                </div>
                <div class="card-body">
                    <form action="procesar_add_abonado.php" method="POST">
                        <div class="mb-3">
                            <label for="numero" class="form-label">Número del Abonado</label>
                            <input type="text" class="form-control" id="numero" name="numero" pattern="\d{5}" title="El número debe contener 5 dígitos" required>
                        </div>
                        <div class="mb-3">
                            <label for="cantidad_total" class="form-label">Cantidad Total</label>
                            <input type="number" class="form-control" id="cantidad_total" name="cantidad_total" min="1" value="1" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Añadir Abonado</button>
                        <a href="gestionar_abonados.php" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
