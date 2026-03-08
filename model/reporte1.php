<?php
// Archivo: model/ReporteD.php

// Incluye la plantilla FPDF que define la estructura del PDF (encabezado, pie de página)
include("../view/v_plantilla_reporte.php");
// Incluye el archivo de conexión a la base de datos
include("../config/c_conexion.php");

// Descripción del Reporte:
// Este reporte lista todos los productos en el inventario de la farmacia
// cuyo stock actual ha caído por debajo de su stock mínimo establecido.
// Esto permite identificar rápidamente los productos que necesitan ser reabastecidos
// para evitar quiebres de stock y asegurar la disponibilidad de medicamentos y otros artículos.

// Consulta SQL para obtener productos con stock bajo
// Selecciona el ID, Nombre, Stock Actual y Stock Mínimo de la tabla 'productos'
// Filtra los resultados donde el stock_actual es menor que el stock_minimo
// Ordena los resultados por nombre de producto de forma ascendente
$sql = "SELECT id, nombre, stock_actual, stock_minimo FROM productos WHERE stock_actual < stock_minimo ORDER BY nombre ASC";

// Ejecuta la consulta en la base de datos
$resultado = mysqli_query($conexion, $sql);

// Verifica si la consulta fue exitosa
if (!$resultado) {
    // Si hay un error en la consulta, muestra un mensaje y termina el script
    die("Error al ejecutar la consulta: " . mysqli_error($conexion));
}

// Crea una nueva instancia de la clase PDF (definida en v_plantilla_reporte.php)
$pdf = new PDF();
// Habilita el conteo de páginas para mostrar el total en el pie de página ({nb})
$pdf->AliasNbPages();
// Añade una nueva página al documento PDF
$pdf->AddPage();

// --- Título de la sección del reporte ---
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(0, 0, 0); // Color de texto negro
$pdf->Cell(0, 10, utf8_decode('Productos con Stock Bajo'), 0, 1, 'C');
$pdf->Ln(5); // Salto de línea

// --- Encabezados de la tabla con color ---
$pdf->SetFillColor(220, 230, 241); // Color de fondo para los encabezados (azul claro)
$pdf->SetTextColor(0, 0, 0); // Color de texto negro para los encabezados
$pdf->SetFont('Arial','B',9); // Fuente: Arial, Negrita, tamaño 9

// Define los encabezados de la tabla y sus anchos
// Cell(ancho, alto, texto, borde, salto_de_linea, alineacion, relleno)
$pdf->Cell(20,10,utf8_decode('ID'),1,0,'C',true); // true para rellenar la celda
$pdf->Cell(70,10,utf8_decode('NOMBRE'),1,0,'C',true);
$pdf->Cell(50,10,utf8_decode('STOCK ACTUAL'),1,0,'C',true);
$pdf->Cell(50,10,utf8_decode('STOCK MÍNIMO'),1,1,'C',true); // Salto de línea después de esta celda

// Establece la fuente para los datos de la tabla
$pdf->SetFont('Times','',9); // Fuente: Times, Normal, tamaño 9

$row_count = 0; // Contador para filas, para alternar colores
// Itera sobre los resultados de la consulta y añade cada fila al PDF
while($valor = mysqli_fetch_array($resultado)){
    // Alternar colores de fila para mejor legibilidad
    if ($row_count % 2 == 0) {
        $pdf->SetFillColor(245, 245, 245); // Gris muy claro para filas pares
    } else {
        $pdf->SetFillColor(255, 255, 255); // Blanco para filas impares
    }
    $pdf->SetTextColor(0, 0, 0); // Color de texto negro para las filas

    // Muestra el ID del producto
    $pdf->Cell(20,10,$valor['id'],1,0,'C',true);
    // Muestra el nombre del producto, usando utf8_decode para caracteres especiales
    $pdf->Cell(70,10,utf8_decode($valor['nombre']),1,0,'L',true);
    // Muestra el stock actual del producto
    $pdf->Cell(50,10,$valor['stock_actual'],1,0,'C',true);
    // Muestra el stock mínimo del producto y hace un salto de línea para la siguiente fila
    $pdf->Cell(50,10,$valor['stock_minimo'],1,1,'C',true);

    $row_count++; // Incrementa el contador de filas
}

// Si no hay productos con stock bajo, mostrar un mensaje
if ($row_count == 0) {
    $pdf->SetFont('Arial','I',10);
    $pdf->SetTextColor(100, 100, 100); // Gris oscuro
    $pdf->Cell(0, 10, utf8_decode('No hay productos con stock bajo en este momento.'), 0, 1, 'C');
}

// Cierra la conexión a la base de datos
mysqli_close($conexion);

// Genera la salida del PDF al navegador
// 'I' para mostrar el PDF en línea en el navegador
// 'D' para forzar la descarga del PDF (ej: 'Reporte_Inventario_Stock_Bajo.pdf')
$pdf->Output('I', utf8_decode('Reporte_Inventario_Stock_Bajo.pdf'));
?>
