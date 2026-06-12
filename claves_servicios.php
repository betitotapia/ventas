<?php
session_start();
if (!isset($_SESSION['user_login_status']) AND $_SESSION['user_login_status'] != 1) {
    header("location: login.php");
    exit;
}

require_once ("config/db.php");
require_once ("config/conexion.php");

$session_id = $_SESSION["user_id"];
$sql_usuario = mysqli_query($con, "select * from users where user_id ='$session_id'");
$rw_usuario = mysqli_fetch_array($sql_usuario);
if (intval($rw_usuario['is_admin']) !== 1) {
    header("location: facturas.php");
    exit;
}

$active_facturas="";
$active_servicios="";
$active_productos="";
$active_clientes="";
$active_usuarios="";
$active_claves="active-link";
$title="SUMED";
?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <?php include("head.php");?>
  </head>
  <body>
    <?php include("navbar.php");?>
    <div class="container-fluid">
      <div class="panel panel-info">
        <div class="panel-heading">
          <div class="btn-group pull-right">
            <button type="button" class="btn btn-info" data-toggle="modal" data-target="#nuevaClaveServicio">
              <span class="glyphicon glyphicon-plus"></span> Nueva clave
            </button>
          </div>
          <h4><i class="glyphicon glyphicon-search"></i> Claves de servicio</h4>
        </div>
        <div class="panel-body">
          <?php
          include("modal/registro_claves_servicios.php");
          include("modal/editar_claves_servicios.php");
          ?>
          <div id="resultados"></div>
          <div class="outer_div"></div>
        </div>
      </div>
    </div>
    <hr>
    <?php include("footer.php");?>
    <script type="text/javascript" src="js/claves_servicios.js"></script>
  </body>
</html>
