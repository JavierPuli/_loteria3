<?php
session_start();
require '../includes/db3.php';
require '../includes/header.php';

// Verificar si el usuario es administrador
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol_usuario'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Obtener todos los sorteos
$stmt = $conexion->query("SELECT * FROM sorteos ORDER BY fecha_sorteo DESC");
$sorteos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-5">
    <h2>Gestionar Sorteos</h2>
    <p>Aquí puedes editar o eliminar los sorteos existentes.</p>

    <?php if (isset($_SESSION['manage_error'])): ?>
        <div class="alert alert-danger">
            <strong>Error:</strong> <?php echo htmlspecialchars($_SESSION['manage_error']); ?>
        </div>
        <?php unset($_SESSION['manage_error']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['manage_success'])): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($_SESSION['manage_success']); ?>
        </div>
        <?php unset($_SESSION['manage_success']); ?>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Nombre del Sorteo</th>
                    <th>Fecha del Sorteo</th>
                    <th>Precio (€)</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($sorteos)): ?>
                    <tr>
                        <td colspan="4" class="text-center">No hay sorteos para mostrar.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($sorteos as $sorteo): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($sorteo['nombre']); ?></td>
                            <td><?php echo date("d/m/Y", strtotime($sorteo['fecha_sorteo'])); ?></td>
                            <td><?php echo htmlspecialchars(number_format($sorteo['precio'], 2)); ?></td>
                            <td>
                                <a href="editar_sorteo.php?id=<?php echo $sorteo['id']; ?>" class="btn btn-primary btn-sm">Editar</a>
                                <a href="borrar_sorteo.php?id=<?php echo $sorteo['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de que quieres eliminar este sorteo? Se borrarán también todos los décimos asociados.');">Borrar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require '../includes/footer.php'; ?>
