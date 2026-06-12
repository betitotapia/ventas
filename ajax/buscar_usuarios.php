<?php


	require_once ("../config/db.php");//Contiene las variables de configuracion para conectar a la base de datos
	require_once ("../config/conexion.php");//Contiene funcion que conecta a la base de datos
	include('is_logged.php');//Archivo verifica que el usario que intenta acceder a la URL esta logueado
	$action = (isset($_REQUEST['action'])&& $_REQUEST['action'] !=NULL)?$_REQUEST['action']:'';
	if (isset($_GET['id'])){
		$user_id=intval($_GET['id']);
		$query=mysqli_query($con, "select * from users where user_id='".$user_id."'");
		$rw_user=mysqli_fetch_array($query);
		$count=$rw_user['user_id'];
		if ($user_id!=1){
			if ($delete1=mysqli_query($con,"DELETE FROM users WHERE user_id='".$user_id."'")){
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
			
		} else {
			?>
			<div class="alert alert-danger alert-dismissible" role="alert">
			  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			  <strong>Error!</strong> No se puede borrar el usuario administrador. 
			</div>
			<?php
		}
		
		
		
	}
	if($action == 'ajax'){
		$sTable = "users";
		$sql="SELECT * FROM $sTable order by user_id asc";
		$query = mysqli_query($con, $sql);
		//loop through fetched data
		if (mysqli_num_rows($query)>0){
			function nombre_tipo_usuario($tipo_usuario) {
				switch (intval($tipo_usuario)) {
					case 1:
						return "Administrador";
					case 2:
						return "Vendedor";
					case 3:
						return "Facturación";
					case 4:
						return "Almacén";
					case 99:
						return "Consulta";
					default:
						return "Sin definir";
				}
			}
			
			?>
			<div class="table-responsive">
			  <table class="table table-striped" id="usuariosTable">
				<tr  class="info">
					<th>ID</th>
					<th>Nombres</th>
					<th>Usuario</th>
					<th>Email</th>
					<th>Letra de remisiones</th>
					<th>Tipo de usuario</th>
					<th>Status</th>
					<th><span class="pull-right">Acciones</span></th>
					
				</tr>
				<?php
				while ($row=mysqli_fetch_array($query)){
						$user_id=$row['user_id'];
						$fullname=$row['nombre'];
						$user_name=$row['user_name'];
						$user_email=$row['user_email'];
						$letra=$row['letra'];
						$is_admin=$row['is_admin'];
						$status_usuario=isset($row['status']) ? intval($row['status']) : 1;
						$tipo_usuario=nombre_tipo_usuario($is_admin);
						
					?>
					<tr>
						<td class="columnas"><?php echo $user_id; ?></td>
						<td class="columnas"><?php echo $fullname; ?></td>
						<td class="columnas"><?php echo $user_name; ?></td>
						<td class="columnas"><?php echo $user_email; ?></td>
						<td class="columnas">"<?php echo $letra?>"</td>
						<td class="columnas"><?php echo $tipo_usuario; ?></td>
						<td class="columnas text-center">
							<label class="user-status-switch" title="<?php echo $status_usuario == 1 ? 'Usuario activo' : 'Usuario inactivo'; ?>">
								<input type="checkbox" <?php echo $status_usuario == 1 ? 'checked' : ''; ?> onchange="cambiar_status_usuario('<?php echo $user_id; ?>', this.checked ? 1 : 0)" <?php echo $user_id == $_SESSION['user_id'] ? 'disabled' : ''; ?>>
								<span class="user-status-slider"></span>
							</label>
							<span class="user-status-text <?php echo $status_usuario == 1 ? 'is-active' : 'is-inactive'; ?>"><?php echo $status_usuario == 1 ? 'Activo' : 'Inactivo'; ?></span>
						</td>
						
					<td ><span class="pull-right">
					<input type="hidden" value="<?php echo $row['nombre'];?>" id="nombres<?php echo $user_id;?>">
					<input type="hidden" value="<?php echo $user_name;?>" id="usuario<?php echo $user_id;?>">
					<input type="hidden" value="<?php echo $user_email;?>" id="email<?php echo $user_id;?>">
					<input type="hidden" value="<?php echo $letra;?>" id="letra<?php echo $letra;?>">
					<input type="hidden" value="<?php echo $is_admin;?>" id="tipo_usuario<?php echo $user_id;?>">
					<a href="#" class='btn btn-default' title='Editar usuario' onclick="obtener_datos('<?php echo $user_id;?>');" data-toggle="modal" data-target="#myModal2"><i class="glyphicon glyphicon-edit"></i></a> 
					<a href="#" class='btn btn-default' title='Cambiar contraseña' onclick="get_user_id('<?php echo $user_id;?>');" data-toggle="modal" data-target="#myModal3"><i class="glyphicon glyphicon-cog"></i></a>
					<a href="#" class='btn btn-default' title='Borrar usuario' onclick="eliminar('<?php echo $user_id; ?>');"><i class="glyphicon glyphicon-trash"></i> </a></span></td>
						
					</tr>
					<?php
				}
				?>
			  </table>
			  <script>
				var tablaUsuarios = document.querySelector("#usuariosTable");
				if (tablaUsuarios) {
					new DataTable(tablaUsuarios);
				}
			  </script>
			</div>
			<?php
		}
	}
?>
