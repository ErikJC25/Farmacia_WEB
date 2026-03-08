<?php
// v_gestion_proveedores.php

// Inicia la sesión si aún no está iniciada (necesario si usas sesiones para mensajes)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Proveedores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Estilos para el botón "Volver a Inicio" */
        .back-to-admin-btn {
            display: inline-flex;
            align-items: center;
            background-color: #6c757d;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            margin-bottom: 20px;
            transition: background-color 0.3s ease;
        }
        .back-to-admin-btn:hover {
            background-color: #5a6268;
            color: white;
        }
        .back-to-admin-btn i {
            margin-right: 8px;
        }

        /* Estilos para el Modal de Advertencia (similar al de productos) */
        .modal-custom-warning {
            display: none; /* Oculto por defecto */
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.7);
            justify-content: center;
            align-items: center;
        }
        .modal-custom-warning-content {
            background-color: #fff3cd; /* Amarillo claro para advertencia */
            margin: auto;
            padding: 30px;
            border: 1px solid #ffeeba; /* Borde amarillo más oscuro */
            width: 80%;
            max-width: 600px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            position: relative;
            text-align: center;
            color: #856404; /* Color de texto para advertencia */
        }
        .modal-custom-warning-content h2 {
            color: #856404;
        }
        .modal-custom-warning-content .close-button {
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            position: absolute;
            top: 10px;
            right: 20px;
            cursor: pointer;
        }
        .modal-custom-warning-content .close-button:hover,
        .modal-custom-warning-content .close-button:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }
        .modal-custom-warning-content .modal-button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin: 10px 5px;
        }
        .modal-custom-warning-content .modal-button.confirm {
            background-color: #dc3545; /* Rojo para confirmar eliminar */
            color: white;
        }
        .modal-custom-warning-content .modal-button.cancel {
            background-color: #6c757d; /* Gris para cancelar */
            color: white;
        }
    </style>
</head>
<body class="p-4">

    <a href="../view/vAdmin.html" class="back-to-admin-btn">
        <i class="fas fa-arrow-left"></i> Volver a Inicio
    </a>

    <h1 class="text-center">Gestión de Proveedores</h1>

    <?php
    // Manejo de mensajes de éxito y error
    if (isset($_GET['success'])) {
        if ($_GET['success'] === 'proveedor_eliminado') {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Proveedor eliminado exitosamente.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
        } elseif ($_GET['success'] === 'proveedor_eliminado_kardex_desvinculado') {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Proveedor eliminado exitosamente. Los registros de Kardex asociados han sido desvinculados.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
        }
    }
    if (isset($_GET['error'])) {
        if ($_GET['error'] === 'error_eliminar_proveedor') {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Error al intentar eliminar el proveedor. Detalles: ' . htmlspecialchars($_GET['details'] ?? 'Desconocido') . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
        } elseif ($_GET['error'] === 'operacion_no_permitida') {
            echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                    Operación no permitida.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
        } elseif ($_GET['error'] === 'proveedor_con_productos') { // <-- NUEVO MENSAJE DE ERROR
            $id_prov_asoc = htmlspecialchars($_GET['id_prov'] ?? 'Desconocido');
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error:</strong> El proveedor (ID: ' . $id_prov_asoc . ') no puede ser eliminado porque tiene productos asociados en el inventario. Por favor, primero reasigne o elimine los productos de este proveedor.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
        }
    }

    // Mantener: Manejar la advertencia de referencia en Kardex con un modal personalizado
    // Esta advertencia solo aparece si el proveedor tiene registros en Kardex, pero NO tiene productos asociados.
    if (isset($_GET['warning']) && $_GET['warning'] === 'kardex_proveedor_asociado' && isset($_GET['id_prov_conf'])) {
        $id_proveedor_a_confirmar = htmlspecialchars($_GET['id_prov_conf']);
        echo '
        <div id="kardexProveedorWarningModal" class="modal-custom-warning" style="display: flex;">
            <div class="modal-custom-warning-content">
                <span class="close-button" onclick="closeWarningModal()">&times;</span>
                <h2>Advertencia de Eliminación</h2>
                <p><strong>Atención:</strong> Este proveedor está asociado con movimientos registrados en el Kardex.</p>
                <p>Si lo elimina, los registros de Kardex (ID del Proveedor: <span id="modalProveedorId">' . $id_proveedor_a_confirmar . '</span>) **ya no estarán asociados a este proveedor** y su `proveedor_id` se establecerá en `NULL`.</p>
                <p>¿Está seguro que desea eliminar el proveedor?</p>
                <form id="confirmDeleteProveedorForm" action="../model/m_eliminar_proveedor.php" method="GET" style="display: inline;">
                    <input type="hidden" name="idEli" value="' . $id_proveedor_a_confirmar . '">
                    <input type="hidden" name="force_delete" value="true">
                    <button type="submit" class="modal-button confirm">Sí, Eliminar de todas formas</button>
                </form>
                <button type="button" class="modal-button cancel" onclick="closeWarningModal()">No, Cancelar</button>
            </div>
        </div>';
    }
    ?>

    <div class="border rounded p-3 my-3">
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAgregar">Agregar Proveedor</button>
    </div>

    <div class="modal fade" id="modalAgregar" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Agregar Nuevo Proveedor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <form action="../model/m_ingresar_proveedor.php" method="post">
                        <div class="mb-3">
                            <label class="form-label" for="nombre">Nombre Empresa</label>
                            <input type="text" required id="nombre" class="form-control" name="nombre" placeholder="Ejemplo: La Santé">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="contacto">Persona de Contacto</label>
                            <input type="text" id="contacto" class="form-control" name="contacto" required placeholder="Ejemplo: Hugo Lara">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="telefono">Celular</label>
                            <input type="text" pattern="[0-9]{10}" required id="telefono" class="form-control" name="telefono" required placeholder="(10 dígitos del 0 al 9)">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="direccion">Dirección</label>
                            <input type="text" required id="direccion" class="form-control" name="direccion" required placeholder="Ejemplo: Riobamba, Ciudadela Pucará">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary" id="saveAdd">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="border rounded p-3" id="proveedores-actuales">
        <?php include("../model/m_mostrar_proveedores.php"); ?>
    </div>

    <script>
        // Función para cerrar el modal de advertencia personalizado
        function closeWarningModal() {
            document.getElementById('kardexProveedorWarningModal').style.display = 'none';
            // Opcional: limpiar los parámetros de la URL para que no aparezca al recargar
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    </script>
</body>
</html>