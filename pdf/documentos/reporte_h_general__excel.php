<?php
	error_reporting(E_ALL ^ E_NOTICE);
	session_start();
	if (!isset($_SESSION['user_login_status']) AND $_SESSION['user_login_status'] != 1) {
        header("location: ../../login.php");
		exit; 
    }
	ini_set('display_errors', 1);
	
	/* Connect To Database*/
	include("../../config/db.php");
	include("../../config/conexion.php");

	//Archivo de funciones PHP
	include("../../funciones.php");
    require_once(dirname(__FILE__).'/xlsx_helper.php');
    
		$fecha_inicio=date("Y-m-d", strtotime($_GET['fecha_inicio']));
        $fecha_fin=date("Y-m-d", strtotime($_GET['fecha_fin']));
		$id_cliente=intval($_GET['id_cliente']);
    
        $usuario = $_SESSION['user_id'];
        
		$sql_reporte="SELECT * FROM  detalle_servicio INNER JOIN servicios ON  detalle_servicio.numero_servicio = servicios.numero_servicio
	 	INNER JOIN claves_servicios ON detalle_servicio.id_claves= claves_servicios.id_claves where detalle_servicio.id_vendedor=servicios.id_vendedor 
		AND servicios.id_hospital = $id_cliente AND servicios.fecha_servicio >= '$fecha_inicio' AND servicios.fecha_servicio < '$fecha_fin'";
        $query_servicio=mysqli_query($con,$sql_reporte);
        ob_start();
        include(dirname('__FILE__').'/res/ver_reporte_excel.php');
        $html = ob_get_clean();
        output_xlsx_from_html("reporte.xlsx", $html);
       
       ?>
