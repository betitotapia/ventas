<?php


	include('is_logged.php');//Archivo verifica que el usario que intenta acceder a la URL esta logueado
	/* Connect To Database*/
	require_once ("../config/db.php");//Contiene las variables de configuracion para conectar a la base de datos
	require_once ("../config/conexion.php");//Contiene funcion que conecta a la base de datos
	?>
	<div class="table-responsive">
			  <table class="table table-striped picker-table picker-table--products">
				<tr  class="info">
					<th>Referencia</th>
					<th >Producto</th>
					<th >Almacén</th>
					<th class='text-right size-xl'>Lote</th>
					<th class='text-right size-xl'>Caducidad</th>
					<th class='text-right'>Cantidad</th>
					<th class='text-right'>Precio</th>
					<th class='text-right'>Agregar</th>
				</tr>
	<?php
	$action = (isset($_REQUEST['action'])&& $_REQUEST['action'] !=NULL)?$_REQUEST['action']:'';
	if($action == 'ajax'){
		 if ( $_GET['q'] != "" )
		 {
		
		$q = mysqli_real_escape_string($con,(strip_tags($_REQUEST['q'], ENT_QUOTES)));
		$sql = "SELECT id_producto, clave, clave_alterna, descripcion, existencia
           FROM inve01 
           WHERE clave LIKE '%$q%' 
           OR clave_alterna LIKE '%$q%' 
           OR descripcion LIKE '%$q%'
           ORDER BY
             CASE
               WHEN clave = '$q' OR clave_alterna = '$q' THEN 0
               WHEN clave LIKE '$q%' OR clave_alterna LIKE '$q%' THEN 1
               ELSE 2
             END,
             clave ASC
           LIMIT 50";
			$query=mysqli_query($con, $sql);
			$opciones_almacen = "<option selected=\"selected\" value=\"Sin asignacion\">Sin asignación</option>";
			$sql_almacen="SELECT * FROM almacenes01 ORDER BY clave ASC";
			$query_almacen= mysqli_query($con, $sql_almacen);
			while($row_alm=mysqli_fetch_array($query_almacen))
			{
				$descripcion_almacen=$row_alm['descripcion'];
				$opciones_almacen .= "<option value='".htmlspecialchars($descripcion_almacen, ENT_QUOTES)."'>".htmlspecialchars($row_alm['clave']."--".$descripcion_almacen, ENT_QUOTES)."</option>";
			}
		

			
			?>
			
				<?php
				while ($row=mysqli_fetch_array($query)){
						$id_producto=$row['id_producto'];
						$clave=$row['clave'];
						$referencia=$row['clave_alterna'];
						$descripcion=$row['descripcion'];
						$existencias=$row['existencia'];
					?>
					<tr >
						 
						
						<td class="column-font-small picker-ref"><?php echo $referencia; ?></td>
						<td class="column-font-small picker-product-name"><?php echo $descripcion; ?></td>
						<?php
						?>
						<td class="picker-storage-cell">
						<select class="col-md-auto column-font-small picker-storage-input" id="almacen_<?php echo $id_producto; ?>">
						<!-- <option selected="selected" value="Sin Asignacion">Sin Asignación</option>						 -->
						<?php echo $opciones_almacen; ?>
								</select>
							</td>
						<td class='picker-lote-cell'>
						<div class="">
						<input type="text" class="form-control column-font-small picker-lote-input" id="lote_<?php echo $id_producto; ?>" >
						</div></td>
						<td class='size-xl col-sm-1 picker-date-cell'>
						<div class="pull-right">
						<input type="date" class="form-control column-font-small picker-date-input" id="caducidad_<?php echo $id_producto; ?>" >
						</div></td>
						<td class='col-xs-1 picker-qty-cell'>
						<div class="pull-right">
						<input type="text" class="form-control column-font-small picker-qty-input" id="cantidad_<?php echo $id_producto; ?>"  value="1" >
						</div></td>
						
						<td class='col-xs-2 picker-price-cell'><div class="pull-right">
						<input type="text" class="form-control picker-price-input" id="precio_venta_<?php echo $id_producto ;?>"  >
						<input type="hidden" class="form-control" style="text-align:right" id="referencia_<?php echo $id_producto; ?>"  value="<?php echo $referencia; ?>" >
						</div></td>
						<td class='text-center'><a class='btn btn-info picker-add-btn' href="#" onclick="agregar('<?php echo $id_producto;?>')"><i class="glyphicon glyphicon-plus"></i><span class="picker-add-text"> Agregar</span></a></td>
						
					</tr>
					<?php
				}
				?>
				<tr>
					<td colspan=5><span class="pull-right">
					</span></td>
				</tr>
			  </table>
			</div>
			<?php
		}
	 }
?>
