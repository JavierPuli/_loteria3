<?php
session_start();
include 'includes/db3.php';

$mensaje = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recoger todos los datos del formulario
    $nombre = $_POST['nombre'] ?? '';
    $nombre_completo = $_POST['nombre_completo'] ?? '';
    $dni = $_POST['dni'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $direccion = $_POST['direccion'] ?? '';
    $correo = $_POST['correo'] ?? '';
    $contrasena = $_POST['contrasena'] ?? '';

    // Validación para asegurar que todos los campos están rellenos
    if (empty($nombre) || empty($nombre_completo) || empty($dni) || empty($telefono) || empty($direccion) || empty($correo) || empty($contrasena)) {
        $mensaje = "Por favor, rellena todos los campos.";
    } else {
        // Cifrar la contraseña
        $contrasenaCifrada = password_hash($contrasena, PASSWORD_BCRYPT);

        try {
            // Preparar la consulta para insertar el nuevo usuario con todos los campos
            $consulta = $conexion->prepare(
                "INSERT INTO usuarios (nombre, nombre_completo, dni, telefono, direccion, correo, contrasena, rol) 
                 VALUES (:nombre, :nombre_completo, :dni, :telefono, :direccion, :correo, :contrasena, 'usuario')"
            );
            
            // Vincular todos los parámetros
            $consulta->bindParam(':nombre', $nombre);
            $consulta->bindParam(':nombre_completo', $nombre_completo);
            $consulta->bindParam(':dni', $dni);
            $consulta->bindParam(':telefono', $telefono);
            $consulta->bindParam(':direccion', $direccion);
            $consulta->bindParam(':correo', $correo);
            $consulta->bindParam(':contrasena', $contrasenaCifrada);
            
            // Ejecutar la consulta
            $consulta->execute();
            
            $mensaje = "¡Registro completado con éxito! Ahora puedes <a href='login.php'>iniciar sesión</a>.";

        } catch (PDOException $e) {
            // Manejar errores de duplicados (correo o DNI)
            if ($e->errorInfo[1] == 1062) {
                if (strpos($e->getMessage(), 'correo') !== false) {
                    $mensaje = "El correo electrónico ya está registrado. Por favor, utiliza otro.";
                } elseif (strpos($e->getMessage(), 'dni') !== false) {
                    $mensaje = "El DNI ya está registrado. Por favor, contacta con soporte si crees que es un error.";
                } else {
                    $mensaje = "Error de duplicado. Asegúrate de que tu correo y DNI no estén ya registrados.";
                }
            } else {
                $mensaje = "Error al registrar el usuario: " . $e->getMessage();
            }
        }
    }
}

require 'includes/header.php';
?>
    <div class="container mt-5" style="padding-top: 56px;">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3>Registro de Nuevo Usuario</h3>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($mensaje)): ?>
                            <div class="alert alert-info">
                                <?php echo $mensaje; ?>
                            </div>
                        <?php endif; ?>
                        <form action="register.php" method="post">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nombre" class="form-label">Nombre de Usuario</label>
                                    <input type="text" class="form-control" id="nombre" name="nombre" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="nombre_completo" class="form-label">Nombre Completo</label>
                                    <input type="text" class="form-control" id="nombre_completo" name="nombre_completo" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="dni" class="form-label">DNI/NIF</label>
                                    <input type="text" class="form-control" id="dni" name="dni" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="telefono" class="form-label">Teléfono</label>
                                    <input type="tel" class="form-control" id="telefono" name="telefono" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="direccion" class="form-label">Dirección Completa</label>
                                <textarea class="form-control" id="direccion" name="direccion" rows="2" required></textarea>
                            </div>
                            <hr>
                            <div class="mb-3">
                                <label for="correo" class="form-label">Correo Electrónico</label>
                                <input type="email" class="form-control" id="correo" name="correo" required>
                            </div>
                            <div class="mb-3">
                                <label for="contrasena" class="form-label">Contraseña</label>
                                <input type="password" class="form-control" id="contrasena" name="contrasena" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Registrarse</button>
                        </form>
                    </div>
                    <div class="card-footer text-center">
                        ¿Ya tienes una cuenta? <a href="login.php">Inicia Sesión</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php require 'includes/footer.php'; ?>
