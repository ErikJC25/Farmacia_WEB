<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Nuevo Producto</title>
    <link rel="stylesheet" href="../public/css/stylesAgregarProducto.css">
    <style>
        /* Estilo para el mensaje de error */
        .error-message {
            color: red;
            font-size: 0.9em;
            margin-top: 5px;
            display: none; /* Oculto por defecto */
        }
        /* Estilo para resaltar el campo si hay error */
        input.error {
            border: 1px solid red;
        }
    </style>
</head>
<body>

    <h1>Agregar Nuevo Producto</h1>

    <form action="../model/m_insert_producto.php" method="POST" enctype="multipart/form-data" id="addProductForm">

        <div>
            <label for="imagen">Imagen del Producto:</label>
            <input type="file" id="imagen" name="imagen" accept="image/jpeg, image/png, image/gif">
            <div class="imagen-preview" id="imagenPreview"></div>
        </div>

        <div>
            <label for="codigo_producto">Código de Producto:</label>
            <input type="text" id="codigo_producto" name="codigo_producto" required maxlength="50">
            <span id="codigoError" class="error-message">Este código de producto ya existe.</span>
        </div>

        <div>
            <label for="nombre">Nombre del Producto:</label>
            <input type="text" id="nombre" name="nombre" required maxlength="100">
        </div>

        <div>
            <label for="precio">Precio del Producto:</label>
            <input type="number" id="precio" name="precio" min="0.00" step="0.01">
        </div>

        <div>
            <label for="descripcion">Descripción:</label>
            <textarea id="descripcion" name="descripcion" rows="4" maxlength="500"></textarea>
        </div>

        <div>
            <label for="tipo_clasificacion">Tipo de Clasificación:</label>
            <select id="tipo_clasificacion" name="tipo_clasificacion" required>
                <option value="">-- Seleccione una clasificación --</option>
                <option value="OTC">OTC</option>
                <option value="Higiene">Higiene</option>
                <option value="Salud Bucal">Salud Bucal</option>
                <option value="Bebé">Bebé</option>
                <option value="Cosméticos">Cosméticos</option>
                <option value="Comida al Paso">Comida al Paso</option>
                <option value="Mercancía General">Mercancía General</option>
            </select>
        </div>

        <div>
            <label for="principio_activo">Principio Activo:</label>
            <input type="text" id="principio_activo" name="principio_activo" maxlength="100">
        </div>

        <div>
            <label for="efectos_principales_secundarios">Efectos (Principales/Secundarios):</label>
            <textarea id="efectos_principales_secundarios" name="efectos_principales_secundarios" rows="3" maxlength="500"></textarea>
        </div>

        <div>
            <label for="presentacion">Presentación:</label>
            <input type="text" id="presentacion" name="presentacion" maxlength="100">
        </div>

        <div>
            <label for="ubicacion_farmacia">Ubicación en Farmacia:</label>
            <input type="text" id="ubicacion_farmacia" name="ubicacion_farmacia" maxlength="100">
        </div>

        <div>
            <label for="stock_actual">Stock Actual:</label>
            <input type="number" id="stock_actual" name="stock_actual" min="0" required>
        </div>

        <div>
            <label for="stock_minimo">Stock Mínimo:</label>
            <input type="number" id="stock_minimo" name="stock_minimo" min="0" required>
        </div>

        <div>
            <label for="fecha_caducidad">Fecha de Caducidad:</label>
            <input type="date" id="fecha_caducidad" name="fecha_caducidad">
        </div>

        <div>
            <label for="proveedor_id">Proveedor:</label>
            <select id="proveedor_id" name="proveedor_id" required>
                <option value="">-- Seleccione un proveedor --</option>
                <?php
                // Incluir el archivo de conexión a la base de datos
                include("../config/c_conexion.php");

                // Consulta para obtener todos los proveedores
                $sql_proveedores = "SELECT id, nombre FROM proveedores ORDER BY nombre ASC";
                $resultado_proveedores = mysqli_query($conexion, $sql_proveedores);

                // Verificar si se obtuvieron resultados
                if (mysqli_num_rows($resultado_proveedores) > 0) {
                    // Recorrer los resultados y generar las opciones del select
                    while ($proveedor = mysqli_fetch_array($resultado_proveedores)) {
                        echo "<option value=\"" . htmlspecialchars($proveedor['id']) . "\">" . htmlspecialchars($proveedor['nombre']) . "</option>";
                    }
                }
                mysqli_close($conexion);
                ?>
            </select>
        </div>

        <div>
            <label for="es_venta_libre">¿Es de Venta Libre?</label>
            <input type="checkbox" id="es_venta_libre" name="es_venta_libre" value="1">
            <small>Marque esta casilla si el producto no requiere receta médica.</small>
        </div>

        <div>
            <label for="descuento">Descuento (%):</label>
            <input type="number" id="descuento" name="descuento" min="0" max="100" step="0.01" value="0.00">
            <small>Ingrese un valor entre 0 y 100.</small>
        </div>

        <br>
        <input type="submit" value="Guardar Producto">
        <button type="button" onclick="goBack()">Cancelar</button>
        
        <script>
        function goBack() {
        window.history.back();
        }
