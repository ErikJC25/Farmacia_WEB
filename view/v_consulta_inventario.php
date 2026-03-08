<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar Inventario</title>
    <link rel="stylesheet" href="../public/css/stylesGestion.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <div class="header-container">
        <a href="../view/vDependiente.html" class="back-to-admin-btn">
            <i class="fas fa-arrow-left"></i> Volver a Inicio
        </a>
        <h1>Consultar Inventario</h1>
    </div>

    <div class="controls-container">
        <form action="v_consulta_inventario.php" method="GET">
            <label for="filtro_clasificacion">Filtrar por Tipos:</label>
            <select id="filtro_clasificacion" name="clasificacion" onchange="this.form.submit()">
                <option value="">Todos los Tipos</option>
                <?php
                // Recuperar la clasificación seleccionada para mantenerla después de filtrar
                $clasificacion_seleccionada = isset($_GET['clasificacion']) ? $_GET['clasificacion'] : '';
                
                // Lista de tipos, asegúrate de que coincida con tu base de datos si usas ENUM
                $tipos = ['OTC', 'Higiene', 'Salud Bucal', 'Bebé', 'Cosméticos', 'Comida al Paso', 'Mercancía General'];

                foreach ($tipos as $tipo) {
                    $selected = ($clasificacion_seleccionada == $tipo) ? 'selected' : '';
                    echo "<option value=\"".htmlspecialchars($tipo)."\" ".$selected.">".htmlspecialchars($tipo)."</option>";
                }
                ?>
            </select>
        </form>
    </div>

    <table>
        <thead>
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
            </tr>
        </thead>
        <tbody>
            <?php
                include("../model/m_mostrar_inventario.php");
            ?>
        </tbody>
    </table>

</body>
</html>