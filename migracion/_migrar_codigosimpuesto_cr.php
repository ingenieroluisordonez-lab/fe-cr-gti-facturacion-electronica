<?php 
require_once __DIR__ . '/funciones/conn3.php';
require_once __DIR__ . '/funciones/funciones.php';
require_once __DIR__ . '/funciones/funcionesUtilidades.php';

$datos = [
    ["1" , "Impuesto al valor agregado"],
    ["2" , "Impuesto selectivo de consumo"],
    ["3" , "Impuesto único a los combustibles"],
    ["4" , "Impuesto específico de bebidas alcohólicas"],
    ["5" , "Impuesto específico sobre las bebidas envasadas sin contenido  alcohólico y jabones de tocador"],
    ["6" , "Impuesto a los productos de tabaco"],
    ["7" , "IVA (cálculo especial)"],
    ["8" , "IVA régimen de bienes usados (factor)"],
    ["12" , "Impuesto específico al cemento"],
];

$CreateTable = "CREATE TABLE IF NOT EXISTS `fe_cr_gti_codigos_impuesto` (
    id int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(10),
    nombre_impuesto TEXT NULL,
    activo TINYINT(1) DEFAULT 1
)";

mysqli_query($conn3, $CreateTable) or die(mysqli_error($conn3));

foreach ($datos as $data) {
    $codigo = mysqli_real_escape_string( $conn3,  reem( trim($data[0]) ) );
    $nombre_impuesto = mysqli_real_escape_string( $conn3,  reem( trim($data[1]) ) );

    $QueryInsert = "INSERT INTO fe_cr_gti_codigos_impuesto (codigo, nombre_impuesto) VALUES ('{$codigo}', '{$nombre_impuesto}');";
    mysqli_query($conn3, $QueryInsert) or die(mysqli_error($conn3));

}

?>