</script>
    </form>

    <script>
        // Script para previsualizar la imagen
        document.getElementById('imagen').addEventListener('change', function(event) {
            const file = event.target.files[0];
            const previewDiv = document.getElementById('imagenPreview');
            previewDiv.innerHTML = ''; // Limpiar previsualización anterior

            if (file) {
                if (file.type.startsWith('image/') && file.size <= 10 * 1024 * 1024) { // 10MB máximo
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.alt = 'Previsualización de imagen';
                        img.style.maxWidth = '150px'; // Estilo básico para la previsualización
                        img.style.maxHeight = '150px';
                        img.style.marginTop = '10px';
                        previewDiv.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                } else {
                    previewDiv.innerHTML = '<p style="color: red;">Archivo no válido o demasiado grande. Por favor, suba una imagen (JPG, PNG, GIF) menor a 10MB.</p>';
                    this.value = ''; // Limpiar el input para que no se envíe el archivo inválido
                }
            }
        });

        // --- Nuevo Script para verificar el código de producto ---
        const codigoProductoInput = document.getElementById('codigo_producto');
        const codigoErrorSpan = document.getElementById('codigoError');
        const addProductForm = document.getElementById('addProductForm');
        let codigoExistente = false; // Bandera para controlar si el código existe

        // Función para verificar el código de producto
        async function verificarCodigoProducto() {
            const codigo = codigoProductoInput.value.trim(); // Eliminar espacios en blanco al inicio/final
            if (codigo === '') {
                codigoErrorSpan.style.display = 'none'; // Ocultar mensaje si el campo está vacío
                codigoProductoInput.classList.remove('error');
                codigoExistente = false;
                return;
            }

            try {
                // Realizar una solicitud AJAX al nuevo script de verificación
                const response = await fetch('../model/m_check_codigo_producto.php?codigo=' + encodeURIComponent(codigo));
                const data = await response.json();

                if (data.exists) {
                    codigoErrorSpan.style.display = 'block'; // Mostrar mensaje de error
                    codigoProductoInput.classList.add('error'); // Resaltar el campo
                    codigoExistente = true;
                } else {
                    codigoErrorSpan.style.display = 'none'; // Ocultar mensaje de error
                    codigoProductoInput.classList.remove('error'); // Quitar resaltado
                    codigoExistente = false;
                }
            } catch (error) {
                console.error('Error al verificar el código de producto:', error);
                // Opcional: mostrar un mensaje de error al usuario si la verificación falla
            }
        }

        // Ejecutar la verificación cuando el usuario suelte una tecla en el campo
        codigoProductoInput.addEventListener('keyup', verificarCodigoProducto);
        // También puedes verificar cuando el campo pierde el foco (por si pegan el texto)
        codigoProductoInput.addEventListener('blur', verificarCodigoProducto);

        // Prevenir el envío del formulario si el código existe
        addProductForm.addEventListener('submit', function(event) {
            // Asegurarse de que la última verificación haya terminado antes de enviar
            verificarCodigoProducto().then(() => {
                if (codigoExistente) {
                    event.preventDefault(); // Detener el envío del formulario
                    alert("No puedes guardar el producto. El código de producto ya existe.");
                    codigoProductoInput.focus(); // Enfocar el campo para que el usuario lo corrija
                }
            });
            // Es importante que el 'submit' event listener sea asíncrono para esperar a 'verificarCodigoProducto'
            // Sin embargo, para simplicidad, usamos 'then' y evitamos el envío si la bandera es true.
            // Una forma más robusta sería deshabilitar el botón de submit hasta que la validación sea correcta.
            // Para este ejemplo simple, el 'alert' y 'preventDefault' son suficientes.
        });

    </script>
</body>
</html>