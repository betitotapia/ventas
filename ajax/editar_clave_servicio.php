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

$id_claves = intval($_POST["mod_id_claves"]);
$clave_hraei = mysqli_real_escape_string($con, (strip_tags($_POST["mod_clave_hraei"], ENT_QUOTES)));
$clvsi = mysqli_real_escape_string($con, (strip_tags($_POST["mod_clvsi"], ENT_QUOTES)));
$descripcion = mysqli_real_escape_string($con, (strip_tags($_POST["mod_descripcion"], ENT_QUOTES)));
$unidad = mysqli_real_escape_string($con, (strip_tags($_POST["mod_unidad"], ENT_QUOTES)));
$precio = floatval($_POST["mod_precio"]);

if ($id_claves <= 0 || $clave_hraei == "" || $clvsi == "" || $descripcion == "") {
    $errors[] = "Clave HRAEI, codigo y descripcion son obligatorios.";
} else {
    $check = mysqli_query($con, "SELECT id_claves FROM claves_servicios WHERE clvsi='".$clvsi."' AND id_claves <> '".$id_claves."' LIMIT 1");
    if (mysqli_num_rows($check) > 0) {
        $errors[] = "Ya existe otra clave con el mismo codigo.";
    } else {
        $sql = "UPDATE claves_servicios SET clave_hraei='".$clave_hraei."', clvsi='".$clvsi."', descripcion='".$descripcion."', unidad='".$unidad."', precio='".$precio."' WHERE id_claves='".$id_claves."'";
        $query = mysqli_query($con, $sql);
        if ($query) {
            $messages[] = "Clave de servicio actualizada satisfactoriamente.";
        } else {
            $errors[] = "Lo siento algo ha salido mal intenta nuevamente. ".mysqli_error($con);
        }
    }
}

if (isset($errors)) {
    ?>
    <div class="alert alert-danger" role="alert">
      <button type="button" class="close" data-dismiss="alert">&times;</button>
      <strong>Error!</strong>
      <?php foreach ($errors as $error) { echo $error; } ?>
    </div>
    <?php
}
if (isset($messages)) {
    ?>
    <div class="alert alert-success" role="alert">
      <button type="button" class="close" data-dismiss="alert">&times;</button>
      <strong>Bien hecho!</strong>
      <?php foreach ($messages as $message) { echo $message; } ?>
    </div>
    <?php
}
?>
