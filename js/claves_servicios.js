$(document).ready(function(){
  load(1);
});

function load(page){
  $("#loader").fadeIn('slow');
  $.ajax({
    url:'./ajax/buscar_claves_servicios.php?action=ajax&page='+page,
    beforeSend: function(){
      $('#loader').html('<img src="./img/ajax-loader.gif"> Cargando...');
    },
    success:function(data){
      $(".outer_div").html(data).fadeIn('slow');
      $('#loader').html('');
    }
  });
}

$("#guardar_clave_servicio").submit(function(event) {
  $('#guardar_datos_clave').attr("disabled", true);
  var parametros = $(this).serialize();
  $.ajax({
    type: "POST",
    url: "ajax/nueva_clave_servicio.php",
    data: parametros,
    beforeSend: function(){
      $("#resultados_ajax_clave").html("Mensaje: Cargando...");
    },
    success: function(datos){
      $("#resultados_ajax_clave").html(datos);
      $('#guardar_datos_clave').attr("disabled", false);
      load(1);
    }
  });
  event.preventDefault();
});

$("#editar_clave_servicio").submit(function(event) {
  $('#actualizar_datos_clave').attr("disabled", true);
  var parametros = $(this).serialize();
  $.ajax({
    type: "POST",
    url: "ajax/editar_clave_servicio.php",
    data: parametros,
    beforeSend: function(){
      $("#resultados_ajax_clave2").html("Mensaje: Cargando...");
    },
    success: function(datos){
      $("#resultados_ajax_clave2").html(datos);
      $('#actualizar_datos_clave').attr("disabled", false);
      load(1);
    }
  });
  event.preventDefault();
});

function obtener_datos(id){
  $("#mod_id_claves").val(id);
  $("#mod_clave_hraei").val($("#clave_hraei"+id).val());
  $("#mod_clvsi").val($("#clvsi"+id).val());
  $("#mod_descripcion").val($("#descripcion"+id).val());
  $("#mod_unidad").val($("#unidad"+id).val());
  $("#mod_precio").val($("#precio"+id).val());
}

function eliminar(id){
  if (confirm("Realmente deseas eliminar esta clave de servicio")) {
    $.ajax({
      type: "GET",
      url: "./ajax/buscar_claves_servicios.php",
      data: "id="+id,
      beforeSend: function(){
        $("#resultados").html("Mensaje: Cargando...");
      },
      success: function(datos){
        $("#resultados").html(datos);
        load(1);
      }
    });
  }
}
