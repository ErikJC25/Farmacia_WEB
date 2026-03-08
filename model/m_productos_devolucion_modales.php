<?php
// m_productos_devolucion_modales.php
include("../config/c_conexion.php");

// Mismas condiciones de filtro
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
        <div
            class="modal fade"
            id="modalDevolver_<?php echo $filaselec['id']; ?>"
            tabindex="-1"
            aria-hidden="true"
        >
            <div class="modal-dialog">
                <form
                    method="GET"
                    action="../model/m_devolver_producto.php"
                    class="modal-content"
                    onsubmit="return confirm('¿Está seguro de devolver esta cantidad?');"
                >
                    <div class="modal-header">
                        <h5 class="modal-title">Devolver producto</h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Cerrar"
                        ></button>
                    </div>
                    <div class="modal-body">
                        <p><strong><?php echo htmlspecialchars($filaselec['nombre']); ?></strong></p>
                        <input
                            type="hidden"
                            name="idEdit"
                            value="<?php echo $filaselec['id']; ?>"
                        >
                        <input
                            type="hidden"
                            name="confirm"
                            value="true"
                        >
                        <label for="cantidad_<?php echo $filaselec['id']; ?>">
                            Cantidad a devolver (máx. <?php echo $filaselec['stock_actual']; ?>):
                        </label>
                        <input
                            type="number"
                            class="form-control"
                            name="cantidad"
                            id="cantidad_<?php echo $filaselec['id']; ?>"
                            min="1"
                            max="<?php echo $filaselec['stock_actual']; ?>"
                            required
                        >
                    </div>
                    <div class="modal-footer">
                        <button
                            type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal"
                        >Cancelar</button>
                        <button
                            type="submit"
                            class="btn btn-primary"
                            onclick="return confirm('¿Está seguro de devolver esta cantidad?');"
                        >Aceptar</button>
                    </div>
                </form>
            </div>
        </div>
        <?php
    }
}

mysqli_close($conexion);
?>
