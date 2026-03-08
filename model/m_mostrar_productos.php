<?php
include("../config/c_conexion.php");

// Obtener la clasificación del parámetro GET
// Si no se proporciona o es vacío, mostrar todos los productos
$filtro_clasificacion = '';
if (isset($_GET['clasificacion']) && $_GET['clasificacion'] !== '') {
    $filtro_clasificacion = mysqli_real_escape_string($conexion, $_GET['clasificacion']);
}

$sql = "SELECT * FROM productos";
if ($filtro_clasificacion !== '') {
    $sql .= " WHERE tipo_clasificacion = '$filtro_clasificacion'";
}

$fila = mysqli_query($conexion, $sql);

if (mysqli_num_rows($fila) > 0) { // Verificar si hay resultados
    while($filaselec = mysqli_fetch_array($fila))
    {
    ?>
    <tr>
        <td><?php echo htmlspecialchars($filaselec["id"])?></td>
        <td><?php echo htmlspecialchars($filaselec["codigo_producto"])?></td> 
        <td><?php echo htmlspecialchars($filaselec["nombre"])?></td>
        <td><?php echo htmlspecialchars($filaselec["tipo_clasificacion"])?></td>
        <td><?php echo htmlspecialchars($filaselec["presentacion"])?></td>
        <td><?php echo "$" . htmlspecialchars(number_format($filaselec["precio"], 2, '.', ','))?></td>
        <td><?php echo htmlspecialchars($filaselec["stock_actual"])?></td>
        <td><?php echo htmlspecialchars($filaselec["fecha_creacion"])?></td>

        <td>
            <a href="../model/m_detalle_producto.php?idVer=<?php echo htmlspecialchars($filaselec["id"])?>" class="action-link detail-link">
                <i class="fas fa-info-circle"></i> Detalles
            </a>
        </td>
        <td>
            <a href="../model/m_inf_edit_producto.php?idEdit=<?php echo htmlspecialchars($filaselec["id"])?>" class="action-link edit-link">
                <i class="fas fa-edit"></i> Editar
            </a>
        </td>
        <td>
            <a href="../model/m_pre_delete_producto.php?idEli=<?php echo htmlspecialchars($filaselec["id"])?>" class="action-link delete-link" onclick="return confirm('¿Estás seguro de que quieres eliminar este producto?');">
                <i class="fas fa-trash-alt"></i> Eliminar
            </a>
        </td>
    </tr>
<?php
    }
} else {
    // Mensaje si no hay productos que coincidan con el filtro
    ?>
    <tr>
        <td colspan="11" style="text-align: center; color: #666; padding: 20px;">No se encontraron productos que coincidan con el tipo seleccionado.</td>
    </tr>
    <?php
}

mysqli_close($conexion);
?>