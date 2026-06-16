<?php
include('is_logged.php');
require_once ("../config/db.php");
require_once ("../config/conexion.php");

$id_servicio = isset($_GET['id_servicio']) ? intval($_GET['id_servicio']) : 0;
$numero_servicio = isset($_GET['numero_servicio']) ? intval($_GET['numero_servicio']) : 0;
$id_vendedor = isset($_GET['id_vendedor']) ? intval($_GET['id_vendedor']) : 0;

$action = (isset($_REQUEST['action']) && $_REQUEST['action'] != NULL) ? $_REQUEST['action'] : '';
if ($action == 'ajax') {
    $q = mysqli_real_escape_string($con, (strip_tags($_REQUEST['q'], ENT_QUOTES)));
    $q = trim($q);
    if ($q == "") {
        exit;
    }

    $opciones_procedimiento = "<option selected=\"selected\" value=\"\">Procedimiento</option><option value=\"Sin relacion\">Sin relacion</option>";
    $sql_procedimiento = "SELECT clvsi FROM detalle_servicio WHERE numero_servicio='".$numero_servicio."' AND id_vendedor='".$id_vendedor."'";
    $query_procedimiento = mysqli_query($con, $sql_procedimiento);
    while ($row_pro = mysqli_fetch_array($query_procedimiento)) {
        $clvsi = $row_pro['clvsi'];
        $opciones_procedimiento .= "<option value='".htmlspecialchars($clvsi, ENT_QUOTES)."'>".htmlspecialchars($clvsi, ENT_QUOTES)."</option>";
    }

    $opciones_almacen = "<option selected=\"selected\" value=\"Sin asignacion\">Sin asignación</option>";
    $sql_almacen = "SELECT clave, descripcion FROM almacenes01 order by clave asc";
    $query_almacen = mysqli_query($con, $sql_almacen);
    while ($row_alm = mysqli_fetch_array($query_almacen)) {
        $descripcion_almacen = $row_alm['descripcion'];
        $opciones_almacen .= "<option value='".htmlspecialchars($descripcion_almacen, ENT_QUOTES)."'>".htmlspecialchars($row_alm['clave']."--".$descripcion_almacen, ENT_QUOTES)."</option>";
    }

    $opciones_proveedor = "<option selected=\"selected\" value=\"\">Proveedor</option>";
    $query_proveedor = mysqli_query($con, "SELECT nombre FROM proveedores ORDER BY nombre ASC");
    if ($query_proveedor) {
        while ($row_proveedor = mysqli_fetch_array($query_proveedor)) {
            $nombre_proveedor = $row_proveedor['nombre'];
            $opciones_proveedor .= "<option value='".htmlspecialchars($nombre_proveedor, ENT_QUOTES)."'>".htmlspecialchars($nombre_proveedor, ENT_QUOTES)."</option>";
        }
    }

    $sql = "SELECT id_producto, clave, clave_alterna, descripcion, existencia
        FROM inve01
        WHERE clave LIKE '%$q%'
           OR clave_alterna LIKE '%$q%'
           OR descripcion LIKE '%$q%'
        ORDER BY
          CASE
            WHEN clave = '$q' OR clave_alterna = '$q' THEN 0
            WHEN clave LIKE '$q%' OR clave_alterna LIKE '$q%' THEN 1
            ELSE 2
          END,
          clave ASC
        LIMIT 50";
    $query = mysqli_query($con, $sql);

    if (mysqli_num_rows($query) > 0) {
        ?>
        <div class="table-responsive">
          <table class="table table-striped picker-table picker-table--materials">
            <tr class="info">
              <th>Procedimiento</th>
              <th>Referencia</th>
              <th>Producto</th>
              <th>Almacen</th>
              <th>Lote</th>
              <th>Cantidad</th>
              <th>Proveedor</th>
              <th>Agregar</th>
            </tr>
            <?php
            while ($row = mysqli_fetch_array($query)) {
                $id_producto = $row['id_producto'];
                $referencia = $row['clave_alterna'];
                $descripcion = $row['descripcion'];
                ?>
                <tr>
                  <td>
                    <select class="form-control picker-material-procedure" id="procedimiento_<?php echo $id_producto; ?>">
                      <?php echo $opciones_procedimiento; ?>
                    </select>
                  </td>
                  <td class="column-font-small picker-ref"><?php echo $referencia; ?></td>
                  <td class="column-font-small picker-product-name"><?php echo $descripcion; ?></td>
                  <td>
                    <select class="form-control picker-storage-input" id="almacen_<?php echo $id_producto; ?>">
                      <!-- <option selected="selected" value="Sin Asignacion">Sin asignacion</option> -->
                      <?php echo $opciones_almacen; ?>
                    </select>
                  </td>
                  <td>
                    <input type="text" class="form-control picker-lote-input" id="lote_<?php echo $id_producto; ?>">
                  </td>
                  <td>
                    <input type="text" class="form-control picker-qty-input" id="cantidad_<?php echo $id_producto; ?>" value="1">
                    <input type="hidden" class="form-control" id="referencia_<?php echo $id_producto; ?>" value="<?php echo htmlspecialchars($referencia, ENT_QUOTES); ?>">
                  </td>
                  <td>
                    <?php if ($opciones_proveedor != "<option selected=\"selected\" value=\"\">Proveedor</option>") { ?>
                      <select class="form-control picker-provider-input" id="provedor_<?php echo $id_producto; ?>">
                        <?php echo $opciones_proveedor; ?>
                      </select>
                    <?php } else { ?>
                      <input type="text" class="form-control picker-provider-input" id="provedor_<?php echo $id_producto; ?>">
                    <?php } ?>
                  </td>
                  <td class="text-center">
                    <a class="btn btn-info picker-add-btn" href="#" onclick="agregar('<?php echo $id_producto; ?>')"><i class="glyphicon glyphicon-plus"></i><span class="picker-add-text"> Agregar</span></a>
                  </td>
                </tr>
                <?php
            }
            ?>
          </table>
        </div>
        <?php
    } else {
        ?>
        <div class="alert alert-warning" role="alert">No se encontraron materiales con esa busqueda.</div>
        <?php
    }
}
?>
