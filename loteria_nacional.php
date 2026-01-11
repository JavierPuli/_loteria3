<?php
// Incluir la conexión a la base de datos y el encabezado
include 'includes/db3.php';
include 'includes/header.php';

try {
    // 1. Obtener todos los sorteos para el filtro
    $sorteos_stmt = $conexion->query("SELECT * FROM sorteos WHERE fecha_sorteo >= CURDATE() ORDER BY fecha_sorteo DESC");
    $sorteos = $sorteos_stmt->fetchAll(PDO::FETCH_ASSOC);

    // 2. Determinar el sorteo seleccionado
    $selected_sorteo_id = null;
    if (isset($_GET['sorteo_id']) && !empty($_GET['sorteo_id'])) {
        $selected_sorteo_id = $_GET['sorteo_id'];
    } else {
        if (!empty($sorteos)) {
            $selected_sorteo_id = $sorteos[0]['id'];
        }
    }

    // Validar que el sorteo seleccionado no haya pasado
    if ($selected_sorteo_id) {
        $sorteo_check_stmt = $conexion->prepare("SELECT fecha_sorteo FROM sorteos WHERE id = :id");
        $sorteo_check_stmt->execute(['id' => $selected_sorteo_id]);
        $sorteo_check = $sorteo_check_stmt->fetch(PDO::FETCH_ASSOC);
        if ($sorteo_check && strtotime($sorteo_check['fecha_sorteo']) < strtotime(date('Y-m-d'))) {
            $selected_sorteo_id = null; // Anular la selección si el sorteo ha pasado
             $_SESSION['cart_error'] = "El sorteo seleccionado ya ha tenido lugar y no está disponible para la compra.";
        }
    }

    // 3. Obtener los números disponibles y calcular las cantidades para el sorteo seleccionado
    $numeros_disponibles = [];
    $precio_sorteo = 0;
    if ($selected_sorteo_id) {
        // Obtener el precio del sorteo
        $sorteo_info_stmt = $conexion->prepare("SELECT precio FROM sorteos WHERE id = :id_sorteo");
        $sorteo_info_stmt->execute(['id_sorteo' => $selected_sorteo_id]);
        $sorteo_info = $sorteo_info_stmt->fetch(PDO::FETCH_ASSOC);
        $precio_sorteo = $sorteo_info ? $sorteo_info['precio'] : 0;

        // Obtener los números usando la columna `cantidad_disponible`
        $sql = "SELECT id, numero, cantidad_total, cantidad_reservada, cantidad_vendida, cantidad_disponible FROM numeros WHERE id_sorteo = :id_sorteo ORDER BY numero ASC";
        $numeros_stmt = $conexion->prepare($sql);
        $numeros_stmt->execute(['id_sorteo' => $selected_sorteo_id]);
        $numeros_disponibles = $numeros_stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    error_log("Error de base de datos: " . $e->getMessage());
    $sorteos = [];
    $numeros_disponibles = [];
    echo "<div class='container'><div class='alert alert-danger'>Error al conectar con la base de datos. Por favor, intente más tarde.</div></div>";
}

// Cerrar la conexión PDO
$conexion = null;
?>

<div class="container mt-5 pt-5">
    <h1 class="mb-4 text-center">Lotería Nacional</h1>

    <?php
    if (isset($_SESSION['cart_error'])) {
        echo '<div class="alert alert-danger text-center">' . htmlspecialchars($_SESSION['cart_error']) . '</div>';
        unset($_SESSION['cart_error']);
    }
    ?>
    
    <!-- Filtro de Sorteos -->
    <div class="row justify-content-center mb-5">
        <div class="col-md-6">
            <form action="loteria_nacional.php" method="GET" class="d-flex align-items-center">
                <label for="sorteo_id" class="form-label me-3 mb-0">Selecciona un Sorteo:</label>
                <select name="sorteo_id" id="sorteo_id" class="form-select me-2">
                    <?php if (!empty($sorteos)): ?>
                        <?php foreach($sorteos as $sorteo): ?>
                            <option value="<?php echo htmlspecialchars($sorteo['id']); ?>" <?php echo ($sorteo['id'] == $selected_sorteo_id) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($sorteo['nombre']) . " (" . date("d/m/Y", strtotime($sorteo['fecha_sorteo'])) . ")"; ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option>No hay sorteos disponibles</option>
                    <?php endif; ?>
                </select>
                <button type="submit" class="btn btn-primary">Filtrar</button>
            </form>
        </div>
    </div>

    <!-- Galería de Números Disponibles -->
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-4">
        <?php if (!empty($numeros_disponibles)): ?>
            <?php foreach ($numeros_disponibles as $numero_data):
                $disponible = $numero_data['cantidad_disponible'];
            ?>
                <div class="col">
                    <div class="card text-center h-100 <?php echo ($disponible <= 0) ? 'border-danger' : ''; ?>">
                        <div class="card-header">
                            <h5 class="card-title mb-0"><?php echo htmlspecialchars($numero_data['numero']); ?></h5>
                        </div>
                        <div class="card-body d-flex flex-column pb-2">
                            <p class="card-text fw-bold fs-5 mb-2"><?php echo htmlspecialchars(number_format($precio_sorteo, 2)); ?>€</p>
                            
                            <ul class="list-group list-group-flush small text-start mb-2">
                                <li class="list-group-item px-0 py-1 d-flex justify-content-between <?php echo ($disponible > 0) ? 'text-success' : 'text-danger'; ?>">
                                    <span>Disponibles:</span>
                                    <strong class="fs-6"><?php echo $disponible; ?></strong>
                                </li>
                            </ul>
                            
                            <?php if ($disponible > 0): ?>
                                <form action="add_to_cart.php" method="post" class="mt-auto">
                                    <input type="hidden" name="id_numero" value="<?php echo $numero_data['id']; ?>">
                                    <div class="input-group">
                                        <input type="number" class="form-control" name="quantity" value="1" min="1" max="<?php echo htmlspecialchars($disponible); ?>" aria-label="Cantidad">
                                        <button type="submit" class="btn btn-success">Añadir</button>
                                    </div>
                                </form>
                            <?php else: ?>
                                <div class="mt-auto">
                                    <span class="badge bg-danger w-100">Agotado</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info text-center" role="alert">
                    No hay números disponibles para este sorteo.
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
// Incluir el pie de página
include 'includes/footer.php';
?>
