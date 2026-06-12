<?php
require_once ("../config/db.php");
require_once ("../config/conexion.php");
include('is_logged.php');

$session_id = intval($_SESSION["user_id"]);
$sql_usuario = mysqli_query($con, "select is_admin from users where user_id ='$session_id'");
$rw_usuario = mysqli_fetch_array($sql_usuario);

if (intval($rw_usuario['is_admin']) !== 1) {
    http_response_code(403);
    exit;
}

$column_check = mysqli_query($con, "SHOW COLUMNS FROM users LIKE 'status'");
if (!$column_check || mysqli_num_rows($column_check) == 0) {
    ?>
    <div class="alert alert-danger alert-dismissible" role="alert">
      <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <strong>Error!</strong> Falta agregar la columna status en users. Ejecuta sql/add_users_status.sql.
    </div>
    <?php
    exit;
}

$user_id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$status = isset($_POST['status']) ? intval($_POST['status']) : 0;
$status = $status === 1 ? 1 : 0;

if ($user_id <= 0) {
    exit;
}

if ($user_id === $session_id) {
    ?>
    <div class="alert alert-danger alert-dismissible" role="alert">
      <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <strong>Error!</strong> No puedes desactivar tu propio usuario.
    </div>
    <?php
    exit;
}

$update = mysqli_query($con, "UPDATE users SET status='".$status."' WHERE user_id='".$user_id."'");
if ($update) {
    ?>
    <div class="alert alert-success alert-dismissible" role="alert">
      <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <strong>Aviso!</strong> Status actualizado correctamente.
    </div>
    <?php
} else {
    ?>
    <div class="alert alert-danger alert-dismissible" role="alert">
      <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <strong>Error!</strong> No se pudo actualizar el status. <?php echo mysqli_error($con); ?>
    </div>
    <?php
}
?>
