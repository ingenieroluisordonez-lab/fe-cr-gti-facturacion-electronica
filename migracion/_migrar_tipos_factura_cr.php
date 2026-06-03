<?php 
require_once __DIR__ . '/funciones/conn3.php';
require_once __DIR__ . '/funciones/funciones.php';
require_once __DIR__ . '/funciones/funcionesUtilidades.php';

$datos = [
    "1" => "Contado", 
    "2" => "Crédito", 
    "3" => "Consignación", 
    "4" => "Apartado", 
    "5" => "Arrendamiento con opción de compra", 
    "6" => "Arrendamiento en función financiera", 
    "7" => "Cobro a favor de un tercero", 
    "8" => "Servicios prestados al Estado", 
    "9" => "Pago de servicios prestados a estado", 
    "10" => "Venta a crédito en IVA hasta 90 días (Artículo 27, LIVA)", 
    "11" => "Pago de venta a crédito en IVA hasta 90 días (Artículo 27, LIVA)", 
    "12" => "Venta Mercancía No Nacionalizada", 
    "13" => "Venta Bienes Usados No Contribuyente", 
];

$CreateTable = "CREATE TABLE IF NOT EXISTS `fe_cr_gti_tipodoc` (
    id int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(10),
    nombre TEXT NULL,
    activo TINYINT(1) DEFAULT 1
)";

mysqli_query($conn3, $CreateTable) or die(mysqli_error($conn3));

foreach ($datos as $codigo => $nombre) {
    $nombre = mysqli_real_escape_string( $conn3,  reem( trim( $nombre ) ) );

    $QueryInsert = "INSERT INTO fe_cr_gti_tipodoc (codigo, nombre) VALUES ('$codigo', '$nombre')";
    mysqli_query($conn3, $QueryInsert) or die(mysqli_error($conn3));

}

?>