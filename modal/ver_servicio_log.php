<?php
if (isset($con)) {
?>
<div class="modal fade" id="myModalLog" tabindex="-1" role="dialog" aria-labelledby="myModalLogLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLogLabel"><i class='glyphicon glyphicon-eye-open'></i> Detalle de auditoría</h4>
      </div>
      <div class="modal-body">
        <form class="form-horizontal">
          <div class="form-group">
            <label class="col-sm-3 control-label">ID log</label>
            <div class="col-sm-8">
              <input type="text" class="form-control" id="log_id" readonly>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label">Fecha / hora</label>
            <div class="col-sm-8">
              <input type="text" class="form-control" id="log_fecha" readonly>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label">Acción</label>
            <div class="col-sm-8">
              <input type="text" class="form-control" id="log_accion" readonly>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label">Usuario</label>
            <div class="col-sm-8">
              <input type="text" class="form-control" id="log_usuario" readonly>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label">ID usuario</label>
            <div class="col-sm-8">
              <input type="text" class="form-control" id="log_usuario_id" readonly>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label">Remisión / servicio</label>
            <div class="col-sm-8">
              <input type="text" class="form-control" id="log_servicio" readonly>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label">IP</label>
            <div class="col-sm-8">
              <input type="text" class="form-control" id="log_ip" readonly>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label">Detalle</label>
            <div class="col-sm-8">
              <textarea class="form-control" id="log_detalles" rows="5" readonly></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
<?php
}
?>
