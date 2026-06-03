<?php 

$AddColumns = "ALTER TABLE sOperacionInv 
                ADD COLUMN IF NOT EXISTS fe_cr_gti_condicion_venta varchar(10) DEFAULT NULL";

mysqli_query($conn3, $AddColumns);

$fe_cr_gti_condicion_venta = $_POST["fe_cr_gti_condicion_venta"];

$UpdateSOperacionInv = "UPDATE 
                            sOperacionInv 
                        SET 
                            fe_cr_gti_condicion_venta = '{$fe_cr_gti_condicion_venta}' 
                        WHERE 
                            idOperacion = '$SOPERACION_INV'";

mysqli_query($conn3, $UpdateSOperacionInv) or die("Error: => " . mysqli_error($conn3));

?>