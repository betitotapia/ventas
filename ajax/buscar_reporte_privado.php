<?php

error_reporting(0);
	include('is_logged.php');//Archivo verifica que el usario que intenta acceder a la URL esta logueado
	/* Connect To Database*/
	require_once ("../config/db.php");//Contiene las variables de configuracion para conectar a la base de datos
	require_once ("../config/conexion.php");//Contiene funcion que conecta a la base de datos
	
	

		$fecha_inicio=date("Y-m-d", strtotime($_GET['fecha_inicio']));
        $fecha_fin=date("Y-m-d ", strtotime($_GET['fecha_fin']));

		if($_GET['id_cliente']==""|| $_GET['id_cliente']==0){
			$consulta="";

		}else{
			
			$id_cliente=$_GET['id_cliente'];
			$consulta="AND facturas.id_cliente=".$id_cliente;
	
		}
        

		$usuario = $_SESSION['user_id'];
		$sql_reporte="SELECT * FROM  detalle_factura  INNER JOIN facturas ON detalle_factura.numero_factura=facturas.numero_factura 
		INNER JOIN inve01 ON detalle_factura.id_producto = inve01.id_producto where detalle_factura.id_vendedor=facturas.id_vendedor
		$consulta AND facturas.date_create >= '$fecha_inicio' AND facturas.date_create < '$fecha_fin'";
		//var_dump($sql_reporte);
		echo "<script>console.log('fecha inicio ".$fecha_inicio."');</script>";
		echo "<script>console.log('fecha fin ".$_GET['id_cliente']."');</script>";
      
        $query_servicio=mysqli_query($con,$sql_reporte);
		//echo "<script>console.log('sql".$sql_reporte."');</script>";
			?>
			<div class="table-responsive">
			  <table class="table  table-striped" id="myTable">
				<tr  class="info">
                    <th class="">FOLIO</th>
					<th>CLIENTE</th>
                    <th>FECHA</th>
                    <th>TECNICO/ESPECIALISTA</th>
					<th>DOCTOR</th>
					<th>PACIENTE</th>
                    <th>DESCRIPCION</th>
                    <th>CANTIDAD</th>
                    <th>REFERENCIA</th>
					<th>LOTE</th>
					<th>CADUCIDAD</th>
					<th>PRECIO</th>
					<th>ESTADO DE FACTURA</th>
                    <th>ALMACEN</th>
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
                    $medico=$row['doctor'];
					$paciente=$row['paciente'];
					//$expediente=$row['expediente'];
					$cantidad=$row['cantidad'];
					//$clvsi=$row['clave_hraei'];
					$observaciones=$row['observaciones'];
                    $id_producto=$row['id_producto'];   
                    $almacen=$row['almacen'];
                    $id_provedor=$row['id_provedor'];
					$lote=$row['lote'];
					$caducidad=$row['caducidad'];
					$precio=$row['precio_venta'];
					$estado_factura=$row['estado_factura'];
					if($estado_factura==1){
						$estado_factura=" SIN FACTURAR";
					}else{
						$estado_factura="FACTURADO";
					}							
					?>

				
					<tr>
						<?php $sql_letra="SELECT users.user_id, users.nombre, users.letra FROM users WHERE user_id= $id_vendedor " ;
						$query_venta=mysqli_query($con,$sql_letra);
						$row_venta=mysqli_fetch_array($query_venta);
						?>
						<td><?php echo $row_venta['letra']."-".$numero_remision;  ?></td>
						<td>
						<?php
						$sql_cliente="SELECT id_cliente, nombre_cliente FROM clientes WHERE id_cliente=$id_cliente";
						$query_cliente=mysqli_query($con,$sql_cliente);
						$row_cliente=mysqli_fetch_array($query_cliente);
						echo $row_cliente['nombre_cliente']; 
						?>
						</td>
						<td><?php echo $fecha_servicio;?></td>
                        <td><?php echo $row_venta['nombre'] ?> </td>
						<td><?php echo $medico;?></td>
						<td><?php echo $paciente;?></td>
						<?php 
						$sql_claves="SELECT inve01.id_producto,inve01.descripcion
						FROM inve01 WHERE inve01.id_producto='$id_producto'";
						$query_claves=mysqli_query($con,$sql_claves);
						$row_clave=mysqli_fetch_array($query_claves);	
						$descripcion=$row_clave['descripcion'];
						?>	
						<td><?php echo substr($descripcion,0,50);?></td>
                        <td><?php echo $cantidad?></td>
						<td><?php echo $referencia;?></td>
						<td><?php echo $lote;?></td>
						<td><?php echo $caducidad;?></td>
						<td>$<?php echo number_format($precio,2);?></td>
						<td><?php echo $estado_factura;?></td>
                        <td><?php echo $almacen;?></td>
						<td><?php echo $observaciones;?></td>
						
					<?php 
					?>
					</tr>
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