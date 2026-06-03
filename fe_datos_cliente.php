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
            Datos de Facturacion - Clientes <b>[GTI]</b>
        </h1>
        <ol class="breadcrumb">
            <li><a href="portada"><i class="fa fa-dashboard"></i> Escritorio</a></li>
            <li><a href="#">Facturacion - Clientes</a></li>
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
                                <a href="nuevoPaciente" class="btn btn-block btn-outline-info rounded-pill mb-3 btn-sm">
                                    <h5> <i class="fa fa-plus"></i> Nuevo Paciente</h5>
                                </a>
                            </div>
                            <div class="col-md-6">
                                <a class="btn btn-block btn-outline-info rounded-pill mb-3 btn-sm" href="FECR_GTI_clientes_facturar">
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
    query_tabla_ajax = `<?php echo "SELECT
    c.cliente_id as clienteid,
    c.fe_disponible,
    c.whatsapp as cliente_whatsapp,
    c.nombre_cliente,
    c.activo,
    p.cliente_id,
    c.celular_cliente, c.CODI_CLIENTE, c.ID_principal,
    GROUP_CONCAT(CONCAT(p.id,'|/|',p.nombre_cliente) SEPARATOR ',') AS paticas
FROM
    cliente c
LEFT JOIN
    paticas p
ON
    c.cliente_id = p.cliente_id
WHERE
    (c.ID_principal = '{$_SESSION['ID_principal']}' OR c.ID_principal = '{$_SESSION['ID']}')
    AND c.activo = 1
GROUP BY
    c.cliente_id, c.nombre_cliente" ?> `;

    console.log(query_tabla_ajax);

    columnas = ['clienteid', 'cliente_id', 'nombre_cliente', 'celular_cliente', 'CODI_CLIENTE', 'ID_principal', 'cliente_whatsapp', 'paticas'];
    columnastablas = [
        {
            "data": function(row, type, set) {
                return `${row.clienteid}`;
            }
        },
        {
            "data": function(row, type, set) {
                return `${row.nombre_cliente}`;
            }
        },
        {
            "data": function(row, type, set) {
                let telefono = row.celular_cliente;
                let whatsapp = row.cliente_whatsapp;
                if (telefono != null && telefono != '') {
                    return `${telefono}`;
                } else if (whatsapp == null || whatsapp == '') {
                    return `N/A`;
                } else {
                    return `${whatsapp}`;
                }
            }
        },
        {
            "data": function(row, type, set) {
                let dni = row.CODI_CLIENTE;
                return dni != null ? `${dni}` : `N/A`;
            }
        },
        {
            "data": function(row, type, set) {
                let cliente_id_encrypt = `<?= salt() ?>${btoa(row.clienteid)}`;
                let botones = ``;
                botones += `<a href='editarPaciente?cI=${cliente_id_encrypt}' title="Editar Paciente"><i class="fa fa-pencil"></i> </a> |`;
                botones += `<a title="Datos de facturacion" class='text-success' onclick="modalDatoFE('${cliente_id_encrypt}', 'cliente_id', '1')"><i class="fas fa-address-card"></i> </a>`;
                return botones;
            }
        },
    ];
</script>

<?php
require_once __DIR__ . '/modales/modal_diligenciar_datos_fe_cliente.php';
require_once __DIR__ . '/modales/modal_libre_fe_cliente.php';
?>
