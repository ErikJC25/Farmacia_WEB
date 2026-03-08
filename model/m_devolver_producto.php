<?php
// m_devolver_producto.php
include("../config/c_conexion.php");
// Incluir el archivo con la función de Kardex
include("m_insert_kardex.php"); // Asegúrate de que esta ruta sea correcta

// Solo procede si se recibe idEdit, cantidad y el parámetro 'confirm' es true
if (isset($_GET['idEdit']) && isset($_GET['cantidad']) && isset($_GET['confirm']) && $_GET['confirm'] === 'true') {
    $id_producto = mysqli_real_escape_string($conexion, $_GET['idEdit']);
    $cantidad_devolver = mysqli_real_escape_string($conexion, $_GET['cantidad']);
    
    // Validar que la cantidad sea un número entero positivo
    if (!is_numeric($cantidad_devolver) || $cantidad_devolver <= 0) {
        header("Location: ../view/v_devoluciones.php?error=cantidad_invalida");
        exit();
    }
    
    $cantidad_devolver = (int)$cantidad_devolver;
    
    // Primero verificar que el producto existe y obtener su stock actual y proveedor
    $sql_verificar = "SELECT stock_actual, proveedor_id FROM productos WHERE id = '$id_producto'";
    $resultado_verificar = mysqli_query($conexion, $sql_verificar);
    
    if (mysqli_num_rows($resultado_verificar) == 0) {
        // El producto no existe
        header("Location: ../view/v_devoluciones.php?error=producto_no_encontrado");
        exit();
    }
    
    $producto = mysqli_fetch_assoc($resultado_verificar);
    $stock_actual = $producto['stock_actual'];
    $proveedor_id = $producto['proveedor_id']; // ID del proveedor asociado al producto
    
    // Verificar que la cantidad a devolver no sea mayor al stock actual
    if ($cantidad_devolver > $stock_actual) {
        header("Location: ../view/v_devoluciones.php?error=cantidad_excede_stock");
        exit();
    }
    
    // Calcular el nuevo stock
    $nuevo_stock = $stock_actual - $cantidad_devolver;
    
    // Obtener el ID del usuario de la sesión (ajustar según tu sistema de sesiones)
    session_start();
    // Asegúrate de que el nombre de la variable de sesión sea el correcto,
    // en tus ejemplos anteriores usabas 'id_usuario', aquí se usaba 'usuario_id'.
    // He ajustado a 'id_usuario' como usamos en 'm_insert_producto.php'.
    $usuario_id = isset($_SESSION['id_usuario']) ? $_SESSION['id_usuario'] : null; // Pasa null si no hay sesión
    
    // Iniciar transacción para asegurar consistencia
    mysqli_begin_transaction($conexion);
    
    try {
        // Actualizar el stock en la base de datos
        $sql_update = "UPDATE productos SET stock_actual = '$nuevo_stock' WHERE id = '$id_producto'";
        
        if (!mysqli_query($conexion, $sql_update)) {
            throw new Exception("Error al actualizar el stock del producto: " . mysqli_error($conexion));
        }
        
        // Registrar el movimiento en el kardex usando la función
        // Los parámetros son: $conexion, $producto_id, $tipo_movimiento, $cantidad, $proveedor_id, $usuario_id
        $tipo_movimiento_kardex = 'devolucion'; // Tipo de movimiento para una devolución

        $kardex_registrado_exito = registrarMovimientoKardex(
            $conexion,
            $id_producto,
            $tipo_movimiento_kardex,
            $cantidad_devolver,
            $proveedor_id, // Pasar el proveedor_id obtenido del producto
            $usuario_id
        );
        
        if (!$kardex_registrado_exito) {
            throw new Exception("Error al registrar el movimiento en el kardex.");
        }
        
        // Confirmar la transacción
        mysqli_commit($conexion);
        
        // Actualización exitosa
        header("Location: ../view/v_devoluciones.php?success=devolucion_exitosa"); // Redirige a gestión con éxito
        exit();
        
    } catch (Exception $e) {
        // Revertir la transacción en caso de error
        mysqli_rollback($conexion);
        
        // Error al actualizar
        header("Location: ../view/v_devoluciones.php?error=error_devolver_producto&details=" . urlencode($e->getMessage()));
        exit();
    }
    
} else {
    // Si no se pasaron los parámetros correctos o el parámetro de confirmación es incorrecto,
    // redirige sin hacer cambios.
    header("Location: ../view/v_devoluciones.php?error=operacion_no_permitida");
    exit();
}

mysqli_close($conexion);
?>