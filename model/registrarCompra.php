<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');
include("../config/c_conexion.php");
session_start();

$data = json_decode(file_get_contents("php://input"), true);
$productos = $data['productos'] ?? [];
$tipo_entrega = $data['metodo_envio'] ?? ''; // usar "recoger" o "domicilio"
$respuesta = ['exito' => false];

$id_cliente = $_SESSION['id_cliente'] ?? null;

if (!$id_cliente || empty($productos)) {
    echo json_encode(['exito' => false, 'mensaje' => 'Datos incompletos']);
    exit;
}


// Calcular total con descuento e IVA
$subtotal = 0;
foreach ($productos as $p) {
    $precio = (float)$p['precio'];
    $descuento = isset($p['descuento']) ? (float)$p['descuento'] : 0;
    $cantidad = (int)$p['cantidad'];

    $linea_total_sin_descuento = $precio * $cantidad;
    $linea_descuento = $linea_total_sin_descuento * $descuento;
    $subtotal += $linea_total_sin_descuento - $linea_descuento;

}

$iva = $subtotal * 0.12;
$total = $subtotal + $iva;
$total = round($total, 2); // importante para evitar decimales largos


// Iniciar transacción
mysqli_autocommit($conexion, false);
$todoOk = true;

// Insertar en VENTAS
$usuario_id = null; // Asumimos que no hay usuario (venta cliente web)

$sqlVenta = "INSERT INTO ventas (cliente_id, usuario_id, fecha, total, tipo_entrega)
             VALUES (?, ?, NOW(), ?, ?)";
$stmtVenta = mysqli_prepare($conexion, $sqlVenta);
mysqli_stmt_bind_param($stmtVenta, "iids", $id_cliente, $usuario_id, $total, $tipo_entrega);


if (!mysqli_stmt_execute($stmtVenta)) {
    mysqli_rollback($conexion);
    echo json_encode(['exito' => false, 'mensaje' => 'Error al registrar la venta']);
    exit;
}

$id_venta = mysqli_insert_id($conexion);

// Insertar en DETALLES_VENTA + actualizar stock
foreach ($productos as $p) {
    $id_producto = (int)$p['id'];
    $cantidad = (int)$p['cantidad'];
    $precio = (float)$p['precio'];
    $descuento = isset($p['descuento']) ? (float)$p['descuento'] : 0;
    $precio_unitario = $precio * (1 - $descuento);

    // Insertar detalle
    $sqlDet = "INSERT INTO detalles_venta (venta_id, producto_id, cantidad, precio_unitario)
               VALUES (?, ?, ?, ?)";
    $stmtDet = mysqli_prepare($conexion, $sqlDet);
    mysqli_stmt_bind_param($stmtDet, "iiid", $id_venta, $id_producto, $cantidad, $precio_unitario);
    if (!mysqli_stmt_execute($stmtDet)) {
        $todoOk = false;
        break;
    }

    // Actualizar stock
    $sqlStock = "UPDATE productos SET stock_actual = stock_actual - ? WHERE id = ? AND stock_actual >= ?";
    $stmtStock = mysqli_prepare($conexion, $sqlStock);
    mysqli_stmt_bind_param($stmtStock, "iii", $cantidad, $id_producto, $cantidad);
    mysqli_stmt_execute($stmtStock);
    if (mysqli_stmt_affected_rows($stmtStock) === 0) {
        $todoOk = false;
        break;
    }
}

// Finalizar transacción
if ($todoOk) {
    mysqli_commit($conexion);
    $respuesta['exito'] = true;
    $respuesta['id_venta'] = $id_venta; 
} else {
    mysqli_rollback($conexion);
    $respuesta['mensaje'] = 'Error en stock o detalle de venta';
}

echo json_encode($respuesta);
