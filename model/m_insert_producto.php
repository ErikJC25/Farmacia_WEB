<?php
// Incluir el archivo de conexión a la base de datos
include("../config/c_conexion.php");

// Incluir el archivo con la función de Kardex
// ¡IMPORTANTE! Asegúrate de que la ruta sea correcta. Si 'kardex_funciones.php' está en el mismo directorio, usa solo el nombre del archivo.
// Si está en otro lugar, ajusta la ruta. Por ejemplo, si está en el mismo directorio 'model/', se usaría:
include("m_insert_kardex.php"); // Anteriormente decía 'm_insert_kardex.php'

// Iniciar sesión para obtener el ID del usuario activo
session_start();
$id_usuario_activo = $_SESSION['id_usuario'] ?? null; // Obtiene el ID del usuario si hay sesión, si no, es null

// 1. Recibir todos los parámetros del formulario
$codigo = $_POST["codigo_producto"];
$nombre = $_POST["nombre"];
$precio = $_POST["precio"];
$descripcion = $_POST["descripcion"]; // Esta descripción es para el producto, no para el Kardex
$tipo_clasificacion = $_POST["tipo_clasificacion"];
$principio_activo = $_POST["principio_activo"];
$efectos_principales_secundarios = $_POST["efectos_principales_secundarios"];
$presentacion = $_POST["presentacion"];
$ubicacion_farmacia = $_POST["ubicacion_farmacia"];
$stock_actual = $_POST["stock_actual"]; // ¡Este será el stock inicial para Kardex!
$stock_minimo = $_POST["stock_minimo"];
$fecha_caducidad = $_POST["fecha_caducidad"];
$proveedor_id = $_POST["proveedor_id"]; // Usaremos este proveedor_id para el Kardex también

// Para el campo 'es_venta_libre', si el checkbox no está marcado, no se envía en $_POST.
// Por lo tanto, si existe, es '1', si no, es '0'.
$es_venta_libre = isset($_POST["es_venta_libre"]) ? 1 : 0;

$descuento = $_POST["descuento"];


// --- Manejo de la IMAGEN subida ---
$contenido_imagen_para_db = 'NULL'; // Por defecto, no hay imagen
$tipo_mime_para_db = 'NULL'; // Por defecto, no hay tipo MIME

// Verificamos si se subió una imagen y no hubo errores
if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
    $nombre_temporal = $_FILES['imagen']['tmp_name'];
    $tipo_archivo_subido = $_FILES['imagen']['type'];

    // Leemos el contenido binario del archivo
    $contenido_imagen = file_get_contents($nombre_temporal);

    // Escapamos el contenido binario y el tipo MIME para que sean seguros en SQL
    // mysqli_real_escape_string es crucial para datos binarios y strings para evitar problemas
    $contenido_imagen_para_db = "'" . mysqli_real_escape_string($conexion, $contenido_imagen) . "'";
    $tipo_mime_para_db = "'" . mysqli_real_escape_string($conexion, $tipo_archivo_subido) . "'";
}


$sql = "INSERT INTO productos (
            codigo_producto,
            nombre,
            precio,
            descripcion,
            tipo_clasificacion,
            principio_activo,
            efectos_principales_secundarios,
            presentacion,
            ubicacion_farmacia,
            stock_actual,
            stock_minimo,
            fecha_caducidad,
            proveedor_id,
            es_venta_libre,
            descuento,
            imagen,
            imagen_mime_type
        ) VALUES (
            '$codigo',
            '$nombre',
            '$precio',
            '$descripcion',
            '$tipo_clasificacion',
            '$principio_activo',
            '$efectos_principales_secundarios',
            '$presentacion',
            '$ubicacion_farmacia',
            '$stock_actual',
            '$stock_minimo',
            " . ($fecha_caducidad ? "'$fecha_caducidad'" : "NULL") . ",
            '$proveedor_id',
            '$es_venta_libre',
            '$descuento',
            $contenido_imagen_para_db,
            $tipo_mime_para_db
        )";

// Ejecutar la consulta de inserción del producto
$resultado_producto = mysqli_query($conexion, $sql);

// 6. Verificar el resultado del insert del producto y luego insertar en Kardex
if($resultado_producto){
    // ¡IMPORTANTE! Obtener el ID del producto recién insertado
    $id_producto_nuevo = mysqli_insert_id($conexion);

    // Preparar los datos para el registro en Kardex
    $tipo_movimiento_kardex = 'entrada'; // Porque es un producto nuevo que entra al inventario
    $cantidad_kardex = $stock_actual; // La cantidad inicial del stock

    // Llamar a la función para registrar el movimiento en Kardex
    // Los parámetros ahora son: $conexion, $producto_id, $tipo_movimiento, $cantidad, $proveedor_id, $usuario_id
    $kardex_registrado_exito = registrarMovimientoKardex(
        $conexion,
        $id_producto_nuevo, // Corresponde a 'producto_id' en la tabla kardex
        $tipo_movimiento_kardex, // Corresponde a 'tipo_movimiento' en la tabla kardex
        $cantidad_kardex, // Corresponde a 'cantidad' en la tabla kardex
        $proveedor_id, // Corresponde a 'proveedor_id' en la tabla kardex
        $id_usuario_activo // Corresponde a 'usuario_id' en la tabla kardex
    );

    if ($kardex_registrado_exito) {
        // Producto y movimiento Kardex registrados correctamente
        ?>
        <script>
            alert("El producto ha sido agregado correctamente y el movimiento inicial registrado en Kardex.");
            window.location.href = "../view/v_gestion_producto.php?success=producto_agregado_kardex_ok";
        </script>
        <?php
    } else {
        // El producto se agregó, pero hubo un error al registrar en Kardex.
        // Es un "warning" más que un error fatal para el usuario.
        ?>
        <script>
            alert("El producto ha sido agregado, pero NO se pudo registrar el movimiento inicial en Kardex. Por favor, revisa los logs o el Kardex manualmente.");
            window.location.href = "../view/v_gestion_producto.php?warning=producto_agregado_kardex_fallo";
        </script>
        <?php
    }
} else {
    // Error al agregar el producto (el insert principal falló)
    ?>
    <script>
        alert("Error al agregar el producto: <?php echo mysqli_error($conexion); ?>");
        window.location.href = "../view/v_gestion_producto.php?error=error_al_agregar_producto";
    </script>
    <?php
}

// Cerrar la conexión a la base de datos
mysqli_close($conexion);
?>