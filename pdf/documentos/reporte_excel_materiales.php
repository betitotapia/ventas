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

       if($_GET['id_cliente']==""|| $_GET['id_cliente']==0){
					$consulta="";

				}else{
			
			$id_hospital=$_GET['id_cliente'];
			$consulta="AND servicios.id_hospital=".$id_hospital;
	
		}
        

		$usuario = $_SESSION['user_id'];
		
		$sql_reporte="SELECT * FROM  materiales_servicio INNER JOIN servicios ON materiales_servicio.numero_servicio=servicios.numero_servicio 
		INNER JOIN inve01 ON materiales_servicio.id_producto = inve01.id_producto where materiales_servicio.id_vendedor=servicios.id_vendedor 
		$consulta AND servicios.status_fact=0
		AND fecha_servicio >= '$fecha_inicio' AND fecha_servicio < '$fecha_fin'";

       $query_servicio=mysqli_query($con,$sql_reporte);
    
       $file="reporte_servicio_integral_del ".$fecha_inicio."al".$fecha_fin.".xlsx";
       ob_start();
       include(dirname('__FILE__').'/res/reporte_excel_materiales_html.php');
       $html = ob_get_clean();
       output_xlsx_from_html($file, $html);

			?>
			
			<?php
            ?>
