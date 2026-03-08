<?php
include("../config/c_conexion.php");

header('Content-Type: application/json');

if (!isset($_POST['email'])) {
    echo json_encode(['exists' => false]);
    exit();
}

$email = mysqli_real_escape_string($conexion, $_POST['email']);

// Verificar en clientes
$queryClientes = "SELECT id_cliente FROM clientes WHERE email = '$email'";
$resultClientes = mysqli_query($conexion, $queryClientes);

// Verificar en usuarios
$queryUsuarios = "SELECT id_usuario FROM usuarios WHERE email = '$email'";
$resultUsuarios = mysqli_query($conexion, $queryUsuarios);

$exists = (mysqli_num_rows($resultClientes) > 0 || mysqli_num_rows($resultUsuarios) > 0);

echo json_encode(['exists' => $exists]);

mysqli_close($conexion);
?>