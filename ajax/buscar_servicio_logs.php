<?php
require_once ("../config/db.php");
require_once ("../config/conexion.php");
include('is_logged.php');

$action = (isset($_REQUEST['action'])&& $_REQUEST['action'] !=NULL)?$_REQUEST['action']:'';

if($action == 'ajax'){
	$q = mysqli_real_escape_string($con,(strip_tags($_REQUEST['q'], ENT_QUOTES)));
	$aColumns = array('l.accion','l.user_name','l.detalles','l.numero_servicio','uc.letra');
	$sTable = "servicio_logs";
	$sWhere = "";
	if ($_GET['q'] != "") {
		$sWhere = "WHERE (";
		for ($i=0 ; $i<count($aColumns) ; $i++) {
			$sWhere .= $aColumns[$i]." LIKE '%".$q."%' OR ";
		}
		$sWhere = substr_replace($sWhere, "", -3);
		$sWhere .= ')';
	}
	$sWhere .= " order by l.created_at desc, l.id desc";
	include 'pagination.php';
	$page = (isset($_REQUEST['page']) && !empty($_REQUEST['page']))?$_REQUEST['page']:1;
	$per_page = 10;
	$adjacents  = 4;
	$offset = ($page - 1) * $per_page;
	$count_query = mysqli_query($con, "SELECT count(*) AS numrows FROM servicio_logs l LEFT JOIN servicios s ON s.id_servicio = l.id_servicio LEFT JOIN users uc ON uc.user_id = s.id_vendedor $sWhere");
	$row = mysqli_fetch_array($count_query);
	$numrows = $row['numrows'];
	$total_pages = ceil($numrows/$per_page);
	$reload = './servicio_logs.php';
	$sql = "SELECT l.*, s.numero_servicio AS numero_servicio_servicio, uc.letra AS letra_creador FROM servicio_logs l LEFT JOIN servicios s ON s.id_servicio = l.id_servicio LEFT JOIN users uc ON uc.user_id = s.id_vendedor $sWhere LIMIT $offset,$per_page";
	$query = mysqli_query($con, $sql);
	if ($numrows>0){
		?>
		<div class="table-responsive">
		  <table class="table table-striped">
			<tr class="info">
				<th>ID</th>
				<th>Fecha</th>
				<th>Acción</th>
				<th>Usuario</th>
				<th>Remisión</th>
				<th>Detalle</th>
				<th><span class="pull-right">Acciones</span></th>
			</tr>
			<?php while ($row=mysqli_fetch_array($query)) {
				$log_id = $row['id'];
				$numero_servicio = !empty($row['numero_servicio_servicio']) ? $row['numero_servicio_servicio'] : $row['numero_servicio'];
				$accion = $row['accion'];
				$user_id = $row['user_id'];
				$user_name = $row['user_name'];
				$letra = isset($row['letra_creador']) ? $row['letra_creador'] : '';
				$detalles = $row['detalles'];
				$ip = $row['ip'];
				$created_at = $row['created_at'];
				$remision = $numero_servicio;
				if (!empty($letra) && !empty($numero_servicio)) {
					$remision = $letra.'-'.$numero_servicio;
				}
			?>
			<input type="hidden" id="log_id_<?php echo $log_id;?>" value="<?php echo $log_id;?>">
			<input type="hidden" id="log_fecha_<?php echo $log_id;?>" value="<?php echo $created_at;?>">
			<input type="hidden" id="log_accion_<?php echo $log_id;?>" value="<?php echo $accion;?>">
			<input type="hidden" id="log_usuario_<?php echo $log_id;?>" value="<?php echo $user_name;?>">
			<input type="hidden" id="log_usuario_id_<?php echo $log_id;?>" value="<?php echo $user_id;?>">
			<input type="hidden" id="log_servicio_<?php echo $log_id;?>" value="<?php echo $remision;?>">
			<input type="hidden" id="log_ip_<?php echo $log_id;?>" value="<?php echo $ip;?>">
			<input type="hidden" id="log_detalles_<?php echo $log_id;?>" value="<?php echo htmlspecialchars($detalles, ENT_QUOTES);?>">
			<tr>
				<td><?php echo $log_id; ?></td>
				<td><?php echo $created_at; ?></td>
				<td><?php echo $accion; ?></td>
				<td><?php echo $user_name; ?></td>
				<td><?php echo $remision; ?></td>
				<td><?php echo htmlspecialchars($detalles); ?></td>
				<td><span class="pull-right"><a href="#" class="btn btn-default" title="Ver detalle" onclick="obtener_datos_log('<?php echo $log_id;?>');" data-toggle="modal" data-target="#myModalLog"><i class="glyphicon glyphicon-eye-open"></i></a></span></td>
			</tr>
			<?php } ?>
			<tr>
				<td colspan="7"><span class="pull-right"><?php echo paginate($reload, $page, $total_pages, $adjacents); ?></span></td>
			</tr>
		  </table>
		</div>
		<?php
	}
}
?>
