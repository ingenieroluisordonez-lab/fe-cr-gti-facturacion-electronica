<!-- Left side column. contains the logo and sidebar -->
<?php
include '../header.php';
include '../menu.php';

$QueryConfigFE = "SELECT * FROM fe_cr_gti_config WHERE ID_principal = '{$_SESSION['ID_principal']}'";
$ResultConfigFE = mysqli_query($conn3, $QueryConfigFE);
$RowConfigFE = [];
if ($ResultConfigFE) {
    $RowConfigFE = mysqli_fetch_array($ResultConfigFE);
}

$fe_guia          = funcionMaster($_SESSION["ID_principal"], "ID_Usuario", "fe_guia", "config");
$fe_folder        = funcionMaster($_SESSION["ID_principal"], "ID_Usuario", "fe_folder", "config");
$fe_activa        = intval(funcionMaster($_SESSION["ID_principal"], "ID_Usuario", "fe_activa", "config"));

if (!($fe_activa == '1' && $fe_guia <> "" && $fe_folder <> "") || !is_numeric($RowConfigFE["id"])) { ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: '¡Error!',
            text: 'Ocurrio un error al obtener la configuración de la Facturación Electrónica',
            allowOutsideClick: false,
            showConfirmButton: false,
        });
        setTimeout(() => {
            window.location.href = "portada";
        }, 2000);
    </script>
<?php
    die();
}

$fecha_registro_array = explode(" ", $RowConfigFE["fecha_registro"]);
$fecha_creacion_fe    = $fecha_registro_array[0];
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper p-3">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>Comprobantes Electrónicos</h1>
        <ol class="breadcrumb">
            <li><a href=""><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Comprobantes Electrónicos</a></li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div>
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-body">
                        <table id="Tabla_Rapida_AJAX" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Doc</th>
                                    <th>Doc Fe</th>
                                    <th>Tipo</th>
                                    <th>Fecha</th>
                                    <th>Doc Cl.</th>
                                    <th>Cliente</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                    <th>Acciones NC</th>
                                    <th>Acciones ND</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <!-- /.box-body -->
                </div>
                <!-- /.box -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->
<?php

$QueryComprobantes = "SELECT
                        oper.fechaOperacion as fechaOperacion,
                        oper.numeroDoc as numeroDoc,
                        oper.idOperacion as idOperacion,
                        operFe.Consecutivo as correlativo_fe,
                        operFe.comprobante_produccion as comprobante_produccion,
                        operFeCliente.id as cliente_id,
                        operFeCliente.Nombre as nombre_cliente,
                        operFeCliente.Identificacion as documento_cliente,
                        operFe.Estado as estado_factura,
                        operFe.XML as xml,
                        operFe.PDF as pdf,
                        operFeNota.XML as xml_nc,
                        operFeNota.PDF as html_nc
                        FROM sOperacionInv oper
                        LEFT JOIN fe_cr_gti_comprobantes_electronicos operFe
                        ON oper.idOperacion = operFe.soperacioninv_id
                        LEFT JOIN fe_cr_gti_cliente operFeCliente
                        ON operFeCliente.id = operFe.cliente_fe_id
                        LEFT JOIN fe_cr_gti_comprobantes_electronicos_nota operFeNota
                        ON operFeNota.soperacioninv_id = operFe.soperacioninv_id
                        WHERE 1=1
                        AND (oper.ID_principal = '{$_SESSION['ID_principal']}' OR oper.idEmpresa = '{$_SESSION['ID']}' OR oper.idEmpresa = '{$_SESSION['ID_principal']}')
                        AND oper.fechaOperacion >= '{$fecha_creacion_fe}'
                        AND oper.comprobante_tipo = '1'
                        ";
?>

