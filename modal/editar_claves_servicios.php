<?php
if (isset($con)) {
?>
<div class="modal fade" id="editarClaveServicio" tabindex="-1" role="dialog" aria-labelledby="editarClaveServicioLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="editarClaveServicioLabel"><i class="glyphicon glyphicon-edit"></i> Editar clave de servicio</h4>
      </div>
      <form class="form-horizontal" method="post" id="editar_clave_servicio" name="editar_clave_servicio">
        <div class="modal-body">
          <div id="resultados_ajax_clave2"></div>
          <input type="hidden" id="mod_id_claves" name="mod_id_claves">

          <div class="form-group">
            <label for="mod_clave_hraei" class="col-sm-3 control-label">Clave HRAEI</label>
            <div class="col-sm-8">
              <input type="text" class="form-control" id="mod_clave_hraei" name="mod_clave_hraei" placeholder="Clave HRAEI" required>
            </div>
          </div>

          <div class="form-group">
            <label for="mod_clvsi" class="col-sm-3 control-label">Codigo</label>
            <div class="col-sm-8">
              <input type="text" class="form-control" id="mod_clvsi" name="mod_clvsi" placeholder="Codigo" required>
            </div>
          </div>

          <div class="form-group">
            <label for="mod_descripcion" class="col-sm-3 control-label">Descripcion</label>
            <div class="col-sm-8">
              <textarea class="form-control" id="mod_descripcion" name="mod_descripcion" placeholder="Descripcion del procedimiento" required maxlength="480"></textarea>
            </div>
          </div>

          <div class="form-group">
            <label for="mod_unidad" class="col-sm-3 control-label">Unidad</label>
            <div class="col-sm-8">
              <input type="text" class="form-control" id="mod_unidad" name="mod_unidad" placeholder="Unidad">
            </div>
          </div>

          <div class="form-group">
            <label for="mod_precio" class="col-sm-3 control-label">Precio</label>
            <div class="col-sm-8">
              <input type="text" class="form-control" id="mod_precio" name="mod_precio" placeholder="Precio" pattern="^[0-9]+(\.[0-9]{1,2})?$" title="Ingresa solo numeros con hasta 2 decimales">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
          <button type="submit" class="btn btn-primary" id="actualizar_datos_clave">Actualizar datos</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php
}
?>
