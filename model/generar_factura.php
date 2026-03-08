<?php
session_start();
require('../view/FacturaPDF.php');
include("../config/c_conexion.php");

$id_venta = $_GET['id_venta'] ?? null;

if (!$id_venta) {
    die("Falta el ID de venta");
}

// Obtener datos de la venta y cliente
$sqlVenta = "SELECT v.*, c.nombre_completo, c.direccion, c.telefono, c.email
             FROM ventas v
             JOIN clientes c ON v.cliente_id = c.id_cliente
             WHERE v.id = ?";
$stmt = $conexion->prepare($sqlVenta);
$stmt->bind_param("i", $id_venta);
$stmt->execute();
$venta = $stmt->get_result()->fetch_assoc();

if (!$venta) {
    die("Venta no encontrada");
}

// Obtener detalles de productos
$sqlDetalle = "SELECT dv.cantidad, p.nombre, dv.precio_unitario
               FROM detalles_venta dv
               JOIN productos p ON dv.producto_id = p.id
               WHERE dv.venta_id = ?";
$stmtDet = $conexion->prepare($sqlDetalle);
$stmtDet->bind_param("i", $id_venta);
$stmtDet->execute();
$detalles = $stmtDet->get_result();

$pdf = new FacturaPDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','',12);

// Datos cliente
$pdf->Cell(0, 10, "Cliente: " . utf8_decode($venta['nombre_completo']), 0, 1);
$pdf->Cell(0, 6, "Cédula/Email: " . $venta['email'], 0, 1);
$pdf->Cell(0, 6, "Dirección: " . utf8_decode($venta['direccion']), 0, 1);
$pdf->Cell(0, 6, "Teléfono: " . $venta['telefono'], 0, 1);
$pdf->Ln(8);

// Encabezado de la tabla
$pdf->SetFillColor(200,220,255);
$pdf->Cell(30, 8, 'Cantidad', 1, 0, 'C', 1);
$pdf->Cell(90, 8, 'Medicamento', 1, 0, 'C', 1);
$pdf->Cell(35, 8, 'V. Unitario', 1, 0, 'C', 1);
$pdf->Cell(35, 8, 'V. Total', 1, 1, 'C', 1);

// Datos
$subtotal = 0;
while ($row = $detalles->fetch_assoc()) {
    $cantidad = $row['cantidad'];
    $nombre = utf8_decode($row['nombre']);
    $precio = number_format($row['precio_unitario'], 2);
    $totalLinea = number_format($cantidad * $row['precio_unitario'], 2);
    $subtotal += $cantidad * $row['precio_unitario'];

    $pdf->Cell(30, 8, $cantidad, 1);
    $pdf->Cell(90, 8, $nombre, 1);
    $pdf->Cell(35, 8, "$" . $precio, 1, 0, 'R');
    $pdf->Cell(35, 8, "$" . $totalLinea, 1, 1, 'R');
}

// Totales
$iva = $subtotal * 0.12;
$total = $subtotal + $iva;
$pdf->Ln(5);
$pdf->Cell(155, 8, 'Subtotal', 1);
$pdf->Cell(35, 8, "$" . number_format($subtotal, 2), 1, 1, 'R');
$pdf->Cell(155, 8, 'IVA (12%)', 1);
$pdf->Cell(35, 8, "$" . number_format($iva, 2), 1, 1, 'R');
$pdf->Cell(155, 8, 'TOTAL', 1);
$pdf->Cell(35, 8, "$" . number_format($total, 2), 1, 1, 'R');

$pdf->Output('I', 'Factura_' . $id_venta . '.pdf');

