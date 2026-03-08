<?php
// Archivo: model/ReporteVentasFecha.php

// Incluye la plantilla FPDF que define la estructura del PDF (encabezado, pie de página)
include("../view/v_plantilla_reporte.php");
// Incluye el archivo de conexión a la base de datos
include("../config/c_conexion.php");

// Descripción del Reporte:
// Este reporte proporciona un listado detallado de todas las ventas realizadas en la farmacia,
// ordenadas cronológicamente. Para cada venta, se incluye información general como el ID de la venta,
// la fecha, el nombre del cliente, el total de la venta, el método de pago y el tipo de entrega.
// Además, se desglosan los productos individuales que componen cada venta, mostrando el nombre del producto,
// la cantidad vendida y el precio unitario. Esto permite un análisis exhaustivo de las transacciones,
// identificando no solo el valor total de las ventas sino también los artículos específicos que se están moviendo.

// Consulta SQL para obtener las ventas principales
// Selecciona el ID de la venta, fecha, nombre completo del cliente, total, método de pago y tipo de entrega.
// Realiza un LEFT JOIN con la tabla 'clientes' para obtener el nombre del cliente,
// permitiendo que las ventas sin cliente asociado (cliente_id NULL) también aparezcan.
// Ordena los resultados por fecha de venta de forma descendente (las más recientes primero).
$sql_ventas = "SELECT
                v.id AS venta_id,
                v.fecha,
                COALESCE(c.nombre_completo, 'Cliente Anónimo') AS nombre_cliente,
                v.total,
                v.metodo_pago,
                v.tipo_entrega
            FROM
                ventas v
            LEFT JOIN
                clientes c ON v.cliente_id = c.id_cliente
            ORDER BY
                v.fecha DESC";

// Ejecuta la consulta de ventas principales
$resultado_ventas = mysqli_query($conexion, $sql_ventas);

