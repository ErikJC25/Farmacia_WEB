<?php
$opcion = $_GET["opc"];

switch($opcion){
    case 1:
        include("../view/v_ingreso.html");
        break;
    case 2:
        include("../view/v_mostrar.html");
        break;
    case 3:
        include("../view/v_buscar.html");
        break;
    case 4:
        include("../view/v_modificar.html");
        break;
    case 5:
        include("../view/v_busca_ID_eliminar.html");
        break;
    case 6:
        include("../model/m_reporte1.php");
        break;
    case 7:
        include("../model/m_reporte2.php");
        break;
    case 8:
        include("../view/v_gestion_proveedores.php");
        exit();
        break;
    case 9:
        header("Location: ../view/v_gestion_producto.php");
        exit();
        break;
    case 10:
        header("Location: ../view/gestion_user.php");
        exit();
        break;
    case 11:
        include("../model/reporte1.php");
        break;
    case 12:
        include("../model/reporte2.php");
        break;
    case 13:
        include("../model/reporte3.php");
        break;
    case 14:
        include("../model/reporte4.php");
        break;
    case 15:
        include("../model/reporte5.php");
        break;
    default:
        echo "No se selecciono ninguna opción.";
        break;
}

?>