<script>
    var titulo_tabla = "clientes";
    query_tabla_ajax = `<?= $QueryComprobantes; ?>`;

    columnas = [
        'idOperacion',
        'fechaOperacion',
        'numeroDoc',
        'correlativo_fe',
        'nombre_cliente',
        'documento_cliente',
        'estado_factura',
        'xml',
        'html',
        'pdf',
        'cliente_id',
        'xml_nc',
        'html_nc',
        'pdf_nc',
        'comprobante_produccion'
    ];

    columnastablas = [
        { "data": "numeroDoc" },
        { "data": "correlativo_fe" },
        {
            "data": function(row, type, set) {
                if (row.comprobante_produccion == '1') {
                    return "<small class='text-success'>[ Produccion ]</small>";
                }
                return "<small class='text-info'>[ Test ]</small>";
            }
        },
        { "data": "fechaOperacion" },
        { "data": "documento_cliente" },
        { "data": "nombre_cliente" },
        { "data": "estado_factura" },
        {
            "data": function(row, type, set) {
                const clienteFeEncrypt  = `<?=salt()?>${btoa(row.cliente_id)}`;
                const idOperacionEncrypt = `<?=salt()?>${btoa(row.idOperacion)}`;

                let botones = `<div class="dropdown">
                                <button class="btn btn-outline-info dropdown-toggle rounded-pill" type="button" data-toggle="dropdown"><i class='fas fa-gear'></i> Acciones
                                <span class="caret"></span></button>
                                <ul class="dropdown-menu p-1">`;

                if (!row.correlativo_fe) {
                    botones += `<li><a style="width:100%" target="_blank" class="mt-1 btn btn-outline-primary btn-md rounded-pill" href="FECR_GTI_Emitir?idO=${idOperacionEncrypt}&cIdFe=${clienteFeEncrypt}"> <i class='fas fa-share'></i> Emitir Factura</a></li>`;
                }
                if (row.xml) {
                    botones += `<li><a style="width:100%" target="_blank" class="mt-1 btn btn-outline-primary btn-md rounded-pill" href="FECR_GTI_Descargar?id=${idOperacionEncrypt}&tipo=<?=salt()?>${btoa('xml')}"> <i class='fas fa-code'></i>XML FE</a></li>`;
                }
                if (row.pdf) {
                    botones += `<li><a style="width:100%" target="_blank" class="mt-1 btn btn-outline-danger btn-md rounded-pill" href="FECR_GTI_Descargar?id=${idOperacionEncrypt}&tipo=<?=salt()?>${btoa('pdf')}"> <i class='fas fa-file'></i>PDF FE</a></li>`;
                }
                botones += `<li><a style="width:100%" target="_blank" class="mt-1 btn btn-outline-info btn-md rounded-pill" href="preliminarFactura?idOperacion=${row.idOperacion}"> <i class='fas fa-print'></i> Preliminar</a></li>`;
                botones += `<li><a style="width:100%" target="_blank" class="mt-1 btn btn-outline-info btn-md rounded-pill" href="imprimirFactura?idOperacion=${row.idOperacion}"> <i class='fas fa-print'></i> Imprimir</a></li>`;
                botones += `   </ul></div>`;
                return botones;
            }
        },
        {
            "data": function(row, type, set) {
                const idOperacionEncrypt = `<?=salt()?>${btoa(row.idOperacion)}`;

                let disabledNC = "";
                let propsNC    = "";
                if ((row.XML || row.PDF) && row.tipo == 'NC') {
                    disabledNC = "disabled";
                    propsNC    = `title='Nota de crédito emitida con anterioridad'`;
                } else {
                    propsNC = `href='FECR_GTI_NC?idO=${idOperacionEncrypt}' target="_blank"`;
                }

                let botones = `<div class="dropdown">
                                <button class="btn btn-outline-primary dropdown-toggle rounded-pill" type="button" data-toggle="dropdown"><i class='fas fa-gear'></i> Acciones NC
                                <span class="caret"></span></button>
                                <ul class="dropdown-menu p-1">`;

                if (row.correlativo_fe && row.tipo != 'NC') {
                    botones += `<li><a style="width:100%" ${disabledNC} ${propsNC} class="mt-1 btn btn-outline-primary btn-md rounded-pill"> <i class='fas fa-plus'></i> Generar NC</a></li>`;
                }
                if (row.xml_nc && row.tipo == 'NC') {
                    botones += `<li><a style="width:100%" target="_blank" title="Descargar XML" class="mt-1 btn btn-outline-danger btn-md rounded-pill" href="FECR_GTI_DescargarNota?id=${idOperacionEncrypt}&tipo=<?=salt()?>${btoa('xml')}&tipo=NC"> <i class='fas fa-code'></i>XML NC</a></li>`;
                }
                if (row.pdf_nc && row.tipo == 'NC') {
                    botones += `<li><a style="width:100%" target="_blank" title="Descargar PDF" class="mt-1 btn btn-outline-danger btn-md rounded-pill" href="FECR_GTI_DescargarNota?id=${idOperacionEncrypt}&tipo=<?=salt()?>${btoa('pdf')}&tipo=NC"> <i class='fas fa-file'></i>PDF NC</a></li>`;
                }
                botones += `   </ul></div>`;
                return botones;
            }
        },
        {
            "data": function(row, type, set) {
                const idOperacionEncrypt = `<?=salt()?>${btoa(row.idOperacion)}`;

                let disabledNC = "";
                let propsNC    = "";
                if ((row.XML || row.PDF) && row.tipo == 'ND') {
                    disabledNC = "disabled";
                    propsNC    = `title='Nota de debito emitida con anterioridad'`;
                } else {
                    propsNC = `href='FECR_GTI_ND?idO=${idOperacionEncrypt}' target="_blank"`;
                }

                let botones = `<div class="dropdown">
                                <button class="btn btn-outline-primary dropdown-toggle rounded-pill" type="button" data-toggle="dropdown"><i class='fas fa-gear'></i> Acciones ND
                                <span class="caret"></span></button>
                                <ul class="dropdown-menu p-1">`;

                if (row.correlativo_fe && row.tipo != 'ND') {
                    botones += `<li><a style="width:100%" ${disabledNC} ${propsNC} class="mt-1 btn btn-outline-primary btn-md rounded-pill"> <i class='fas fa-plus'></i> Generar ND</a></li>`;
                }
                if (row.xml_nc && row.tipo == 'ND') {
                    botones += `<li><a style="width:100%" target="_blank" title="Descargar XML" class="mt-1 btn btn-outline-danger btn-md rounded-pill" href="FECR_GTI_DescargarNota?id=${idOperacionEncrypt}&tipo=<?=salt()?>${btoa('xml')}&tipo=ND"> <i class='fas fa-code'></i>XML ND</a></li>`;
                }
                if (row.pdf_nc && row.tipo == 'ND') {
                    botones += `<li><a style="width:100%" target="_blank" title="Descargar PDF" class="mt-1 btn btn-outline-danger btn-md rounded-pill" href="FECR_GTI_DescargarNota?id=${idOperacionEncrypt}&tipo=<?=salt()?>${btoa('pdf')}&tipo=ND"> <i class='fas fa-file'></i>PDF NC</a></li>`;
                }
                botones += `   </ul></div>`;
                return botones;
            }
        },
    ];
</script>

<?php include '../footer.php'; ?>
