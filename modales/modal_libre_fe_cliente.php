<?php 
$codigos_postales_gt = [
    '01001' => 'Zona 1',
    '01002' => 'Zona 2',
    '01003' => 'Zona 3',
    '01004' => 'Zona 4',
    '01005' => 'Zona 5',
    '01006' => 'Zona 6',
    '01007' => 'Zona 7',
    '01008' => 'Zona 8',
    '01009' => 'Zona 9',
    '01010' => 'Zona 10',
    '01011' => 'Zona 11',
    '01012' => 'Zona 12',
    '01013' => 'Zona 13',
    '01014' => 'Zona 14',
    '01015' => 'Zona 15',
    '01016' => 'Zona 16',
    '01017' => 'Zona 17',
    '01018' => 'Zona 18',
    '01019' => 'Zona 19',
    '01021' => 'Zona 21',
    '01051' => 'Santa Catarina Pinula',
    '01052' => 'San José Pinula',
    '01053' => 'San José del Golfo',
    '01054' => 'Palencia',
    '01055' => 'Chinautla',
    '01056' => 'San Pedro Ayampuc',
    '01057' => 'Mixco',
    '01058' => 'San Pedro Sacatepéquez',
    '01059' => 'San Juan Sacatepéquez',
    '01060' => 'San Raymundo',
    '01061' => 'Chuarrancho',
    '01062' => 'Fraijanes',
    '01063' => 'Amatitlán',
    '01064' => 'Villa Nueva',
    '01065' => 'Villa Canales',
    '01066' => 'Petapa',
    '01067' => 'Canalitos, zona 21',
    '01068' => 'El Fiscal (Palencia)',
    '01069' => 'Boca del Monte (Villa Canales)',
    '01070' => 'Vuelta Grande (San Raymundo)',
    '01071' => 'Trapiche Grande (Chuarrancho)',
    '01072' => 'Santa Elena Barillas (Villa Canales)',
    '01073' => 'Puerta Parada (Santa Catarina Pinula)',
    '02000' => 'El Progreso',
    '03000' => 'Sacatepéquez',
    '04000' => 'Chimaltenango',
    '05000' => 'Escuintla',
    '06000' => 'Santa Rosa',
    '07000' => 'Sololá',
    '08000' => 'Totonicapán',
    '09000' => 'Quetzaltenango',
    '10000' => 'Suchitepéquez',
    '11000' => 'Retalhuleu',
    '12000' => 'San Marcos',
    '13000' => 'Huehuetenango',
    '14000' => 'Quiché',
    '15000' => 'Baja Verapaz',
    '16000' => 'Alta Verapaz',
    '17000' => 'Petén',
    '18000' => 'Izabal',
    '19000' => 'Zacapa',
    '20000' => 'Chiquimula',
    '21000' => 'Jalapa',
    '22000' => 'Jutiapa'
];

?>
<div id="modalClienteLibre" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"> <i class="fas fa-address-card"></i> Datos de facturacion - <b id="estado-datos-fe">[ Nuevo ]</b></h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="form-datos-fe-libre" class="row">
                    <div class="col-md-4">
                        <label for="">Tipo</label>
                        <select class="form-control select2" style="width: 100%;" name="TaxIDType">
                            <option value="NIT" selected>NIT</option>
                            <option value="CUI">CUI</option> 
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label for="">N Doc/ NIT / CUI</label>
                        <input type="number" class="form-control" name="TaxID">
                    </div>
                    <div class="col-md-6">
                        <label for="">Razón social o Nombre y Apellido  del receptor</label>
                        <input type="text" class="form-control" name="Name">
                    </div>
                    
                    <hr>
                    
                    <div class="col-md-6">
                        <label for="">Telefono</label>
                        <input type="number" class="form-control" name="Phone">
                    </div>
                    <div class="col-md-6">
                        <label for="">Email</label>
                        <input type="email" class="form-control" name="Email">
                    </div>
                    <div class="col-md-6">
                        <label for="">Pais</label>
                        <input type="text" class="form-control" readonly value="GUATEMALA">
                    </div>
                    <div class="col-md-6">
                        <label for="">Dirección</label>
                        <input type="text" class="form-control" name="Address">
                    </div>
                    <div class="col-md-6">
                        <label for="">Ciudad</label>
                        <select  class="select2" style="width: 100%;" name="City">
                            <?php foreach ($codigos_postales_gt as $key => $value) { ?>
                                <option value="<?= $key ?>"><?= $key ." - " . $value ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    
                    <input type="hidden" class="form-control" name="type" value="guardar">
                    <input type="hidden" class="form-control" name="Country" value="GT">
                    <input type="hidden" class="form-control" name="District" value="GUATEMALA">
                    <input type="hidden" class="form-control" name="State" value="GUATEMALA">
                    <input type="hidden" class="form-control" name="cliente_id" value="0">
                    <input type="hidden" class="form-control" name="id" value="0">
                    <input type="hidden" class="form-control" name="usuario_id" value="<?= $_SESSION["ID"] ?>">
                    <input type="hidden" class="form-control" name="ID_principal" value="<?= $_SESSION["ID_principal"] ?>">
                    
                </form>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"> <i class="fas fa-xmark"></i> Cerrar</button>
                <button type="button" class="btn btn-info" onclick="guardarDatosFeLibre()"><i class="fas fa-bookmark"></i> Guardar</button>
            </div>
        </div>

    </div>
</div>

<script>

    function guardarDatosFeLibre() {
        const formId = 'form-datos-fe-libre';
        const form = document.getElementById(formId);
        const formData = new FormData(form);

        $.ajax({
            type: "POST",
            url: "<?= $Base ?>fe_gt_digifact_nuc/ajax_cliente.php",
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
                $("#modalClienteLibre").modal('hide');
            }
        })
    }

    function resetForm() {
        $("#form-datos-fe-libre input, #form-datos-fe-libre select").each(function() {
            let type = $(this).attr('type');
            let name = $(this).attr('name');
            if (type != 'hidden' && name != 'cliente_id') {
                $(this).val('');
            }
        })
    }


    $("#form-datos-fe-libre").submit(function(e) {
        e.preventDefault();
        guardarDatosFeLibre();
    })

</script>
