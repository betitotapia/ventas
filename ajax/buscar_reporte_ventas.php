<?php

error_reporting(0);
	include('is_logged.php');//Archivo verifica que el usario que intenta acceder a la URL esta logueado
	/* Connect To Database*/
	require_once ("../config/db.php");//Contiene las variables de configuracion para conectar a la base de datos
	require_once ("../config/conexion.php");//Contiene funcion que conecta a la base de datos
	
	

		$fecha_inicio=date("Y-m-d", strtotime($_GET['fecha_inicio']));
        $fecha_fin=date("Y-m-d", strtotime($_GET['fecha_fin']));
        

		$usuario = $_SESSION['user_id'];
		// $sql_reporte="SELECT * FROM  materiales_servicio INNER JOIN servicios ON materiales_servicio.numero_servicio=servicios.numero_servicio 
		// INNER JOIN inve01 ON materiales_servicio.id_producto = inve01.id_producto where materiales_servicio.id_vendedor=servicios.id_vendedor 
		// AND fecha_servicio >= '$fecha_inicio' AND fecha_servicio < '$fecha_fin'";
        $sql_reporte="SELECT f.id_factura,f.numero_factura,f.fecha_factura,f.id_cliente,f.id_vendedor,f.total_venta,f.estado_factura,f.compra,f.cotizacion,f.doctor,f.paciente,f.material,f.pago,f.d_factura,f.observaciones,f.status_fact,
        c.id_cliente,c.clave,c.nombre_cliente,c.rfc,c.calle,c.numint,c.numext,c.colonia,c.telefono,c.emailpred,
        u.user_id,u.nombre,u.user_name,u.user_email,u.letra
        FROM facturas f INNER JOIN clientes c  ON c.id_cliente = f.id_cliente 
        INNER JOIN users u on u.user_id = f.id_vendedor  ORDER BY f.fecha_factura DESC"; ;
		
		echo "<script>console.log('fecha inicio ".$fecha_inicio."');</script>";
		echo "<script>console.log('fecha fin ".$fecha_fin."');</script>";
      
        $query_servicio=mysqli_query($con,$sql_reporte);
		//echo "<script>console.log('sql".$sql_reporte."');</script>";
			?>
			<div class="table-responsive">
			  <table class="table  table-striped" id="myTable">
				
                    <tr  class="info">
                    <th class="">FOLIO</th>
                    <th>FECHA</th>
                    <th>TECNICO/ESPECIALISTA</th>
                    <th>CLIENTE</th>
                    <th>TOTAL VENTA</th>
                    <th>ORDEN DE COMPRA</th>
                    <th>COTIZACION</th>
					<th>DOCTOR</th>
                    <th>PACIENTE</th>
                    <th>TIPO MATERIAL</th>
                    <th>TIPO PAGO</th>
                    <th>OBSERVACIONES</th>
                    </tr>
				

				<?php
				$progresivo=1;
				while ($row=mysqli_fetch_array($query_servicio)){
					$id_cliente=$row['id_cliente'];
					$id_vendedor=$row['id_vendedor'];
					$numero_remision=$row['numero_factura'];
                    $referencia=$row['referencia'];
					$fecha_servicio=$row['fecha_factura'];
					$paciente=$row['paciente'];
					$expediente=$row['expediente'];
                    $material=$row['material'];
                    $total_venta=$row['total_venta'];
                    $cotizacion=$row['cotizacion'];
                    $doctor=$row['doctor'];
                    $pagos=$row['pago'];
                    $observaciones=$row['observaciones'];
                    if ($compra=$row['compra']==''){$compra='SIN DATOS';}else{$compra=$row['compra'];}
                    if ($cotizacion==''){$cotizacion='SIN DATOS';}else{$cotizacion=$row['cotizacion'];}
                    if ($doctor==''){$doctor='SIN DATOS';}else{$doctor=$row['doctor'];}
                    if ($paciente==''){$paciente='SIN DATOS';}else{$paciente=$row['paciente'];}
                    if ($material==''){$material='SIN DATOS';}else{$material=$row['material'];}
                    if ($pagos==''){$pagos='SIN DATOS';}else{$pagos=$row['pago'];}
					
					?>
                        <tr>
				
						<?php $sql_letra="SELECT users.user_id, users.nombre, users.letra FROM users WHERE user_id= $id_vendedor " ;
						$query_venta=mysqli_query($con,$sql_letra);
						$row_venta=mysqli_fetch_array($query_venta);
						?>
						<td><?php echo $row_venta['letra']."-".$numero_remision;  ?></td>
						<td><?php 
                        $fecha_servicio=date('d/m/Y', strtotime($fecha_servicio));
                        echo $fecha_servicio;?></td>
                        <td><?php echo $row_venta['nombre'] ?> </td>
                        <td><?php
                        $sql_cliente="SELECT clientes.id_cliente, clientes.nombre_cliente FROM clientes WHERE id_cliente= $id_cliente " ;
						$query_cliente=mysqli_query($con,$sql_cliente);
						$row_cliente=mysqli_fetch_array($query_cliente);
                        echo $row_cliente['nombre_cliente']?></td>
						<td>$<?php echo number_format($total_venta,2,'.','.');?></td>
                        <td><?php echo $compra;?></td>
                        <td><?php echo $cotizacion;?></td>
                        <td><?php echo $doctor;?></td>
                        <td><?php echo $paciente;?></td>
                        <td><?php echo $material;?></td>
                        <td><?php echo $pagos;?></td>  
                         <td><?php echo $observaciones ;?></td>
                         </tr>
						
					<?php 
					?>
					<?php
				}
				?>
				
			  </table>
			  <script>
	var tabla = document.querySelector("#myTable");
	var dataTable = new DataTable(tabla);
	</script>
			</div>
			<?php
		
	
?>