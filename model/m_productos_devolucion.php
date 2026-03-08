<?php
// m_productos_devolucion.php
include("../config/c_conexion.php");

// Obtener filtro de clasificación
$filtro_clasificacion = '';
if (isset($_GET['clasificacion']) && $_GET['clasificacion'] !== '') {
    $filtro_clasificacion = mysqli_real_escape_string($conexion, $_GET['clasificacion']);
}

$sql = "SELECT * FROM productos";
if ($filtro_clasificacion !== '') {
    $sql .= " WHERE tipo_clasificacion = '$filtro_clasificacion'";
}

$fila = mysqli_query($conexion, $sql);

if (mysqli_num_rows($fila) > 0) {
    while ($filaselec = mysqli_fetch_array($fila)) {
        ?>
        <tr>
            <td><?php echo htmlspecialchars($filaselec['id']); ?></td>
            <td><?php echo htmlspecialchars($filaselec['codigo_producto']); ?></td>
            <td><?php echo htmlspecialchars($filaselec['nombre']); ?></td>
            <td><?php echo htmlspecialchars($filaselec['tipo_clasificacion']); ?></td>
            <td><?php echo htmlspecialchars($filaselec['presentacion']); ?></td>
            <td><?php echo '$'.htmlspecialchars($filaselec['precio']); ?></td>
            <td><?php echo htmlspecialchars($filaselec['stock_actual']); ?></td>
            <td><?php echo htmlspecialchars($filaselec['fecha_creacion']); ?></td>
            <td>
                <a
                    class="btn btn-info btn-sm"
                    href="../model/m_detalle_producto_devolucion.php?idVer=<?php echo htmlspecialchars($filaselec['id']); ?>"
                >Detalles</a>
            </td>
            <td>
                <button
                    type="button"
                    class="btn btn-warning btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#modalDevolver_<?php echo $filaselec['id']; ?>"
                >
                    Devolver
                </button>
            </td>
        </tr>
        <?php
    }
} else {
    echo '<tr><td colspan="10">No se encontraron productos que coincidan con el tipo seleccionado.</td></tr>';
}

mysqli_close($conexion);
?>
