<?php
include("../config/c_conexion.php");

$idProdVer = $_GET["idVer"];

$sql = "SELECT * FROM productos WHERE id = '$idProdVer'";

$fila = mysqli_query($conexion, $sql);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles del Producto</title>
    <link rel="stylesheet" href="../public/css/styles_detalle_producto.css"> 

</head>
<body>

    <h1>Información Detallada del Producto</h1>

    <div class="product-info-container">
        <?php
        if($filaselec = mysqli_fetch_array($fila))
        {
        ?>

        <div class="product-image">
            <label>Imagen del Producto:</label>
            <?php if (!empty($filaselec["imagen"])): ?>
                <img src="m_get_imagen.php?id=<?php echo htmlspecialchars($filaselec["id_producto"]); ?>" alt="Imagen del producto">
            <?php else: ?>
                <p>Este producto no tiene imagen cargada.</p>
            <?php endif; ?>
        </div>

        <div class="product-info-item">
            <label>ID del Producto:</label>
            <span><?php echo htmlspecialchars($filaselec["id"]); ?></span>
        </div>

        <div class="product-info-item">
            <label>Código de Producto:</label>
            <span><?php echo htmlspecialchars($filaselec["codigo_producto"]); ?></span>
        </div>

        <div class="product-info-item">
            <label>Nombre del Producto:</label>
            <span><?php echo htmlspecialchars($filaselec["nombre"]); ?></span>
        </div>

        <div class="product-info-item">
            <label>Precio del Producto:</label>
            <span><?php echo htmlspecialchars($filaselec["precio"]); ?></span>
        </div>

        <div class="product-info-item">
            <label>Descripción:</label>
            <span><?php echo nl2br(htmlspecialchars($filaselec["descripcion"])); ?></span>
        </div>

        <div class="product-info-item">
            <label>Clasificación:</label>
            <span><?php echo htmlspecialchars($filaselec["tipo_clasificacion"]); ?></span>
        </div>

        <div class="product-info-item">
            <label>Principio Activo:</label>
            <span><?php echo htmlspecialchars($filaselec["principio_activo"]); ?></span>
        </div>

        <div class="product-info-item">
            <label>Efectos (Principales/Secundarios):</label>
            <span><?php echo nl2br(htmlspecialchars($filaselec["efectos_principales_secundarios"])); ?></span>
        </div>

        <div class="product-info-item">
            <label>Presentación:</label>
            <span><?php echo htmlspecialchars($filaselec["presentacion"]); ?></span>
        </div>

        <div class="product-info-item">
            <label>Ubicación en Farmacia:</label>
            <span><?php echo htmlspecialchars($filaselec["ubicacion_farmacia"]); ?></span>
        </div>

        <div class="product-info-item">
            <label>Stock Actual:</label>
            <span><?php echo htmlspecialchars($filaselec["stock_actual"]); ?></span>
        </div>

        <div class="product-info-item">
            <label>Stock Mínimo:</label>
            <span><?php echo htmlspecialchars($filaselec["stock_minimo"]); ?></span>
        </div>

        <div class="product-info-item">
            <label>Fecha de Creación:</label>
            <span><?php echo htmlspecialchars($filaselec["fecha_creacion"]); ?></span>
        </div>

        <?php
        } else {
            echo "<p style='text-align: center; color: red;'>No se encontró ningún producto con el ID proporcionado.</p>";
        }
        ?>
    </div>

    <a href="../view/v_devoluciones.php" class="back-button">Regresar</a>

</body>
</html>



