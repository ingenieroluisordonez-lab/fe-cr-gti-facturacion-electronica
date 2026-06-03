<?php

session_start();
require_once __DIR__ . "/../funciones/funciones.php";
require_once __DIR__ . "/../funciones/funcionesUtilidades.php";
require_once __DIR__ . "/../funciones/conn3.php";

try {
    $Nombre_Tabla = "fe_cr_gti_cliente";

    $type = $_POST["type"];
    unset($_POST["type"]);

    switch ($type) {
        case 'guardar':

            $id = $_POST["id"];
            unset($_POST["id"]);

            $Campos = "";
            $Valores = "";
            foreach ($_POST as $key => $value) {
                $value1  = reem($value);
                $Campos  .= "`{$key}` TEXT NULL,";
                $Valores .= "`$key` = '{$value1}',";
            }
            $Campos  = trim($Campos, ',');
            $Valores = trim($Valores, ',');

            $CreateTable = "CREATE TABLE IF NOT EXISTS `{$Nombre_Tabla}` (
                            id INT(11) PRIMARY KEY AUTO_INCREMENT,
                            fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                            fecha_actualizacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                            {$Campos},
                            activo TINYINT(1) NOT NULL DEFAULT '1'
                        )";

            if (!mysqli_query($conn3, $CreateTable)) {
                throw new Exception($CreateTable . " Error => " . mysqli_error($conn3), 1);
            }

            foreach ($_POST as $key => $value) {
                $AddColumnIfNotExist = "ALTER TABLE {$Nombre_Tabla} ADD COLUMN IF NOT EXISTS `{$key}` TEXT NULL";
                if (!mysqli_query($conn3, $AddColumnIfNotExist)) {
                    throw new Exception($AddColumnIfNotExist . " Error => " . mysqli_error($conn3), 1);
                }
            }

            $actions = ["INSERT INTO", ""];
            if (is_numeric($id) && $id <> "0") {
                $actions = ["UPDATE", " WHERE id = " . $id . " LIMIT 1"];
            }

            $InsertUpdate = "{$actions[0]} {$Nombre_Tabla} SET {$Valores} {$actions[1]}";

            if (!mysqli_query($conn3, $InsertUpdate)) {
                throw new Exception($InsertUpdate . " Error => " . mysqli_error($conn3), 1);
            }

            $id_insertado = is_numeric($id) && $id <> "0" ? $id : mysqli_insert_id($conn3);

            $Response = [
                "error" => null,
                "data"  => null,
                "msg"   => is_numeric($id) && $id <> "0" ? "Actualizado correctamente" : "Guardado correctamente",
            ];

            echo json_encode($Response);
            exit();
            break;

        case 'eliminar':

            $id     = $_POST['id'];
            $Delete = "UPDATE {$Nombre_Tabla} SET activo = '0' WHERE id = 'id'";

            if (!mysqli_query($conn3, $Delete)) {
                throw new Exception($Delete . " Error => " . mysqli_error($conn3), 1);
            }

            $Response = [
                "error" => null,
                "data"  => null,
                "msg"   => "Eliminado correctamente",
            ];

            echo json_encode($Response);
            exit();
            break;

        case 'obtener_id':

            $id_encrypted  = $_POST['id_encrypted'];
            $column_search = $_POST['column_search'];
            $tipo_cliente  = $_POST['tipo_cliente']; // * DISTINGUE PROPIETARIO Y CLIENTE

            $id    = decrypt($id_encrypted);
            $Query = "SELECT * FROM {$Nombre_Tabla} WHERE {$column_search} = '$id' AND tipo_cliente = '$tipo_cliente' LIMIT 1";
            $Result = mysqli_query($conn3, $Query);
            $Data   = [];

            // * CLIENTE DE FACTURACION EXISTENTE - SEA CLIENTE O PROVEEDOR
            if ($Result && mysqli_num_rows($Result) > 0) {
                $Data = mysqli_fetch_assoc($Result);
            } else {
                // ? SI ES CLIENTE
                if ($tipo_cliente == '1') {
                    $Query2 = "SELECT
                                CODI_CLIENTE AS Identificacion,
                                nombre_cliente AS Nombre,
                                nombre_cliente AS NombComercial,
                                direccion_cliente AS Direccion,
                                correo_cliente AS Correo,
                                cliente_id AS cliente_id
                                FROM cliente WHERE cliente_id = '$id' LIMIT 1";
                    $Result2 = mysqli_query($conn3, $Query2);
                    $Data    = [];
                    if ($Result2) {
                        $Data = mysqli_fetch_assoc($Result2);
                    }

                // ? SI ES PROVEEDOR
                } else if ($tipo_cliente == '2') {
                    $Query2 = "SELECT
                                rut AS Identificacion,
                                nombre AS Nombre,
                                nombre AS NombComercial,
                                direccion AS Direccion,
                                correo AS Correo,
                                id AS cliente_id
                                FROM sproveedores WHERE id = '$id' LIMIT 1";
                    $Result2 = mysqli_query($conn3, $Query2);
                    $Data    = [];
                    if ($Result2) {
                        $Data = mysqli_fetch_assoc($Result2);
                    }
                }
                $Data["id"] = 0;
            }

            $Data[$column_search] = $id;

            $Response = [
                "error" => null,
                "query" => $Query,
                "data"  => $Data,
                "msg"   => "Registro obtenido correctamente",
            ];

            echo json_encode($Response);
            exit();
            break;

        default:
            throw new Exception("Type desconocido", 1);
            break;
    }
} catch (\Throwable $th) {
    $Response = [
        "error" => $th->getMessage() . " On line => " . $th->getLine(),
        "data"  => null,
        "msg"   => "Ocurrio un error",
    ];

    echo json_encode($Response);
    exit();
}
