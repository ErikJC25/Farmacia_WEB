<?php
// m_pre_delete_proveedor.php
include("../config/c_conexion.php");

if (isset($_GET['idEli'])) {
    $id_proveedor_a_eliminar = mysqli_real_escape_string($conexion, $_GET['idEli']);

    // 1. Verificar si el proveedor está referenciado en la tabla PRODUCTOS
    // Si hay productos asociados, la eliminación NO ES POSIBLE.
    $sql_check_productos = "SELECT COUNT(*) AS count_productos FROM productos WHERE proveedor_id = '$id_proveedor_a_eliminar'";
    $result_check_productos = mysqli_query($conexion, $sql_check_productos);
    $row_productos = mysqli_fetch_assoc($result_check_productos);
    $count_productos = $row_productos['count_productos'];

    if ($count_productos > 0) {
        // El proveedor tiene productos asociados. Redirige con un mensaje de error explícito.
        header("Location: ../view/v_gestion_proveedores.php?error=proveedor_con_productos&id_prov=" . $id_proveedor_a_eliminar);
        exit();
    }

    // 2. Si no hay productos asociados, verificar si está referenciado en la tabla Kardex
    // Si está en Kardex, muestra la advertencia de desvinculación (permite forzar eliminación).
    $sql_check_kardex = "SELECT COUNT(*) AS count_kardex FROM kardex WHERE proveedor_id = '$id_proveedor_a_eliminar'";
    $result_check_kardex = mysqli_query($conexion, $sql_check_kardex);
    $row_kardex = mysqli_fetch_assoc($result_check_kardex);
    $count_kardex = $row_kardex['count_kardex'];

    if ($count_kardex > 0) {
        // El proveedor está referenciado SOLO en Kardex.
        // Redirige a la página de proveedores con un mensaje de ADVERTENCIA (permite confirmar desvinculación).
        header("Location: ../view/v_gestion_proveedores.php?warning=kardex_proveedor_asociado&id_prov_conf=" . $id_proveedor_a_eliminar);
        exit();
    } else {
        // No hay referencias en Productos ni en Kardex.
        // Ahora sí, redirige al script de eliminación real con la confirmación directa.
        header("Location: ../model/m_eliminar_proveedor.php?idEli=" . $id_proveedor_a_eliminar . "&confirm=true");
        exit();
    }
} else {
    // Si no se proporciona el ID, redirige a la página de proveedores.
    header("Location: ../view/v_gestion_proveedores.php?error=operacion_no_permitida");
    exit();
}

mysqli_close($conexion);
?>