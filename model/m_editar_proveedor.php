<?php
include("../config/c_conexion.php");

// Asegurarse de recibir el ID correctamente

$sql = "SELECT * FROM proveedores WHERE id = '$id'";
$res = mysqli_query($conexion, $sql);
$data = mysqli_fetch_assoc($res);
?>

<div class="modal-header bg-primary text-white">
    <h5 class="modal-title">Editar Proveedor</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
</div>
<form action="../model/m_actualizar_proveedor.php" method="post">
    <div class="modal-body">
        <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

        <div class="mb-3">
            <label class="form-label">Id: <?php echo $data['id']; ?></label>
        </div>

        <div class="mb-3">
            <label class="form-label">Nombre Empresa</label>
            <input type="text" name="nombre" class="form-control" value="<?php echo $data['nombre']; ?>" required placeholder="Ejemplo: La Santé">
        </div>

        <div class="mb-3">
            <label class="form-label">Persona de Contacto</label>
            <input type="text" name="contacto" class="form-control" value="<?php echo $data['contacto']; ?>" required placeholder="Ejemplo: Hugo Lara" placeholder="(10 dígitos del 0 al 9)">
        </div>

        <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="<?php echo $data['telefono']; ?>" required placeholder="(10 dígitos del 0 al 9)">
        </div>

        <div class="mb-3">
            <label class="form-label">Dirección</label>
            <input type="text" name="direccion" class="form-control" value="<?php echo $data['direccion']; ?>" required placeholder="Ejemplo: Riobamba, Ciudadela Pucará">
        </div>
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
    </div>
</form>
