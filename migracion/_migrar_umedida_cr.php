<?php 
require_once __DIR__ . '/funciones/conn3.php';
require_once __DIR__ . '/funciones/funciones.php';
require_once __DIR__ . '/funciones/funcionesUtilidades.php';

$datos = [
    [1, "Unidad", "Unid"],
    [2, "Kilogramo", "Kg"],
    [4, "Onzas", "Oz"],
    [5, "litro", "L"],
    [7, "Galón", "Gal"],
    [10, "Metro", "m"],
    [12, "minuto", "Min"],
    [13, "hora", "H"],
    [14, "día", "d"],
    [19, "mililitro", "mL"],
    [20, "Gramo", "g"],
    [23, "tonelada", "T"],
    [24, "Servicios Profesionales", "Sp"],
    [25, "Segundo Servicio", ""],
    [26, "Ampere", "A"],
    [27, "Kelvin", "K"],
    [28, "Mol", "Mol"],
    [29, "Candela", "Cd"],
    [30, "metro cuadrado", "m2"],
    [31, "metro cúbico", "m3"],
    [32, "metro por segundo", "m/s"],
    [33, "metro por segundo cuadrado", "m/s2"],
    [34, "1 por metro", "1/m"],
    [35, "kilogramo por metro cúbico", "kg/m3"],
    [36, "ampere por metro cuadrado", "A/m2"],
    [37, "ampere por metro", "A/m"],
    [38, "mol por metro cúbico", "mol/m3"],
    [39, "candela por metro cuadrado", "cd/m2"],
    [40, "uno (índice de refracción)", "1"],
    [41, "radián", "Rad"],
    [42, "estereorradián", "Sr"],
    [43, "hertz", "Hz"],
    [44, "newton", "N"],
    [45, "pascal", "Pa"],
    [46, "Joule", "J"],
    [47, "Watt", "W"],
    [48, "coulomb", "C"],
    [49, "volt", "V"],
    [50, "farad", "F"],
    [51, "ohm", "O"],
    [52, "siemens", "Servicio"],
    [53, "weber", "Wb"],
    [54, "tesla", "T"],
    [55, "henry", "H"],
    [56, "grado Celsius", "°C"],
    [57, "lumen", "Lm"],
    [58, "lux", "Lx"],
    [59, "Becquerel", "Bq"],
    [60, "gray", "Gy"],
    [61, "sievert", "Sv"],
    [62, "katal", "Kat"],
    [63, "pascal segundo", "Paxs"],
    [64, "newton por metro", "N/m"],
    [65, "newton por metro rad/s", ""],
    [66, "radián por segundo", "rad/s"],
    [67, "radián por segundo cuadrado", "rad/s2"],
    [68, "joule por kelvin", "J/K"],
    [69, "joule por kilogramo kelvin", "J/(kgxK)"],
    [70, "joule por kilogramo", "J/kg"],
    [71, "watt por metro kelvin", "W/(mxK)"],
    [72, "joule por metro cúbico", "J/m3"],
    [73, "volt por metro", "V/m"],
    [74, "coulomb por metro cúbico", "C/m3"],
    [75, "coulomb por metro cuadrado", "C/m2"],
    [76, "farad por metro", "F/m"],
    [77, "henry por metro", "H/m"],
    [78, "joule por mol", "J/mol"],
    [79, "joule por mol kelvin", "J/(molxK)"],
    [80, "coulomb por kilogramo", "C/kg"],
    [81, "gray por segundo", "Gy/s"],
    [82, "watt por estereorradián", "W/sr"],
    [83, "watt por metro cuadrado estereorradián", "W/(m2xsr)"],
    [84, "katal por metro cúbico", "kat/m3"],
    [85, "grado", "°"],
    [86, "neper", "Np"],
    [87, "bel", "B"],
    [88, "electronvolt", "eV"],
    [89, "unidad de masa atómica unificada", "U"],
    [90, "unidad astronómica", "Ua"],
    [91, "Kilómetro", "Km"],
    [92, "pulgada", "Ln"],
    [93, "centímetro", "cm"],
    [94, "Milímetro", "Mm"],
    [95, "Indicar descripcion", "Otros"],
    [97, "Alquiler de uso comercial", "Alc"],
    [98, "Comisiones", "Cm"],
    [99, "Intereses", "I"],
    [100, "Otro tipo de servicio", "Os"],
    [101, "Servicios personales", "Spe"],
    [102, "Servicios técnicos", "St"],
    [103, "kilovatios", "kW"],
    [104, "watt por metro cuadrado", "W/m2"],
    [105, "Alquiler de uso habitacional", "Al"],
    // [106, "minuto", "´"],
    // [107, "segundo", "´´"],
    [108, "Activo Virtual", "Acv"],
    [109, "Cajuela de café", "Cc"],
    [110, "cuartillos de café", "Cu"],
    [111, "fanega de café", "Fa"],
    [112, "Kilovatios por hora", "kWh"],
    [113, "newton metro", "Nxm"],
    [114, "Quintal", "Qq"]
];

$CreateTable = "CREATE TABLE IF NOT EXISTS `fe_cr_gti_unidades_medida` (
    id int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(10),
    unidad_medida TEXT NULL,
    abreviatura TEXT NULL,
    activo TINYINT(1) DEFAULT 1
)";

mysqli_query($conn3, $CreateTable) or die(mysqli_error($conn3));

foreach ($datos as $data) {
    $codigo = mysqli_real_escape_string( $conn3,  reem( trim($data[0]) ) );
    $unidad_medida = mysqli_real_escape_string( $conn3,  reem( trim($data[1]) ) );
    $abreviatura = mysqli_real_escape_string( $conn3,  reem( trim($data[2]) ) );

    $QueryInsert = "INSERT INTO fe_cr_gti_unidades_medida (codigo, unidad_medida, abreviatura) VALUES ('$codigo', '$unidad_medida', '$abreviatura')";
    mysqli_query($conn3, $QueryInsert) or die(mysqli_error($conn3));

}

?>