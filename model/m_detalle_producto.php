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
            // --- Lógica para obtener el nombre del proveedor ---
            $nombre_proveedor = "N/A"; // Valor por defecto si no hay proveedor o no se encuentra
            if (!empty($filaselec["proveedor_id"])) {
                $proveedor_id = htmlspecialchars($filaselec["proveedor_id"]);
                $sql_get_proveedor = "SELECT nombre FROM proveedores WHERE id = '$proveedor_id'";
                $res_get_proveedor = mysqli_query($conexion, $sql_get_proveedor);
                if ($res_get_proveedor && $proveedor_data = mysqli_fetch_assoc($res_get_proveedor)) {
                    $nombre_proveedor = htmlspecialchars($proveedor_data["nombre"]);
                }
            }
            // ----------------------------------------------------
        ?>

        <div class="product-image">
            <label>Imagen del Producto:</label>
            <?php if (!empty($filaselec["imagen"])): ?>
                <img src="m_get_imagen.php?id=<?php echo htmlspecialchars($filaselec["id"]); ?>" alt="Imagen del producto">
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
            <span>$<?php echo htmlspecialchars(number_format($filaselec["precio"], 2, '.', ',')); ?></span>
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
            <label>Fecha de Caducidad:</label>
            <span><?php echo !empty($filaselec["fecha_caducidad"]) ? htmlspecialchars($filaselec["fecha_caducidad"]) : 'N/A'; ?></span>
        </div>

        <div class="product-info-item">
            <label>Proveedor:</label>
            <span><?php echo $nombre_proveedor; ?></span>
        </div>

        <div class="product-info-item">
            <label>Es de Venta Libre:</label>
            <span><?php echo ($filaselec["es_venta_libre"] == 1) ? 'Sí' : 'No'; ?></span>
        </div>

        <div class="product-info-item">
            <label>Descuento:</label>
            <span><?php echo htmlspecialchars($filaselec["descuento"]); ?>%</span>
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

    <a href="#" class="back-button" onclick="goBack()">Volver a Gestión de Productos</a>

    <script>
    function goBack() {
    window.history.back();
    }
    </script>

</body>
</html>