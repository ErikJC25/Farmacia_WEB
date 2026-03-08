<?php
include("../config/c_conexion.php");

$idProdEdit = $_GET["idEdit"];

// Consulta para el producto
$sql = "SELECT * FROM productos WHERE id = '$idProdEdit'";
$fila = mysqli_query($conexion, $sql); 

// Consulta para obtener los proveedores
$sql_proveedores = "SELECT id, nombre FROM proveedores ORDER BY nombre ASC";
$res_proveedores = mysqli_query($conexion, $sql_proveedores);
$proveedores = [];
while ($prov = mysqli_fetch_assoc($res_proveedores)) {
    $proveedores[] = $prov;
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto</title>
    <link rel="stylesheet" href="../public/css/styles_edit_producto.css"> 
</head>
<body>

    <h1>Editar Producto</h1>
    <form action="m_update_producto.php" method="POST" enctype="multipart/form-data" onsubmit="return confirm('¿Estás seguro de que quieres guardar los cambios?');">
        <?php
        if($filaselec = mysqli_fetch_array($fila))
        {
        ?>

        <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($filaselec["id"]); ?>">

        <div>
            <label>Imagen Actual:</label>
            <div class="imagen-actual">
                <?php if (!empty($filaselec["imagen"])): ?>
                    <img src="m_get_imagen.php?id=<?php echo htmlspecialchars($filaselec["id"]); ?>" alt="Imagen actual del producto">
                    <p>Si subes una nueva imagen, la actual será reemplazada.</p>
                <?php else: ?>
                    <p>Este producto no tiene imagen cargada.</p>
                <?php endif; ?>
            </div>
            <label for="nueva_imagen">Subir Nueva Imagen:</label>
            <input type="file" id="nueva_imagen" name="nueva_imagen" accept="image/jpeg, image/png, image/gif">
            <div class="imagen-preview" id="imagenPreview"></div>
        </div>

        <div>
            <label for="codigo_producto">Código de Producto:</label>
            <input type="text" id="codigo_producto" name="codigo_producto" value="<?php echo htmlspecialchars($filaselec["codigo_producto"]); ?>" required maxlength="50">
        </div>

        <div>
            <label for="nombre">Nombre del Producto:</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($filaselec["nombre"]); ?>" required maxlength="100">
        </div>

        <div>
            <label for="precio">Precio ($):</label>
            <input type="number" id="precio" name="precio" value="<?php echo htmlspecialchars($filaselec["precio"]); ?>" step="0.01" min="0" required>
        </div>

        <div>
            <label for="descripcion">Descripción:</label>
            <textarea id="descripcion" name="descripcion" rows="4" maxlength="500"><?php echo htmlspecialchars($filaselec["descripcion"]); ?></textarea>
        </div>

        <div>
            <label for="tipo_clasificacion">Clasificación:</label>
            <select id="tipo_clasificacion" name="tipo_clasificacion" required>
                <?php
                // Asegúrate de que esta lista coincida con el ENUM de tu base de datos
                $tipos = ['OTC', 'Higiene', 'Salud Bucal', 'Bebé', 'Cosméticos', 'Comida al Paso', 'Mercancía General'];
                foreach ($tipos as $tipo) {
                    $selected = ($filaselec["tipo_clasificacion"] == $tipo) ? 'selected' : '';
                    echo "<option value=\"".htmlspecialchars($tipo)."\" ".$selected.">".htmlspecialchars($tipo)."</option>";
                }
                ?>
            </select>
        </div>

        <div>
            <label for="principio_activo">Principio Activo:</label>
            <input type="text" id="principio_activo" name="principio_activo" value="<?php echo htmlspecialchars($filaselec["principio_activo"]); ?>" maxlength="100">
        </div>

        <div>
            <label for="efectos_principales_secundarios">Efectos (Principales/Secundarios):</label>
            <textarea id="efectos_principales_secundarios" name="efectos_principales_secundarios" rows="3" maxlength="500"><?php echo htmlspecialchars($filaselec["efectos_principales_secundarios"]); ?></textarea>
        </div>

        <div>
            <label for="presentacion">Presentación:</label>
            <input type="text" id="presentacion" name="presentacion" value="<?php echo htmlspecialchars($filaselec["presentacion"]); ?>" maxlength="100">
        </div>

        <div>
            <label for="ubicacion_farmacia">Ubicación en Farmacia:</label>
            <input type="text" id="ubicacion_farmacia" name="ubicacion_farmacia" value="<?php echo htmlspecialchars($filaselec["ubicacion_farmacia"]); ?>" maxlength="100">
        </div>

        <div>
            <label for="stock_actual">Stock Actual:</label>
            <input type="number" id="stock_actual" name="stock_actual" value="<?php echo htmlspecialchars($filaselec["stock_actual"]); ?>" min="0" required>
        </div>

        <div>
            <label for="stock_minimo">Stock Mínimo:</label>
            <input type="number" id="stock_minimo" name="stock_minimo" value="<?php echo htmlspecialchars($filaselec["stock_minimo"]); ?>" min="0" required>
        </div>

        <div>
            <label for="fecha_caducidad">Fecha de Caducidad:</label>
            <input type="date" id="fecha_caducidad" name="fecha_caducidad" value="<?php echo htmlspecialchars($filaselec["fecha_caducidad"]); ?>">
        </div>

        <div>
            <label for="proveedor_id">Proveedor:</label>
            <select id="proveedor_id" name="proveedor_id">
                <option value="">Seleccione un Proveedor</option>
                <?php foreach ($proveedores as $prov): ?>
                    <?php 
                    $selected = ($filaselec["proveedor_id"] == $prov["id"]) ? 'selected' : '';
                    echo "<option value=\"" . htmlspecialchars($prov["id"]) . "\" " . $selected . ">" . htmlspecialchars($prov["nombre"]) . "</option>";
                    ?>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <input type="checkbox" id="es_venta_libre" name="es_venta_libre" value="1" <?php echo ($filaselec["es_venta_libre"] == 1) ? 'checked' : ''; ?>>
            <label for="es_venta_libre">Es de Venta Libre</label>
        </div>

        <div>
            <label for="descuento">Descuento (%):</label>
            <input type="number" id="descuento" name="descuento" value="<?php echo htmlspecialchars($filaselec["descuento"]); ?>" step="0.01" min="0" max="100">
        </div>

        <div>
            <label>Fecha de Creación:</label>
            <input type="text" value="<?php echo htmlspecialchars($filaselec["fecha_creacion"]); ?>" readonly>
        </div>

        <?php
        } else {
            echo "<p>No se encontró ningún producto con el ID proporcionado.</p>";
        }
        ?>

        <div class="form-buttons">
            <button type="button" class="cancel-btn" onclick="window.location.href='../view/v_gestion_producto.php'">Cancelar</button>
            <input type="submit" value="Guardar Cambios">
        </div>
    </form>

    <script>
        // Script para previsualizar la imagen antes de subirla
        document.getElementById('nueva_imagen').addEventListener('change', function(event) {
            const file = event.target.files[0];
            const previewDiv = document.getElementById('imagenPreview');
            previewDiv.innerHTML = ''; // Limpiar previsualización anterior

            if (file) {
                // Validación básica de JS para tipo/tamaño antes de enviar
                // Las validaciones de PHP en m_update_producto.php son las definitivas.
                if (file.type.startsWith('image/') && file.size <= 10 * 1024 * 1024) { // 10MB máximo
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.alt = 'Previsualización de nueva imagen';
                        previewDiv.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                } else {
                    previewDiv.innerHTML = '<p style="color: red;">Archivo no válido o demasiado grande. Por favor, suba una imagen (JPG, PNG, GIF) menor a 10MB.</p>';
                    this.value = ''; // Limpiar el input para que no se envíe el archivo inválido
                }
            }
        });
    </script>
</body>
</html>