<?php
	session_start();
	if (!isset($_SESSION['user_login_status']) AND $_SESSION['user_login_status'] != 1) {
        header("location: login.php");
		exit;
        }
	$active_concentrado="active-link";
	$active_facturas="";
	$active_servicios="";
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
		
		?>		
			<div>	
	</div>
				
			</div>
			<h4><i class='glyphicon glyphicon-search' onkeyup='load(1);'></i> Reporte Remisión</h4>
		</div>
			<div class="panel-body">
			
			
				  <div class="form-group row">
                    <div class="col-md-1" >
                        <button type="button" class="btn btn-lg btn-default" onclick='load()'>
                            <span class="glyphicon glyphicon-search"  ></span>REPORTE</button>
                        
                    </div>
                
                    <div class="col-md-2" >
                        <button type="button" class="btn btn-lg btn-success" onclick='descargar_excel_materiales();'>
                            <span class="glyphicon glyphicon-download" ></span> Descargar Excel</button>
                        <span id="loader"></span>
                    </div>
                </div>
                </div>
        
        
        
				<div id="resultados"></div><!-- Carga los datos ajax -->
				<div class='outer_div'></div><!-- Carga los datos ajax -->
			</div>
		</div>	
		
	</div>
	
	<?php
	include("footer.php");
	?>
	<script type="text/javascript" src="js/VentanaCentrada.js"></script>
	<script type="text/javascript" src="js/reportes.js"></script>
	<script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
	
  </body>
</html>
<script>
	
		 
	</script>