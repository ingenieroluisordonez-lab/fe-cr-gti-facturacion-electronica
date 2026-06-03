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
        <h1>
            Datos de Facturacion - Proveedores <b>[GTI]</b>
        </h1>
        <ol class="breadcrumb">
            <li><a href="portada"><i class="fa fa-dashboard"></i> Escritorio</a></li>
            <li><a href="#">Facturacion - Proveedores</a></li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="">
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-header">
                        <div class="row">
                            <div class="col-md-6">
                                <a href="proveedores" class="btn btn-block btn-outline-info rounded-pill mb-3 btn-sm">
                                    <h5> <i class="fa fa-plus"></i> Nuevo Proveedor</h5>
                                </a>
                            </div>
                            <div class="col-md-6">
                                <a class="btn btn-block btn-outline-info rounded-pill mb-3 btn-sm" href="FECR_GTI_proveedores_facturar">
                                    <h5> <i class="fas fa-file-invoice"></i> Facturar</h5>
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- /.box-header -->
                    <div class="">
                        <table class="table table-striped w-100" id="Tabla_Rapida_AJAX">
                            <?php
                            $columnas = [
                                'Código o ID',
                                'Nombre',
                                'Teléfono Celular',
                                'DNI',
                                'Op',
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
?>

<script>
    var titulo_tabla = 'Propietarios';
    query_tabla_ajax = `<?php echo "SELECT * FROM sproveedores
                                    WHERE
                                        (ID_principal = '{$_SESSION['ID_principal']}' OR ID_principal = '{$_SESSION['ID']}')
                                        AND Activo = 1" ?> `;

    console.log(query_tabla_ajax);

    columnas = ["id", "nombre", "telefono", "rut"];
    columnastablas = [
        {
            "data": function(row, type, set) {
                return `${row.id}`;
            }
        },
        {
            "data": function(row, type, set) {
                return `${row.nombre}`;
            }
        },
        {
            "data": function(row, type, set) {
                let telefono = row.telefono;
                return telefono ?? '';
            }
        },
        {
            "data": function(row, type, set) {
                let dni = row.rut;
                return dni != null ? `${dni}` : `N/A`;
            }
        },
        {
            "data": function(row, type, set) {
                const proveedor_id_encrypt = `<?= salt() ?>${btoa(row.id)}`;
                let botones = ``;
                botones += `<a href='proveedores?editar_proveedor=${row.id}&usuario_id=<?=$_SESSION["ID"]?>' title="Editar Proveedor"><i class="fa fa-pencil"></i> </a> |`;
                botones += `<a title="Datos de facturacion" class='text-success' onclick="modalDatoFE('${proveedor_id_encrypt}', 'cliente_id', '2')"><i class="fas fa-address-card"></i> </a>`;
                return botones;
            }
        },
    ];
</script>

<?php
require_once __DIR__ . '/modales/modal_diligenciar_datos_fe_cliente.php';
require_once __DIR__ . '/modales/modal_libre_fe_cliente.php';
?>
