<?php
include("../config/c_conexion.php");

$nombre = $_POST["nombre"];
$contacto = $_POST["contacto"];
$telefono = $_POST["telefono"];
$direccion = $_POST["direccion"];

$sql = "INSERT INTO proveedores(nombre, contacto, telefono, direccion) 
        VALUES ('$nombre', '$contacto', '$telefono', '$direccion')";

mysqli_query($conexion, $sql);

header("Location: http://localhost/Farmacia_WEB/controller/c_opciones.php?opc=5");
exit();
?>
