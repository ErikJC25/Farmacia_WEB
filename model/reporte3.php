<?php
// Archivo: model/ReporteProductosMasVendidos.php

// Incluye la plantilla FPDF que define la estructura del PDF (encabezado, pie de página)
include("../view/v_plantilla_reporte.php");
// Incluye el archivo de conexión a la base de datos
include("../config/c_conexion.php");

// Descripción del Reporte:
// Este reporte identifica y visualiza los productos más vendidos en la farmacia.
// Proporciona una lista clasificada por la cantidad total vendida de cada producto,
// lo que es crucial para la gestión de inventario, la planificación de compras
// y la identificación de productos estrella. Además de la tabla detallada,
// se incluye un gráfico de barras horizontales para una comprensión rápida
// de las proporciones de venta entre los productos principales.

// Consulta SQL para obtener los productos más vendidos
// Suma la cantidad de cada producto vendida a través de la tabla 'detalles_venta'
// y los agrupa por el ID y nombre del producto.
// Ordena los resultados por la cantidad total vendida de forma descendente.
// Limita a los 10 productos más vendidos para la visualización.
$sql_top_productos = "SELECT
                        p.nombre AS nombre_producto,
                        SUM(dv.cantidad) AS total_vendido
                    FROM
                        detalles_venta dv
                    JOIN
                        productos p ON dv.producto_id = p.id
                    GROUP BY
                        p.id, p.nombre
                    ORDER BY
                        total_vendido DESC
                    LIMIT 10"; // Limita a los 10 productos más vendidos

// Ejecuta la consulta de los productos más vendidos
$resultado_top_productos = mysqli_query($conexion, $sql_top_productos);

// Verifica si la consulta fue exitosa
if (!$resultado_top_productos) {
    die("Error al ejecutar la consulta de productos más vendidos: " . mysqli_error($conexion));
}

// Prepara los datos para el gráfico y la tabla
$productos_data = [];
$max_vendido = 0; // Para escalar el gráfico de barras

