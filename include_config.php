<?php
$NameTableFE = "fe_cr_gti_config";
$QueryConfigFE = "SELECT * FROM {$NameTableFE} WHERE ID_Principal = '{$_SESSION['ID_principal']}' AND activo='1'";
$ResultConfigFE = mysqli_query($conn3, $QueryConfigFE);
$RowConfigFE = [];
if ($ResultConfigFE) {
    $RowConfigFE = mysqli_fetch_array($ResultConfigFE);
}

$idConfigFe = intval($RowConfigFE["id"]);

if ($idConfigFe > 0) {
    $apiKeySecret = ocultarString($RowConfigFE["api_key"]);
    $apiUserecret = ocultarString($RowConfigFE["api_user"]);
}
?>
<div class="row">
    <div class="col-md-12 mb-2">
        <center><h3>Datos de Facturacion Electrónica - Costa Rica</h3></center>
        <center><h4><b>Proveedor: </b> GTI</h4></center>
    </div>
    <div class="col-md-6">
        <label for="">Numero de cuenta de la empresa</label>
        <input type="text" class="form-control" value="<?=$RowConfigFE["NumCuenta"]?>" <?= ($idConfigFe=='0') ? '' : 'readonly' ?> name="datos_fe[NumCuenta]">
    </div>
    <div class="col-md-6">
        <label for="">Nombre comercial</label>
        <input type="text" class="form-control" value="<?=$RowConfigFE["NombComercial"]?>" <?= ($idConfigFe=='0') ? '' : 'readonly' ?> name="datos_fe[NombComercial]">
    </div>
    <div class="col-md-6">
        <label for="">Moneda</label>
        <select class="form-control <?= $idConfigFe=='0' ? 'select2' : '' ?>" style="width: 100%;" name="datos_fe[moneda]" <?= ($idConfigFe=='0' && $RowConfigFE["moneda"] <> "") ? '' : 'readonly' ?>>
            <?php
            $WhereMoneda = $RowConfigFE["moneda"] <> "" ? " AND codigo = '{$RowConfigFE["moneda"]}'" : "";
            $QueryMonedas = "SELECT * FROM fe_cr_gti_monedas WHERE activo = '1' {$WhereMoneda}";
            $ResultMonedas = mysqli_query($conn3, $QueryMonedas);
            if ($ResultMonedas) {
                while ($rowMonedasFe = mysqli_fetch_array($ResultMonedas)) {
                    $isSelected = $rowMonedasFe['codigo'] == $RowConfigFE["moneda"] ? "selected" : "";
                    echo '<option ' . $isSelected . ' value="' . $rowMonedasFe['codigo'] . '">' . $rowMonedasFe['abreviatura'] . " - " . $rowMonedasFe['moneda'] . '</option>';
                }
            }
            ?>
        </select>
    </div>
    <div class="col-md-6">
        <label for="">Equivalencia de Moneda <small class="text-info">Solo si la moneda es diferente a colones</small></label>
        <input type="number" step="0.01" class="form-control" value="<?=$RowConfigFE["TipoCambio"]?>" <?= ($idConfigFe=='0') ? '' : 'readonly' ?> name="datos_fe[TipoCambio]">
    </div>
    <div class="col-md-6">
        <label for="">Actividad Economica</label>
        <select class="form-control <?= $idConfigFe=='0' ? 'select2' : '' ?>" style="width: 100%;" name="datos_fe[actividad_economica]" <?= ($idConfigFe=='0' && $RowConfigFE["actividad_economica"] <> "") ? '' : 'readonly' ?>>
            <?php
            $WhereActividad = $RowConfigFE["actividad_economica"] <> "" ? " AND codigo = '{$RowConfigFE["actividad_economica"]}'" : "";
            $QueryActividades = "SELECT codigo, actividad FROM fe_cr_gti_actividades_economicas WHERE activo = '1' {$WhereActividad}";
            $ResultActividades = mysqli_query($conn3, $QueryActividades);
            if ($ResultActividades) {
                while ($rowActividades = mysqli_fetch_array($ResultActividades)) {
                    $isSelected = $rowActividades['codigo'] == $RowConfigFE["actividad_economica"] ? "selected" : "";
                    echo '<option ' . $isSelected . ' value="' . $rowActividades['codigo'] . '">' . $rowActividades['codigo'] . " - " . $rowActividades['actividad'] . '</option>';
                }
            }
            ?>
        </select>
    </div>
    <div class="col-md-6">
        <label for="">Email</label>
        <input type="text" class="form-control" value="<?=$RowConfigFE["Email"]?>" <?= ($idConfigFe=='0') ? '' : 'readonly' ?> name="datos_fe[Email]">
    </div>
    <div class="col-md-6">
        <label for="">Telefono</label>
        <input type="number" class="form-control" value="<?=$RowConfigFE["Phone"]?>" <?= ($idConfigFe=='0') ? '' : 'readonly' ?> name="datos_fe[Phone]">
    </div>
    <hr>
    <div class="col-md-6">
        <label for="">Api User</label>
        <input type="text" class="form-control" value="<?=$apiUserecret?>" <?= ($idConfigFe=='0' && $RowConfigFE["api_user"] == '') ? 'name="datos_fe[api_user]"' : 'readonly' ?>>
    </div>
    <div class="col-md-6">
        <label for="">Api Key</label>
        <input type="text" class="form-control" value="<?=$apiKeySecret?>" <?= ($idConfigFe=='0' && $RowConfigFE["api_key"] == '') ? 'name="datos_fe[api_key]"' : 'readonly' ?>>
    </div>
    <div class="col-md-6">
        <label for="">Modo</label>
        <select name="datos_fe[modo]" style="width:100%" id="modo_fe" class="form-control select2">
            <option value="0" <?= $RowConfigFE["modo"] == '0' ? 'selected' : '' ?>>Test</option>
            <option value="1" <?= $RowConfigFE["modo"] == '1' ? 'selected' : '' ?>>Produccion</option>
        </select>
    </div>

    <input type="hidden" class="form-control" value="<?=$NameTableFE?>" name="table_fe">
    <input type="hidden" class="form-control" value="<?= $idConfigFe ?>" name="datos_fe[id]">
    <input type="hidden" class="form-control" value="<?=$_SESSION["ID"]?>" name="datos_fe[usuario_id]">
    <input type="hidden" class="form-control" value="<?=$_SESSION["ID_principal"]?>" name="datos_fe[ID_principal]">
</div>
