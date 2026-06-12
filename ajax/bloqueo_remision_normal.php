<?php
	include('is_logged.php');//Archivo verifica que el usario que intenta acceder a la URL esta logueado
	/*Inicia validacion del lado del servidor*/
	
		/* Connect To Database*/
		require_once ("../config/db.php");//Contiene las variables de configuracion para conectar a la base de datos
		require_once ("../config/conexion.php");//Contiene funcion que conecta a la base de datos
		$session_user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
		$session_user_role = 0;
		if ($session_user_id > 0) {
			$sql_user_role = mysqli_query($con, "SELECT is_admin FROM users WHERE user_id='".$session_user_id."' LIMIT 1");
			if ($sql_user_role && $row_user_role = mysqli_fetch_array($sql_user_role)) {
				$session_user_role = intval($row_user_role['is_admin']);
			}
		}
		// escaping, additionally removing everything that could be (html/javascript-) code
		$estado_factura=intval($_POST["mod_estado"]);
		$id_factura=intval($_POST['mod_id2']);
	    echo "<script>console.log('ESTAMOS AKI:".$estado_factura." ".$id_factura."');</script>";
		$sql_estado = mysqli_query($con, "SELECT estado_factura FROM facturas WHERE id_factura='".$id_factura."' LIMIT 1");
		$row_estado = $sql_estado ? mysqli_fetch_array($sql_estado) : null;
		$estado_factura_registro = $row_estado ? intval($row_estado['estado_factura']) : 0;

		if ($estado_factura === 0 && !in_array($session_user_role, array(1, 3), true)) {
			$errors[] = "Solo admin y facturacion pueden desbloquear una remision.";
		}

		if (!isset($errors)) {
		$sql="UPDATE facturas SET bloqueo='".$estado_factura."' WHERE id_factura='".$id_factura."';";
		$query_update = mysqli_query($con,$sql);

			if ($query_update){
				$messages[] = "La remision  se ha actualizado satisfactoriamente.";
				// Registrar acción de bloqueo/desbloqueo en servicio_logs (facturas)
				$log_user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : NULL;
				$log_user_name = isset($_SESSION['user_name']) ? mysqli_real_escape_string($con, $_SESSION['user_name']) : '';
				$log_accion = ($estado_factura==1) ? 'bloquear_factura' : 'desbloquear_factura';
			$log_detalles = mysqli_real_escape_string($con, ($estado_factura==1) ? 'Factura bloqueada' : 'Factura desbloqueada');
				$log_ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
				$log_sql = "INSERT INTO servicio_logs (id_servicio, accion, user_id, user_name, detalles, ip) VALUES (NULL, '".$log_accion."', '".$log_user_id."', '".$log_user_name."', '".$log_detalles."', '".$log_ip."')";
				@mysqli_query($con, $log_sql);
			} else{
				$errors []= "Lo siento algo ha salido mal intenta nuevamente.".mysqli_error($con);
			}
		}
		
		
		if (isset($errors)){
			
			?>
			<div class="alert alert-danger" role="alert">
				<button type="button" class="close" data-dismiss="alert">&times;</button>
					<strong>Error!</strong> 
					<?php
						foreach ($errors as $error) {
								echo $error;
							}
						?>
			</div>
			<?php
			}
			if (isset($messages)){
				
				?>
				<div class="alert alert-success" role="alert">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						<strong>¡Bien hecho!</strong>
						<?php
							foreach ($messages as $message) {
									echo $message;
								}
							?>
				</div>
				<?php
			}

?>