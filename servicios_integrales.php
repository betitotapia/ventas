<?php
	
	session_start();
	if (!isset($_SESSION['user_login_status']) AND $_SESSION['user_login_status'] != 1) {
        header("location: login.php");
		exit;
        }
	
	$active_servicios="active-link";
	$active_productos="";
	$active_clientes="";
	$active_usuarios="";	
	$title="SUMED";
	
	require_once ("config/db.php");//Contiene las variables de configuracion para conectar a la base de datos
	require_once ("config/conexion.php");//Contiene funcion que conecta a la base de datos

?>
<!DOCTYPE html>
<html lang="en">
  <head>
	<?php include("head.php");?>
	
  </head>
  <body>
  <?php
	include("navbar.php");
	?>  
    <div class="container-fluid">
		<div class="panel panel-info info-tab">
		<div class="panel-heading">
		    <div class="btn-group pull-right">
				<?php
			$session_id2 = $_SESSION["user_id"];
		$sql_usuario1=mysqli_query($con,"select * from users where user_id ='$session_id2'");
        $rj_usuario1=mysqli_fetch_array($sql_usuario1);
		//echo "<script>console.log('work:".$rj_usuario1['is_admin']."');</script>";	
		?>		
			<div>
				
			<?php if ($rj_usuario1['is_admin'] != 3 && $rj_usuario1['is_admin'] != 4 && $rj_usuario1['is_admin'] != 99 ){
			echo	
				"<a  href='nueva_factura_2.php' class='btn btn-info'><span class='glyphicon glyphicon-plus' ></span> Nueva Remisión de Servicios</a>";
			}?>
	</div>
				
			</div>
			<h4><i class='glyphicon glyphicon-search'></i> Buscar Remisión de Servicio Integral</h4>
			<div><i class='glyphicon glyphicon-user' ></i>
			<?php echo $rw_usuario['nombre']; ?></i></div>
		</div>
			<div class="panel-body">
			<?php
			include("modal/bloqueo_remision.php");
			?>
					<form class="service-filter" role="form" id="datos_cotizacion">
						<div class="service-filter__field">
							<label for="fecha_inicio">Fecha de inicio</label>
							<input type="date" class="form-control" id="fecha_inicio">
						</div>
						<div class="service-filter__field">
							<label for="fecha_fin">Fecha final</label>
							<input type="date" class="form-control" id="fecha_fin">
						</div>
						<div class="service-filter__actions">
							<button type="button" class="btn btn-default service-filter__btn service-filter__btn--search" onclick="buscar()">
								<span class="glyphicon glyphicon-search" aria-hidden="true"></span>
								<span>Buscar</span>
							</button>
							<button type="button" class="btn btn-success service-filter__btn service-filter__btn--download" onclick="bulkDescargarPDFs()">
								<span class="glyphicon glyphicon-download" aria-hidden="true"></span>
								<span>PDFs seleccionadas</span>
							</button>
						</div>
						<div class="service-filter__status">
							<span id="loader"></span>
							<span id="bulkProgress"></span>
						</div>
					</form>
				<div id="resultados"></div><!-- Carga los datos ajax -->
				<div class='outer_div'></div><!-- Carga los datos ajax -->
			</div>
		</div>	
		
	</div>
	
	<?php
	include("footer.php");
	?>
	<script type="text/javascript" src="js/VentanaCentrada.js"></script>
	<script type="text/javascript" src="js/servicios_integrales.js"></script>
  </body>
</html>
<script>

$( "#editar_estado" ).submit(function( event ) {
			$('#actualizar_estado').attr("disabled", true);
			
		   var parametros = $(this).serialize();
			   $.ajax({
					  type: "POST",
					  url: "ajax/editar_estado_factura.php",
					  data: parametros,
					   beforeSend: function(objeto){
						  $("#resultados_ajax3").html("Mensaje: Cargando...");
						},
					  success: function(datos){
					  $("#resultados_ajax3").html(datos);
					  $('#actualizar_estado').attr("disabled", false);
					  load(1);
					}
			  });
			  event.preventDefault();
			})

			$( "#bloqueo_estado" ).submit(function( event ) {
			$('#bloqueo_remision').attr("disabled", true);
			
		   var parametros = $(this).serialize();
			   $.ajax({
					  type: "POST",
					  url: "ajax/bloqueo_remisiones.php",
					  data: parametros,
					   beforeSend: function(objeto){
						  $("#resultados_ajax4").html("Mensaje: Cargando...");
						},
					  success: function(datos){
					  $("#resultados_ajax4").html(datos);
					  $('#bloqueo_remision').attr("disabled", false);
					  load(1);
					}
			  });
			  event.preventDefault();
			})

function obtener_datos(id){
			console.log(id);
			 var clave = $("#estado"+id).val();
			console.log(clave); 
			 $("#mod_id").val(id);
			 $("#mod_estado").val(clave);
			
		 }
		 function obtener_bloqueo(id, bloqueo){
			console.log(id);
			 var clave = (typeof bloqueo !== 'undefined') ? bloqueo : $("#estado"+id).val();
			console.log(clave); 
			 $("#mod_id").val(id);
			 $("#mod_estado").val(clave);
			
		 }
// Selección masiva (encendido/apagado del master checkbox)
function togglePickAll(master){
  const checks = document.querySelectorAll('.pick');
  checks.forEach(ch => ch.checked = master.checked);
}

// Devuelve arreglo de objetos { id_servicio, numero_servicio }
function getSeleccionadas(){
  return [...document.querySelectorAll('.pick:checked')].map(ch => ({
    id_servicio: ch.getAttribute('data-idservicio'),
    numero_servicio: ch.getAttribute('data-numeroservicio'),
  }));
}

// Opción 1: abrir N PDFs uno por uno (usa tu flujo actual VentanaCentrada)
async function bulkDescargarPDFs(){
  const sel = getSeleccionadas();
  if(!sel.length){ alert('Selecciona al menos una remisión'); return; }
  // Abre una por una (puede ser bloqueado por el navegador si son muchas ventanas)
  for(const it of sel){
    imprimir_factura(it.id_servicio, it.numero_servicio);
    await new Promise(r => setTimeout(r, 300)); // pequeño respiro
  }
}

// Opción 2: pedir al servidor un ZIP con todas las remisiones
async function bulkDescargarZIP(){
  const sel = getSeleccionadas();
  if(!sel.length){ alert('Selecciona al menos una remisión'); return; }

  const prog = document.getElementById('bulkProgress');
  prog.textContent = `Preparando ZIP para ${sel.length} remisión(es)...`;

  const resp = await fetch('./pdf/documentos/imprimir_servicios_batch.php', {
    method: 'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify({ items: sel })
  });
  if(!resp.ok){
    prog.textContent = 'Error generando ZIP';
    return;
  }
  // El endpoint devolverá el ZIP directamente (attachment)
  // Si prefieres JSON con URL, ajusta aquí.
  prog.textContent = '';
}
	</script>
