<?php
// m_eliminar_proveedor.php
include("../config/c_conexion.php");

if (isset($_GET['idEli'])) {
    $id_proveedor_a_eliminar = mysqli_real_escape_string($conexion, $_GET['idEli']);

    // Verificar si la eliminación es forzada (para Kardex) o confirmación directa (sin asociaciones)
    $force_delete = isset($_GET['force_delete']) && $_GET['force_delete'] === 'true'; // Para desvincular Kardex
    $direct_confirm = isset($_GET['confirm']) && $_GET['confirm'] === 'true'; // Para eliminación directa

    // Si no es una eliminación forzada ni una confirmación directa, no se permite la operación
    if (!$force_delete && !$direct_confirm) {
        header("Location: ../view/v_gestion_proveedores.php?error=operacion_no_permitida&details=confirmacion_faltante");
        exit();
    }

    // Iniciar una transacción para asegurar la consistencia
    mysqli_begin_transaction($conexion);

    try {
        if ($force_delete) {
            // Desvincular registros de Kardex (establecer proveedor_id a NULL)
            // Esto solo se ejecuta si el m_pre_delete_proveedor.php determinó que hay referencias en Kardex
            // pero NO en productos.
            $sql_desvincular_kardex = "UPDATE kardex SET proveedor_id = NULL WHERE proveedor_id = '$id_proveedor_a_eliminar'";
            if (!mysqli_query($conexion, $sql_desvincular_kardex)) {
                throw new Exception("Error al desvincular registros de Kardex: " . mysqli_error($conexion));
            }
            // NO se incluye aquí la lógica para productos, ya que esa situación se previene antes.
        }

        // Eliminar el proveedor de la tabla 'proveedores'
        $sql_delete_proveedor = "DELETE FROM proveedores WHERE id = '$id_proveedor_a_eliminar'";
        if (mysqli_query($conexion, $sql_delete_proveedor)) {
            // Confirmar la transacción
            mysqli_commit($conexion);

            // Redirigir con mensaje de éxito adecuado
            if ($force_delete) {
                header("Location: ../view/v_gestion_proveedores.php?success=proveedor_eliminado_kardex_desvinculado");
            } else {
                header("Location: ../view/v_gestion_proveedores.php?success=proveedor_eliminado");
            }
            exit();
        } else {
            throw new Exception("Error al eliminar el proveedor: " . mysqli_error($conexion));
        }

    } catch (Exception $e) {
        // Revertir la transacción en caso de error
        mysqli_rollback($conexion);
        // Redirigir con mensaje de error
        header("Location: ../view/v_gestion_proveedores.php?error=error_eliminar_proveedor&details=" . urlencode($e->getMessage()));
        exit();
    }

} else {
    // Si no se proporciona el ID, redirige a la página de proveedores.
    header("Location: ../view/v_gestion_proveedores.php?error=operacion_no_permitida&details=id_faltante");
    exit();
}

mysqli_close($conexion);
?>