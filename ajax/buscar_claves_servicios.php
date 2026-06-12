<?php
include('is_logged.php');
require_once ("../config/db.php");
require_once ("../config/conexion.php");

$session_id = $_SESSION["user_id"];
$sql_usuario = mysqli_query($con, "select is_admin from users where user_id ='$session_id'");
$rw_usuario = mysqli_fetch_array($sql_usuario);
if (intval($rw_usuario['is_admin']) !== 1) {
    http_response_code(403);
    exit;
}

if (isset($_GET['id'])) {
    $id_claves = intval($_GET['id']);
    $query = mysqli_query($con, "select id_detalle_servicio from detalle_servicio where id_claves='".$id_claves."' limit 1");
    $count = mysqli_num_rows($query);
    if ($count == 0) {
        $delete = mysqli_query($con, "DELETE FROM claves_servicios WHERE id_claves='".$id_claves."'");
        if ($delete) {
            ?>
            <div class="alert alert-success alert-dismissible" role="alert">
              <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
              <strong>Aviso!</strong> Clave eliminada exitosamente.
            </div>
            <?php
        } else {
            ?>
            <div class="alert alert-danger alert-dismissible" role="alert">
              <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
              <strong>Error!</strong> No se pudo eliminar la clave. <?php echo mysqli_error($con); ?>
            </div>
            <?php
        }
    } else {
        ?>
        <div class="alert alert-danger alert-dismissible" role="alert">
          <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <strong>Error!</strong> No se puede eliminar esta clave porque ya fue usada en remisiones de servicio.
        </div>
        <?php
    }
}

$action = (isset($_REQUEST['action']) && $_REQUEST['action'] != NULL) ? $_REQUEST['action'] : '';
if ($action == 'ajax') {
    $sql = "SELECT id_claves, clave_hraei, clvsi, descripcion, unidad, precio FROM claves_servicios ORDER BY id_claves ASC";
    $query = mysqli_query($con, $sql);
    if (mysqli_num_rows($query) > 0) {
        ?>
        <div class="table-responsive">
          <table class="table table-striped" id="clavesServiciosTable">
            <tr class="info">
              <th>ID</th>
              <th>Clave HRAEI</th>
              <th>Codigo</th>
              <th>Descripcion</th>
              <th>Unidad</th>
              <!-- <th>Precio</th> -->
              <th class="text-right">Acciones</th>
            </tr>
            <?php
            while ($row = mysqli_fetch_array($query)) {
                $id_claves = $row['id_claves'];
                $clave_hraei = $row['clave_hraei'];
                $clvsi = $row['clvsi'];
                $descripcion = $row['descripcion'];
                $unidad = $row['unidad'];
                $precio = $row['precio'];
                ?>
                <tr>
                  <td class="columnas"><?php echo $id_claves; ?></td>
                  <td class="columnas"><?php echo $clave_hraei; ?></td>
                  <td class="columnas"><?php echo $clvsi; ?></td>
                  <td class="columnas"><?php echo $descripcion; ?></td>
                  <td class="columnas"><?php echo $unidad; ?></td>
                  <!-- <td class="columnas text-right"><?php echo number_format(floatval($precio), 2); ?></td> -->
                  <td>
                    <span class="pull-right">
                      <input type="hidden" value="<?php echo htmlspecialchars($clave_hraei, ENT_QUOTES); ?>" id="clave_hraei<?php echo $id_claves; ?>">
                      <input type="hidden" value="<?php echo htmlspecialchars($clvsi, ENT_QUOTES); ?>" id="clvsi<?php echo $id_claves; ?>">
                      <input type="hidden" value="<?php echo htmlspecialchars($descripcion, ENT_QUOTES); ?>" id="descripcion<?php echo $id_claves; ?>">
                      <input type="hidden" value="<?php echo htmlspecialchars($unidad, ENT_QUOTES); ?>" id="unidad<?php echo $id_claves; ?>">
                      <input type="hidden" value="<?php echo htmlspecialchars($precio, ENT_QUOTES); ?>" id="precio<?php echo $id_claves; ?>">
                      <a href="#" class="btn btn-default" title="Editar clave" onclick="obtener_datos('<?php echo $id_claves; ?>');" data-toggle="modal" data-target="#editarClaveServicio"><i class="glyphicon glyphicon-edit"></i></a>
                      <a href="#" class="btn btn-default" title="Borrar clave" onclick="eliminar('<?php echo $id_claves; ?>');"><i class="glyphicon glyphicon-trash"></i></a>
                    </span>
                  </td>
                </tr>
                <?php
            }
            ?>
          </table>
          <script>
            var tablaClavesServicios = document.querySelector("#clavesServiciosTable");
            if (tablaClavesServicios) {
              new DataTable(tablaClavesServicios);
            }
          </script>
        </div>
        <?php
    } else {
        ?>
        <div class="alert alert-info" role="alert">No hay claves de servicio registradas.</div>
        <?php
    }
}
?>
