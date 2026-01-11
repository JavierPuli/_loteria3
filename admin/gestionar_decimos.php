<?php
session_start();
require '../includes/db3.php';
require '../includes/header.php';

// Verificar si el usuario es administrador
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol_usuario'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// Obtener todos los sorteos para el filtro
$sorteos_stmt = $conexion->query("SELECT id, nombre, fecha_sorteo FROM sorteos ORDER BY fecha_sorteo DESC");
$sorteos = $sorteos_stmt->fetchAll(PDO::FETCH_ASSOC);

// Obtener el sorteo seleccionado
$id_sorteo_seleccionado = isset($_GET['id_sorteo']) ? (int)$_GET['id_sorteo'] : 0;

// Obtener los décimos para el sorteo seleccionado
$decimos = [];
if ($id_sorteo_seleccionado) {
    $decimos_stmt = $conexion->prepare("SELECT id, numero, cantidad_total AS cantidad FROM numeros WHERE id_sorteo = :id_sorteo ORDER BY numero ASC");
    $decimos_stmt->execute(['id_sorteo' => $id_sorteo_seleccionado]);
    $decimos = $decimos_stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<div class="container mt-5">
    <h2>Gestionar Décimos</h2>
    <p>Aquí puedes editar o eliminar los décimos de un sorteo específico.</p>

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

    <form method="GET" action="gestionar_decimos.php" class="mb-4">
        <div class="row">
            <div class="col-md-6">
                <div class="input-group">
                    <select name="id_sorteo" class="form-select" onchange="this.form.submit()">
                        <option value="">Selecciona un sorteo</option>
                        <?php foreach ($sorteos as $sorteo): ?>
                            <option value="<?php echo $sorteo['id']; ?>" <?php echo ($id_sorteo_seleccionado == $sorteo['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($sorteo['nombre'] . ' - ' . date("d/m/Y", strtotime($sorteo['fecha_sorteo']))); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
    </form>

    <?php if ($id_sorteo_seleccionado): ?>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Número</th>
                    <th>Cantidad</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($decimos)): ?>
                    <tr>
                        <td colspan="3" class="text-center">No hay décimos para este sorteo.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($decimos as $decimo): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($decimo['numero']); ?></td>
                            <td><?php echo htmlspecialchars($decimo['cantidad']); ?></td>
                            <td>
                                <a href="editar_decimo.php?id=<?php echo $decimo['id']; ?>" class="btn btn-primary btn-sm">Editar</a>
                                <a href="borrar_decimo.php?id=<?php echo $decimo['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de que quieres eliminar este décimo?');">Borrar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php require '../includes/footer.php'; ?>
