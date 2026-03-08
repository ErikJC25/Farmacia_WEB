<?php
include("../config/c_conexion.php");

$id = $_GET['id'] ?? 0;
$username = $_GET['username'] ?? '';

if (empty($username)) {
    die(json_encode(['existe' => false]));
}

// Verificar en usuarios (excepto el actual)
$sql = "SELECT id_usuario FROM usuarios WHERE nombre_usuario = ? AND id_usuario != ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("si", $username, $id);
$stmt->execute();
$result = $stmt->get_result();

$existe = $result->num_rows > 0;

echo json_encode(['existe' => $existe]);

$stmt->close();
$conexion->close();
?>