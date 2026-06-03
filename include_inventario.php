<div class="card">
    <div class="card-header" id="headingFE">
        <h5 class="mb-0">
            <button class="btn btn-link pnk-acc-btn" data-pnk-target="collapseFE" type="button">
                Detalles para facturacion
            </button>
        </h5>
    </div>
    <div id="collapseFE" class="pnk-acc-panel" style="display:none">
        <div class="card-body row">
            <div class="form-group col-md-6">
                <div align="left"> Unidad de medida</div>
                <select name="Arreglo[fe_cr_gti_unidadmedida]" style="width:100%" required id="fe_cr_gti_unidadmedida" class="form-control input-lg select2">
                    <option value="0">Seleccione</option>
                    <?php
                    $QueryUnidadesMedida = mysqli_query($conn3, "SELECT * FROM fe_cr_gti_unidades_medida WHERE activo = '1' ");
                    if ($QueryUnidadesMedida) {
                        while ($RowUnidadesMedida = mysqli_fetch_array($QueryUnidadesMedida)) {
                            $codigo = $RowUnidadesMedida['codigo'];
                            $unidad_medida = $RowUnidadesMedida['unidad_medida'];
                            $abreviatura = $RowUnidadesMedida['abreviatura'];
                            echo "<option value='$codigo'> $abreviatura | $unidad_medida </option>";
                        }
                    }
                    ?>
                </select>
            </div>
            <div class="form-group col-md-6">
                <div align="left"> Codigo de Producto <strong class="text-info">(Para FE)</strong></div>
                <select name="Arreglo[fe_cr_gti_codigoproducto]" style="width:100%" required id="fe_cr_gti_codigoproducto" class="form-control input-lg select2">
                    <option value="0">Seleccione</option>
                    <?php
                    $QueryProductosCodFe = mysqli_query($conn3, "SELECT codigo, nombre_producto FROM fe_cr_gti_codigos_producto WHERE activo = '1' LIMIT 10");
                    if ($QueryProductosCodFe) {
                        while ($RowProductoFE = mysqli_fetch_array($QueryProductosCodFe)) {
                            $codigo = $RowProductoFE['codigo'];
                            $nombre_producto = $RowProductoFE['nombre_producto'];
                            echo "<option value='$codigo'> $codigo | $nombre_producto </option>";
                        }
                    }
                    ?>
                </select>
            </div>


        </div>
    </div>
</div>