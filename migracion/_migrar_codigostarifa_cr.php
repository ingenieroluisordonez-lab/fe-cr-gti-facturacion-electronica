<?php 
require_once __DIR__ . '/funciones/conn3.php';
require_once __DIR__ . '/funciones/funciones.php';
require_once __DIR__ . '/funciones/funcionesUtilidades.php';

$datos = [
    // [ "1", "Tarifa 0% (Artículo 32, num 1, RLIVA) "],
    // [ "2", "Tarifa reducida 1% "],
    // [ "3", "Tarifa reducida 2% "],
    // [ "4", "Tarifa reducida 4% "],
    // [ "5", "Transitorio 0% "],
    // [ "6", "Transitorio 4% "],
    // [ "7", "Transitorio 8% "],
    // [ "8", "Tarifa general 13% "],
    // [ "9", "Tarifa reducida 0.5% "],
    // [ "10", "Tarifa Exenta"],
    // [ "11", "Tarifa 0% sin derecho a crédito"],
];

$CreateTable = "CREATE TABLE IF NOT EXISTS `fe_cr_gti_codigos_tarifa` (
    id int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(10),
    nombre_tarifa TEXT NULL,
    activo TINYINT(1) DEFAULT 1
)";

mysqli_query($conn3, $CreateTable) or die(mysqli_error($conn3));

foreach ($datos as $data) {
    $codigo = mysqli_real_escape_string( $conn3,  reem( trim($data[0]) ) );
    $nombre_tarifa = mysqli_real_escape_string( $conn3,  reem( trim($data[1]) ) );

    $QueryInsert = "INSERT INTO fe_cr_gti_codigos_tarifa (codigo, nombre_tarifa) VALUES ('{$codigo}', '{$nombre_tarifa}');";
    mysqli_query($conn3, $QueryInsert) or die(mysqli_error($conn3));

}

?>