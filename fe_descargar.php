<?php

require_once __DIR__ . '/../funciones/conn3.php';
require_once __DIR__ . '/../funciones/funciones.php';
require_once __DIR__ . '/../funciones/funcionesUtilidades.php';

$idOperacion  = decrypt($_GET['id']);
$pdf_base_64  = funcionMaster($idOperacion, "soperacioninv_id", "PDF", "fe_cr_comprobantes_electronicos");
$xml_base_64  = funcionMaster($idOperacion, "soperacioninv_id", "XML", "fe_cr_comprobantes_electronicos");
$ID_principal = funcionMaster($idOperacion, "soperacioninv_id", "ID_principal", "fe_cr_comprobantes_electronicos");
$Consecutivo  = funcionMaster($idOperacion, "soperacioninv_id", "Consecutivo", "fe_cr_comprobantes_electronicos");

$fe_modo = funcionMaster($ID_principal, "ID_principal", "modo", "fe_cr_gti_config");
$fe_modo = $fe_modo == '1' ? true : false;

$tipo = decrypt($_GET['tipo'] ?? '');

if ($tipo === 'pdf') {
    if ($pdf_base_64 == '') {
        obtenerYGuardarPdf($Consecutivo, $fe_modo, 'FACTURA');
        $pdf_base_64 = funcionMaster($idOperacion, "soperacioninv_id", "PDF", "fe_cr_comprobantes_electronicos");
    }

    $contenido     = base64_decode($pdf_base_64);
    $mimeType      = 'application/pdf';
    $nombreArchivo = 'FE_' . $idOperacion . '_' . date("Ymd_His") . '.pdf';
} elseif ($tipo === 'xml') {
    $contenido     = base64_decode($xml_base_64);
    $mimeType      = 'application/xml';
    $nombreArchivo = 'FE_' . $idOperacion . '_' . date("Ymd_His") . '.xml';
} else {
    die("Tipo de archivo no válido.");
}

header("Content-Type: $mimeType");
header("Content-Disposition: attachment; filename=$nombreArchivo");
echo $contenido;
exit();
