<?php
session_start();
require_once __DIR__ . '/../funciones/conn3.php';
require_once __DIR__ . '/../funciones/funciones.php';

$type = decrypt($_POST["type"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Procesar <?= $type ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <?php
    try {
        require_once __DIR__ . '/../funciones/funcionesUtilidades.php';
        require_once __DIR__ . '/fe_funciones_factura.php';
        require_once __DIR__ . '/fe_funciones_nota.php';

        $idOperacion = decrypt($_POST["idOperacion"]);

        if (!is_numeric($idOperacion)) {
            throw new Exception("Operacion no identificada", 1);
        }

        $idClienteFe = funcionMaster($idOperacion, "soperacioninv_id", "cliente_fe_id", "fe_gt_dignuc_comprobantes_electronicos");

        $modoFacturacion = funcionMaster($_SESSION["ID_principal"], "ID_principal", "modo", "fe_gt_dignuc_config");
        if (!in_array($modoFacturacion, [0, 1])) {
            echo "<script language='Javascript'> Swal.close();</script>";
            echo "  <script language='Javascript'>
                        Swal.fire({
                            title: 'Error',
                            html: `Modo de Facturacion no valido o ambiguo`,
                            icon: 'error',
                            allowOutsideClick: false,
                            showConfirmButton: false,
                        });
                    </script>";
            echo "<script language='Javascript'> setTimeout(() => { window.location.href='FEGT_VerComprobantes'; }, 2000);</script>";
            die();
        }

        $modoFacturacion = $modoFacturacion == '1' ? true : false;

        $tipoNotaFe = "";
        if ($type == "NC") {
            $tipoNotaFe = "3";
        } else if ($type == "ND") {
            $tipoNotaFe = "2";
        }

        $datos_nota_c = obtenerJsonNota($idClienteFe, $idOperacion, $_POST, $tipoNotaFe);
        $json_nc      = json_encode($datos_nota_c["data"], JSON_PRETTY_PRINT);

        $NotaCResp     = enviarDocumento($json_nc, $modoFacturacion);
        $data_response = json_decode($NotaCResp["data"], true);

        $status_create_log = log_fe($data_response, $idOperacion, $idClienteFe);
        if ($status_create_log["error"] && $status_create_log["error"] <> "") {
            throw new Exception("Error al crear log de error ." . $status_create_log["error"], 1);
        }

        if ($data_response["Error"] != 'OK') {
            var_dump($data_response);
            throw new Exception("Error al emitir " . $type . " " . $data_response["message"], 1);
        }

        $comprobanteElectronico = guardarComprobanteElectronicoNC($data_response, $idOperacion, $idClienteFe, $type);
        if ($comprobanteElectronico["error"] && $comprobanteElectronico["error"] <> "") {
            throw new Exception("Comprobante electronico creado correctamente. Ocurrio un error al guardar la referencia" . $comprobanteElectronico["error"], 1);
        }

        // * Ajustar datos de sistema local
        $ajustarSOperacion = ajustarDatosSOperacionInv($idOperacion, $_POST);
        if ($ajustarSOperacion["error"] && $ajustarSOperacion["error"] <> "") {
            throw new Exception($ajustarSOperacion["msg"], 1);
        }

        echo "<script language='Javascript'> Swal.close();</script>";
        echo "  <script language='Javascript'>
                    Swal.fire({
                        title: 'Correcto',
                        html: `Nota de crédito electronica emitida correctamente`,
                        icon: 'success',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                    });
                </script>";

    } catch (\Throwable $th) {
        $error = $th->getMessage();
        echo "<script language='Javascript'> Swal.close();</script>";
        echo "  <script language='Javascript'>
                    Swal.fire({
                        title: 'Error',
                        html: `" . $error . "`,
                        icon: 'error',
                    });
                </script>";
    } finally {
        mysqli_close($conn3);
        echo "<script language='Javascript'>
                setTimeout(() => {
                    window.location.href='FEGT_VerComprobantes';
                }, 3000);
            </script>";
    }
    ?>
</body>
</html>
