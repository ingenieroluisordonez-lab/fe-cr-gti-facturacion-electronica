<?php
include '../header.php';
include '../menu.php';

$idOperacion = decrypt($_GET['idO']);

$QueryComprobanteFE = "SELECT * FROM fe_cr_gti_comprobantes_electronicos WHERE soperacioninv_id = '{$idOperacion}' LIMIT 1";
$ResultComprobanteFE = mysqli_query($conn3, $QueryComprobanteFE);
$RowComprobanteFe = [];
if ($ResultComprobanteFE) {
    $RowComprobanteFe = mysqli_fetch_array($ResultComprobanteFE);
}

$QuerySOperacionInv = "SELECT * FROM sOperacionInv WHERE idOperacion = '{$idOperacion}' LIMIT 1";
$ResultSOperacionInv = mysqli_query($conn3, $QuerySOperacionInv);
$RowSOperacionInv = [];
if ($ResultSOperacionInv) {
    $RowSOperacionInv = mysqli_fetch_array($ResultSOperacionInv);
}

$QuerySDetalleOper = "SELECT * FROM sDetalleOper WHERE idOperacion = '{$idOperacion}' LIMIT 1";
$ResultSDetalleOper = mysqli_query($conn3, $QuerySDetalleOper);

$urlListaComprobantes = "FECR_GTI_VerComprobantes";
if ($RowSOperacionInv["tipo"] == '3') {
    $urlListaComprobantes = "FECR_GTI_VerComprobantesCompra";
}
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper p-3">
    <div>
        <div>
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <h1>
                    Nota de crédito <b>[FE #: <?= $RowComprobanteFe["Consecutivo"] ?>]</b>
                </h1>
                <ol class="breadcrumb">
                    <li><a href="portada"><i class="fa fa-dashboard"></i> Escritorio </a></li>
                    <li><a href="<?= $urlListaComprobantes ?>"><i class="fa fa-dashboard"></i> Comprobantes Electrónicos </a></li>
                    <li><a href="#">Nota de crédito</a></li>
                </ol>
            </section>

            <!-- Main content -->
            <section class="content">
                <div>
                    <div class="col-xs-12">
                        <div class="box">
                            <div class="box-body">
                                <?php
                                if ($RowSOperacionInv["tipo"] == '3') {
                                    datosProveedorReducido($RowSOperacionInv["idEmpresa"]);
                                } else {
                                    datosPacientesReducido($RowSOperacionInv["idCliente"]);
                                }
                                ?>
                            </div>

                            <br>

                            <form action="FECR_GTI_EmitirNCND" method="POST">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th class="text-center" colspan="10">Items facturados</th>
                                        </tr>
                                        <tr>
                                            <th class="text-center">Descripción</th>
                                            <th class="text-center">Valor Base Unitario</th>
                                            <th class="text-center">Cantidad</th>
                                            <th class="text-center">Valor Base Total</th>
                                            <th class="text-center">Impuesto %</th>
                                            <th class="text-center">Impuesto Valor</th>
                                            <th class="text-center">Descuento</th>
                                            <th class="text-center">Descuento Valor</th>
                                            <th class="text-center">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if ($ResultSDetalleOper) {
                                            foreach ($ResultSDetalleOper as $index => $RowSDetalleOper) {
                                                $base               = $RowSDetalleOper["base"];
                                                $cantidad           = $RowSDetalleOper["cantidad"];
                                                $totalbase          = $RowSDetalleOper["totalbase"];
                                                $Impuesto_Numerico  = $RowSDetalleOper["Impuesto_Numerico"];
                                                $Impuesto_Textual   = $RowSDetalleOper["Impuesto_Textual"];
                                                $Descuento_Textual  = $RowSDetalleOper["Descuento_Textual"];
                                                $Descuento_Numerico = $RowSDetalleOper["Descuento_Numerico"];
                                                $Total              = $RowSDetalleOper["Total"];
                                                $idSDO              = $RowSDetalleOper["id"];
                                                ?>
                                                <tr>
                                                    <td class="text-center">
                                                        <?= $RowSDetalleOper["descripcion"] ?>
                                                        <input type="hidden" name="datos_nc[<?=$index?>][id]" value="<?=$idSDO?>">
                                                        <input type="hidden" name="datos_nc[<?=$index?>][idProducto]" value="<?=$RowSDetalleOper["idProducto"]?>">
                                                        <input type="hidden" name="datos_nc[<?=$index?>][idSDetalleOper]" value="<?=$RowSDetalleOper["id"]?>">
                                                        <input type="hidden" name="datos_nc[<?=$index?>][descripcion]" value="<?=$RowSDetalleOper["descripcion"]?>">
                                                        <input type="hidden" step="0.01" data-valuei="<?=$Impuesto_Textual?>" class="form-control" readonly name="datos_nc[<?=$index?>][Impuesto_Textual]" value="<?=$Impuesto_Textual?>">
                                                    </th>
                                                    <td class="text-center"><input required min="0" onchange="calcularCampos(<?=$index?>)" type="number" max="<?=$base?>" step="0.01" data-valuei="<?=$base?>" class="form-control" readonly name="datos_nc[<?=$index?>][base]" value="<?=$base?>"></th>
                                                    <td class="text-center"><input required min="0" onchange="calcularCampos(<?=$index?>)" type="number" step="0.01" data-valuei="<?=$cantidad?>" class="form-control" readonly name="datos_nc[<?=$index?>][cantidad]" value="<?=$cantidad?>"></th>
                                                    <td class="text-center"><input required min="0" onchange="calcularCampos(<?=$index?>)" type="number" step="0.01" data-valuei="<?=$totalbase?>" class="form-control" readonly name="datos_nc[<?=$index?>][totalbase]" value="<?=$totalbase?>"></th>
                                                    <td class="text-center"><input required min="0" onchange="calcularCampos(<?=$index?>)" type="number" step="0.01" data-valuei="<?=$Impuesto_Textual?>" class="form-control" readonly name="datos_nc[<?=$index?>][porcentajeImpuesto]" value="<?=$Impuesto_Textual?>"></th>
                                                    <td class="text-center"><input required min="0" onchange="calcularCampos(<?=$index?>)" type="number" step="0.01" data-valuei="<?=$Impuesto_Numerico?>" class="form-control" readonly name="datos_nc[<?=$index?>][Impuesto_Numerico]" value="<?=$Impuesto_Numerico?>"></th>
                                                    <td class="text-center"><input required onchange="calcularCampos(<?=$index?>)" type="text" step="0.01" data-valuei="<?=$Descuento_Textual?>" class="form-control" readonly name="datos_nc[<?=$index?>][Descuento_Textual]" value="<?=$Descuento_Textual?>"></th>
                                                    <td class="text-center"><input required min="0" onchange="calcularCampos(<?=$index?>)" type="number" step="0.01" data-valuei="<?=$Descuento_Numerico?>" class="form-control" readonly name="datos_nc[<?=$index?>][Descuento_Numerico]" value="<?=$Descuento_Numerico?>"></th>
                                                    <td class="text-center"><input required min="0" onchange="calcularCampos(<?=$index?>)" type="number" step="0.01" data-valuei="<?=$Total?>" class="form-control" readonly name="datos_nc[<?=$index?>][Total]" value="<?=$Total?>"></th>
                                                    <td class="text-center">
                                                        <input type="checkbox" name="datos_nc[<?=$index?>][check]" onchange="habilitarFila(this, <?=$index?>)" class="form-control">
                                                    </th>
                                                </tr>
                                            <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th class="text-center" colspan="10">
                                                <label for="">Motivo de Ajuste</label>
                                                <textarea name="MotivoAjuste" id="MotivoAjuste" style="height: 100px;" required class="form-control"></textarea>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th class="text-center" colspan="10">
                                                <label for="">Accion</label>
                                                <select name="AccionRef" id="AccionRef" style="width:100%" required class="form-control select2">
                                                    <option value="">Seleccione...</option>
                                                    <?php
                                                    $QueryAccionesRef = "SELECT * FROM fe_cr_gti_acciones_ref WHERE activo = 1";
                                                    $ResultAccionesRef = mysqli_query($conn3, $QueryAccionesRef) or die(mysqli_error($conn3));
                                                    if ($ResultAccionesRef) {
                                                        while ($RowAccionesRef = mysqli_fetch_array($ResultAccionesRef)) {
                                                            echo '<option value="' . $RowAccionesRef["codigo"] . '">' . $RowAccionesRef["codigo"] . ' - ' . $RowAccionesRef["accion"] . '</option>';
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th class="text-center" colspan="10">
                                                <strong class="text-info">*IMPORTANTE:* Para esta nota de crédito solo se tomaran en cuenta las filas marcadas con el checkbox de la ultima columna</strong>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th class="text-center" colspan="10">
                                                <button class="btn btn-outline-info rounded-pill btn-lg" style="width: 100%;" type="submit"> <i class="fa fa-save"></i> Guardar </button>
                                            </th>
                                        </tr>
                                    </tfoot>
                                </table>

                                <input type="hidden" name="idOperacion" value="<?=encrypt($idOperacion)?>">
                                <input type="hidden" name="type" value="<?= encrypt("NC") ?>">
                            </form>
                        </div>
                    </div>
                </div>
        </div>
    </div>
    <!-- /.col -->
</div>
<!-- /.row -->
</section>
<!-- /.content -->
</div>

<?php include("../footer.php") ?>

<script>
    function habilitarFila(checkbox, indice) {
        const nameKeys = ['base', 'Descuento_Textual', 'Total'];
        for (let index = 0; index < nameKeys.length; index++) {
            const element = nameKeys[index];
            let name  = `datos_nc[${indice}][${element}]`;
            let input = $(`input[name="${name}"]`);
            if (input) {
                let attrDataValueI = input.attr('data-valuei');
                if (checkbox.checked) {
                    input.attr('readonly', false);
                } else {
                    input.attr('readonly', true);
                    input.val(attrDataValueI);
                }
            }
        }
    }

    function calcularCampos(indice) {
        let base               = $(`input[name='datos_nc[${indice}][base]']`);
        let cantidad           = $(`input[name='datos_nc[${indice}][cantidad]']`);
        let totalbase          = $(`input[name='datos_nc[${indice}][totalbase]']`);
        let porcentajeImpuesto = $(`input[name='datos_nc[${indice}][porcentajeImpuesto]']`);
        let Impuesto_Numerico  = $(`input[name='datos_nc[${indice}][Impuesto_Numerico]']`);
        let Descuento_Textual  = $(`input[name='datos_nc[${indice}][Descuento_Textual]']`);
        let Descuento_Numerico = $(`input[name='datos_nc[${indice}][Descuento_Numerico]']`);
        let Total              = $(`input[name='datos_nc[${indice}][Total]']`);

        let nuevo_valor_totalbase = base.val() * cantidad.val();

        // Descuento admite tanto valor absoluto como porcentaje (con %)
        let descuentoValor = 0;
        let descuentoText  = Descuento_Textual.val().trim();

        if (descuentoText.includes('%')) {
            let porcentaje = parseFloat(descuentoText.replace('%', '')) || 0;
            descuentoValor = nuevo_valor_totalbase * (porcentaje / 100);
        } else if (!isNaN(descuentoText) && descuentoText !== '') {
            descuentoValor = parseFloat(descuentoText);
        }

        let nuevo_valor_totalbase_con_descuento = nuevo_valor_totalbase - descuentoValor;
        let nuevo_valor_Impuesto_Numerico       = nuevo_valor_totalbase_con_descuento * (porcentajeImpuesto.val() / 100);
        let nuevo_valor_Total                   = nuevo_valor_totalbase_con_descuento + nuevo_valor_Impuesto_Numerico;

        totalbase.val(nuevo_valor_totalbase.toFixed(2));
        Descuento_Numerico.val(descuentoValor.toFixed(2));
        Impuesto_Numerico.val(nuevo_valor_Impuesto_Numerico.toFixed(2));
        Total.val(nuevo_valor_Total.toFixed(2));
    }
</script>
