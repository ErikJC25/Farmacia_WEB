<?php
include("../config/c_conexion.php");

$idProd = $_GET["id"];

$sql = "SELECT imagen, imagen_mime_type FROM productos WHERE id = ?";

if ($stmt = mysqli_prepare($conexion, $sql)) {
    mysqli_stmt_bind_param($stmt, "i", $idProd);
    mysqli_stmt_execute($stmt);
    // Vincula ambas columnas a variables
    mysqli_stmt_bind_result($stmt, $imagen_blob, $imagen_mime_type_db);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    if ($imagen_blob && $imagen_mime_type_db) {
        // Usa el tipo MIME que obtuviste de la base de datos
        header('Content-Type: ' . $imagen_mime_type_db);
        header('Content-Length: ' . strlen($imagen_blob)); // Opcional, pero buena práctica para imágenes grandes
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');
        echo $imagen_blob;
    } else {
        // Si no hay imagen o tipo MIME, muestra una imagen por defecto
        header('Content-Type: image/png');
        @readfile('../public/img/imagen_default.png');
    }
} else {
    // Manejo de error
    header('Content-Type: image/png');
    @readfile('../public/img/imagen_error.png');
}
mysqli_close($conexion);
?>