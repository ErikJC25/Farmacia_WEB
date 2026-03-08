<?php
// Este archivo contendrá la función para registrar movimientos en el kardex.
// NO DEBE ser accedido directamente por URL.

/**
 * Registra un movimiento en la tabla 'kardex'.
 *
 * @param mysqli   $conexion         La conexión a la base de datos.
 * @param int      $producto_id      El ID del producto afectado por el movimiento.
 * @param string   $tipo_movimiento  Tipo de movimiento (Ej: 'entrada', 'salida', 'devolucion').
 * @param int      $cantidad         La cantidad de unidades del movimiento.
 * @param int|null $proveedor_id     (Opcional) El ID del proveedor si el movimiento está relacionado con uno.
 * @param int|null $usuario_id       (Opcional) El ID del usuario que realiza la acción. Si no hay, usar null.
 * @return bool Devuelve true si la inserción fue exitosa, false en caso contrario.
 */
function registrarMovimientoKardex($conexion, $producto_id, $tipo_movimiento, $cantidad, $proveedor_id = null, $usuario_id = null) {
    // Validaciones básicas (esenciales para que la consulta no falle)
    if (empty($producto_id) || empty($tipo_movimiento) || !is_numeric($cantidad) || $cantidad <= 0) {
        // En un entorno de producción, aquí podrías loggear el error para debugging.
        // error_log("Error (Kardex): Datos incompletos o cantidad inválida para producto_id: " . $producto_id);
        return false;
    }

    // Limpieza de datos: mysqli_real_escape_string es vital para evitar errores de sintaxis SQL
    $producto_id_db = mysqli_real_escape_string($conexion, $producto_id);
    $tipo_movimiento_db = mysqli_real_escape_string($conexion, $tipo_movimiento);
    $cantidad_db = (int)$cantidad; // Asegura que sea un entero
    
    // Preparamos el proveedor_id para la consulta, si no hay, es NULL
    $proveedor_id_db = ($proveedor_id !== null) ? "'" . mysqli_real_escape_string($conexion, $proveedor_id) . "'" : 'NULL';
    
    // Preparamos el usuario_id para la consulta, si no hay, es NULL
    $usuario_id_db = ($usuario_id !== null) ? "'" . mysqli_real_escape_string($conexion, $usuario_id) . "'" : 'NULL';

    // Construir la consulta SQL
    // La columna 'fecha' se llenará automáticamente con current_timestamp()
    $sql = "INSERT INTO kardex (producto_id, tipo_movimiento, cantidad, proveedor_id, usuario_id) 
            VALUES ('$producto_id_db', '$tipo_movimiento_db', $cantidad_db, $proveedor_id_db, $usuario_id_db)";

    // Ejecutar la consulta
    if (mysqli_query($conexion, $sql)) {
        return true; // Inserción exitosa
    } else {
        // En un entorno de producción, aquí se registraría el error detallado de MySQL.
        // error_log("Error MySQL (Kardex): " . mysqli_error($conexion) . " SQL: " . $sql);
        return false; // Error en la inserción
    }
}
?>