<?php

// Mensajes de éxito y error existentes
if (isset($_GET['success']) && $_GET['success'] === 'producto_eliminado') {
    echo '<div style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; margin-bottom: 15px; border-radius: 5px;">Producto eliminado exitosamente.</div>';
}
// Nuevo mensaje de éxito para cuando se elimina a pesar del Kardex
if (isset($_GET['success']) && $_GET['success'] === 'producto_eliminado_kardex_desvinculado') {
    echo '<div style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; margin-bottom: 15px; border-radius: 5px;">Producto eliminado exitosamente. Los registros de Kardex asociados han sido desvinculados.</div>';
}

if (isset($_GET['error'])) {
    if ($_GET['error'] === 'error_eliminar_producto') {
        echo '<div style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 10px; margin-bottom: 15px; border-radius: 5px;">Error al intentar eliminar el producto.</div>';
    } elseif ($_GET['error'] === 'operacion_no_permitida') {
        echo '<div style="background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba; padding: 10px; margin-bottom: 15px; border-radius: 5px;">Operación no permitida.</div>';
    }
    // El 'kardex_referencia' ya no se maneja aquí directamente, sino con el modal
}

// El bloque para la advertencia de 'kardex_asociado' se moverá al JavaScript y HTML del modal
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Productos</title>
    <link rel="stylesheet" href="../public/css/stylesGestion.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Estilos para el Modal */
        .modal {
            display: none; /* ¡CORRECCIÓN CLAVE: Solo "display: none;" por defecto! */
            position: fixed; /* Permanece en su lugar */
            z-index: 1000; /* Se superpone a todo lo demás */
            left: 0;
            top: 0;
            width: 100%; /* Ancho completo */
            height: 100%; /* Alto completo */
            overflow: auto; /* Habilitar scroll si es necesario */
            background-color: rgba(0,0,0,0.7); /* Fondo oscuro semitransparente */
            /* El 'display: flex;' solo debe ser aplicado por JavaScript cuando se abre */
            justify-content: center; /* Centrar horizontalmente */
            align-items: center; /* Centrar verticalmente */
        }

        .modal-content {
            background-color: #fefefe;
            margin: auto; /* Centrado */
            padding: 30px;
            border: 1px solid #888;
            width: 80%; /* Ancho flexible */
            max-width: 600px; /* Ancho máximo para que no sea demasiado grande */
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            position: relative; /* Para posicionar el botón de cierre */
            text-align: center;
        }

        .close-button {
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            position: absolute;
            top: 10px;
            right: 20px;
            cursor: pointer;
        }

        .close-button:hover,
        .close-button:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        .modal-button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin: 10px 5px;
        }

        .modal-button.confirm {
            background-color: #dc3545; /* Rojo para confirmar eliminar */
            color: white;
        }

        .modal-button.cancel {
            background-color: #6c757d; /* Gris para cancelar */
            color: white;
        }
    </style>
</head>
<body>

    <div class="header-container">
        <a href="../view/vAdmin.html" class="back-to-admin-btn">
            <i class="fas fa-arrow-left"></i> Volver a Inicio
        </a>
        <h1>Gestión de Productos</h1>
    </div>

    <div class="controls-container">
        <form action="v_gestion_producto.php" method="GET">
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
        <a href="v_agregar_producto.php" class="add-button">Agregar Nuevo Producto</a>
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
                <th>EDITAR</th>
                <th>ELIMINAR</th>
            </tr>
        </thead>
        <tbody>
            <?php
                include("../model/m_mostrar_productos.php");
            ?>
        </tbody>
    </table>

    <div id="kardexWarningModal" class="modal">
        <div class="modal-content">
            <span class="close-button" onclick="closeModal()">&times;</span>
            <h2>Advertencia de Eliminación</h2>
            <p><strong>Atención:</strong> Este producto tiene movimientos registrados en el Kardex.</p>
            <p>Si lo elimina, los registros de Kardex (ID del Producto: <span id="modalProductId"></span>) ya no estarán asociados a este producto.</p>
            <p>¿Está seguro que desea eliminar el producto?</p>
            <form id="confirmDeleteForm" action="../model/m_delete_producto.php" method="GET" style="display: inline;">
                <input type="hidden" name="idEli" id="hiddenProductId">
                <input type="hidden" name="force_delete" value="true">
                <button type="submit" class="modal-button confirm">Sí, Eliminar de todas formas</button>
            </form>
            <button type="button" class="modal-button cancel" onclick="closeModal()">No, Cancelar</button>
        </div>
    </div>

    <script>
        // Función para mostrar el modal
        function openModal() {
            document.getElementById('kardexWarningModal').style.display = 'flex'; // 'flex' para centrar el contenido
        }

        // Función para cerrar el modal
        function closeModal() {
            document.getElementById('kardexWarningModal').style.display = 'none';
            // Opcional: limpiar los parámetros de la URL para que el modal no reaparezca al recargar
            window.history.replaceState({}, document.title, window.location.pathname);
        }

        // Cuando la página cargue, verificar si hay parámetros de advertencia en la URL
        window.onload = function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('warning') && urlParams.get('warning') === 'kardex_asociado' && urlParams.has('id_prod_conf')) {
                const productId = urlParams.get('id_prod_conf');
                document.getElementById('modalProductId').textContent = productId;
                document.getElementById('hiddenProductId').value = productId;
                openModal();
            }
        };
    </script>

</body>
</html>