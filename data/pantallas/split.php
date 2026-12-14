<?php $reg = $Movimiento->datosMovimiento($Usuario->getId(), $Enlace->getExtra()); ?>
  <div id="modalGestionSplit" class="modal" role="dialog">
   <div class="modal-dialog">
	<div class="modal-content">
	  <div class="modal-header btn-primary">
	   <h4 class="modal-title">Split del Movimiento</h4>
	  </div>
	  <form role="form" name="frmSplitMovimiento" method="post" class="ajax-modal-form" data-original-amount="<?php echo htmlspecialchars($reg["importe"], ENT_QUOTES, 'UTF-8'); ?>">
	  <div class="modal-body" id="cuerpo_formulario">
	    <div class="row">
	      <div class="col-sm-1">
	       <label>&nbsp;</label>
	      </div>
	      <div class="col-sm-8">
	       <div class="form-group">
	      <label for="descripcion">Descripción:</label>
	      <input type="text" class="form-control" name="descripcion[]" required value="<?php echo htmlspecialchars($reg["descripcion"], ENT_QUOTES, 'UTF-8'); ?>">
	    </div>
	      </div>
	      <div class="col-sm-3">
	       <div class="form-group">
		<label for="importe">Importe:</label>
		<input class="form-control dissabled" name="importe[]" type="number" step="0.01" readonly value="<?php echo htmlspecialchars($reg["importe"], ENT_QUOTES, 'UTF-8'); ?>">
	       </div>
	      </div>
	   </div>
	   <?php if (!isset($ajaxModal) || !$ajaxModal) { ?>
	   <script>
	      $("#modalGestionSplit").modal();
	      initImporte(<?php echo $reg["importe"];?>);
	   </script>
	   <?php } ?>
	   <div class="row">
	      <div class="col-sm-1">
	       <div class="form-group">
	       <label>&nbsp;</label>
	       <button onClick="clonar()" type="button" class="glyphicon glyphicon-plus"></button>
	       </div>
	      </div>
	      <div class="col-sm-8">
	       <div class="form-group">
	      <label for="descripcion">Descripción:</label>
	      <input type="text" class="form-control" name="descripcion[]" value="">
	    </div>
	      </div>
	      <div class="col-sm-3">
	       <div class="form-group">
		<label for="importe">Importe:</label>
		<input class="form-control" name="importe[]" type="number" step="0.01" onChange="recalculaForm()">
	       </div>
	      </div>
	   </div> 
	  </div>
	  <div class="modal-footer">
	    <input type="hidden" name="accion" value="GuardarSplit">
	    <input type="hidden" name="irA" value="ListadoMovimiento">
	    <input type="hidden" name="mov_id" value="<?php echo $Enlace->getExtra();?>">
	    <input type="hidden" name="fecha" value="<?php echo htmlspecialchars($reg["fecha"], ENT_QUOTES, 'UTF-8'); ?>">
	    <button type="submit" class="btn btn-default" data-ajax-action="GuardarSplit">Guardar</button>
	    <button type="submit" class="btn btn-default" data-ajax-action="BorrarSplit" formnovalidate>Borrar</button>
	    <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
	  </div>
	 </form> 
	</div>
   </div>
  </div>
