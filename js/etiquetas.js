function muestraDatos(o) {
 //event.stopPropagation();
 var f=getForm("frmEtiqueta");
 f.id.value=o.value;
 f.descripcion.value=o.options[o.selectedIndex].getAttribute('texto');
 if (o.options[o.selectedIndex].getAttribute('activo')=='1') {
  getId('Desactivar').style.display='inline';
  getId('Activar').style.display='none';
 } else {
  getId('Desactivar').style.display='none';
  getId('Activar').style.display='inline'; 
 }
  
}

function editaEtiquetaAutomatica(id, nombre, patron, etiqueta) {
 var f = getForm("frmEtiquetaAutomatica");
 f.elements["id"].value = id;
 f.elements["nombre"].value = nombre;
 f.elements["patron"].value = patron;
 f.elements["idetiqueta"].value = etiqueta;
}

function limpiaEtiquetaAutomatica() {
 var f = getForm("frmEtiquetaAutomatica");
 f.elements["id"].value = "";
 f.elements["nombre"].value = "";
 f.elements["patron"].value = "";
 f.elements["idetiqueta"].value = "";
}

document.addEventListener("DOMContentLoaded", function () {
 var botones = document.querySelectorAll("[data-edita-automatico]");
 for (var i = 0; i < botones.length; i++) {
  botones[i].addEventListener("click", function () {
   editaEtiquetaAutomatica(
    this.getAttribute("data-id"),
    this.getAttribute("data-nombre"),
    this.getAttribute("data-patron"),
    this.getAttribute("data-etiqueta")
   );
  });
 }
});

$(function () {
 var boton = $("#ejecutarEtiquetadoAutomatico");
 if (!boton.length) return;

 var procesados = 0;
 var asignados = 0;
 var total = 0;
 var progreso = $("#progresoEtiquetadoAutomatico");
 var estado = $("#estadoEtiquetadoAutomatico");
 var barra = progreso.find(".progress-bar");

 function muestraError(mensaje) {
  estado.text(mensaje);
  barra.removeClass("active").addClass("progress-bar-danger");
  boton.prop("disabled", false);
 }

 function procesaLote(cursor) {
  $.ajax({
   url: "ajax.php",
   method: "POST",
   data: {accion: "EjecutarEtiquetadoAutomatico", cursor: cursor},
   headers: {"X-CSRF-Token": $('meta[name="csrf-token"]').attr("content") || ""},
   dataType: "json"
  }).done(function (respuesta) {
   if (!respuesta.ok) {
    muestraError((respuesta.messages || ["No se pudo completar el proceso."]).join(" "));
    return;
   }
   procesados += respuesta.procesados;
   asignados += respuesta.asignados;
   total = respuesta.total;
   var porcentaje = total === 0 ? 100 : Math.min(100, Math.floor(procesados * 100 / total));
   barra.css("width", porcentaje + "%").attr("aria-valuenow", porcentaje).text(porcentaje + "%");
   estado.text("Revisados " + procesados + " de " + total + " movimientos; etiquetas nuevas: " + asignados + ".");

   if (respuesta.terminado) {
    estado.text("Proceso completado. Revisados " + procesados + " movimientos; etiquetas nuevas: " + asignados + ".");
    barra.removeClass("active");
    boton.prop("disabled", false);
    return;
   }
   if (respuesta.procesados === 0) {
    muestraError("El proceso se detuvo porque no avanzó al siguiente lote.");
    return;
   }
   window.setTimeout(function () { procesaLote(respuesta.cursor); }, 0);
  }).fail(function (xhr) {
   var respuesta = xhr.responseJSON || {};
   muestraError((respuesta.messages || ["No se pudo completar el proceso. Comprueba la sesión e inténtalo de nuevo."]).join(" "));
  });
 }

 boton.on("click", function () {
  if (!window.confirm("Se revisarán todos tus movimientos y se añadirán las etiquetas que coincidan con las reglas actuales. ¿Continuar?")) return;
  procesados = 0;
  asignados = 0;
  total = 0;
  barra.removeClass("progress-bar-danger").addClass("active").css("width", "0%").attr("aria-valuenow", 0).text("0%");
  estado.text("Iniciando proceso...");
  progreso.show();
  boton.prop("disabled", true);
  procesaLote(0);
 });
});