<?php
// Archivo: model/ReporteClientesTopGastos.php

// Incluye la plantilla FPDF que define la estructura del PDF (encabezado, pie de página)
include("../view/v_plantilla_reporte.php");
// Incluye el archivo de conexión a la base de datos
include("../config/c_conexion.php");

// Descripción del Reporte:
// Este reporte identifica y visualiza a los clientes que han realizado el mayor gasto total
// en la farmacia. Es una herramienta clave para la segmentación de clientes, la implementación
// de programas de fidelización y la comprensión del valor de cada cliente.
// Incluye una tabla detallada y un gráfico de barras horizontales para una rápida
// visualización de los clientes con mayor impacto económico.

// Consulta SQL para obtener los clientes con mayor gasto total
// Suma el total de las ventas de cada cliente.
// Realiza un LEFT JOIN con la tabla 'clientes' para obtener el nombre del cliente,
// mostrando 'Cliente Anónimo' si no hay un cliente asociado.
// Agrupa los resultados por el nombre del cliente (o 'Cliente Anónimo').
// Ordena los resultados por el total gastado de forma descendente.
// Limita a los 10 clientes con mayor gasto para la visualización.
$sql_top_clientes = "SELECT
                        COALESCE(c.nombre_completo, 'Cliente Anónimo') AS nombre_cliente,
                        SUM(v.total) AS total_gastado
                    FROM
                        ventas v
                    LEFT JOIN
                        clientes c ON v.cliente_id = c.id_cliente
                    GROUP BY
                        nombre_cliente
                    ORDER BY
                        total_gastado DESC
                    LIMIT 10"; // Limita a los 10 clientes con mayor gasto

// Ejecuta la consulta de los clientes con mayor gasto
$resultado_top_clientes = mysqli_query($conexion, $sql_top_clientes);

// Verifica si la consulta fue exitosa
if (!$resultado_top_clientes) {
    die("Error al ejecutar la consulta de clientes con mayor gasto: " . mysqli_error($conexion));
}

// Prepara los datos para el gráfico y la tabla
$clientes_data = [];
$max_gastado = 0; // Para escalar el gráfico de barras

