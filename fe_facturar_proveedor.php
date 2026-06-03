<!-- Left side column. contains the logo and sidebar -->
<?php
include '../header.php';
include '../menu.php';
$ID_principal = $_SESSION['ID_principal'];
$ID = $_SESSION['ID'];
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper p-3">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>Factura Electrónica - Proveedores <b>[GTI]</b></h1>
        <ol class="breadcrumb">
            <li><a href="portada"><i class="fa fa-dashboard"></i> Escritorio</a></li>
            <li><a href="#">Factura Electrónica - Proveedores Cliente</a></li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="">
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-header">
                        <div class="row">
                            <div class="col-md-12">
                                <a href="FECR_GTI_proveedores" class="btn btn-block btn-outline-info rounded-pill mb-3 btn-sm">
                                    <h5> <i class="fas fa-address-card"></i> Diligenciar datos de facturacion de proveedores</h5>
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- /.box-header -->
                    <div class="">
                        <table class="table table-striped w-100" id="Tabla_Rapida_AJAX">
                            <?php
                            $columnas = [
                                'Tipo',
                                'Documento',
                                'Nombre / Razon',
                                'Direccion',
                                'Correo',
                                '',
                            ];
                            ?>
                            </td>
                            <thead>
                                <tr>
                                    <?php foreach ($columnas as $columna): ?>
                                        <th><?= $columna ?></th>
                                    <?php endforeach; ?>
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
include '../footer.php';

$tipoCliente = '2'; // * 1 -> Cliente 2 -> Proveedor
$QueryClientes = "SELECT * FROM fe_cr_gti_cliente
                WHERE 1=1
                    AND activo = 1
                    AND tipo_cliente = '$tipoCliente'
                    AND (usuario_id = '{$_SESSION['ID']}' OR usuario_id = '{$_SESSION['ID_principal']}' OR ID_principal = '{$_SESSION['ID_principal']}')";
?>

<script>
    const tiposDoc = {
        1: 'Cédula física',
        2: 'Cédula jurídica',
        3: 'Dimex',
        4: 'Nite',
        5: 'Extranjero No  Domiciliado',
        6: 'No Contribuyente',
    };

    var titulo_tabla = 'Propietarios';
    query_tabla_ajax = `<?= $QueryClientes ?>`;

    columnas = ['Identificacion', 'TipoIdent', 'Nombre', 'Direccion', 'Correo', 'id', 'cliente_id'];
    columnastablas = [
        {
            "data": function(row, type, set) {
                return `${tiposDoc[row.TipoIdent]}`;
            }
        },
        {
            "data": function(row, type, set) {
                return `${row.Identificacion}`;
            }
        },
        {
            "data": function(row, type, set) {
                return `${row.Nombre}`;
            }
        },
        {
            "data": function(row, type, set) {
                return `${row.Direccion}`;
            }
        },
        {
            "data": function(row, type, set) {
                return `${row.Correo}`;
            }
        },
        {
            "data": function(row, type, set) {
                let id_encrypt         = `<?= salt() ?>${btoa(row.id)}`;
                let cliente_id_encrypt = `<?= salt() ?>${btoa(row.cliente_id)}`;
                let guia_fe_encrypt    = `<?= salt() ?>${btoa('FECR_GTI')}`;

                let botones = ``;
                botones += `<a onclick="modalDatoFE('${id_encrypt}', 'cliente_id', '<?=$tipoCliente?>')" class="text-primary" title="Editar Datos de Facturacion"><i class="fa fa-pencil"></i> </a> | &nbsp;`;
                botones += `<a href="SgenerarOrdenC?id=${row.cliente_id}&cIFe=${id_encrypt}&gFe=${guia_fe_encrypt}" class="text-primary" title="Facturar"><i class="fas fa-file-lines"></i> </a>`;
                return botones;
            }
        },
    ];
</script>

<?php
require_once __DIR__ . '/modales/modal_diligenciar_datos_fe_cliente.php';
?>
