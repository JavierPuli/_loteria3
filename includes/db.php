<?php
$servidor = "sql208.infinityfree.com";
$usuario = "if0_40706970";
$contrasena = "HAazHSRbHs03B0K";
$basededatos = "if0_40706970_venta_loteria";

try {
    $conexion = new PDO("mysql:host=$servidor;dbname=$basededatos", $usuario, $contrasena);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("La conexión a la base de datos ha fallado: " . $e->getMessage());
}
?>
