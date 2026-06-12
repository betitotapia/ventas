<?php
error_reporting(0);
	include('is_logged.php');//Archivo verifica que el usario que intenta acceder a la URL esta logueado
	/* Connect To Database*/
	require_once ("../config/db.php");//Contiene las variables de configuracion para conectar a la base de datos
	require_once ("../config/conexion.php");//Contiene funcion que conecta a la base de datos
	
		$usuario = $_SESSION['user_id'];
		$sql_reporte="SELECT m.numero_servicio, m.referencia, m.lote,m.id_provedor,m.cantidad,m.id_producto,m.id_vendedor,
        s.id_servicio,s.numero_servicio as folio, s.id_hospital,s.fecha_servicio, s.id_vendedor,
        i.id_producto, i.descripcion
        FROM  materiales_servicio m
        INNER JOIN servicios s ON m.numero_servicio=s.numero_servicio 
		INNER JOIN inve01 i ON m.id_producto = i.id_producto 
        where m.id_vendedor=s.id_vendedor 
        AND id_provedor!='SUMED' ORDER BY fecha_servicio DESC LIMIT 1000"; 
		
		//var_dump($sql_reporte);
		//echo "<script>console.log('fecha inicio ".$usuario."');</script>";
      
        $query_servicio=mysqli_query($con,$sql_reporte);
		//echo "<script>console.log('sql".$sql_reporte."');</script>";
			?>
			<div class="table-responsive">
			  <table class="table  table-striped" id="myTable">
				<tr  class="info">
                    <th class="">FOLIO</th>
                    <th>FECHA</th>
                    <th>TECNICO/ESPECIALISTA</th>
                    <th>REFERENCIA</th>
                    <th>LOTE</th>
                    <th>DESCRIPCION</th>
                    <th>CANTIDAD</th>
                    <th>PROVEEDOR</th>
				</tr>

				<?php
				$progresivo=1;
				while ($row=mysqli_fetch_array($query_servicio)){
					$id_cliente=$row['id_hospital'];
                    $id_servicio=$row['id_servicio'];
					$id_vendedor=$row['id_vendedor'];
					$numero_remision=$row['numero_servicio'];
                    $referencia=$row['referencia'];
                    $descripcion=$row['descripcion'];
                    $fecha_servicio=date("d/m/Y", strtotime($row['fecha_servicio']));
					//$fecha_servicio=$row['fecha_servicio'];
                    //$medico=$row['nombre_cirujano'];
					//$paciente=$row['nombre_paciente']." ".$row['paterno']." ".$row['materno'];
					//$expediente=$row['expediente'];
					$cantidad=$row['cantidad'];
					$clvsi=$row['clave_hraei'];
                    $id_producto=$row['id_producto'];   
                    //$almacen=$row['almacen'];
                    $id_provedor=$row['id_provedor'];
					$lote=$row['lote'];
					?>

				
					<tr>
						<?php $sql_letra="SELECT users.user_id, users.nombre, users.letra FROM users WHERE user_id= $id_vendedor " ;
						$query_venta=mysqli_query($con,$sql_letra);
						$row_venta=mysqli_fetch_array($query_venta);
						?>
						<td><a href=""onclick="ver_servicio(<?php echo $id_servicio.','.$numero_remision ?>)"  ><?php echo $row_venta['letra']."-".$numero_remision;  ?></a></td>
						<td><?php echo $fecha_servicio;?></td>
                        <td><?php echo $row_venta['nombre'] ?> </td>
						<td><?php echo $referencia;?></td>						<td><?php echo $lote;?></td>
						<td><?php echo substr($descripcion,0,50);?></td>
                        <td><?php echo $cantidad?></td>
                        <td><?php echo $id_provedor;?></td>
                     
						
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