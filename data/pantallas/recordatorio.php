<?php 
 $infoRecord = $Recordatorio->buscaId(array('id'=>$Enlace->getExtra(), 'usuario_id'=>$Usuario->getId()));
?>
     <div id="modalGestionRecordatorio" class="modal fade" role="dialog">
      <div class="modal-dialog">
	<div class="modal-content">
	  <div class="modal-header btn-primary">
	   <h4 class="modal-title">Gestión Recordatorio</h4>
	  </div>
	  <form role="form" method="post" class="ajax-modal-form">
	  <div class="modal-body">
	    <input type="hidden" name="id" value="<?php echo htmlspecialchars($infoRecord["id"], ENT_QUOTES, 'UTF-8'); ?>"><input type="hidden" name="sistema" value="<?php echo htmlspecialchars($infoRecord["sistema"], ENT_QUOTES, 'UTF-8'); ?>">
	    <input type="hidden" name="irA" value="ListadoMovimiento">
	    <label for="fecha">Fecha:</label>
	    <div class="input-group date" id="fecha">
	      <input type="text" class="form-control" name="fecha" required value="<?php echo htmlspecialchars($infoRecord["fecha"], ENT_QUOTES, 'UTF-8'); ?>">
	      <span class="input-group-addon">
		   <span class="glyphicon glyphicon-calendar"></span>
		  </span>
	    </div>
	    <div class="form-group">
	      <label for="descripcion">Descripción:</label>
	      <input type="text" class="form-control" name="descripcion" id="descripcion" required value="<?php echo htmlspecialchars($infoRecord["descripcion"], ENT_QUOTES, 'UTF-8'); ?>">
	    </div>
	    <div class="form-group">
	      <label for="importe">Importe:</label>
	      <input type="number" class="form-control" step="0.01" name="importe" id="importe" required value="<?php echo htmlspecialchars($infoRecord["importe"], ENT_QUOTES, 'UTF-8'); ?>">
	    </div>
	    
	  </div>
	  <div class="modal-footer">
	    <input type="hidden" name="accion" value="GuardarRecordatorio">
	    <button type="submit" class="btn btn-default" data-ajax-action="GuardarRecordatorio">Guardar</button>
	    <button type="submit" class="btn btn-default" data-ajax-action="BorrarRecordatorio" formnovalidate>Borrar</button>
	    <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
	  </div>
	 </form> 
	</div>
      </div>
    </div>
    <?php if (!isset($ajaxModal) || !$ajaxModal) { ?>
    <script>
     $("#modalGestionRecordatorio").modal();
     $('#fecha').datetimepicker(_ctrlFecha);
    </script>
    <?php } ?>


