<?php
		if (isset($con))
		{
			$session_user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id'] ) : 0;
			$session_user_role = 0;
			if ($session_user_id > 0) {
				$sql_user_role = mysqli_query($con, "SELECT is_admin FROM users WHERE user_id='".$session_user_id."' LIMIT 1");
				if ($sql_user_role && $row_user_role = mysqli_fetch_array($sql_user_role)) {
					$session_user_role = intval($row_user_role['is_admin']);
				}
			}
	?>
	<!-- Modal -->
	<div class="modal fade" id="myModalBloqueo" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	  <div class="modal-dialog" role="document">
		<div class="modal-content">
		  <div class="modal-header">
			<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			<h4 class="modal-title" id="myModalLabel"><i class='glyphicon glyphicon-edit'></i> Bloqueo de Remisión</h4>
		  </div>
		  <div class="modal-body">
			<form class="form-horizontal" method="post" id="bloqueo_estado" name="actualizar_estado">
			<div id="resultados_ajax4"></div>
			
			<div class="form-group">
			 <label for="" class="col-sm-3 control-label">Que quieres hacer con la remisión?</label>
		<div class="col-sm-8">
			<select class='form-control input-sm ' id="mod_estado" name="mod_estado">
				<option value="" selected >Selecciona una opción</option>
				<option value="0" >Bloquearla</option>
				<option value="1" >Desbloquearla</option>
			</select>
		</div>
        <input type="hidden" id="mod_id" name="mod_id" value="">
			  </div>
				  
				
		  </div>
		  <div class="modal-footer">
			<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
			<button type="submit" class="btn btn-primary" id="bloqueo_remision">Actualizar</button>
		  </div>
		  </form>
		</div>
	  </div>
	</div>
	<?php
		}
	?>