while ($row = mysqli_fetch_array($resultado_top_clientes)) {
    $clientes_data[] = $row;
    if ($row['total_gastado'] > $max_gastado) {
        $max_gastado = $row['total_gastado'];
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
$pdf->Cell(0, 10, utf8_decode('Reporte de Clientes con Más Gastos'), 0, 1, 'C');
$pdf->Ln(5); // Salto de línea

// --- Tabla de Clientes con Más Gastos ---
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(0, 10, utf8_decode('Top ' . count($clientes_data) . ' Clientes por Gasto Total'), 0, 1, 'L');
$pdf->Ln(2);

// Encabezados de la tabla con color
$pdf->SetFillColor(220, 230, 241); // Azul claro
$pdf->SetTextColor(0, 0, 0); // Negro
$pdf->SetFont('Arial','B',9);

$pdf->Cell(130,8,utf8_decode('Cliente'),1,0,'C',true);
$pdf->Cell(60,8,utf8_decode('Total Gastado'),1,1,'C',true);

// Datos de la tabla
$pdf->SetFont('Times','',9);
$row_count = 0;
if (count($clientes_data) > 0) {
    foreach ($clientes_data as $cliente) {
        if ($row_count % 2 == 0) {
            $pdf->SetFillColor(245, 245, 245); // Gris muy claro
        } else {
            $pdf->SetFillColor(255, 255, 255); // Blanco
        }
        $pdf->SetTextColor(0, 0, 0);

        $pdf->Cell(130,8,utf8_decode($cliente['nombre_cliente']),1,0,'L',true);
        $pdf->Cell(60,8,utf8_decode('$' . number_format($cliente['total_gastado'], 2)),1,1,'R',true); // Formato de moneda
        $row_count++;
    }
} else {
    $pdf->SetFont('Arial','I',10);
    $pdf->SetTextColor(100, 100, 100);
    $pdf->Cell(0, 10, utf8_decode('No hay datos de ventas para generar el reporte de clientes por gasto.'), 0, 1, 'C');
}

$pdf->Ln(15); // Salto de línea después de la tabla

// --- Gráfico de Barras Horizontales ---
if (count($clientes_data) > 0) {
    // Calcular la altura total estimada del gráfico (barras + espacios + etiquetas)
    $estimated_chart_height = (count($clientes_data) * (8 + 4)) + 20; // 8=bar_height, 4=bar_spacing, 20 para título y eje X

    // Verificar si hay suficiente espacio en la página actual para el gráfico
    $footer_height = 25; // Altura del pie de página definida en tu plantilla
    $page_height = $pdf->GetPageHeight(); // Obtiene la altura total de la página (ej. 297mm para A4)

    if ($pdf->GetY() + $estimated_chart_height > ($page_height - $footer_height)) {
        $pdf->AddPage(); // Añadir una nueva página si el gráfico no cabe
        $pdf->SetY(65); // Posicionar el cursor Y después del encabezado de la nueva página
    }

    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->Cell(0, 10, utf8_decode('Gráfico de Gasto Total por Cliente'), 0, 1, 'C');
    $pdf->Ln(5);

    $chart_x_start = 20; // Posición X inicial del gráfico (para el nombre del cliente)
    $bar_x_start = $chart_x_start + 40; // Posición X donde empiezan las barras
    $chart_y = $pdf->GetY(); // Posición Y actual del gráfico
    $bar_height = 8; // Altura de cada barra
    $bar_spacing = 4; // Espacio entre barras
    $max_bar_width = 130; // Ancho máximo de la barra (para el gasto más alto)

    // Colores para las barras (puedes añadir más si tienes más de 5 clientes)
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
    foreach ($clientes_data as $cliente) {
        $bar_width = ($cliente['total_gastado'] / $max_gastado) * $max_bar_width;
        $current_color = $colors[$color_index % count($colors)]; // Ciclo de colores

        $pdf->SetFillColor($current_color[0], $current_color[1], $current_color[2]);
        $pdf->SetDrawColor(0, 0, 0); // Borde negro
        $pdf->SetLineWidth(0.2); // Ancho del borde

        // Dibuja la barra
        $pdf->Rect($bar_x_start, $chart_y, $bar_width, $bar_height, 'DF'); // Dibuja y rellena

        // Texto del cliente (nombre)
        $pdf->SetFont('Arial', '', 8);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetXY($chart_x_start, $chart_y + ($bar_height / 4)); // Posiciona el nombre a la izquierda
        $pdf->Cell(38, $bar_height, utf8_decode($cliente['nombre_cliente']), 0, 0, 'R'); // Ancho fijo para el nombre, alineado a la derecha

        // Texto del total gastado (justo al final de la barra)
        $pdf->SetXY($bar_x_start + $bar_width + 2, $chart_y + ($bar_height / 4)); // 2mm de margen después de la barra
        $pdf->Cell(20, $bar_height, utf8_decode('$' . number_format($cliente['total_gastado'], 2)), 0, 0, 'L'); // Celda para el monto

        $chart_y += $bar_height + $bar_spacing;
        $color_index++;
    }

    // Eje X (escala de gasto)
    $pdf->SetFont('Arial', '', 7);
    $pdf->SetTextColor(50, 50, 50);
    $pdf->Line($bar_x_start, $chart_y, $bar_x_start + $max_bar_width, $chart_y); // Línea del eje X
    $pdf->Text($bar_x_start, $chart_y + 3, '0');
    $pdf->Text($bar_x_start + $max_bar_width - 20, $chart_y + 3, utf8_decode('Gasto Máx. ($' . number_format($max_gastado, 2) . ')'));

} else {
    $pdf->SetFont('Arial','I',10);
    $pdf->SetTextColor(100, 100, 100);
    $pdf->Cell(0, 10, utf8_decode('No hay suficientes datos para generar el gráfico de clientes por gasto.'), 0, 1, 'C');
}

// Cierra la conexión a la base de datos
mysqli_close($conexion);

// Genera la salida del PDF al navegador
$pdf->Output('I', utf8_decode('Reporte_Clientes_Top_Gastos.pdf'));
?>
