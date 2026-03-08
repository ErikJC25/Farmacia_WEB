<?php
include("../config/c_conexion.php");

// Asegurarse de que la solicitud es AJAX y que el código fue enviado
if (isset($_GET['codigo']) && !empty($_GET['codigo'])) {
    $codigo = $_GET['codigo'];

    // Escapar el código para prevenir inyecciones SQL
    // Aunque el prompt dice no importar seguridad, es buena práctica incluso para un simple SELECT
    $codigo_escaped = mysqli_real_escape_string($conexion, $codigo);

    // Consulta para verificar si el código de producto ya existe
    $sql = "SELECT COUNT(*) AS count FROM productos WHERE codigo_producto = '$codigo_escaped'";
    $resultado = mysqli_query($conexion, $sql);

    // Inicializar la respuesta
    $response = ['exists' => false];

    if ($resultado) {
        $fila = mysqli_fetch_assoc($resultado);
        if ($fila['count'] > 0) {
            $response['exists'] = true; // El código ya existe
        }
    } else {
        // En caso de error en la consulta (ej. problemas de conexión)
        // Podrías loggear el error o enviar un mensaje más detallado para depuración
        error_log("Error en la consulta de verificación de código: " . mysqli_error($conexion));
    }

    // Cerrar la conexión a la base de datos
    mysqli_close($conexion);

    // Devolver la respuesta en formato JSON
    header('Content-Type: application/json');
    echo json_encode($response);
} else {
    // Si no se envió el código o la solicitud no es válida
    header('Content-Type: application/json');
    echo json_encode(['exists' => false, 'error' => 'Código no proporcionado']);
}
?>