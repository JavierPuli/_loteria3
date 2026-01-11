<?php
include '../includes/db3.php';
include '../includes/header.php';

// Verificar si el usuario es administrador
if (!isset($_SESSION['rol_usuario']) || $_SESSION['rol_usuario'] !== 'admin') {
    // Si no es admin, redirigir a la página de inicio
    header('Location: ../Index.php');
    exit;
}
?>

<div class="container mt-5 pt-5">
    <h1 class="mb-4 text-center">Crear Nuevo Sorteo</h1>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    Detalles del Sorteo
                </div>
                <div class="card-body">
                    <form action="procesar_crear_sorteo.php" method="POST">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre del Sorteo</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                            <div class="form-text">Ej: Sorteo de Navidad, Sorteo del Niño</div>
                        </div>
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="3"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="fecha_sorteo" class="form-label">Fecha del Sorteo</label>
                                <input type="date" class="form-control" id="fecha_sorteo" name="fecha_sorteo" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="precio" class="form-label">Precio del Décimo (€)</label>
                                <input type="number" class="form-control" id="precio" name="precio" step="0.01" min="0" required>
                            </div>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Crear Sorteo</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include '../includes/footer.php';
?>
