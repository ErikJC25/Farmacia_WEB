<?php
include("../config/c_conexion.php");

// Inicializamos las variables de imagen y tipo MIME como null
// Esto es para el caso en que no se suba una nueva imagen
$contenido_imagen_para_db = null;
$tipo_mime_para_db = null;

// Parte de la consulta SQL que se añadirá si hay una nueva imagen
$sql_parte_imagen = "";

// Verificar si se ha subido una NUEVA imagen
if (isset($_FILES['nueva_imagen']) && $_FILES['nueva_imagen']['error'] === UPLOAD_ERR_OK) {
    $nombre_temporal = $_FILES['nueva_imagen']['tmp_name']; // Ruta temporal del archivo
    $tipo_archivo_subido = $_FILES['nueva_imagen']['type']; // Tipo MIME del archivo (ej. image/jpeg)
    $tamano_archivo = $_FILES['nueva_imagen']['size'];    // Tamaño del archivo en bytes

    // Validaciones (¡CRUCIAL!)
    $tipos_permitidos = ['image/jpeg', 'image/png', 'image/gif'];
    $tamano_maximo = 10 * 1024 * 1024; // 10 MB

    if (!in_array($tipo_archivo_subido, $tipos_permitidos)) {
        die("Error: Solo se permiten imágenes JPG, PNG o GIF.");
    }

    if ($tamano_archivo > $tamano_maximo) {
        die("Error: El tamaño de la imagen excede el límite de 10 MB.");
    }

    // Leer el contenido binario del archivo
    $contenido_imagen_para_db = file_get_contents($nombre_temporal);
    $tipo_mime_para_db = $tipo_archivo_subido;

    // Si hay una nueva imagen, preparamos la parte del SQL para actualizarla
    $contenido_imagen_escaped = mysqli_real_escape_string($conexion, $contenido_imagen_para_db);
    $tipo_mime_escaped = mysqli_real_escape_string($conexion, $tipo_mime_para_db);
    
    $sql_parte_imagen = ", imagen = '$contenido_imagen_escaped', imagen_mime_type = '$tipo_mime_escaped'";
}

// Obtener y escapar los datos del formulario
$id = $_POST["id_producto"];
$codigo = $_POST["codigo_producto"];
$nombre = $_POST["nombre"];
$precio = $_POST["precio"];
$descrip = $_POST["descripcion"];
$tipo = $_POST["tipo_clasificacion"];
$principio_activo = $_POST["principio_activo"];
$efectos = $_POST["efectos_principales_secundarios"];
$presentacion = $_POST["presentacion"];
$ubicacion = $_POST["ubicacion_farmacia"];
$stock_actual = $_POST["stock_actual"];
$stock_minimo = $_POST["stock_minimo"];
$fecha_caducidad = !empty($_POST["fecha_caducidad"]) ? "'" . $_POST["fecha_caducidad"] . "'" : "NULL";
$proveedor_id = !empty($_POST["proveedor_id"]) ? "'" . $_POST["proveedor_id"] . "'" : "NULL";
$es_venta_libre = isset($_POST["es_venta_libre"]) ? 1 : 0;
$descuento = $_POST["descuento"];


// La parte de la imagen se añade SOLO si se subió una nueva
$sql = "UPDATE productos SET
            codigo_producto = '$codigo',
            nombre = '$nombre',
            precio = '$precio',
            descripcion = '$descrip',
            tipo_clasificacion = '$tipo',
            principio_activo = '$principio_activo',
            efectos_principales_secundarios = '$efectos',
            presentacion = '$presentacion',
            ubicacion_farmacia = '$ubicacion',
            stock_actual = '$stock_actual',
            stock_minimo = '$stock_minimo',
            fecha_caducidad = $fecha_caducidad,
            proveedor_id = $proveedor_id,
            es_venta_libre = '$es_venta_libre',
            descuento = '$descuento'                    
            " . $sql_parte_imagen . "
        WHERE id = '$id'";


$fila = mysqli_query($conexion, $sql);

if($fila){
    ?>
        <script>
            alert("El producto ha sido actualizado correctamente.");
            window.location.href = "../view/v_gestion_producto.php"; // Redirección HTTP
        </script>
    <?php
} else {
    ?>
        <script>
            alert("Error al actualizar el producto: <?php echo mysqli_error($conexion); ?>");
            window.location.href = "../view/v_gestion_producto.php"; // Redireccionar incluso en error
        </script>
    <?php
}

mysqli_close($conexion); // Cerrar la conexión

?>