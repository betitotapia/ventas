<!DOCTYPE html>
<html lang="en">
<head>
	
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
</head>
<body>

			<div class='table-responsive' style="font-size:16px ;">
			  <table class='table  table-striped' id='myTable'>
				<tr  class='info'>

					<th >Cliente</th>
                    <th>FECHA</th>
                    <th>MES</th>
                    <th >REMISION</th>
                    <th>PROCEDIMIENTO</th>
                    <th>REFERENCIA</th>
                    <th>DESCRIPCION</th>
                    <th>CANTIDAD</th>
                    <!-- <th>PRECIO </br>
					UNITARIO</th>  
					<th>SUBTOTAL</th>
                    <th>IVA</th>
                    <th>TOTAL</th> -->
                    <th>VENDEDOR</th>
                    <th>PACIENTE</th>
                    <th>AFILIACION</th>
                    <th>MEDICO</th>
					<th>DX/OBSERVACIONES</th>
				</tr>
<?php
                $progresivo=1;
				while ($row=mysqli_fetch_array($query_servicio)){
					$id_cliente=$row['id_hospital'];
					$id_vendedor=$row['id_vendedor'];
					$numero_remision=$row['numero_servicio'];
					$fecha_servicio=$row['fecha_servicio'];
                    $medico=$row['nombre_cirujano'];
					$paciente=$row['nombre_paciente']." ".$row['paterno']." ".$row['materno'];
					$expediente=$row['expediente'];
					$cantidad=$row['cantidad'];
					$clvsi=$row['clave_hraei'];
					$mes_numero=date("m", strtotime($fecha_servicio));
					$referencia=$row['referencia'];
					$descripcion=$row['descripcion'];
					$costo=0;
					$diagnostico=$row['diagnostico'];
                    
?>
				<tr>
           			<td>
							<?php 
						$sql_clientes="SELECT  id_cliente, nombre_cliente FROM clientes WHERE id_cliente= $id_cliente ";
						$query_clientes=mysqli_query($con,$sql_clientes);
						$row_clientes=mysqli_fetch_array($query_clientes);
						 echo $row_clientes['nombre_cliente']; 
						 //echo "<script>console.log('id_cliente '".$id_cliente."')</script>"; ?>
					</td>
						<td><?php echo  $fecha_servicio ?></td>
						<td><?php echo  $mes_numero ?></td>
						<td><?php  $sql_letra="SELECT users.user_id, users.nombre, users.letra FROM users WHERE user_id= $id_vendedor " ;
						$query_venta=mysqli_query($con,$sql_letra);
						$row_venta=mysqli_fetch_array($query_venta);
						echo $row_venta['letra']."-".$numero_remision;
						?></td>
                        <td><?php echo  $clvsi?></td>
						<td><?php echo  $referencia ?></td>
						<td><?php echo  $descripcion ?></td>
						<td><?php echo  $cantidad ?></td>
						<!-- <td>$<?php echo number_format($costo,2,".",",")?></td>
						<?php  $subtotal=$cantidad*$costo; ?>
						<td>$ <?php echo number_format($subtotal,2,".",",")?></td>
						<td>$ <?php echo number_format($subtotal*0.16,2,".",",")?></td>
						<td>$ <?php echo number_format($subtotal*1.16,2,".",",")?></td> -->
						<td><?php echo  $row_venta['nombre'] ?></td>
						<td><?php echo  $paciente ?></td>
						<td><?php echo  $expediente ?></td>
						<td><?php echo  $medico ?></td>
									
					</tr> 
					<?php $progresivo++;
						}
					?>
			  </table>
			   
                            </div>
			