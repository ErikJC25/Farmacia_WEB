<?php
// api/mProductos.php

// 1. Configurar la cabecera para indicar JSON
header('Content-Type: application/json');

// Incluir el archivo de conexión
include("../config/c_conexion.php");

// Verificar la conexión
if (mysqli_connect_errno()) {
    // Si hay un error de conexión, enviar un JSON con el error y salir
    echo json_encode(['error' => 'Error de conexión a la base de datos: ' . mysqli_connect_error(), 'code' => mysqli_connect_errno()]);
    exit();
}

$sql = "
    SELECT
        p.id,
        p.nombre,
        p.descripcion,
        p.tipo_clasificacion,
        p.precio,
        p.stock_actual,
        p.descuento,
        p.imagen
    FROM
        productos p
    ORDER BY
        p.nombre
";

$resultado = mysqli_query($conexion, $sql);

// Verificar si la consulta fue exitosa
if ($resultado === false) {
    // Si hay un error en la consulta, enviar un JSON con el error y la consulta SQL
    echo json_encode(['error' => 'Error al ejecutar la consulta: ' . mysqli_error($conexion), 'sql' => $sql]);
    mysqli_close($conexion); // Asegurarse de cerrar la conexión
    exit();
}

// 3. Procesar los resultados y preparar para JSON
$productos_db = [];
while ($fila = mysqli_fetch_assoc($resultado)) {
    // Si hay una imagen (BLOB) en la base de datos, la convertimos a Base64 para ser mostrada en HTML/JS.
    if ($fila['imagen']) {
        $fila['imagen'] = 'data:image/jpeg;base64,' . base64_encode($fila['imagen']);
    } else {
        $fila['imagen'] = null; // Mantener como null si no hay imagen
    }
    // Asegurarse de que 'precio' y 'stock_actual' sean del tipo correcto para JavaScript
    $fila['precio'] = (float)$fila['precio'];
    $fila['stock_actual'] = (int)$fila['stock_actual'];
    $fila['descuento'] = (float)$fila['descuento']; 

    $productos_db[] = $fila;
}

// Liberar la memoria del resultado y cerrar la conexión a la base de datos
mysqli_free_result($resultado);
mysqli_close($conexion);

// 4. Enviar los datos como JSON
echo json_encode($productos_db);

?>