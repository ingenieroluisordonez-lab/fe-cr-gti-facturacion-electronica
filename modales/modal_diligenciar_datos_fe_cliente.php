<div id="modalDatosFE" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"> <i class="fas fa-address-card"></i> Datos de facturacion - <b id="estado-datos-fe">[ Confirmar datos de facturacion ]</b></h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="form-datos-fe" class="row">
                    <div class="col-md-4">
                        <label for="TipoIdent">Tipo <strong>*</strong></label>
                        <select class="form-control select2" style="width: 100%;" name="TipoIdent">
                            <option value="1">1 - Cédula física </option>
                            <option value="2">2 - Cédula jurídica </option>
                            <option value="3">3 - Dimex</option>
                            <option value="4">4 - Nite </option>
                            <option value="5">5 - Extranjero No  Domiciliado</option>
                            <option value="6">6 - No Contribuyente </option>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label for="Identificacion">Numero de Identificacion <strong>*</strong></label>
                        <input type="number" class="form-control" name="Identificacion">
                    </div>


                    <div class="col-md-6">
                        <label for="">Nombre <strong>*</strong></label>
                        <input type="text" class="form-control" onkeyup="document.getElementById('NombComercial').value = this.value" name="Nombre">
                    </div>
                    
                    <div class="col-md-6">
                        <label for="">Nombre Comercial <strong>*</strong></label>
                        <input type="text" class="form-control" id="NombComercial" name="NombComercial">
                    </div>
                    
                    <div class="col-md-6">
                        <label for="">Direccion</label>
                        <input type="text" class="form-control" name="Direccion">
                    </div>
                    
                    <div class="col-md-6">
                        <label for="">Provincia [Codigo]</label>
                        <input type="text" class="form-control" name="Provincia">
                    </div>
                    
                    <div class="col-md-6">
                        <label for="">Canton [Codigo]</label>
                        <input type="text" class="form-control" name="Canton">
                    </div>
                    
                    <div class="col-md-6">
                        <label for="">Distrito [Codigo]</label>
                        <input type="text" class="form-control" name="Distrito">
                    </div>
                    
                    <hr>
                    
                    <div class="col-md-6">
                        <label for="">Email <strong>*</strong> </label>
                        <input type="email" class="form-control" name="Correo">
                    </div>
                    <input type="hidden" class="form-control" name="tipo_cliente" value="0">
                    <input type="hidden" class="form-control" name="cliente_id" value="0">
                    <input type="hidden" class="form-control" name="id" value="0">
                    <input type="hidden" class="form-control" name="usuario_id" value="<?= $_SESSION["ID"] ?>">
                    <input type="hidden" class="form-control" name="ID_principal" value="<?= $_SESSION["ID_principal"] ?>">
                    <input type="hidden" class="form-control" name="type" value="guardar">
                    
                </form>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"> <i class="fas fa-xmark"></i> Cerrar</button>
                <button type="button" class="btn btn-info" onclick="guardarDatosFe()"><i class="fas fa-bookmark"></i> Guardar</button>
            </div>
        </div>

    </div>
</div>

<script>
    function modalDatoFE(client_encrypt, column_search = 'id', tipo_cliente) {
        $.ajax({
            type: "POST",
            url: "<?= $Base ?>fe_cr_gti/ajax_cliente.php",
            data: {
                type: 'obtener_id',
                tipo_cliente,
                id_encrypted: client_encrypt,
                column_search
            },
            success: function(res) {
                console.log({res});
                
                $("#modalDatosFE input[name='tipo_cliente']").val(tipo_cliente);

                const response = JSON.parse(res);
                const { data, msg, error } = response;

                if (error) {
                    console.error({error});
                    Swal.fire({
                        toast: true,
                        icon: 'error',
                        title: 'Error',
                        text: msg, 
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true,
                        position: 'top-end',
                        didOpen: (toast) => {
                            toast.addEventListener('mouseenter', Swal.stopTimer)
                            toast.addEventListener('mouseleave', Swal.resumeTimer)
                        }
                    });

                    return;
                }

                mostrarDatos(data);
                $("#modalDatosFE").modal('show');
            }
        })
    }



    function mostrarDatos(data) {
        
        // data.Phone = data.Phone.replace(/\D+/g, "");

        $("#form-datos-fe input, #form-datos-fe select").each(function() {
            let type = $(this).attr('type');
            let name = $(this).attr('name');
            let value = data[name];
            if (type != 'hidden' && value != '' && value != null && name != 'tipo_cliente') {
                $(this).val(value).change();
            }
        })
        
        $("#form-datos-fe input[name=cliente_id]").val(data.cliente_id);
        $("#form-datos-fe input[name=id]").val(data.id);
        
        if (data.id > 0) {
            $("#estado-datos-fe").html(`[ Actualizar datos de facturacion ]`);
        }else{
            $("#estado-datos-fe").html(`[ Confirmar datos de facturacion ]`);
        }

    }

    function guardarDatosFe() {
        const formId = 'form-datos-fe';
        const form = document.getElementById(formId);
        const formData = new FormData(form);

        $.ajax({
            type: "POST",
            url: "<?= $Base ?>fe_cr_gti/ajax_cliente.php",
            data: formData,
            processData: false,  // ¡Importante!
            contentType: false,  // ¡Importante!
            success: function(res) {
                const response = JSON.parse(res);
                const { data, msg, error } = response;

                Swal.fire({
                    toast: true,
                    icon: error ? 'error' : 'success',
                    title: msg,
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    position: 'top-end',
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                });

                if (error) {
                    console.error( { error } );
                    return;
                }

                resetForm();
                $("#modalDatosFE").modal('hide');
            }
        })
    }

    function resetForm() {
        $("#form-datos-fe input, #form-datos-fe select").each(function() {
            let type = $(this).attr('type');
            let name = $(this).attr('name');
            if (type != 'hidden' && name != 'cliente_id') {
                $(this).val('');
            }
        })
    }


    $("#form-datos-fe").submit(function(e) {
        e.preventDefault();
        guardarDatosFe();
    })

</script>
