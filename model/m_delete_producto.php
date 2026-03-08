<?php
include("../config/c_conexion.php");

if (isset($_GET['idEli'])) {
    $id_producto_a_eliminar = mysqli_real_escape_string($conexion, $_GET['idEli']);

    // Verificar si la eliminación es forzada (confirmada por el usuario a pesar de las referencias de Kardex)
    $force_delete = isset($_GET['force_delete']) && $_GET['force_delete'] === 'true';

    // Iniciar una transacción para asegurar la consistencia si se realizan múltiples operaciones
    mysqli_begin_transaction($conexion);

    try {
        if ($force_delete) {
            // Si la eliminación es forzada, desvincular los registros de Kardex
            $sql_desvincular_kardex = "UPDATE kardex SET producto_id = NULL WHERE producto_id = '$id_producto_a_eliminar'";
            if (!mysqli_query($conexion, $sql_desvincular_kardex)) {
                throw new Exception("Error al desvincular registros de Kardex: " . mysqli_error($conexion));
            }
        }

        // Eliminar el producto de la tabla 'productos'
        $sql_delete_producto = "DELETE FROM productos WHERE id = '$id_producto_a_eliminar'";
        if (mysqli_query($conexion, $sql_delete_producto)) {
            // Confirmar la transacción
            mysqli_commit($conexion);

            // Redirigir con mensaje de éxito adecuado
            if ($force_delete) {
                header("Location: ../view/v_gestion_producto.php?success=producto_eliminado_kardex_desvinculado");
            } else {
                header("Location: ../view/v_gestion_producto.php?success=producto_eliminado");
            }
            exit();
        } else {
            throw new Exception("Error al eliminar el producto: " . mysqli_error($conexion));
        }

    } catch (Exception $e) {
        // Revertir la transacción en caso de error
        mysqli_rollback($conexion);
        // Redirigir con mensaje de error
        header("Location: ../view/v_gestion_producto.php?error=error_eliminar_producto&msg=" . urlencode($e->getMessage()));
        exit();
    }

} else {
    // Si no se proporciona el ID, redirige a la página de productos.
    header("Location: ../view/v_gestion_producto.php?error=operacion_no_permitida");
    exit();
}

mysqli_close($conexion);
?>