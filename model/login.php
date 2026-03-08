<?php
session_start();
include("../config/c_conexion.php");

if (!isset($_POST['usuario_o_email'], $_POST['password'])) {
    header("Location: ../index.html?error=Faltan datos");
    exit();
}

$usuario_o_email = trim($_POST['usuario_o_email']);
$password = $_POST['password'];

// Verificar en la tabla de usuarios
$sqlUsuario = "SELECT * FROM usuarios WHERE (nombre_usuario = ? OR email = ?) AND activo = TRUE";
$stmtUsuario = $conexion->prepare($sqlUsuario);
$stmtUsuario->bind_param("ss", $usuario_o_email, $usuario_o_email);
$stmtUsuario->execute();
$resUsuario = $stmtUsuario->get_result();

if ($usuario = $resUsuario->fetch_assoc()) {
    if (password_verify($password, $usuario['contrasena_hash'])) {
        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        
        $rol = strtolower($usuario['rol']);
        if ($rol === "administrador") {
            header("Location: ../view/vAdmin.html");
        } elseif ($rol === "dependiente" || $rol === "personal de ventas") {
            header("Location: ../view/vDependiente.html");
        } else {
            header("Location: ../index.html");
        }
        exit();
    } else {
        header("Location: ../index.html?error=Contraseña incorrecta&user=".urlencode($usuario_o_email));
        exit();
    }
}

// Verificar en tabla de clientes
$sqlCliente = "SELECT * FROM clientes WHERE email = ?";
$stmtCliente = $conexion->prepare($sqlCliente);
$stmtCliente->bind_param("s", $usuario_o_email);
$stmtCliente->execute();
$resCliente = $stmtCliente->get_result();

if ($cliente = $resCliente->fetch_assoc()) {
    if (password_verify($password, $cliente['contrasena_hash'])) {
        $_SESSION['id_cliente'] = $cliente['id_cliente'];
        header("Location: ../view/vUser.html");
        exit();
    } else {
        header("Location: ../index.html?error=Contraseña incorrecta&user=".urlencode($usuario_o_email));
        exit();
    }
}

header("Location: ../index.html?error=Usuario o email no encontrado&user=".urlencode($usuario_o_email));
?>