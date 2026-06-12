<?php
if (isset($con)) {
?>
<div class="modal fade" id="nuevaClaveServicio" tabindex="-1" role="dialog" aria-labelledby="nuevaClaveServicioLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="nuevaClaveServicioLabel"><i class="glyphicon glyphicon-edit"></i> Agregar clave de servicio</h4>
      </div>
      <form class="form-horizontal" method="post" id="guardar_clave_servicio" name="guardar_clave_servicio">
        <div class="modal-body">
          <div id="resultados_ajax_clave"></div>

          <div class="form-group">
            <label for="clave_hraei" class="col-sm-3 control-label">Clave HRAEI</label>
            <div class="col-sm-8">
              <input type="text" class="form-control" id="clave_hraei" name="clave_hraei" placeholder="Clave HRAEI" required>
            </div>
          </div>

          <div class="form-group">
            <label for="clvsi" class="col-sm-3 control-label">Codigo</label>
            <div class="col-sm-8">
              <input type="text" class="form-control" id="clvsi" name="clvsi" placeholder="Codigo" required>
            </div>
          </div>

          <div class="form-group">
            <label for="descripcion" class="col-sm-3 control-label">Descripcion</label>
            <div class="col-sm-8">
              <textarea class="form-control" id="descripcion" name="descripcion" placeholder="Descripcion del procedimiento" required maxlength="480"></textarea>
            </div>
          </div>

          <div class="form-group">
            <label for="unidad" class="col-sm-3 control-label">Unidad</label>
            <div class="col-sm-8">
              <input type="text" class="form-control" id="unidad" name="unidad" placeholder="Unidad">
            </div>
          </div>

          <div class="form-group">
            <label for="precio" class="col-sm-3 control-label">Precio</label>
            <div class="col-sm-8">
              <input type="text" class="form-control" id="precio" name="precio" placeholder="Precio" pattern="^[0-9]+(\.[0-9]{1,2})?$" title="Ingresa solo numeros con hasta 2 decimales">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
          <button type="submit" class="btn btn-primary" id="guardar_datos_clave">Guardar datos</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php
}
?>
