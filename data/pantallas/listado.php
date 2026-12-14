<?php
$data = $Movimiento->listaMovimiento($Usuario->getId(), $Buscar->getDesde(), $Buscar->getHasta());
$Eti = new Etiqueta();
$Piso = new Piso();
$Visa = new Visa();
$Visa->setUsuario($Usuario->getId());
$escapa = function ($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
};
$idsMovimiento = array();
$idsSplit = array();
foreach ($data as $reg) {
    if ((int)$reg['VISA'] === -1) $idsSplit[] = $reg['split'];
    elseif ((int)$reg['VISA'] !== 0) $idsMovimiento[] = $reg['ID'];
}
$etiquetasMovimiento = array();
foreach ($Eti->BuscaIds($Usuario->getId(), $idsMovimiento) as $etiqueta) {
    $etiquetasMovimiento[(int)$etiqueta['ref_id']][] = $etiqueta;
}
$etiquetasSplit = array();
foreach ($Eti->BuscaIdsSplit($Usuario->getId(), $idsSplit) as $etiqueta) {
    $etiquetasSplit[(int)$etiqueta['ref_id']][] = $etiqueta;
}
$pisosMovimiento = array();
foreach ($Piso->BuscaIds($Usuario->getId(), $idsMovimiento) as $piso) {
    $pisosMovimiento[(int)$piso['ref_id']][] = $piso;
}
$pisosSplit = array();
foreach ($Piso->BuscaIdsSplit($Usuario->getId(), $idsSplit) as $piso) {
    $pisosSplit[(int)$piso['ref_id']][] = $piso;
}
$recordatorioPorVisa = array();
foreach ($Visa->listado() as $visa) {
    $recordatorioPorVisa[(int)$visa['id']] = (int)$visa['d_recordatorio'];
}
?>
<div class="table-responsive" id="contenedorMovimientos">
    <table class="table table-striped table-bordered" id="tablaMovimientos">
        <thead>
            <tr>
                <th>&nbsp;</th>
                <th>Fecha</th>
                <th>Descripción</th>
                <th>Etiquetas</th>
                <th>Importe</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($data as $reg) {
                $color = '';
                $etiquetas = '&nbsp;';
                $acciones = '';
                switch ($reg['VISA']) {
                    case -1:
                        $color = 'warning';
                        $acciones = "<button type='button' class='btn btn-default btn-xs' data-modal-route='AsignaEtiquetaSplit' data-modal-id='".$escapa($reg['split'])."'><span class='glyphicon glyphicon-tags'></span></button> ";
                        $acciones .= "<button type='button' class='btn btn-default btn-xs' onClick='borrarSplit(".(int)$reg['ID'].")'><span class='glyphicon glyphicon-resize-small'></span></button>";
                        foreach ($pisosSplit[(int)$reg['split']] ?? array() as $piso) {
                            $etiquetas .= '<label class="badge">'.$escapa($piso['piso_nombre'].' - '.$piso['pro_nombre']).'</label> ';
                        }
                        foreach ($etiquetasSplit[(int)$reg['split']] ?? array() as $etiqueta) {
                            $etiquetas .= '<label class="badge">'.$escapa($etiqueta['descripcion']).'</label> ';
                        }
                        break;
                    case 0:
                        $color = 'info';
                        $acciones = "<button type='button' class='btn btn-default btn-xs' data-modal-route='CreaRecordatorio' data-modal-id='".$escapa($reg['ID'])."'><span class='glyphicon glyphicon-pencil'></span></button>";
                        break;
                    default:
                        $acciones = "<button type='button' class='btn btn-default btn-xs' data-modal-route='AsignaEtiqueta' data-modal-id='".$escapa($reg['ID'])."'><span class='glyphicon glyphicon-tags'></span></button> ";
                        $acciones .= "<button type='button' class='btn btn-default btn-xs' data-modal-route='Split' data-modal-id='".$escapa($reg['ID'])."'><span class='glyphicon glyphicon-resize-full'></span></button> ";
                        $acciones .= "<button type='button' class='btn btn-default btn-xs' data-modal-route='CambiaNombre' data-modal-id='".$escapa($reg['ID'])."'><span class='glyphicon glyphicon-text-size'></span></button>";
                        foreach ($pisosMovimiento[(int)$reg['ID']] ?? array() as $piso) {
                            $etiquetas .= '<label class="badge">'.$escapa($piso['piso_nombre'].' - '.$piso['pro_nombre']).'</label> ';
                        }
                        foreach ($etiquetasMovimiento[(int)$reg['ID']] ?? array() as $etiqueta) {
                            $etiquetas .= '<label class="badge">'.$escapa($etiqueta['descripcion']).'</label> ';
                        }
                        if (($recordatorioPorVisa[(int)$reg['VISA']] ?? 0) > 0) $color = 'success';
                }
                $fechaOrden = date('Y-m-d', strtotime($reg['FECHA_ORDEN']));
                $tipoFila = ((int)$reg['VISA'] === -1) ? 'split-'.$reg['split'] : (((int)$reg['VISA'] === 0) ? 'recordatorio-'.$reg['ID'] : 'movimiento-'.$reg['ID']);
                echo '<tr class="'.$color.'" id="'.$escapa($tipoFila).'">
                    <td>'.$acciones.'</td>
                    <td data-order="'.$escapa($fechaOrden).'">'.$escapa($reg['FECHA']).'</td>
                    <td>'.$escapa($reg['DESCRIPCION']).'</td>
                    <td>'.$etiquetas.'</td>
                    <td class="text-right" data-order="'.(float)$reg['IMPORTE'].'"><span class="'.(($reg['IMPORTE'] < 0) ? 'text-danger' : '').'">'.number_format($reg['IMPORTE'], 2, ',', '.').'€</span></td>
                </tr>';
            }
            unset($Visa, $Eti, $Piso);
            ?>
        </tbody>
    </table>
</div>
<div id="modalMovimientoContainer"></div>
<div class="alert alert-danger" id="errorMovimientoAjax" style="display:none"></div>

<?php
if ($Enlace->getEnlace() == 'AsignaEtiqueta')      { require('etiquetado.php'); }
if ($Enlace->getEnlace() == 'AsignaEtiquetaSplit') { require('etiquetado.php'); }
if ($Enlace->getEnlace() == 'CreaRecordatorio')    { require('recordatorio.php'); }
if ($Enlace->getEnlace() == 'CargaMovimento')      { require('carga.php'); }
if ($Enlace->getEnlace() == 'GestionaMovimiento')  { require('movimiento.php'); }
if ($Enlace->getEnlace() == 'CambiaNombre')        { require('renombra.php'); }
if ($Enlace->getEnlace() == 'Split')               { require('split.php'); }
?>
