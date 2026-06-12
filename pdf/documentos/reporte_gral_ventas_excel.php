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



$usuario = $_SESSION['user_id'];
		
    // $sql_reporte="SELECT f.id_factura,f.numero_factura,f.fecha_factura,f.id_cliente,f.id_vendedor,f.total_venta,f.estado_factura,f.compra,f.cotizacion,f.doctor,f.paciente,f.material,f.pago,f.d_factura,f.observaciones,f.status_fact,
    // c.id_cliente,c.clave,c.nombre_cliente,c.rfc,c.calle,c.numint,c.numext,c.colonia,c.telefono,c.emailpred,
    // u.user_id,u.nombre,u.user_name,u.user_email,u.letra
    // FROM facturas f INNER JOIN clientes c  ON c.id_cliente = f.id_cliente 
    // INNER JOIN users u on u.user_id = f.id_vendedor  ORDER BY f.fecha_factura DESC"; 
$sql_reporte="SELECT * FROM  detalle_factura INNER JOIN facturas ON detalle_factura.numero_factura=facturas.numero_factura
		INNER JOIN inve01 ON detalle_factura.id_producto = inve01.id_producto where detalle_factura.id_vendedor=135" ;


     $query_servicio=mysqli_query($con,$sql_reporte);
       $file="reporte_general_ventas_privado.xlsx";
       ob_start();
       include(dirname('__FILE__').'/res/reporte_excel_ventas_html.php');
       $html = ob_get_clean();
       output_xlsx_from_html($file, $html);

			?>
			
			<?php
            ?>
