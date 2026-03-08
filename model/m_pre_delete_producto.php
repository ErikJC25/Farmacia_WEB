<?php
include("../config/c_conexion.php");

if (isset($_GET['idEli'])) {
    $id_producto_a_eliminar = mysqli_real_escape_string($conexion, $_GET['idEli']);

    // 1. Verificar si el producto está referenciado en la tabla Kardex
    $sql_check_kardex = "SELECT COUNT(*) AS count_kardex FROM kardex WHERE producto_id = '$id_producto_a_eliminar'";
    $result_check_kardex = mysqli_query($conexion, $sql_check_kardex);
    $row_kardex = mysqli_fetch_assoc($result_check_kardex);
    $count_kardex = $row_kardex['count_kardex'];

    if ($count_kardex > 0) {
        // El producto está referenciado en Kardex.
        // Redirige a la página de productos con un mensaje de ADVERTENCIA
        // y el ID del producto para permitir la confirmación.
        header("Location: ../view/v_gestion_producto.php?warning=kardex_asociado&id_prod_conf=" . $id_producto_a_eliminar);
        exit();
    } else {
        // El producto NO está referenciado en Kardex.
        // Ahora sí, redirige al script de eliminación real con la confirmación directa.
        header("Location: ../model/m_delete_producto.php?idEli=" . $id_producto_a_eliminar . "&confirm=true");
        exit();
    }
} else {
    // Si no se proporciona el ID, redirige a la página de productos.
    header("Location: ../view/v_gestion_producto.php?error=operacion_no_permitida");
    exit();
}

mysqli_close($conexion);
?>