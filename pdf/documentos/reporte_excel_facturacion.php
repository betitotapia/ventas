<?php
session_start();
if (!isset($_SESSION['user_login_status']) AND $_SESSION['user_login_status'] != 1) {
    header("location: ../../login.php");
    exit;
}

include("../../config/db.php");
include("../../config/conexion.php");

//Archivo de funciones PHP
include("../../funciones.php");
require_once(dirname(__FILE__).'/xlsx_helper.php');

		$fecha_inicio=date("Y-m-d", strtotime($_GET['fecha_inicio']));
        $fecha_fin=date("Y-m-d", strtotime($_GET['fecha_fin']));
        $id_cliente=$_GET['id_cliente'];
         $usuario = $_SESSION['user_id'];

        $sql_cliente="SELECT * FROM clientes WHERE id_cliente=$id_cliente";
        $query_cliente=mysqli_query($con,$sql_cliente);
        $row_cliente=mysqli_fetch_array($query_cliente);
        $tipo_hospital=$row_cliente['tipo_hospital'];
     
	if ($tipo_hospital == 1) {	
		$sql_reporte="SELECT * FROM  materiales_servicio INNER JOIN servicios ON materiales_servicio.numero_servicio=servicios.numero_servicio
		INNER JOIN inve01 ON materiales_servicio.id_producto = inve01.id_producto where materiales_servicio.id_vendedor=servicios.id_vendedor 
		AND servicios.id_hospital=$id_cliente AND fecha_servicio >= '$fecha_inicio' AND fecha_servicio < '$fecha_fin'" ;
     
		$query_servicio=mysqli_query($con,$sql_reporte);
 		$file="exportar_fact.xlsx";
       	ob_start();
        include(dirname('__FILE__').'/res/reporte_excel_facturacion_html.php');
        $html = ob_get_clean();
        output_xlsx_from_html($file, $html);

	}else {

		$sql_reporte="SELECT * FROM  detalle_factura INNER JOIN facturas ON detalle_factura.numero_factura=facturas.numero_factura
		INNER JOIN inve01 ON detalle_factura.id_producto = inve01.id_producto where detalle_factura.id_vendedor=facturas.id_vendedor 
		AND facturas.id_cliente=$id_cliente AND fecha_factura >= '$fecha_inicio' AND fecha_factura< '$fecha_fin'" ;
		
		$query_servicio=mysqli_query($con,$sql_reporte);
		$file="exportar_fact.xlsx";
       	ob_start();
        include(dirname('__FILE__').'/res/reporte_excel_facturacion2_html.php');
        $html = ob_get_clean();
        output_xlsx_from_html($file, $html);
      
 	 }
				

?>
