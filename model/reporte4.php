<?php
// Archivo: model/ReporteKardex.php

// Incluye la plantilla FPDF que define la estructura del PDF (encabezado, pie de página)
include("../view/v_plantilla_reporte.php");
// Incluye el archivo de conexión a la base de datos
include("../config/c_conexion.php");

// Descripción del Reporte:
// Este reporte detalla todos los movimientos registrados en el Kardex de la farmacia.
// Proporciona una vista completa de las entradas, salidas y devoluciones de productos,
// incluyendo la cantidad, la fecha del movimiento, la factura asociada (si aplica),
// el proveedor (para entradas) y el usuario que realizó la operación.
// Es una herramienta esencial para el control de inventario, auditorías y seguimiento
// del flujo de productos.

// Consulta SQL para obtener los movimientos de Kardex con detalles
// Selecciona el ID del movimiento, nombre del producto, tipo de movimiento, cantidad, fecha,
// número de factura, nombre del proveedor y nombre completo del usuario.
// Realiza JOINs con las tablas 'productos', 'proveedores' y 'usuarios' para obtener nombres descriptivos.
// Utiliza COALESCE para mostrar 'N/A' si el proveedor es NULL (ej. en salidas).
// Ordena los resultados por fecha del movimiento de forma descendente (los más recientes primero).
$sql_kardex = "SELECT
                k.id AS kardex_id,
                p.nombre AS nombre_producto,
                k.tipo_movimiento,
                k.cantidad,
                k.fecha,
                k.factura,
                COALESCE(pr.nombre, 'N/A') AS nombre_proveedor,
                u.nombre_completo AS nombre_usuario
            FROM
                kardex k
            JOIN
                productos p ON k.producto_id = p.id
            LEFT JOIN
                proveedores pr ON k.proveedor_id = pr.id
            JOIN
                usuarios u ON k.usuario_id = u.id_usuario
            ORDER BY
                k.fecha DESC";

// Ejecuta la consulta de los movimientos de Kardex
$resultado_kardex = mysqli_query($conexion, $sql_kardex);

// Verifica si la consulta fue exitosa
if (!$resultado_kardex) {
    die("Error al ejecutar la consulta de Kardex: " . mysqli_error($conexion));
}

// Crea una nueva instancia de la clase PDF (definida en v_plantilla_reporte.php)
$pdf = new PDF();
// Habilita el conteo de páginas para mostrar el total en el pie de página ({nb})
$pdf->AliasNbPages();
// Añade una nueva página al documento PDF
$pdf->AddPage();

// --- Posiciona el cursor Y después del encabezado de la plantilla ---
$pdf->SetY(65); // Ajusta esta posición si es necesario

// --- Título de la sección del reporte ---
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(0, 0, 0); // Color de texto negro
$pdf->Cell(0, 10, utf8_decode('Reporte de Movimientos de Kardex'), 0, 1, 'C');
$pdf->Ln(5); // Salto de línea

// --- Encabezados de la tabla con color ---
$pdf->SetFillColor(220, 230, 241); // Color de fondo para los encabezados (azul claro)
$pdf->SetTextColor(0, 0, 0); // Color de texto negro para los encabezados
$pdf->SetFont('Arial','B',8); // Fuente: Arial, Negrita, tamaño 8

// Define los encabezados de la tabla y sus anchos ajustados (SUMA TOTAL = 190mm)
// Cell(ancho, alto, texto, borde, salto_de_linea, alineacion, relleno)
$pdf->Cell(15,8,utf8_decode('ID Mov.'),1,0,'C',true);      // 15mm
$pdf->Cell(50,8,utf8_decode('Producto'),1,0,'C',true);     // 50mm (antes 55)
$pdf->Cell(20,8,utf8_decode('Tipo'),1,0,'C',true);         // 20mm (antes 25)
$pdf->Cell(15,8,utf8_decode('Cant.'),1,0,'C',true);        // 15mm (antes 20)
$pdf->Cell(30,8,utf8_decode('Fecha'),1,0,'C',true);        // 30mm
$pdf->Cell(25,8,utf8_decode('Factura'),1,0,'C',true);      // 25mm
$pdf->Cell(35,8,utf8_decode('Usuario'),1,1,'C',true);      // 35mm (antes 30) - Total: 190mm

// Establece la fuente para los datos de la tabla
$pdf->SetFont('Times','',8); // Fuente: Times, Normal, tamaño 8

$row_count = 0; // Contador para filas, para alternar colores
// Itera sobre los resultados de la consulta y añade cada fila al PDF
if (mysqli_num_rows($resultado_kardex) > 0) {
    while($movimiento = mysqli_fetch_array($resultado_kardex)){
        // Alternar colores de fila para mejor legibilidad
        if ($row_count % 2 == 0) {
            $pdf->SetFillColor(245, 245, 245); // Gris muy claro para filas pares
        } else {
            $pdf->SetFillColor(255, 255, 255); // Blanco para filas impares
        }
        $pdf->SetTextColor(0, 0, 0); // Color de texto negro para las filas

        // Imprime los datos del movimiento con los anchos ajustados
        $pdf->Cell(15,8,$movimiento['kardex_id'],1,0,'C',true);
        // Usar MultiCell para el nombre del producto si es largo
        $x_prod = $pdf->GetX();
        $y_prod = $pdf->GetY();
        $pdf->MultiCell(50,8,utf8_decode($movimiento['nombre_producto']),1,'L',true);
        $pdf->SetXY($x_prod + 50, $y_prod); // Vuelve a posicionar el cursor después de MultiCell

        $pdf->Cell(20,8,utf8_decode(ucfirst($movimiento['tipo_movimiento'])),1,0,'C',true);
        $pdf->Cell(15,8,$movimiento['cantidad'],1,0,'C',true);
        $pdf->Cell(30,8,utf8_decode(date('d/m/Y H:i', strtotime($movimiento['fecha']))),1,0,'C',true);
        $pdf->Cell(25,8,utf8_decode($movimiento['factura'] ? $movimiento['factura'] : 'N/A'),1,0,'C',true);
        $pdf->Cell(35,8,utf8_decode($movimiento['nombre_usuario']),1,1,'L',true); // Salto de línea

        $row_count++; // Incrementa el contador de filas
    }
} else {
    // Si no hay movimientos de Kardex, mostrar un mensaje
    $pdf->SetFont('Arial','I',10);
    $pdf->SetTextColor(100, 100, 100); // Gris oscuro
    $pdf->Cell(0, 10, utf8_decode('No hay movimientos de Kardex registrados en este momento.'), 0, 1, 'C');
}


// Cierra la conexión a la base de datos
mysqli_close($conexion);

// Genera la salida del PDF al navegador
// 'I' para mostrar el PDF en línea en el navegador
// 'D' para forzar la descarga del PDF
$pdf->Output('I', utf8_decode('Reporte_Kardex_Movimientos.pdf'));
?>
