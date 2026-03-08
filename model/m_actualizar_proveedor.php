<?php
include("../config/c_conexion.php");

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$contacto = $_POST['contacto'];
$telefono = $_POST['telefono'];
$direccion = $_POST['direccion'];

$sql = "UPDATE proveedores 
        SET nombre = '$nombre', contacto = '$contacto', telefono = '$telefono', direccion = '$direccion'
        WHERE id = '$id'";

mysqli_query($conexion, $sql);

header("Location: http://localhost/Farmacia_WEB/controller/c_opciones.php?opc=5");
exit();
?>
