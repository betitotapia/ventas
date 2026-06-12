<?php

	include('is_logged.php');//Archivo verifica que el usario que intenta acceder a la URL esta logueado
	/* Connect To Database*/
	require_once ("../config/db.php");//Contiene las variables de configuracion para conectar a la base de datos
	
	require_once ("../config/conexion.php");//Contiene funcion que conecta a la base de datos
	//Archivo de funciones PHP
	include("../funciones.php");
	$action = (isset($_REQUEST['action'])&& $_REQUEST['action'] !=NULL)?$_REQUEST['action']:'';
	if (isset($_GET['id'])){
		$id_producto=intval($_GET['id']);
		$query=mysqli_query($con, "select * from detalle_factura where id_producto ='".$id_producto."'");
		$count=mysqli_num_rows($query);
		if ($count==0){
			$sql_usuario=mysqli_query($con, "select * from inve01 where id_producto='".$id_producto."'");
			 $rw_producto=mysqli_fetch_array($sql_usuario);
		      $sku = $rw_producto['id_producto'];

			if ($delete=mysqli_query($con,"DELETE FROM inve01 WHERE id_producto ='".$sku."'")) {

						
				
			?>
			<div class="alert alert-success alert-dismissible" role="alert">
			  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			  <strong>Aviso!</strong> Datos eliminados exitosamente.
			</div>
			<?php 
		}else {
			?>
			<div class="alert alert-danger alert-dismissible" role="alert">
			  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			  <strong>Error!</strong> Lo siento algo ha salido mal intenta nuevamente.
			</div>
			<?php
			
		} 
	}else {
			?>
			<div class="alert alert-danger alert-dismissible" role="alert">
			  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			  <strong>Error!</strong> No se pudo eliminar éste  producto. Existen cotizaciones vinculadas a éste producto. 
			</div>
			<?php
		}
		
		
		}

	

	if($action == 'ajax'){
		$sTable = "inve01";
		$q = mysqli_real_escape_string($con,(strip_tags($_REQUEST['q'], ENT_QUOTES)));
		$q = trim($q);
		if (strlen($q) < 2) {
			?>
			<div class="alert alert-info" role="alert">
				Escribe al menos 2 caracteres para buscar productos.
			</div>
			<?php
			exit;
		}
		$sql="SELECT id_producto, clave, clave_alterna, descripcion, existencia
			FROM $sTable
			WHERE clave LIKE '".$q."%'
			   OR clave_alterna LIKE '".$q."%'
			   OR descripcion LIKE '%".$q."%'
			ORDER BY clave ASC
			LIMIT 200";
		//$sql="SELECT $sTable.id_producto, $sTable.clave as SKU, $sTable.clave_alterna as referencia, $sTable.descripcion as producto, ltpd01.CVE_ART, ltpd01.LOTE, ltpd01.CVE_ALM, ltpd01.CANTIDAD, almacenes01.clave as n_almacen, almacenes01.descripcion as nombre_almacen FROM $sTable INNER JOIN ltpd01 ON $sTable.clave = ltpd01.CVE_ART INNER JOIN almacenes01 ON almacenes01.clave = ltpd01.CVE_ALM $sWhere LIMIT $offset, $per_page";
		$query = mysqli_query($con, $sql);
		//loop through fetched data
		if (mysqli_num_rows($query)>0){
		$simbolo_moneda=get_row('perfil','moneda', 'id_perfil', 1);
			?>
			<div class="table-responsive">
			  <table class="table table-striped" id="productosTable">
				<tr  class="info">
					<th class="hidden-xs">Código SKU</th>
					<th>Referencia</th>
					<th>Producto</th>
					<th class='text-right'>Acciones</th>
					
				</tr>
				<?php

				while ($row=mysqli_fetch_array($query)){
						$id_producto=$row['id_producto'];
						$clave=$row['clave'];
						$referencia=$row['clave_alterna'];
						$descripcion=$row['descripcion'];
						$existencias=isset($row['existencia']) ? $row['existencia'] : 0;
						//$lote=$row['LOTE'];
						//$almacen=$row['CVE_ALM'];
						
					?>
					
					<input type="hidden" value="<?php echo $clave;?>" id="clave<?php echo $id_producto;?>">
					<input type="hidden" value="<?php echo $referencia;?>" id="referencia<?php echo $id_producto;?>">
					<input type="hidden" value="<?php echo $descripcion;?>" id="descripcion<?php echo $id_producto;?>">
					<input type="hidden" value="<?php echo $existencias;?>" id="existencias<?php echo $id_producto;?>">
					
					<!--<input type="hidden" value="<?php echo number_format($precio_producto,2,'.','');?>" id="precio_producto<?php echo $id_producto;?>">-->
					<tr>
						<td class="columnas"><?php echo $clave; ?></td>
						<td  class="columnas"><?php echo $referencia; ?></td>
						<td  class="columnas "><?php echo $descripcion; ?></td>
						
						<!--<td><?php echo $simbolo_moneda;?><span class='pull-right'><?php echo number_format($precio_producto,2);?></span></td>-->
				<?php 

					$session_id = $_SESSION["user_id"];
					$sql_usuario=mysqli_query($con,"select * from users where user_id ='$session_id'");
					$rj_usuario=mysqli_fetch_array($sql_usuario);

					if ($rj_usuario['is_admin']==1){
                          echo "		
					<td><span class='pull-right'>
					<a href='#' class='btn btn-default' title='Editar producto' onclick='obtener_datos(".$id_producto.");' data-toggle='modal' data-target='#myModal2'><i class='glyphicon glyphicon-edit'></i></a> 
					<a href='#' class='btn btn-default' title='Borrar producto' onclick='eliminar(".$id_producto.");'><i class='glyphicon glyphicon-trash'></i> </a></span></td>";
						} else {
						  echo "<td></td>";
						}?>
						
					</tr>
					<?php
				}
				?>
			  </table>
			  <script>
				var tablaProductos = document.querySelector("#productosTable");
				if (tablaProductos) {
					new DataTable(tablaProductos);
				}
			  </script>
			</div>
			<?php
		}
		else {
			?>
			<div class="alert alert-warning" role="alert">
				No se encontraron productos con esa busqueda.
			</div>
			<?php
		}
	}
?>
