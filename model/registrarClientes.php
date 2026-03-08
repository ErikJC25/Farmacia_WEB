<?php
include("../config/c_conexion.php");
session_start();

// Lista de todos los campos obligatorios
$campos_obligatorios = [
    'nombre_completo', 
    'email', 
    'contrasena', 
    'direccion',
    'ciudad',
    'provincia',
    'codigo_postal',
    'telefono'
];

// Verificar que todos los campos obligatorios estén presentes y no vacíos
foreach ($campos_obligatorios as $campo) {
    if (!isset($_POST[$campo]) || empty(trim($_POST[$campo]))) {
        echo "El campo " . htmlspecialchars($campo) . " es obligatorio.";
        exit();
    }
}

// Sanitizar y validar los datos de entrada
$nombre = mysqli_real_escape_string($conexion, trim($_POST['nombre_completo']));
$email = mysqli_real_escape_string($conexion, trim($_POST['email']));
$direccion = mysqli_real_escape_string($conexion, trim($_POST['direccion']));
$ciudad = mysqli_real_escape_string($conexion, trim($_POST['ciudad']));
$provincia = mysqli_real_escape_string($conexion, trim($_POST['provincia']));
$codigo_postal = mysqli_real_escape_string($conexion, trim($_POST['codigo_postal']));
$telefono = mysqli_real_escape_string($conexion, trim($_POST['telefono']));

// Validaciones específicas
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "El formato del correo electrónico no es válido.";
    exit();
}

if (strlen($_POST['contrasena']) < 8) {
    echo "La contraseña debe tener al menos 8 caracteres.";
    exit();
}
$contrasena_hash = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);

// Validar formato del teléfono (opcional)
if (!preg_match('/^[0-9]{10,15}$/', $telefono)) {
    echo "El número de teléfono debe contener solo dígitos y tener entre 10 y 15 caracteres.";
    exit();
}

// Verificar si el email ya existe en clientes o usuarios
$verificar_email = mysqli_query($conexion, 
    "SELECT 'cliente' AS tipo FROM clientes WHERE email = '$email'
     UNION
     SELECT 'usuario' AS tipo FROM usuarios WHERE email = '$email'");

if (mysqli_num_rows($verificar_email) > 0) {
    echo "El correo electrónico ya está registrado en nuestro sistema.";
    exit();
}

// Insertar usando sentencias preparadas
$sql = "INSERT INTO clientes (
            nombre_completo, 
            email, 
            contrasena_hash, 
            telefono, 
            direccion, 
            ciudad, 
            provincia, 
            codigo_postal
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conexion, $sql);
if (!$stmt) {
    echo "Error al preparar la consulta: " . mysqli_error($conexion);
    exit();
}

mysqli_stmt_bind_param(
    $stmt, 
    "ssssssss", 
    $nombre, 
    $email, 
    $contrasena_hash, 
    $telefono, 
    $direccion, 
    $ciudad, 
    $provincia, 
    $codigo_postal
);

if (mysqli_stmt_execute($stmt)) {
    // Registrar en sesión
    $_SESSION['id_cliente'] = mysqli_insert_id($conexion);
    $_SESSION['nombre_cliente'] = $nombre;
    $_SESSION['email_cliente'] = $email;
    
    // Redirigir
    header("Location: ../view/vUser.html");
    exit();
} else {
    echo "Error al registrar: " . mysqli_stmt_error($stmt);
}

// Limpieza
mysqli_stmt_close($stmt);
mysqli_close($conexion);
?>