
<!DOCTYPE html>
<html lang="en">
<head>
	<?php
	
	?>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
</head>
<body>

<div class="table-responsive">
			  <table class="table  table-striped">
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
                    //$id_provedor=$row['id_provedor'];
					$lote=$row['lote'];
					$caducidad=$row['caducidad'];
					$precio=$row['precio_venta'];
					$estado_factura=$row['status_fact'];
					
					if($estado_factura==1){
						$status=" ACTIVA";
					}else{
						$status="CANCELADA";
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
			  
	
			  </body>
</html>