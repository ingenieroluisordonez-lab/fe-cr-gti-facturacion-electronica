<?php
$modoFacturacion_FE = funcionMaster($_SESSION["ID_principal"], "ID_principal", "modo", "fe_gt_dignuc_config");
$modoFacturacion_FE = $modoFacturacion_FE == '1' ? "Produccion" : "Test";
?>

<div class="col-md-12">
    <label for="">Condicion de Venta</label>
    <select required name="fe_cr_gti_condicion_venta" id="fe_cr_gti_condicion_venta" class="form-control select2" style="width: 100%;">
        <option value="">Seleccione</option>
        <?php
        $QueryCondicionVenta = "SELECT * FROM fe_cr_gti_condicion_venta WHERE activo='1'";
        $ResultCondicionVenta = mysqli_query($conn3, $QueryCondicionVenta);
        if ($ResultCondicionVenta) {
            while ($RowCondicionVenta = mysqli_fetch_array($ResultCondicionVenta)) { ?>
                <option value="<?= $RowCondicionVenta["codigo"] ?>"><?= $RowCondicionVenta["condicion_venta"] ?></option>
        <?php
            }
        }
        ?>
    </select>
</div>

<div class="col-md-12">
    <h5 class="text-success text-center"><b>Facturacion Electronica: </b> Activa</h5>
    <h6 class="text-success text-center"><b>Modo: </b><?= $modoFacturacion_FE ?></h6>
</div>

<?php
if (!($_SESSION["sucursal"] > 0)) { ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Es necesario seleccionar una sucursal para poder generar una factura. Por favor seleccione una sucursal e intente de nuevo',
            showConfirmButton: true
        }).then((result) => {
            window.location.href = 'FEGT_clientes_facturar';
        })
    </script>
    <?php
} else {
    $sucursalValida = true;
    $QuerySucursal = "SELECT * FROM fe_cr_gti_sucursales WHERE sucursal_id = '{$_SESSION['sucursal']}' AND activo = '1'";
    $ResultSucursal = mysqli_query($conn3, $QuerySucursal);
    if ($ResultSucursal) {
        $numSucursales = mysqli_num_rows($ResultSucursal);
        if ($numSucursales == 0) {
            $sucursalValida = false;
        }

        $rowSucursal = mysqli_fetch_array($ResultSucursal);
        $rowsObligatorios = [
            $rowSucursal["Address"],
            $rowSucursal["Name"],
        ];

        if (in_array("", $rowsObligatorios)) {
            $sucursalValida = false;
        }
    }

    if (!$sucursalValida) { ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'La sucursal seleccionada no contiene todos los datos necesarios para poder generar una factura. Por favor verifique la informacion de la sucursal e intente de nuevo',
                showConfirmButton: true
            }).then((result) => {
                history.back();
            })
        </script>
    <?php
    }
}
