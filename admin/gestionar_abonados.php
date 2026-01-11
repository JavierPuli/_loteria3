<?php
session_start();
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol_usuario'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

include '../includes/db3.php';

// Procesar acciones de formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['actualizar'])) {
        $id = $_POST['id'];
        $cantidad = $_POST['cantidad_total'];
        $stmt = $conexion->prepare("UPDATE abonados SET cantidad_total = :cantidad WHERE id = :id");
        $stmt->execute([':cantidad' => $cantidad, ':id' => $id]);
    } elseif (isset($_POST['borrar'])) {
        $id = $_POST['id'];
        $stmt = $conexion->prepare("DELETE FROM abonados WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }
    header("Location: gestionar_abonados.php");
    exit;
}

include '../includes/header.php';
?>

<div class="container mt-4">
    <h2>Gestionar Abonados</h2>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Número</th>
                <th>Cantidad Total</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $abonados = $conexion->query("SELECT * FROM abonados ORDER BY numero");
            while ($abonado = $abonados->fetch(PDO::FETCH_ASSOC)) {
            ?>
                <tr>
                    <form action="gestionar_abonados.php" method="post" style="display: inline;">
                        <td><?php echo htmlspecialchars($abonado['numero']); ?></td>
                        <td>
                            <input type="number" name="cantidad_total" value="<?php echo htmlspecialchars($abonado['cantidad_total']); ?>" class="form-control" style="width: 100px;">
                        </td>
                        <td>
                            <input type="hidden" name="id" value="<?php echo $abonado['id']; ?>">
                            <button type="submit" name="actualizar" class="btn btn-primary btn-sm">Actualizar</button>
                            <button type="submit" name="borrar" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de que quieres borrar este abonado?');">Borrar</button>
                        </td>
                    </form>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
