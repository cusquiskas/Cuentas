<form method="post" id="filtroMovimientos">
<input type="hidden" name="irA" value="ListadoMovimiento">
<p>
  <div class="input-group date" id="calculaDia">
  <input type="text" class="form-control" name="calculaDia" value="<?php echo htmlspecialchars($Buscar->getDia(), ENT_QUOTES, 'UTF-8'); ?>" onBlur="this.form.submit()">
  <span class="input-group-addon">
   <span class="glyphicon glyphicon-calendar"></span>
  </span>
 </div>
</p>

<p>Saldo real: <?php echo @number_format($Movimiento->saldoReal($Usuario->getId(), $Buscar->getDia()),2,',','.'); ?> €</p>
<p>Saldo Estimado: <?php echo @number_format($Movimiento->saldoEstimado($Usuario->getId(), $Buscar->getDia()),2,',','.'); ?> €</p>

<div class="row">
  <div class="col-xs-6">
    <div class="form-group">
      <label for="desdeInput">Desde:</label>
      <div class="input-group date" id="desde">
        <input type="text" class="form-control" id="desdeInput" name="desde" value="<?php echo htmlspecialchars($Buscar->getDesde(), ENT_QUOTES, 'UTF-8'); ?>" placeholder="DD/MM/AAAA" autocomplete="off">
        <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
      </div>
    </div>
  </div>
  <div class="col-xs-6">
    <div class="form-group">
      <label for="hastaInput">Hasta:</label>
      <div class="input-group date" id="hasta">
        <input type="text" class="form-control" id="hastaInput" name="hasta" value="<?php echo htmlspecialchars($Buscar->getHasta(), ENT_QUOTES, 'UTF-8'); ?>" placeholder="DD/MM/AAAA" autocomplete="off">
        <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
      </div>
    </div>
  </div>
</div>
<button class="btn btn-default" type="submit">Filtrar movimientos</button>

<br><br>
<h4>Acciones:</h4>
<p><button class="btn btn-default" type="button" onClick="navegarA('CreaRecordatorio',0)">Nuevo Recordatorio</button></p>
<p><button class="btn btn-default" type="button" onClick="navegarA('GestionaMovimiento',0)">Inserta Movimiento</button></p>
<p><button class="btn btn-default" type="button" onClick="navegarA('CargaMovimento',0)">Carga Automática</button></p>
</form>

<script>
$(function () {
    $('#calculaDia, #desde, #hasta').datetimepicker(_ctrlFecha);
    $("#calculaDia").on("dp.change", function() { this.closest("form").submit(); });
});
</script>
