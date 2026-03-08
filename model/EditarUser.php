<?php
include("../config/c_conexion.php");

// Forzar el tipo de contenido como JSON
header('Content-Type: application/json');

// Validar que sea una petición POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die(json_encode(['success' => false, 'message' => 'Método no permitido']));
}

// Obtener datos POST
$data = $_POST;
$id_usuario = intval($data['id']);

// Validar datos requeridos
$required = ['nombre_usuario', 'rol', 'nombre_completo', 'email'];
foreach ($required as $field) {
    if (empty($data[$field])) {
        http_response_code(400);
        die(json_encode(['success' => false, 'message' => "Falta el campo: $field", 'field' => $field]));
    }
}

// Procesar datos
$nombre_usuario = mysqli_real_escape_string($conexion, trim($data['nombre_usuario']));
$nombre_completo = mysqli_real_escape_string($conexion, trim($data['nombre_completo']));
$rol = mysqli_real_escape_string($conexion, trim($data['rol']));
$email = mysqli_real_escape_string($conexion, trim($data['email']));

// Validar formato de email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    die(json_encode([
        'success' => false,
        'message' => 'Formato de email inválido',
        'field' => 'email'
    ]));
}

// Verificar si el email ya existe en usuarios o clientes (excluyendo el usuario actual)
$check_email = mysqli_query($conexion, 
    "SELECT id_usuario FROM usuarios WHERE email = '$email' AND id_usuario != $id_usuario
     UNION
     SELECT id_cliente FROM clientes WHERE email = '$email'");

if (mysqli_num_rows($check_email) > 0) {
    http_response_code(409);
    die(json_encode([
        'success' => false,
        'message' => 'El correo electrónico ya está registrado en el sistema',
        'field' => 'email'
    ]));
}

// Actualizar usuario
$stmt = mysqli_prepare($conexion, 
    "UPDATE usuarios SET 
        nombre_usuario = ?,
        rol = ?,
        nombre_completo = ?,
        email = ?
     WHERE id_usuario = ?");

mysqli_stmt_bind_param($stmt, "ssssi", $nombre_usuario, $rol, $nombre_completo, $email, $id_usuario);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        'success' => true, 
        'message' => 'Usuario actualizado con éxito'
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'message' => 'Error al actualizar usuario: ' . mysqli_error($conexion)
    ]);
}

mysqli_stmt_close($stmt);
mysqli_close($conexion);
?>