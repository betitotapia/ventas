<?php
	session_start();
	if (!isset($_SESSION['user_login_status']) AND $_SESSION['user_login_status'] != 1) {
        header("location: login.php");
		exit;
    }

	require_once ("config/db.php");
	require_once ("config/conexion.php");

	$active_facturas="";
	$active_productos="";
	$active_clientes="";
	$active_usuarios="";
	$active_logs="active-link";
	$title="SUMED";
?>
<!DOCTYPE html>
<html lang="en">
  <head>
	<?php include("head.php");?>
  </head>
  <body>
 	<?php include("navbar.php"); ?> 
    <div class="container-fluid">
		<div class="panel panel-info">
		<div class="panel-heading">
			<h4><i class='glyphicon glyphicon-list-alt'></i> Auditoría de remisiones</h4>
		</div>			
			<div class="panel-body">
			<?php include("modal/ver_servicio_log.php"); ?>
			<form class="form-horizontal" role="form" id="datos_logs">
				<div class="form-group row">
					<label for="q" class="col-md-2 control-label">Buscar:</label>
					<div class="col-md-6">
						<input type="text" class="form-control" id="q" placeholder="Usuario, acción, detalle o remisión" onkeyup='load(1);'>
					</div>
					<div class="col-md-3">
						<button type="button" class="btn btn-default" onclick='load(1);'>
							<span class="glyphicon glyphicon-search"></span> Buscar</button>
						<span id="loader"></span>
					</div>
				</div>
			</form>
			<div id="resultados"></div>
			<div class='outer_div'></div>
			</div>
		</div>
	</div>
	<hr>
	<?php include("footer.php"); ?>
  </body>
</html>
<script>
function load(page){
	var q = $("#q").val();
	var parametros = {action: 'ajax', page: page, q: q};
	$("#loader").html("<img src='img/ajax-loader.gif'>");
	$.ajax({
		url: 'ajax/buscar_servicio_logs.php',
		data: parametros,
		success: function(datos){
			$(".outer_div").html(datos);
			$("#loader").html("");
		}
	});
}

function obtener_datos_log(id){
	$("#log_id").val($("#log_id_"+id).val());
	$("#log_fecha").val($("#log_fecha_"+id).val());
	$("#log_accion").val($("#log_accion_"+id).val());
	$("#log_usuario").val($("#log_usuario_"+id).val());
	$("#log_usuario_id").val($("#log_usuario_id_"+id).val());
	$("#log_servicio").val($("#log_servicio_"+id).val());
	$("#log_ip").val($("#log_ip_"+id).val());
	$("#log_detalles").val($("#log_detalles_"+id).val());
}

$(document).ready(function(){
	load(1);
});
</script>
