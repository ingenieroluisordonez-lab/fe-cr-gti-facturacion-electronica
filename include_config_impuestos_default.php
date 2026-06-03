<!-- <input type="hidden" name="datos_fe[Email]" value="<?= $Json_Impuestos ?>">
<?php 
$Json_Impuestos = json_decode($Json_Impuestos, true); 

$OptionsCodigoImpuesto = "";
$QueryCodigosImpuesto = "SELECT * FROM fe_cr_gti_codigos_impuesto WHERE activo = '1'";
$ResultCodigosImpuesto = mysqli_query($conn3, $QueryCodigosImpuesto);
if ($ResultCodigosImpuesto) {
    while ($rowCodigosImpuesto = mysqli_fetch_array($ResultCodigosImpuesto)) {
        $OptionsCodigoImpuesto .= '<option value="' . $rowCodigosImpuesto['codigo'] . '">' . $rowCodigosImpuesto['nombre_impuesto'] . '</option>';
    }
}

?>

<table class="table table-bordered table-xs">
    <thead>

    </thead>
</table>

<script>
    let indice = 0;
    function addRowImpuestoFE() {
        let minDate = new Date().toISOString().split('T')[0];
        let btnDelete =  indice > 0  ? `<button class="btn btn-sm btn-danger" onclick="handleDeleteRow(${indice})"><i class="fas fa-minus"></i></button>` : ``; 
        let newRow = `  <tr id="fila-impuestos-${indice}" class='filas-impuestos'>
                            <td style="width:70%">
                                <select class="select2" style="max-width: 100%; width: 100%;" name="rowsImpuestoFe[${indice}][sinvetrios_id]">
                                    <option value='0' data-precio='0'>Seleccione</option>
                                    ${OptionsCodigoImpuesto}
                                </select>
                            </td>
                            <td style="width:20%">
                                <input type="number" step="0.01" class="form-control" name="rowsImpuestoFe[${indice}][cantidad]" >
                                <input type="hidden" step="0.01" value="0" name="rowsImpuestoFe[${indice}][id]" >
                            </td>
                            <td style="width:10%">${btnDelete}</td>
                        </tr>`;

        $("#tabla-detalle").append(newRow);
        $(".select2").select2();
        indice += 1;
    }

    const handleDeleteRow = (i) => {
        $(`#fila-impuestos-${i}`).remove();
    }
</script> -->