while ($row = mysqli_fetch_array($resultado_top_productos)) {
    $productos_data[] = $row;
    if ($row['total_vendido'] > $max_vendido) {
        $max_vendido = $row['total_vendido'];
    }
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
$pdf->Cell(0, 10, utf8_decode('Reporte de Productos Más Vendidos'), 0, 1, 'C');
$pdf->Ln(5); // Salto de línea

// --- Tabla de Productos Más Vendidos ---
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(0, 10, utf8_decode('Top ' . count($productos_data) . ' Productos Más Vendidos (Cantidad)'), 0, 1, 'L');
$pdf->Ln(2);

// Encabezados de la tabla con color
$pdf->SetFillColor(220, 230, 241); // Azul claro
$pdf->SetTextColor(0, 0, 0); // Negro
$pdf->SetFont('Arial','B',9);

$pdf->Cell(130,8,utf8_decode('Producto'),1,0,'C',true);
$pdf->Cell(60,8,utf8_decode('Cantidad Vendida'),1,1,'C',true);

// Datos de la tabla
$pdf->SetFont('Times','',9);
$row_count = 0;
if (count($productos_data) > 0) {
    foreach ($productos_data as $producto) {
        if ($row_count % 2 == 0) {
            $pdf->SetFillColor(245, 245, 245); // Gris muy claro
        } else {
            $pdf->SetFillColor(255, 255, 255); // Blanco
        }
        $pdf->SetTextColor(0, 0, 0);

        $pdf->Cell(130,8,utf8_decode($producto['nombre_producto']),1,0,'L',true);
        $pdf->Cell(60,8,$producto['total_vendido'],1,1,'C',true);
        $row_count++;
    }
} else {
    $pdf->SetFont('Arial','I',10);
    $pdf->SetTextColor(100, 100, 100);
    $pdf->Cell(0, 10, utf8_decode('No hay datos de ventas para generar el reporte.'), 0, 1, 'C');
}

$pdf->Ln(15); // Salto de línea después de la tabla

// --- Gráfico de Barras Horizontales ---
if (count($productos_data) > 0) {
    // Calcular la altura total estimada del gráfico (barras + espacios + etiquetas)
    $estimated_chart_height = (count($productos_data) * (8 + 4)) + 20; // 8=bar_height, 4=bar_spacing, 20 para título y eje X

    // Verificar si hay suficiente espacio en la página actual para el gráfico
    // 25 es la altura del footer (SetY(-25) significa que el footer ocupa los últimos 25mm de la página)
    $footer_height = 25;
    $page_height = $pdf->GetPageHeight(); // Obtiene la altura total de la página (ej. 297mm para A4)

    if ($pdf->GetY() + $estimated_chart_height > ($page_height - $footer_height)) {
        $pdf->AddPage(); // Añadir una nueva página si el gráfico no cabe
        $pdf->SetY(65); // Posicionar el cursor Y después del encabezado de la nueva página
    }

    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->Cell(0, 10, utf8_decode('Gráfico de Cantidad Vendida'), 0, 1, 'C');
    $pdf->Ln(5);

    $chart_x_start = 20; // Posición X inicial del gráfico (para el nombre del producto)
    $bar_x_start = $chart_x_start + 40; // Posición X donde empiezan las barras
    $chart_y = $pdf->GetY(); // Posición Y actual del gráfico
    $bar_height = 8; // Altura de cada barra
    $bar_spacing = 4; // Espacio entre barras
    $max_bar_width = 130; // Ancho máximo de la barra (para la cantidad más alta), ajustado para dejar espacio a la derecha

    // Colores para las barras (puedes añadir más si tienes más de 5 productos)
    $colors = [
        [66, 133, 244],  // Azul Google
        [234, 67, 53],   // Rojo Google
        [251, 188, 5],   // Amarillo Google
        [52, 168, 83],   // Verde Google
        [128, 0, 128],   // Morado
        [255, 165, 0],   // Naranja
        [0, 128, 128],   // Teal
        [128, 128, 0],   // Oliva
        [0, 0, 128],     // Azul oscuro
        [139, 69, 19]    // Marrón
    ];

    $color_index = 0;
    foreach ($productos_data as $producto) {
        $bar_width = ($producto['total_vendido'] / $max_vendido) * $max_bar_width;
        $current_color = $colors[$color_index % count($colors)]; // Ciclo de colores

        $pdf->SetFillColor($current_color[0], $current_color[1], $current_color[2]);
        $pdf->SetDrawColor(0, 0, 0); // Borde negro
        $pdf->SetLineWidth(0.2); // Ancho del borde

        // Dibuja la barra
        $pdf->Rect($bar_x_start, $chart_y, $bar_width, $bar_height, 'DF'); // Dibuja y rellena

        // Texto del producto (nombre)
        $pdf->SetFont('Arial', '', 8);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetXY($chart_x_start, $chart_y + ($bar_height / 4)); // Posiciona el nombre a la izquierda
        $pdf->Cell(38, $bar_height, utf8_decode($producto['nombre_producto']), 0, 0, 'R'); // Ancho fijo para el nombre, alineado a la derecha

        // Texto de la cantidad vendida (justo al final de la barra)
        $pdf->SetXY($bar_x_start + $bar_width + 2, $chart_y + ($bar_height / 4)); // 2mm de margen después de la barra
        $pdf->Cell(10, $bar_height, $producto['total_vendido'], 0, 0, 'L'); // Pequeña celda para el número

        $chart_y += $bar_height + $bar_spacing;
        $color_index++;
    }

    // Eje X (escala de cantidad)
    $pdf->SetFont('Arial', '', 7);
    $pdf->SetTextColor(50, 50, 50);
    $pdf->Line($bar_x_start, $chart_y, $bar_x_start + $max_bar_width, $chart_y); // Línea del eje X
    $pdf->Text($bar_x_start, $chart_y + 3, '0');
    $pdf->Text($bar_x_start + $max_bar_width - 10, $chart_y + 3, utf8_decode('Cantidad Máx. (' . $max_vendido . ')'));

} else {
    $pdf->SetFont('Arial','I',10);
    $pdf->SetTextColor(100, 100, 100);
    $pdf->Cell(0, 10, utf8_decode('No hay suficientes datos para generar el gráfico de productos más vendidos.'), 0, 1, 'C');
}

// Cierra la conexión a la base de datos
mysqli_close($conexion);

// Genera la salida del PDF al navegador
$pdf->Output('I', utf8_decode('Reporte_Productos_Mas_Vendidos.pdf'));
?>
