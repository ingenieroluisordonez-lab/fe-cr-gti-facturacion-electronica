<?php 
require_once __DIR__ . '/../../funciones/conn3.php';
require_once __DIR__ . '/../../funciones/funciones.php';
require_once __DIR__ . '/../../funciones/funcionesUtilidades.php';

$datos = [
    // [ 1, 'Anula documento de referencia '],
    // [ 2, 'Corrige monto '],
    // [ 4, ' Referencia a otro documento '],
    // [ 5, 'Sustituye comprobante provisional por contingencia '],
    // [ 6, 'Devolución de mercancía '],
    // [ 7, 'Sustituye comprobante electrónico. '],
    // [ 8, 'Factura Endosada '],
    // [ 9, 'Nota de crédito financiera '],
    // [ 10, 'Nota de débito financiera '],
    // [ 11, 'Proveedor No Domiciliado '],
    // [ 12, 'Crédito por exoneración posterior a la facturación '],
];

$CreateTable = "CREATE TABLE IF NOT EXISTS `fe_cr_gti_acciones_ref` (
    id int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(10),
    accion TEXT NULL,
    activo TINYINT(1) DEFAULT 1
)";

mysqli_query($conn3, $CreateTable) or die(mysqli_error($conn3));

foreach ($datos as $data) {
    $codigo = mysqli_real_escape_string( $conn3,  reem( trim($data[0]) ) );
    $accion = mysqli_real_escape_string( $conn3,  reem( trim($data[1]) ) );
    

    $QueryInsert = "INSERT INTO fe_cr_gti_acciones_ref (codigo, accion) VALUES ('{$codigo}', '{$accion}');";
    mysqli_query($conn3, $QueryInsert) or die(mysqli_error($conn3));

}

?>