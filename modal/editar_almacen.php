<?php
		if (isset($con))
		{
	?>
	<!-- Modal -->
	<?
	require_once ("config/db.php");//Contiene las variables de configuracion para conectar a la base de datos
	require_once ("config/conexion.php");//Contiene funcion que conecta a la base de datos
	?>
	<div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	  <div class="modal-dialog" role="document">
		<div class="modal-content">
		  <div class="modal-header">
			<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			<h4 class="modal-title" id="myModalLabel"><i class='glyphicon glyphicon-edit'></i> Editar Almacen</h4>
		  </div>
		  <div class="modal-body">
			<form class="form-horizontal" method="post" id="editar_almacen" name="actualizar_almacen">
			<div id="resultados_ajax_almacen"></div>
			  
			<div class="form-group">
				<label for="clave" class="col-sm-3 control-label">Clave</label>
				<div class="col-sm-8">
				 <input type="text" class="form-control" id="mod_clave" name="mod_clave" placeholder="" required>
				</div>
			  </div>

			  <div class="form-group">
				<label for="descripcion" class="col-sm-3 control-label">Descripción</label>
				<div class="col-sm-8">
				  <input type="text" class="form-control" id="mod_descripcion" name="mod_descripcion" placeholder="Descripción o nombre del almacén" required>
				</div>
			  </div>
			  
			  
			  <div class="form-group">
				<label for="encargado" class="col-sm-3 control-label">Encargado</label>
				<div class="col-sm-8">
				<input type="text" class="form-control" id="mod_encargado" name="mod_encargado" placeholder="Encargado" >
				
				</div>
			  </div>
			  
		  </div>
		  <div class="modal-footer">
			<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
			<button type="submit" class="btn btn-primary" id="actualizar_datos">Actualizar datos</button>
		  </div>
		  </form>
		</div>
	  </div>
	</div>
	<?php
		}
	?>