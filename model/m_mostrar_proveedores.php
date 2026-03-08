<?php
// m_mostrar_proveedores.php
include("../config/c_conexion.php");

$sql = "SELECT * FROM proveedores";
$fila = mysqli_query($conexion, $sql);

if (mysqli_num_rows($fila) > 0) {
?>
    <h2 class="text-center mb-4">Proveedores Actuales</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Persona de Contacto</th>
                    <th>Teléfono</th>
                    <th>Dirección</th>
                    <th>Eliminar</th>
                    <th>Editar</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($filaselec = mysqli_fetch_array($fila)) { ?>
                    <tr>
                        <td><?php echo $filaselec["id"]; ?></td>
                        <td><?php echo $filaselec["nombre"]; ?></td>
                        <td><?php echo $filaselec["contacto"]; ?></td>
                        <td><?php echo $filaselec["telefono"]; ?></td>
                        <td><?php echo $filaselec["direccion"]; ?></td>
                        <td>
                            <a href="../model/m_pre_delete_proveedor.php?idEli=<?php echo $filaselec['id']; ?>" class="btn btn-link text-danger p-0" onclick="return confirm('¿Estás seguro de eliminar al proveedor <?php echo $filaselec['nombre']; ?>?');">
                                <i class="bi bi-trash"></i> Eliminar
                            </a>
                             </td>
                        <td>
                            <button type="button" class="btn btn-link text-success p-0" data-bs-toggle="modal" data-bs-target="#modalEditar<?php echo $filaselec['id']; ?>">
                                <i class="bi bi-pencil"></i> Editar
                            </button>

                            <div class="modal fade" id="modalEditar<?php echo $filaselec['id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <?php
                                            $id = $filaselec['id'];
                                            // Asumiendo que m_editar_proveedor.php imprime el contenido del modal
                                            include("../model/m_editar_proveedor.php");
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
<?php
} else {
    echo "<h4 class='text-center text-danger'>No existen proveedores registrados</h4>";
}
?>