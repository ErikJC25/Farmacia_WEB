<?php
session_start();
include("../config/c_conexion.php");



// Verificar que se reciba el ID a eliminar
if (!isset($_GET['id'])) {
    header("Location: ../view/gestion_user.php");
    exit();
}

$id_a_eliminar = intval($_GET['id']);
$id_usuario_actual = $_SESSION['id_usuario'];

// Verificar si el usuario intenta eliminarse a sí mismo
if ($id_a_eliminar === $id_usuario_actual) {
    header("Location: ../view/gestion_user.php?mostrar=usuarios&error=No puedes eliminarte a ti mismo");
    exit();
}

$tabla = "usuarios";
$columna_id = "id_usuario";

// Primero verificamos que el usuario a eliminar existe
$query_check = "SELECT id_usuario FROM $tabla WHERE $columna_id = ?";
$stmt_check = $conexion->prepare($query_check);
$stmt_check->bind_param("i", $id_a_eliminar);
$stmt_check->execute();
$stmt_check->store_result();

if ($stmt_check->num_rows === 0) {
    header("Location: ../view/gestion_user.php?mostrar=usuarios&error=Usuario no encontrado");
    exit();
}
$stmt_check->close();

// Procedemos con la eliminación
$query = "DELETE FROM $tabla WHERE $columna_id = ?";
$stmt = $conexion->prepare($query);
$stmt->bind_param("i", $id_a_eliminar);
// En eliminar.php, después de mostrar el mensaje de éxito o error:
if ($stmt->execute()) {
    // Registrar en auditoría
    $accion = "Eliminación de usuario ID: $id_a_eliminar";
    $query_audit = "INSERT INTO auditoria (id_usuario, accion) VALUES (?, ?)";
    $stmt_audit = $conexion->prepare($query_audit);
    $stmt_audit->bind_param("is", $id_usuario_actual, $accion);
    $stmt_audit->execute();
    $stmt_audit->close();
    
    // Redirigir con mensaje y luego limpiar URL
    header("Location: ../view/gestion_user.php?mostrar=usuarios&msg=Usuario eliminado correctamente");
    exit();
} else {
    header("Location: ../view/gestion_user.php?mostrar=usuarios&error=Error al eliminar usuario");
    exit();
}

$stmt->close();
$conexion->close();
exit();
?>