<?php
session_start();
require_once __DIR__ . '/../funciones/conn3.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Procesar FE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <?php
    // Usado para emitir facturas de compra y venta
    $tipoComprobantes = "VENTA";

    try {
        require_once __DIR__ . '/../funciones/funciones.php';
        require_once __DIR__ . '/../funciones/funcionesUtilidades.php';
        require_once __DIR__ . '/fe_funciones_factura.php';

        $idOperacion = decrypt($_GET["idO"]);
        $idClienteFe = decrypt($_GET["cIdFe"]);

        if (!is_numeric($idOperacion) || !is_numeric($idClienteFe)) {
            throw new Exception("Operacion o cliente no identificado", 1);
        }

        $modoFacturacion = funcionMaster($_SESSION["ID_principal"], "ID_principal", "modo", "fe_cr_gti_config");

        if (!in_array($modoFacturacion, [0, 1])) {
            echo "<script language='Javascript'> Swal.close();</script>";
            echo "  <script language='Javascript'>
                        Swal.fire({
                            title: 'Error',
                            html: `Modo de facturacion no valido o ambiguo`,
                            icon: 'error',
                            allowOutsideClick: false,
                            showConfirmButton: false,
                        });
                    </script>";
            echo "<script language='Javascript'> setTimeout(() => { window.location.href='FEGT_VerComprobantes'; }, 2000);</script>";
            die();
        }

        $modoFacturacion        = $modoFacturacion == '1' ? true : false;
        $tipoFactura            = funcionMaster($idOperacion, "idOperacion", "tipo", "sOperacionInv");
        $tipoFacturaElectronica = $tipoFactura == '1' || $tipoFactura == '7' ? '1' : '8'; // FACTURA DE VENTA 8, FACTURA DE COMPRA 1
        $tipoCliente            = $tipoFactura == '1' || $tipoFactura == '7' ? '1' : '2'; // CLIENTE 1 - PROVEEDOR 2
        $tipoComprobantes       = $tipoFactura == '1' || $tipoFactura == '7' ? 'VENTA' : 'COMPRA';

        $datos_factura = obtenerJsonFactura($idClienteFe, $idOperacion, $tipoFacturaElectronica, $tipoCliente);
        $json_fe       = json_encode($datos_factura["data"], JSON_PRETTY_PRINT);

        $facturaResp   = enviarDocumento($json_fe, $modoFacturacion);
        $data_response = json_decode($facturaResp["data"], true);

        $status_create_log = log_fe($data_response, $idOperacion, $idClienteFe, $tipoCliente);
        if ($status_create_log["error"] && $status_create_log["error"] <> "") {
            throw new Exception("Error al crear log de error ." . $status_create_log["error"], 1);
        }

        if ($data_response["Error"] != 'OK') {
            throw new Exception("Error al emitir factura ." . $data_response["Respuestas"]["Detalle"], 1);
        }

        $comprobanteElectronico = guardarComprobanteElectronico($data_response, $idOperacion, $idClienteFe, $tipoFacturaElectronica);
        if ($comprobanteElectronico["error"] && $comprobanteElectronico["error"] <> "") {
            throw new Exception("Comprobante electronico creado correctamente. Ocurrio un error al guardar la referencia" . $comprobanteElectronico["error"], 1);
        }

        $consecutivoFe      = funcionMaster($idOperacion, "soperacioninv_id", "Consecutivo", "fe_cr_gti_comprobantes_electronicos");
        $obtenerYGuardarXml = obtenerYGuardarXml($consecutivoFe, $modoFacturacion);
        if ($obtenerYGuardarXml["error"]) {
            throw new Exception("Ocurrio un error al guardar el xml" . $obtenerYGuardarXml["error"], 1);
        }

        echo "<script language='Javascript'> Swal.close();</script>";
        echo "  <script language='Javascript'>
                    Swal.fire({
                        title: 'Correcto',
                        html: `Factura electronica emitida correctamente`,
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
                        allowOutsideClick: false,
                        showConfirmButton: false,
                    });
                </script>";
    } finally {
        mysqli_close($conn3);

        $urlRedirect = "FECR_GTI_VerComprobantes";
        if ($tipoComprobantes == "COMPRA") {
            $urlRedirect = "FECR_GTI_VerComprobantesCompra";
        }

        echo "<script language='Javascript'>
                setTimeout(() => {
                    window.location.href='" . $urlRedirect . "';
                }, 2000);
            </script>";
    }
    ?>
</body>
</html>
