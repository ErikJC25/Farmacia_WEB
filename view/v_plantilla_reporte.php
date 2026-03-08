<?php
// Archivo: View/v_plantilla_reporte.php

// Incluye la librería FPDF
require('../fpdf182/fpdf.php');

// Define la clase PDF que extiende FPDF
class PDF extends FPDF
{
    // Cabecera de página
    function Header()
    {
        // Fondo degradado para el encabezado
        $this->SetFillColor(41, 128, 185); // Azul elegante
        $this->Rect(0, 0, 210, 35, 'F'); // Dibuja un rectángulo relleno para el fondo del encabezado

        // Logo
        // Verifica si el archivo 'logo.png' existe antes de intentar cargarlo
        // Asegúrate de que 'logo.png' esté en la misma carpeta que este script o proporciona la ruta correcta
        if(file_exists('logo.png')) {
            $this->Image('logo.png', 15, 8, 25); // Inserta el logo: (ruta, x, y, ancho)
        }

        // Información de la empresa
        $this->SetTextColor(255, 255, 255); // Color de texto blanco
        $this->SetFont('Arial', 'B', 18); // Fuente: Arial, Negrita, tamaño 18
        $this->SetXY(50, 10); // Posiciona el cursor en (x, y)
        // Usa utf8_decode para asegurar que las tildes y caracteres especiales se muestren correctamente
        $this->Cell(100, 8, utf8_decode('FARMACIA SAN MARTÍN'), 0, 1, 'L'); // Título principal de la empresa

        $this->SetFont('Arial', '', 10); // Fuente: Arial, Normal, tamaño 10
        $this->SetXY(50, 20); // Posiciona el cursor
        // Usa utf8_decode para asegurar que las tildes y caracteres especiales se muestren correctamente
        $this->Cell(100, 5, utf8_decode('Salud y Bienestar para tu Familia'), 0, 1, 'L'); // Subtítulo de la empresa

        // Fecha del reporte
        $this->SetFont('Arial', 'B', 9); // Fuente: Arial, Negrita, tamaño 9
        $this->SetXY(150, 10); // Posiciona el cursor
        // Usa utf8_decode para asegurar que las tildes y caracteres especiales se muestren correctamente
        $this->Cell(45, 5, utf8_decode('FECHA DEL REPORTE:'), 0, 1, 'L'); // Etiqueta de fecha
        $this->SetFont('Arial', '', 9); // Fuente: Arial, Normal, tamaño 9
        $this->SetXY(150, 15); // Posiciona el cursor
        $this->Cell(45, 5, date('d/m/Y H:i'), 0, 1, 'L'); // Muestra la fecha y hora actual

        // Línea decorativa
        $this->SetDrawColor(255, 255, 255); // Color de la línea blanco
        $this->SetLineWidth(0.5); // Ancho de la línea
        $this->Line(15, 30, 195, 30); // Dibuja una línea horizontal

        // Título del reporte
        $this->SetTextColor(41, 128, 185); // Color de texto azul
        $this->SetFont('Arial', 'B', 14); // Fuente: Arial, Negrita, tamaño 14
        $this->SetXY(15, 40); // Posiciona el cursor
        // Usa utf8_decode para asegurar que las tildes y caracteres especiales se muestren correctamente
        // Nota: Este título es genérico. El título específico del reporte se añade en cada archivo de modelo.
        $this->Cell(180, 8, utf8_decode('REPORTE'), 0, 1, 'C'); // Título genérico del reporte

        // Resetear color de texto a negro para el contenido principal del documento
        $this->SetTextColor(0, 0, 0);

        // No se usa Ln(15) aquí, ya que cada reporte establecerá su posición Y.
        // La posición Y actual después de la línea 30 y el título del reporte es aproximadamente 40 + 8 = 48.
        // Luego, cada reporte debe usar SetY para posicionar su contenido.
    }

    // Pie de página
    function Footer()
    {
        // Posición: a 25mm del final de la página
        $this->SetY(-25);

        // Fondo negro para el pie de página
        $this->SetFillColor(0, 0, 0); // Color de relleno negro
        $this->Rect(0, $this->GetY(), 210, 25, 'F'); // Dibuja un rectángulo relleno para el fondo del pie

        // Color de texto blanco para el pie de página
        $this->SetTextColor(255, 255, 255);

        // Información de contacto - Primera línea de encabezados
        $this->SetFont('Arial', 'B', 8); // Fuente: Arial, Negrita, tamaño 8
        $this->SetXY(15, $this->GetY() + 3); // Posiciona el cursor
        // Usa utf8_decode para asegurar que las tildes y caracteres especiales se muestren correctamente
        $this->Cell(60, 4, utf8_decode('Dirección:'), 0, 0, 'L');
        // Usa utf8_decode para asegurar que las tildes y caracteres especiales se muestren correctamente
        $this->Cell(60, 4, utf8_decode('Ciudad - Provincia:'), 0, 0, 'L');
        $this->Cell(60, 4, 'Email:', 0, 0, 'L');

        // Información de contacto - Segunda línea de detalles
        $this->SetFont('Arial', '', 8); // Fuente: Arial, Normal, tamaño 8
        $this->SetXY(15, $this->GetY() + 7); // Posiciona el cursor
        $this->Cell(60, 4, utf8_decode('Av. Principal 123'), 0, 0, 'L');
        $this->Cell(60, 4, utf8_decode('Riobamba - Chimborazo'), 0, 0, 'L');
        $this->Cell(60, 4, 'info@farmaciasanmartin.com', 0, 0, 'L');

        // Teléfono
        $this->SetFont('Arial', 'B', 8); // Fuente: Arial, Negrita, tamaño 8
        $this->SetXY(15, $this->GetY() + 11); // Posiciona el cursor
        // Usa utf8_decode para asegurar que las tildes y caracteres especiales se muestren correctamente
        $this->Cell(60, 4, utf8_decode('Teléfono: (03) 2345-678'), 0, 0, 'L');

        // Número de página
        $this->SetFont('Arial', 'B', 8); // Fuente: Arial, Negrita, tamaño 8
        $this->SetXY(150, $this->GetY()); // Posiciona el cursor
        // Usa utf8_decode para asegurar que las tildes y caracteres especiales se muestren correctamente
        $this->Cell(45, 4, utf8_decode('Página ') . $this->PageNo() . utf8_decode(' de {nb}'), 0, 0, 'C'); // Muestra el número de página actual y el total

        // Línea decorativa superior en el pie de página
        $this->SetDrawColor(255, 255, 255); // Color de la línea blanco
        $this->SetLineWidth(0.3); // Ancho de la línea
        $this->Line(15, $this->GetY() - 12, 195, $this->GetY() - 12); // Dibuja una línea horizontal
    }
}
?>
