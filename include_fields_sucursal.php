<div class="row">
    <div class="col-md-6">
        <label for="">Codigo de Sucursal</label>
        <input type="text" class="form-control input-lg" name="datos_fe[codigo]" value="<?=$RowSucursalFE["codigo"]?>" id="codigo" required>
    </div>
    <div class="col-md-6">
        <label for="">Codigo de Terminal</label>
        <input type="text" class="form-control input-lg" name="datos_fe[codigo_terminal]" value="<?=$RowSucursalFE["codigo"]?>" id="codigo" required>
    </div>

    <input type="hidden" class="form-control input-lg" name="datos_fe[id]" value="<?=$RowSucursalFE["id"]?>" id="id_fe" required>
    <input type="hidden" class="form-control" value="<?=$fe_prefijo_tablas?>_sucursales" name="table_fe_sucursal">
    <input type="hidden" class="form-control" value="<?= $_SESSION["ID_principal"] ?>" name="datos_fe[ID_principal]" >
    <input type="hidden" class="form-control" value="<?= $_SESSION["ID"] ?>" name="datos_fe[usuario_id]" >
</div>