// Verifica si la consulta fue exitosa
if (!$resultado_ventas) {
    die("Error al ejecutar la consulta de ventas: " . mysqli_error($conexion));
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
$pdf->Cell(0, 10, utf8_decode('Reporte de Ventas por Fecha'), 0, 1, 'C');
$pdf->Ln(5); // Salto de línea

// Establece la fuente para los datos de la tabla
$pdf->SetFont('Times','',8); // Fuente: Times, Normal, tamaño 8

$venta_count = 0; // Contador para ventas, para alternar colores de fondo de la venta principal
// Itera sobre los resultados de la consulta de ventas principales
while($venta = mysqli_fetch_array($resultado_ventas)){
    $venta_count++;

    // --- Información principal de la venta con color de fondo ---
    if ($venta_count % 2 == 0) {
        $pdf->SetFillColor(230, 240, 250); // Azul muy claro para ventas pares
    } else {
        $pdf->SetFillColor(255, 255, 255); // Blanco para ventas impares
    }
    $pdf->SetTextColor(0, 0, 0); // Color de texto negro
    $pdf->SetFont('Arial','B',9); // Fuente más grande y negrita para la información de la venta

    // Imprime la información principal de la venta
    $pdf->Cell(20,7,utf8_decode('ID Venta:'),0,0,'L',true);
    $pdf->Cell(20,7,$venta['venta_id'],0,0,'L',true);
    $pdf->Cell(20,7,utf8_decode('Fecha:'),0,0,'L',true);
    $pdf->Cell(30,7,utf8_decode(date('d/m/Y H:i', strtotime($venta['fecha']))),0,0,'L',true);
    $pdf->Cell(20,7,utf8_decode('Cliente:'),0,0,'L',true);
    $pdf->Cell(60,7,utf8_decode($venta['nombre_cliente']),0,1,'L',true); // Salto de línea

    $pdf->Cell(20,7,utf8_decode('Total:'),0,0,'L',true);
    $pdf->Cell(20,7,utf8_decode('$' . number_format($venta['total'], 2)),0,0,'L',true);
    $pdf->Cell(20,7,utf8_decode('Pago:'),0,0,'L',true);
    $pdf->Cell(30,7,utf8_decode(ucfirst($venta['metodo_pago'])),0,0,'L',true);
    $pdf->Cell(20,7,utf8_decode('Entrega:'),0,0,'L',true);
    $pdf->Cell(60,7,utf8_decode(ucfirst($venta['tipo_entrega'])),0,1,'L',true); // Salto de línea
    $pdf->Ln(2); // Pequeño salto de línea entre la info de la venta y sus detalles

    // --- Encabezados de la tabla de detalles de venta ---
    $pdf->SetFillColor(200, 215, 230); // Color de fondo para los encabezados de detalles (azul más oscuro)
    $pdf->SetTextColor(0, 0, 0); // Color de texto negro
    $pdf->SetFont('Arial','B',8); // Fuente: Arial, Negrita, tamaño 8 para detalles

    $pdf->Cell(10,6,utf8_decode('Cant.'),1,0,'C',true);
    $pdf->Cell(120,6,utf8_decode('Producto'),1,0,'C',true);
    $pdf->Cell(30,6,utf8_decode('P. Unit.'),1,0,'C',true);
    $pdf->Cell(30,6,utf8_decode('Subtotal'),1,1,'C',true); // Salto de línea

    // Consulta SQL para obtener los detalles de la venta actual
    $sql_detalles = "SELECT
                        dv.cantidad,
                        dv.precio_unitario,
                        p.nombre AS nombre_producto
                    FROM
                        detalles_venta dv
                    JOIN
                        productos p ON dv.producto_id = p.id
                    WHERE
                        dv.venta_id = " . $venta['venta_id'];

    $resultado_detalles = mysqli_query($conexion, $sql_detalles);

    if (!$resultado_detalles) {
        die("Error al ejecutar la consulta de detalles de venta: " . mysqli_error($conexion));
    }

    $detail_row_count = 0;
    // Itera sobre los resultados de los detalles de la venta
    while($detalle = mysqli_fetch_array($resultado_detalles)){
        $detail_row_count++;
        // Alternar colores de fila para los detalles
        if ($detail_row_count % 2 == 0) {
            $pdf->SetFillColor(240, 240, 240); // Gris claro para filas pares de detalles
        } else {
            $pdf->SetFillColor(255, 255, 255); // Blanco para filas impares de detalles
        }
        $pdf->SetTextColor(0, 0, 0); // Color de texto negro
        $pdf->SetFont('Times','',8); // Fuente: Times, Normal, tamaño 8 para datos de detalles

        $subtotal_item = $detalle['cantidad'] * $detalle['precio_unitario'];

        $pdf->Cell(10,6,$detalle['cantidad'],1,0,'C',true);
        // Usa MultiCell si el nombre del producto es muy largo
        // MultiCell(ancho, alto_linea, texto, borde, alineacion, relleno)
        $x = $pdf->GetX();
        $y = $pdf->GetY();
        $pdf->MultiCell(120,6,utf8_decode($detalle['nombre_producto']),1,'L',true);
        $pdf->SetXY($x + 120, $y); // Vuelve a posicionar el cursor después de MultiCell

        $pdf->Cell(30,6,utf8_decode('$' . number_format($detalle['precio_unitario'], 2)),1,0,'R',true);
        $pdf->Cell(30,6,utf8_decode('$' . number_format($subtotal_item, 2)),1,1,'R',true); // Salto de línea
    }

    // Si no hay detalles para la venta (aunque no debería pasar si la venta tiene un total > 0)
    if ($detail_row_count == 0) {
        $pdf->SetFont('Arial','I',8);
        $pdf->SetTextColor(150, 150, 150); // Gris más claro
        $pdf->Cell(0, 6, utf8_decode('No se encontraron detalles para esta venta.'), 0, 1, 'C');
    }

    $pdf->Ln(10); // Salto de línea grande entre ventas diferentes
}

// Si no hay ventas registradas en absoluto
if ($venta_count == 0) {
    $pdf->SetFont('Arial','I',10);
    $pdf->SetTextColor(100, 100, 100); // Gris oscuro
    $pdf->Cell(0, 10, utf8_decode('No hay ventas registradas en este momento.'), 0, 1, 'C');
}

// Cierra la conexión a la base de datos
mysqli_close($conexion);

// Genera la salida del PDF al navegador
$pdf->Output('I', utf8_decode('Reporte_Ventas_por_Fecha_con_Detalles.pdf'));
?>
