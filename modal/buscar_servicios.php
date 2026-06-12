<?php
	error_reporting(E_ALL ^ E_NOTICE);
		if (isset($con))
		{
	?>	
			<!-- Modal -->
			<div class="modal fade bs-example-modal-lg product-picker-modal" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
			  <div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
				  <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
					<h4 class="modal-title" id="myModalLabel">Buscar Procedimientos</h4>
				  </div>
				  <div class="modal-body">
					<form class="picker-search">
					  <div class="picker-search__field">
						  <input type="text" class="form-control" id="q" placeholder="Comienza a escribir un procedimiento para buscarlo en el sistema" onkeyup="load(1)">
						</div>
						<button type="button" class="btn btn-default picker-search__button" onclick="load(1)"><span class='glyphicon glyphicon-search'></span> Buscar</button>
					</form>
					<div id="loader" style="position: absolute;	text-align: center;	top: 55px;	width: 100%;display:none;"></div><!-- Carga gif animado -->
					<div class="outer_div" ></div><!-- Datos ajax Final -->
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
