<?php

require_once __DIR__ . '/../funciones/conn3.php';
require_once __DIR__ . '/../funciones/funciones.php';
require_once __DIR__ . '/../funciones/funcionesUtilidades.php';

$idOperacion = decrypt($_GET['id']);
$pdf_base_64 = funcionMaster($idOperacion, "soperacioninv_id", "PDF", "fe_cr_gti_comprobantes_electronicos_nota");
$xml_base_64 = funcionMaster($idOperacion, "soperacioninv_id", "XML", "fe_cr_gti_comprobantes_electronicos_nota");
$Consecutivo = funcionMaster($idOperacion, "soperacioninv_id", "Consecutivo", "fe_cr_comprobantes_electronicos");

$tipo = decrypt($_GET['tipo'] ?? '');

if ($tipo === 'pdf') {
    if ($pdf_base_64 == '') {
        obtenerYGuardarPdf($Consecutivo, $fe_modo, 'NOTA');
        $pdf_base_64 = funcionMaster($idOperacion, "soperacioninv_id", "PDF", "fe_cr_gti_comprobantes_electronicos_nota");
    }

    $contenido     = base64_decode($pdf_base_64);
    $mimeType      = 'application/pdf';
    $nombreArchivo = 'NC_' . $idOperacion . '_' . date("Ymd_His") . '.pdf';
} elseif ($tipo === 'xml') {
    $contenido     = base64_decode($xml_base_64);
    $mimeType      = 'application/xml';
    $nombreArchivo = 'NC_' . $idOperacion . '_' . date("Ymd_His") . '.xml';
} else {
    die("Tipo de archivo no válido.");
}

header("Content-Type: $mimeType");
header("Content-Disposition: attachment; filename=$nombreArchivo");
echo $contenido;
exit();
