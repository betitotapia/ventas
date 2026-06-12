<?php

error_reporting(0);
	include('is_logged.php');//Archivo verifica que el usario que intenta acceder a la URL esta logueado
	/* Connect To Database*/
	require_once ("../config/db.php");//Contiene las variables de configuracion para conectar a la base de datos
	require_once ("../config/conexion.php");//Contiene funcion que conecta a la base de datos
	
	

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

     
	echo "<script>console.log('sql_reporte ".$id_cliente.$fecha_inicio.$fecha_fin."');</script>";
        $query_servicio=mysqli_query($con,$sql_reporte);
      ?>
       
			<div class='table-responsive' style="font-size:16px ;">
			  <table class='table  table-striped' id='myTable'>
				<tr  class='info'>

					<th >Cliente</th>
                    <th>FECHA</th>
                    <th>MES</th>
                    <th >REMISION</th>
                    <th>REFERENCIA</th>
                    <th>DESCRIPCION</th>
                    <th>CANTIDAD</th>
                    <th>PRECIO </br>
					UNITARIO</th>
					<th>SUBTOTAL</th>
                    <th>IVA</th>
                    <th>TOTAL</th>
                    <th>VENDEDOR</th>
                    <th>PACIENTE</th>
                    <th>AFILIACION</th>
                    <th>MEDICO</th>
					<th>DX/OBSERVACIONES</th>
				</tr>
<?php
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
					$costo=$row['precio_venta'];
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
						<td><?php echo  $referencia ?></td>
						<td><?php echo  $descripcion ?></td>
						<td><?php echo  $cantidad ?></td>
						<td>$<?php echo number_format($costo,2,".",",")?></td>
						<?php  $subtotal=$cantidad*$costo; ?>
						<td>$ <?php echo number_format($subtotal,2,".",",")?></td>
						<td>$ <?php echo number_format($subtotal*0.16,2,".",",")?></td>
						<td>$ <?php echo number_format($subtotal*1.16,2,".",",")?></td>
						<td><?php echo  $row_venta['nombre'] ?></td>
						<td><?php echo  $paciente ?></td>
						<td><?php echo  $expediente ?></td>
						<td><?php echo  $medico ?></td>
									
					</tr> 
					<?php $progresivo++;
						}
					?>
			  </table>
			   <script>
    var tabla = document.querySelector("#myTable");
    var dataTable = new DataTable(tabla);
    </script>
              <?php
	}else {
		$sql_reporte="SELECT * FROM  detalle_factura INNER JOIN facturas ON detalle_factura.numero_factura=facturas.numero_factura
		INNER JOIN inve01 ON detalle_factura.id_producto = inve01.id_producto where detalle_factura.id_vendedor=facturas.id_vendedor 
		AND facturas.id_cliente=$id_cliente AND fecha_factura >= '$fecha_inicio' AND fecha_factura< '$fecha_fin'" ;
		
		$query_servicio=mysqli_query($con,$sql_reporte);
      ?>
       
			<div class='table-responsive' style="font-size:16px ;">
			  <table class='table  table-striped' id='myTable'>
				<tr  class='info'>

					<th >Cliente</th>
                    <th>FECHA</th>
                    <th>MES</th>
                    <th >REMISION</th>
                    <th>REFERENCIA</th>
                    <th>DESCRIPCION</th>
                    <th>CANTIDAD</th>
                    <th>PRECIO</br>
					UNITARIO</th>
					<th>SUBTOTAL</th>
                    <th>IVA</th>
                    <th>TOTAL</th>
                    <th>VENDEDOR</th>
                    <th>PACIENTE</th>
                    <th>AFILIACION</th>
                    <th>MEDICO</th>
					<th>DX/OBSERVACIONES</th>
				</tr>
				<?php

				while ($row=mysqli_fetch_array($query_servicio)){
					$id_cliente=$row['id_cliente'];
					$id_vendedor=$row['id_vendedor'];
					$numero_remision=$row['numero_factura'];
					$fecha_servicio=$row['fecha_factura'];
                    $medico=$row['doctor'];
					$paciente=$row['paciente'];
					$expediente=$row['expediente'];
					$cantidad=$row['cantidad'];
					$clvsi=$row['clave_hraei'];
					$mes_numero=date("m", strtotime($fecha_servicio));
					$referencia=$row['referencia'];
					$descripcion=$row['descripcion'];
					$costo=$row['precio_venta'];
					$observaciones=$row['observaciones'];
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
						<td><?php echo  $referencia ?></td>
						<td><?php echo  $descripcion ?></td>
						<td><?php echo  $cantidad ?></td>
						<td>$<?php echo number_format($costo,2,".",",")?></td>
						<?php  $subtotal=$cantidad*$costo; ?>
						<td>$ <?php echo number_format($subtotal,2,".",",")?></td>
						<td>$ <?php echo number_format($subtotal*0.16,2,".",",")?></td>
						<td>$ <?php echo number_format($subtotal*1.16,2,".",",")?></td>
						<td><?php echo  $row_venta['nombre'] ?></td>
						<td><?php echo  $paciente ?></td>
						<td><?php echo 'N/A' ?></td>
						<td><?php echo  $medico ?></td>
						<td><?php echo  $observaciones ?></td>
									
					</tr> 
					<?php $progresivo++;
						}
					?>
			  </table>
			   <script>
    var tabla = document.querySelector("#myTable");
    var dataTable = new DataTable(tabla);
    </script>
<?php
 }
				

?>