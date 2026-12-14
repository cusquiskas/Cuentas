<?php
$reg = $Movimiento->datosMovimiento($Usuario->getId(), $Enlace->getExtra());
$escapa = function ($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
};
?>
<div id="modalGestionNombre" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header btn-primary">
                <h4 class="modal-title">Nombres Alternativos</h4>
            </div>
            <form role="form" method="post" name="frmRenombra" class="ajax-modal-form">
                <input type="hidden" name="irA" value="ListadoMovimiento">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="concepto6">Descripción:</label>
                        <input type="text" class="form-control" name="concepto6" id="concepto6" required value="<?php echo $escapa($reg['concepto6']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="sel1">Lista de descripciones del banco:</label>
                        <select class="form-control" size="6" id="sel1" onClick="muestraDatos(this)" onChange="muestraDatos(this)">
                            <option><?php echo $escapa($reg['descripcion']); ?></option>
                            <option><?php echo $escapa($reg['concepto1']); ?></option>
                            <option><?php echo $escapa($reg['concepto2']); ?></option>
                            <option><?php echo $escapa($reg['concepto3']); ?></option>
                            <option><?php echo $escapa($reg['concepto4']); ?></option>
                            <option><?php echo $escapa($reg['concepto5']); ?></option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" name="movimiento" value="<?php echo $escapa($Enlace->getExtra()); ?>">
                    <input type="hidden" name="accion" value="GuardarDescripcion">
                    <button type="submit" class="btn btn-default">Guardar</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php if (!isset($ajaxModal) || !$ajaxModal) { ?>
<script>$("#modalGestionNombre").modal();</script>
<?php } ?>
