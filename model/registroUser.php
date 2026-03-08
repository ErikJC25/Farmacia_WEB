<?php
// Asegúrate que NO hay espacios o saltos antes de esta línea
include("../config/c_conexion.php");

// Forzar el tipo de contenido como JSON
header('Content-Type: application/json');

// Validar que sea una petición POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die(json_encode(['success' => false, 'message' => 'Método no permitido']));
}

// Obtener datos POST
$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;

// Validar datos requeridos
$required = ['nombre_usuario', 'clave', 'rol', 'nombre_completo'];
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
$clave = $data['clave'];
$email = !empty($data['email']) ? mysqli_real_escape_string($conexion, trim($data['email'])) : null;

// Validar formato de email si se proporcionó
if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    die(json_encode([
        'success' => false,
        'message' => 'Formato de email inválido',
        'field' => 'email'
    ]));
}

// Verificar usuario existente
$check_user = mysqli_query($conexion, "SELECT id_usuario FROM usuarios WHERE nombre_usuario = '$nombre_usuario'");
if (mysqli_num_rows($check_user) > 0) {
    http_response_code(409);
    die(json_encode([
        'success' => false,
        'message' => 'El nombre de usuario ya existe',
        'field' => 'nombre_usuario'
    ]));
}

// Verificar si el email ya existe en usuarios o clientes (si se proporcionó email)
// Verificar si el email ya existe en usuarios o clientes (si se proporcionó email)
if ($email) {
    $check_email = mysqli_query($conexion, 
        "SELECT id_usuario FROM usuarios WHERE email = '$email'
         UNION
         SELECT id_cliente FROM clientes WHERE email = '$email'");
    
    if (mysqli_num_rows($check_email) > 0) {
        http_response_code(409);
        die(json_encode([
            'success' => false,
            'message' => 'El correo electrónico ya está registrado',
            'field' => 'email',  // Asegúrate que este campo está presente
            'error_type' => 'email_exists'  // Campo adicional para identificación
        ]));
    }
}

// Hashear la contraseña
$clave_hash = password_hash($clave, PASSWORD_DEFAULT);

// Insertar nuevo usuario usando prepared statements (mejor práctica)
$stmt = mysqli_prepare($conexion, 
    "INSERT INTO usuarios (nombre_usuario, contrasena_hash, rol, nombre_completo, email) 
     VALUES (?, ?, ?, ?, ?)");

mysqli_stmt_bind_param($stmt, "sssss", $nombre_usuario, $clave_hash, $rol, $nombre_completo, $email);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        'success' => true, 
        'message' => 'Usuario registrado con éxito'
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'message' => 'Error al registrar usuario: ' . mysqli_error($conexion)
    ]);
}

mysqli_stmt_close($stmt);
mysqli_close($conexion);
exit();
?>