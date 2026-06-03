<hr>
<?php 
$NameTableFE = "fe_cr_gti_impuestos";
$idImpuesto = intval($_GET["Editar"]);

$QueryImpuesto = "SELECT * FROM {$NameTableFE} WHERE siva_id = '$idImpuesto' AND activo='1' LIMIT 1";
$ResultImpuesto = mysqli_query($conn3, $QueryImpuesto);
$RowImpuesto = [];
$idImpuestoFe = 0;
if ($ResultImpuesto) {
    $RowImpuesto = mysqli_fetch_assoc($ResultImpuesto);
    $idImpuestoFe = $RowImpuesto['id'];
}


?>
<div class="col-md-12">
    <label for="">Codigo de Impuesto</label>
    <select name="datosFe[CodigoImp]" required id="CodigoImp" style="width: 100%" class="form-control select2">
        <option value="">Seleccione</option>
        <?php 
        $QueryCodigosI = "SELECT * FROM fe_cr_gti_codigos_impuesto WHERE activo='1'";
        $ResultCodigosI = mysqli_query($conn3, $QueryCodigosI);
        while ($rowCodigosI = mysqli_fetch_array($ResultCodigosI)) {
            $isSelected = ($rowCodigosI['codigo'] == $RowImpuesto['CodigoImp']) ? "selected" : "";
            echo '<option '. $isSelected .' value="' . $rowCodigosI['codigo'] . '"> Tipo ' . $rowCodigosI['codigo'] .  ' - ' . $rowCodigosI['nombre_impuesto'] . '</option>';
        }

        ?>
    </select>
</div>
<div class="col-md-6">
    <label for="">Codigo de Tarifa <small class="text-info"> Requerido si el codigo de impuesto es Tipo 1 o 7</small> </label>
    <select name="datosFe[CodigoTarifa]" required id="CodigoTarifa" style="width: 100%" class="form-control select2">
        <option value="0">Seleccione</option>
        <?php 
        $QueryCodigosI = "SELECT * FROM fe_cr_gti_codigos_tarifa WHERE activo='1'";
        $ResultCodigosI = mysqli_query($conn3, $QueryCodigosI);
        while ($rowCodigosI = mysqli_fetch_array($ResultCodigosI)) {
            $isSelected = ($rowCodigosI['codigo'] == $RowImpuesto['CodigoTarifa']) ? "selected" : "";
            echo '<option '. $isSelected .' value="' . $rowCodigosI['codigo'] . '">' . $rowCodigosI['codigo'] .  ' - ' . $rowCodigosI['nombre_tarifa'] . '</option>';
        }

        ?>
    </select>
</div>
<div class="col-md-6">
    <label for="">Factor del impuesto<small class="text-info"> Requerido si el codigo de impuesto es Tipo 8</small> </label>
    <input type="number" name="datosFe[FactorIVA]" value="<?= floatval($RowImpuesto['FactorIVA']) ?>" step="0.01" required id="FactorIVA" style="width: 100%" class="form-control">
</div>


<input type="hidden" name="datosFe[ID_principal]" value="<?= $_SESSION["ID_principal"] ?>">
<input type="hidden" name="datosFe[usuario_id]" value="<?= $_SESSION["ID"] ?>">
<input type="hidden" name="datosFe[tabla]" value="<?= $NameTableFE ?>">
<input type="hidden" name="datosFe[id]" value="<?= $idImpuestoFe ?>">
