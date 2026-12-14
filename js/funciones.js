function getId(o){return document.getElementById(o)}
function getForm(o){return document.forms[o]}
function oculta(o){o.style.display='none'}
function irA(d,e){e=e||"";var f=getForm('navegador');f.irA.value=d;f.extra.value=e;f.scroll.value=((typeof(document.body.scrollTop)=='undefined')?document.documentElement.scrollTop:document.body.scrollTop);f.submit()}
function navegarA(d,e){e=e||"";var f=getForm('navegador');f.irA.value=d;f.extra.value=e;f.scroll.value=((typeof(document.body.scrollTop)=='undefined')?document.documentElement.scrollTop:document.body.scrollTop);f.submit()}
function tokenCSRF(){return $('meta[name="csrf-token"]').attr('content')||''}
function muestraErrorAjax(mensaje, modal) {
    var alerta = modal ? modal.find('.modal-body') : $('#errorMovimientoAjax');
    if (modal) {
        alerta.find('.alert-ajax').remove();
        alerta.prepend('<div class="alert alert-danger alert-ajax"></div>');
        alerta = alerta.find('.alert-ajax');
    }
    alerta.text(mensaje).show();
}
function inicializaTablaMovimientos() {
    if (!$('#tablaMovimientos').length) return;
    if (!$.fn.DataTable) {
        muestraErrorAjax('No se ha podido cargar DataTables. Comprueba la conexión e inténtalo de nuevo.');
        return;
    }
    $('#tablaMovimientos').DataTable({
        order: [[1, 'desc']],
        columnDefs: [{orderable: false, targets: [0, 3]}],
        pageLength: 25,
        language: {
            search: 'Buscar:',
            lengthMenu: 'Mostrar _MENU_ movimientos',
            info: 'Mostrando _START_ a _END_ de _TOTAL_ movimientos',
            infoEmpty: 'No hay movimientos',
            zeroRecords: 'No se encontraron movimientos',
            paginate: {first: 'Primera', last: 'Última', next: 'Siguiente', previous: 'Anterior'}
        }
    });
}
function recargaMovimientos() {
    var tabla = $('#tablaMovimientos');
    $.get('ajax.php', {listado: 1})
        .done(function (html) {
            var contenedor = $('<div>').append($.parseHTML(html));
            var nuevo = contenedor.find('#contenedorMovimientos');
            if (!nuevo.length) {
                muestraErrorAjax('No se pudo actualizar el listado de movimientos.');
                return;
            }
            if ($.fn.DataTable && $.fn.DataTable.isDataTable('#tablaMovimientos')) tabla.DataTable().destroy();
            $('#contenedorMovimientos').replaceWith(nuevo);
            $('#errorMovimientoAjax').hide().text('');
            inicializaTablaMovimientos();
        })
        .fail(function () {
            muestraErrorAjax('No se pudo actualizar el listado de movimientos.');
        });
}
function enviaAccionAjax(datos, alCompletar) {
    $.ajax({
        url: 'ajax.php',
        method: 'POST',
        data: datos,
        headers: {'X-CSRF-Token': tokenCSRF()},
        dataType: 'json'
    }).done(function (respuesta) {
        if (!respuesta.ok) {
            alCompletar(respuesta, false);
            return;
        }
        alCompletar(respuesta, true);
    }).fail(function (xhr) {
        var respuesta = xhr.responseJSON || {};
        alCompletar(respuesta, false);
    });
}
$(function () {
    inicializaTablaMovimientos();

    $(document).on('click', '[data-modal-route]', function () {
        var boton = $(this);
        $.get('ajax.php', {
            modal: boton.attr('data-modal-route'),
            id: boton.attr('data-modal-id')
        }).done(function (html) {
            var contenedor = $('#modalMovimientoContainer').html(html);
            var modal = contenedor.find('.modal').first();
            if (!modal.length) {
                muestraErrorAjax('La respuesta del servidor no contiene una ventana modal.');
                return;
            }
            modal.on('hidden.bs.modal', function () { modal.remove(); });
            modal.find('.input-group.date').datetimepicker(_ctrlFecha);
            if (modal.find('[name="importe[]"]').length) {
                initImporte(parseFloat(modal.find('form').attr('data-original-amount')));
            }
            modal.modal('show');
        }).fail(function () {
            muestraErrorAjax('No se pudo abrir la ventana. Comprueba la sesión e inténtalo de nuevo.');
        });
    });

    $(document).on('click', '.ajax-modal-form [data-ajax-action]', function () {
        $(this).closest('form').find('[name="accion"]').val($(this).attr('data-ajax-action'));
    });

    $(document).on('submit', '.ajax-modal-form', function (evento) {
        evento.preventDefault();
        var formulario = $(this);
        var modal = formulario.closest('.modal');
        formulario.find(':submit').prop('disabled', true);
        enviaAccionAjax(formulario.serialize(), function (respuesta, correcto) {
            if (!correcto) {
                formulario.find(':submit').prop('disabled', false);
                muestraErrorAjax((respuesta.messages || ['No se pudo guardar el cambio.']).join(' '), modal);
                return;
            }
            modal.modal('hide');
            recargaMovimientos();
        });
    });
});
function borrarSplit(v) {
    bootbox.confirm({
        message: "¿Eliminar el Split y volver al movimiento original?",
        buttons: {
            confirm: {
                label: 'Sí',
                className: 'btn-danger'
            },
            cancel: {
                label: 'No',
                className: 'btn-default'
            }
        },
        callback: function (result) {
            if (result){
                enviaAccionAjax({accion:'BorrarSplit', mov_id:v, irA:'ListadoMovimiento'}, function (respuesta, correcto) {
                    if (correcto) {
                        recargaMovimientos();
                    } else {
                        muestraErrorAjax((respuesta.messages || ['No se pudo eliminar el split.']).join(' '));
                    }
                });
            }
        }
    });
	
}
var _ctrlFecha = {locale:'es', format:'DD/MM/YYYY'};