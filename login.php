<?php
session_start();
require 'includes/db3.php';

$mensaje = '';

// Si el usuario ya está logueado, redirigir a Index.php
if (isset($_SESSION['id_usuario'])) {
    header("Location: Index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST['correo'] ?? '';
    $contrasena = $_POST['contrasena'] ?? '';

    if (empty($correo) || empty($contrasena)) {
        $mensaje = "Por favor, introduce tu correo y contraseña.";
    } else {
        try {
            $consulta = $conexion->prepare("SELECT id, nombre, correo, contrasena, rol FROM usuarios WHERE correo = :correo");
            $consulta->bindParam(':correo', $correo);
            $consulta->execute();
            $usuario = $consulta->fetch(PDO::FETCH_ASSOC);

            if ($usuario && password_verify($contrasena, $usuario['contrasena'])) {
                // Contraseña correcta, iniciar sesión
                $_SESSION['id_usuario'] = $usuario['id'];
                $_SESSION['nombre_usuario'] = $usuario['nombre'];
                $_SESSION['rol_usuario'] = $usuario['rol'];
                
                if (!empty($_POST['redirect_url'])) {
                    header("Location: " . $_POST['redirect_url']);
                } else {
                    header("Location: Index.php");
                }
                exit();
            } else {
                // Datos incorrectos
                $mensaje = "Correo o contraseña incorrectos.";
            }
        } catch (PDOException $e) {
            $mensaje = "Error al iniciar sesión: " . $e->getMessage();
        }
    }
}
$usuarioLogueado = false;
require 'includes/header.php';
?>

<div class="container mt-5" style="padding-top: 56px;">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3>Inicio de Sesión</h3>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($mensaje)): ?>
                            <div class="alert alert-danger">
                                <?php echo $mensaje; ?>
                            </div>
                        <?php endif; ?>
                        <form action="login.php" method="post">
                            <input type="hidden" name="redirect_url" value="<?php echo htmlspecialchars($_GET['redirect_url'] ?? ''); ?>">
                            <div class="mb-3">
                                <label for="correo" class="form-label">Correo Electrónico</label>
                                <input type="email" class="form-control" id="correo" name="correo" required>
                            </div>
                            <div class="mb-3">
                                <label for="contrasena" class="form-label">Contraseña</label>
                                <input type="password" class="form-control" id="contrasena" name="contrasena" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Entrar</button>
                        </form>
                    </div>
                    <div class="card-footer text-center">
                        ¿No tienes una cuenta? <a href="register.php">Regístrate</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php require 'includes/footer.php'; ?>
