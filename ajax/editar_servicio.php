<?php
	include('is_logged.php');//Archivo verifica que el usario que intenta acceder a la URL esta logueadov
	/*Inicia validacion del lado del servidor*/
	
			
		/* Connect To Database*/
		require_once ("../config/db.php");//Contiene las variables de configuracion para conectar a la base de datos
		require_once ("../config/conexion.php");//Contiene funcion que conecta a la base de datos
		// escaping, additionally removing everything that could be (html/javascript-) code
		
		$id_cliente=intval($_POST['id_cliente']);
		$id_servicio=($_POST['id_servicio']);
		$id_vendedor=intval($_POST['id_vendedor']);
		$derechoh=intval($_POST['derechoh']);
		$fecha_cirugia=($_POST['fecha_cirugia']);
		$paterno=($_POST['paterno']);
		$materno=($_POST['materno']);
		$nombre_paciente=($_POST['nombre_paciente']);
		$fecha_nacimiento=($_POST['fecha_nacimiento']);
	    $expediente=($_POST['expediente']);
		$sexo=intval($_POST['sexo']);
		$edad=($_POST['edad']);
		$sala=($_POST['sala']);
		$h_inicio=($_POST['h_inicio']);
		$h_termino=($_POST['h_termino']);
		$turno=($_POST['turno']);
		$diagnostico=($_POST['diagnostico']);
		$nombre_cirugia=($_POST['nombre_cirugia']);
		$nombre_cirujano=($_POST['nombre_cirujano']);
		$contrato=($_POST['contrato']);
		$cie=($_POST['cie']);
		$curp=($_POST['curp']);

		//$letra_ventas=$("#letra_ventas").val();
	    //$diagnostico=$("#diagnostico").val();s
	    //echo "<script>console.log('work:".$id_factura." ".$id_cliente." ".$id_vendedor." ".$compra."".$cotizacion."".$doctor."".$paciente."');</script>";
		echo "<script>console.log('".$id_vendedor."')</script>";
		
		// Obtener valores anteriores para auditoría
		$sql_anterior = mysqli_query($con, "SELECT * FROM servicios WHERE id_servicio='".$id_servicio."' and id_vendedor='".$id_vendedor."'");
		$rw_anterior = mysqli_fetch_array($sql_anterior);
		
		// Array de campos a comparar
		$campos_audit = array(
			array('db' => 'paterno', 'post' => 'paterno', 'label' => 'Apellido paterno'),
			array('db' => 'materno', 'post' => 'materno', 'label' => 'Apellido materno'),
			array('db' => 'nombre_paciente', 'post' => 'nombre_paciente', 'label' => 'Nombre del paciente'),
			array('db' => 'fecha_nacimiento', 'post' => 'fecha_nacimiento', 'label' => 'Fecha de nacimiento'),
			array('db' => 'expediente', 'post' => 'expediente', 'label' => 'Expediente'),
			array('db' => 'sexo', 'post' => 'sexo', 'label' => 'Sexo'),
			array('db' => 'edad', 'post' => 'edad', 'label' => 'Edad'),
			array('db' => 'sala', 'post' => 'sala', 'label' => 'Sala'),
			array('db' => 'hora_inicio', 'post' => 'h_inicio', 'label' => 'Hora inicio'),
			array('db' => 'hora_termino', 'post' => 'h_termino', 'label' => 'Hora termino'),
			array('db' => 'turno', 'post' => 'turno', 'label' => 'Turno'),
			array('db' => 'diagnostico', 'post' => 'diagnostico', 'label' => 'Diagnostico'),
			array('db' => 'nombre_cirugia', 'post' => 'nombre_cirugia', 'label' => 'Nombre de la cirugia'),
			array('db' => 'nombre_cirujano', 'post' => 'nombre_cirujano', 'label' => 'Nombre del cirujano'),
			array('db' => 'contrato', 'post' => 'contrato', 'label' => 'Contrato'),
			array('db' => 'cie', 'post' => 'cie', 'label' => 'CIE'),
			array('db' => 'curp', 'post' => 'curp', 'label' => 'CURP'),
			array('db' => 'fecha_cirugia', 'post' => 'fecha_cirugia', 'label' => 'Fecha de cirugia'),
			array('db' => 'derecho_habiente', 'post' => 'derechoh', 'label' => 'Derecho habiente')
		);
		
		// Construir detalle de cambios
		$cambios = array();
		foreach ($campos_audit as $campo) {
			$campo_db = $campo['db'];
			$campo_post = $campo['post'];
			$etiqueta = $campo['label'];
			$var_post = isset($$campo_post) ? $$campo_post : '';
			$valor_anterior = isset($rw_anterior[$campo_db]) ? $rw_anterior[$campo_db] : '';
			
			if ($var_post != $valor_anterior) {
				$cambios[] = $etiqueta . ': "' . $valor_anterior . '" → "' . $var_post . '"';
			}
		}
		
		$sql="UPDATE servicios SET id_servicio ='".$id_servicio."', id_hospital='".$id_cliente."',id_vendedor='".$id_vendedor."',
		derecho_habiente='".$derechoh."',fecha_cirugia='".$fecha_cirugia."',paterno='".$paterno."',
		materno='".$materno."',nombre_paciente='".$nombre_paciente."',fecha_nacimiento='".$fecha_nacimiento."', expediente='".$expediente."',
		sexo='".$sexo."', edad='".$edad."', sala='".$sala."', hora_inicio='".$h_inicio."', hora_termino='".$h_termino."', turno='".$turno."',
		diagnostico='".$diagnostico."',nombre_cirugia='".$nombre_cirugia."', nombre_cirujano='".$nombre_cirujano."', contrato='".$contrato."', cie='".$cie."', curp='".$curp."'   WHERE id_servicio='".$id_servicio."' and id_vendedor='".$id_vendedor."'";
		$query_update = mysqli_query($con,$sql);

			if ($query_update){
				$sql_servicio_log = mysqli_query($con, "SELECT numero_servicio FROM servicios WHERE id_servicio='".$id_servicio."'");
				$rw_servicio_log = mysqli_fetch_array($sql_servicio_log);
				$numero_servicio_log = isset($rw_servicio_log['numero_servicio']) ? $rw_servicio_log['numero_servicio'] : $id_servicio;
				$messages[] = "Remisión actualizada satisfactoriamente.";
				// Registrar acción en servicio_logs
				$log_user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : NULL;
				$log_user_name = isset($_SESSION['user_name']) ? mysqli_real_escape_string($con, $_SESSION['user_name']) : '';
				$log_accion = 'editar_servicio';
				$log_detalles = !empty($cambios) ? mysqli_real_escape_string($con, implode(' | ', $cambios)) : 'Sin cambios registrados';
				$log_ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
				$log_sql = "INSERT INTO servicio_logs (id_servicio, numero_servicio, accion, user_id, user_name, detalles, ip) VALUES ('".$id_servicio."', '".$numero_servicio_log."', '".$log_accion."', '".$log_user_id."', '".$log_user_name."', '".$log_detalles."', '".$log_ip."')";
				@mysqli_query($con, $log_sql);
			} else{
				$errors []= "Lo siento algo ha salido mal intenta nuevamente.".mysqli_error($con);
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