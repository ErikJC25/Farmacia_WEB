<?php
// v_devoluciones.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Realizar Devoluciones</title>
    <link rel="stylesheet" href="../public/css/stylesGestion.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <a href="../view/vAdmin.html" class="back-to-admin-btn">
        <i class="fas fa-arrow-left"></i> Volver a Inicio
    </a>
    <h1 class="mb-4">Realizar Devoluciones</h1>

    <div class="controls-container mb-3">
        <form action="v_devoluciones.php" method="GET">
            <label for="filtro_clasificacion">Filtrar por Tipos:</label>
            <select
                id="filtro_clasificacion"
                name="clasificacion"
                onchange="this.form.submit()"
                class="form-select d-inline-block w-auto ms-2"
            >
                <option value="">Todos los Tipos</option>
                <?php
                $tipos = ['OTC', 'Con Receta', 'Higiene', 'Salud Bucal', 'Bebé', 'Cosméticos', 'Comida al Paso', 'Mercancía General'];
                $clasificacion_seleccionada = isset($_GET['clasificacion']) ? $_GET['clasificacion'] : '';
                foreach ($tipos as $tipo) {
                    $sel = ($clasificacion_seleccionada === $tipo) ? ' selected' : '';
                    echo "<option value=\"".htmlspecialchars($tipo)."\"{$sel}>".htmlspecialchars($tipo)."</option>";
                }
                ?>
            </select>
        </form>
    </div>

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>CÓDIGO</th>
                <th>NOMBRE</th>
                <th>TIPO</th>
                <th>PRESENTACIÓN</th>
                <th>PRECIO</th>
                <th>STOCK</th>
                <th>FECHA CREACIÓN</th>
                <th>DETALLE</th>
                <th>DEVOLVER</th>
            </tr>
        </thead>
        <tbody>
            <?php include("../model/m_productos_devolucion.php"); ?>
        </tbody>
    </table>

    <!-- Aquí van todos los modales -->
    <?php include("../model/m_productos_devolucion_modales.php"); ?>

    <!-- Bootstrap JS Bundle (con Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
