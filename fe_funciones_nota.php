<?php

function obtenerItemsNota($data)
{
    global $conn3;

    $itemsNota = [];
    $RowsDetalleImpuestos = [];

    $TotalServGravado = 0;
    $TotalServExento = 0;
    $TotalServExonerado = 0;
    $TotalMercaGravada = 0;
    $TotalMercaExenta = 0;
    $TotalMercaExonerada = 0;
    $TotalGravado = 0;
    $TotalExento = 0;
    $TotalExonerado = 0;
    $TotalOtrosCargos = 0;
    $TotalIVADevuelto = 0;
    $TotalDescuento = 0;
    $TotalImpuesto = 0;
    $TotalServNoSujeto = 0;
    $TotalMercaNoSujeta = 0;
    $TotalImpuestoAsumidoFabrica = 0;

    foreach ($data as $key => $item) {
        if ($item["check"] <> "on") {
            continue;
        }

        $idProducto    = $item["idProducto"];
        $categoria     = funcionMaster($idProducto, "ID", "tipo", "sinvetrios");
        $tipo_categoria = funcionMaster($categoria, "id", "tipo", "scategoria");
        $descuento     = is_numeric($item["Descuento_Numerico"]) ? floatval($item["Descuento_Numerico"]) : '0';

        $Impuesto_Numerico = is_numeric($item["Impuesto_Numerico"]) ? $item["Impuesto_Numerico"] : '0';
        $Impuesto_Textual  = is_numeric($item["Impuesto_Textual"]) ? $item["Impuesto_Textual"] : '0';

        if ($tipo_categoria == '2') { // ? SERVICIO
            if ($Impuesto_Textual > 0) { // ? SE LE APLICO IMPUESTO
                $TotalServGravado += $item["subTotal"];
                $TotalGravado += $item["subTotal"];
            } else { // ? NO SE LE APLICO IMPUESTO
                $TotalServExento += $item["subTotal"];
                $TotalExento += $item["subTotal"];
            }
        } else { // ? PRODUCTOS O ITEMS QUE NO SEAN SERVICIOS
            if ($Impuesto_Textual > 0) {
                $TotalMercaGravada += $item["subTotal"];
                $TotalGravado += $item["subTotal"];
            } else {
                $TotalMercaExenta += $item["subTotal"];
                $TotalExento += $item["subTotal"];
            }
        }

        $TotalDescuento += $descuento;
        $TotalImpuesto += $Impuesto_Numerico;

        $fe_cr_gti_unidadmedida   = funcionMaster($idProducto, "ID", "fe_cr_gti_unidadmedida", "sinvetrios");
        $fe_cr_gti_codigoproducto = funcionMaster($idProducto, "ID", "fe_cr_gti_codigoproducto", "sinvetrios");
        $referencia               = funcionMaster($idProducto, "ID", "referencia", "sinvetrios");
        $Iva_id_Producto          = funcionMaster($idProducto, "ID", "Iva_id", "sinvetrios");

        if ($fe_cr_gti_codigoproducto == '0') {
            $codxReferencia = funcionMaster($referencia, "codigo", "id", "fe_cr_gti_codigos_producto");
            if ($codxReferencia > 0) {
                $fe_cr_gti_codigoproducto = $referencia;
            }
        }

        $itemNota = [
            "Cantidad"             => $item["cantidad"],
            "UnidadMedida"         => $fe_cr_gti_unidadmedida,
            "Descripcion"          => $item["descripcion"],
            "PrecioUnitario"       => $item["base"],
            "CodTipo"              => "1",
            "CodProdServ"          => $referencia,
            "TipoTransaccion"      => "1",
            "Codigo"               => $fe_cr_gti_codigoproducto,
            "MontoDescuento"       => $descuento,
            "CodigoDescuento"      => "99",
            "CodigoDescuentoOTROS" => "General",
            "DetalleDescuento"     => "General",
            "MontoTotal"           => $item["Total"],
        ];

        $itemsNota[] = $itemNota;

        if ($Impuesto_Textual > 0) {
            $QueryImpuestoFe = "SELECT * FROM fe_cr_gti_impuestos WHERE siva_id = '$Iva_id_Producto' AND Activo = '1'";
            $ResultImpuestoFe = mysqli_query($conn3, $QueryImpuestoFe);
            $RowsImpuestoFe = [];
            if ($ResultImpuestoFe) {
                $RowsImpuestoFe = mysqli_fetch_assoc($ResultImpuestoFe);
            }

            $itemImpuesto = [
                "UsaServSalud"       => false,
                "CodigoImp"          => $RowsImpuestoFe["CodigoImp"],
                "CodigoOtroImpuesto" => $Impuesto_Numerico,
                "PorcentajeImp"      => $RowsImpuestoFe["PorcentajeImp"],
                "MontoImp"           => $Impuesto_Numerico,
                "FactorIVA"          => $RowsImpuestoFe["FactorIVA"],
                "CodigoTarifa"       => $RowsImpuestoFe["CodigoTarifa"],
            ];

            $RowsDetalleImpuestos[] = $itemImpuesto;
        }
    }

    $TotalVenta     = $TotalGravado + $TotalExento + $TotalExonerado;
    $TotalVentaNeta = $TotalVenta - $TotalDescuento;
    $TotalComprobante = $TotalVentaNeta + $TotalImpuesto + $TotalOtrosCargos - $TotalIVADevuelto;

    return [
        "impuestos"                   => $RowsDetalleImpuestos,
        "mediosPago"                  => [],
        "detalle"                     => $itemsNota,
        "TotalServGravado"            => $TotalServGravado,
        "TotalServExento"             => $TotalServExento,
        "TotalServExonerado"          => $TotalServExonerado,
        "TotalMercaGravada"           => $TotalMercaGravada,
        "TotalMercaExenta"            => $TotalMercaExenta,
        "TotalMercaExonerada"         => $TotalMercaExonerada,
        "TotalGravado"                => $TotalGravado,
        "TotalExento"                 => $TotalExento,
        "TotalExonerado"              => $TotalExonerado,
        "TotalOtrosCargos"            => $TotalOtrosCargos,
        "TotalIVADevuelto"            => $TotalIVADevuelto,
        "TotalVenta"                  => $TotalVenta,
        "TotalDescuento"              => $TotalDescuento,
        "TotalVentaNeta"              => $TotalVentaNeta,
        "TotalImpuesto"               => $TotalImpuesto,
        "TotalComprobante"            => $TotalComprobante,
        "TotalServNoSujeto"           => $TotalServNoSujeto,
        "TotalMercaNoSujeta"          => $TotalMercaNoSujeta,
        "TotalImpuestoAsumidoFabrica" => $TotalImpuestoAsumidoFabrica,
    ];
}

function obtenerJsonNota($client_fe, $operacion_id, $data, $type_factura)
{
    try {
        $datosFE                   = obtenerDatosComprobanteElectronico($operacion_id);
        $datosVendedor             = obtenerDatosVendedor();
        $datosComprador            = obtenerDatosComprador($client_fe);
        $datosItems                = obtenerItemsNota($data["datos_nc"]);
        $sucursalFactura           = funcionMaster($operacion_id, "idOperacion", "sucursal", "sOperacionInv");
        $datosSucursal             = obtenerDatosSucursal($sucursalFactura);
        $fe_cr_gti_condicion_venta = funcionMaster($operacion_id, "idOperacion", "fe_cr_gti_condicion_venta", "sOperacionInv");
        $fechaVencimiento          = funcionMaster($operacion_id, "idOperacion", "fechaVencimiento", "sOperacionInv") . "T00:00:00";
        $plazoCreditoDias          = date("Y-m-d", (strtotime($fechaVencimiento) - strtotime(date("Y-m-d"))));

        if (!is_numeric($datosVendedor["id"])) {
            throw new Exception("No existen datos de vendedor, no es posible continuar", 1);
        }

        if (!is_numeric($datosSucursal["id"])) {
            throw new Exception("No existen datos de sucursal, no es posible continuar", 1);
        }

        if (count($datosItems["items"]) < 1) {
            throw new Exception("No se seleccionaron items, por favor seleccionar al menos un item", 1);
        }

        $nota = [
            "Encabezado" => [
                "NumCuenta"        => $datosVendedor["NumCuenta"],
                "TipoDoc"          => $type_factura, // FACTURA ELECTRONICA ( COMPRA 1 - VENTA 8 )
                "NombComercial"    => $datosVendedor["NombComercial"],
                "CondicionVenta"   => $fe_cr_gti_condicion_venta,
                "Sucursal"         => $datosSucursal["codigo"],
                "Terminal"         => $datosSucursal["codigo_terminal"],
                "Moneda"           => $datosVendedor["moneda"],
                "SituacionEnvio"   => "1",
                "CodigoActividad"  => $datosVendedor["actividad_economica"],
                "FechaFactura"     => date("Y-m-d\TH:i:s"),
                "PlazoCredito"     => $plazoCreditoDias,
                "FechaVencimiento" => $fechaVencimiento,
                "MediosPagos"      => $datosItems["mediosPago"],
                "Receptor" => [
                    "Nombre"         => $datosComprador["Nombre"],
                    "NombComercial"  => $datosComprador["NombComercial"],
                    "TipoIdent"      => $datosComprador["TipoIdent"],
                    "Identificacion" => $datosComprador["Identificacion"],
                    "Provincia"      => $datosComprador["Provincia"],
                    "Canton"         => $datosComprador["Canton"],
                    "Distrito"       => $datosComprador["Distrito"],
                    "Direccion"      => $datosComprador["Direccion"],
                    "Correo"         => $datosComprador["Correo"],
                    "Copia"          => $datosComprador["Nombre"],
                    "AreaFax"        => $datosComprador["Nombre"],
                    "NumFax"         => $datosComprador["Nombre"],
                    "Destinatario"   => $datosComprador["NombComercial"],
                ],
            ],
            "Detalle" => $datosItems["detalle"],
            "Referencia" => [
                "TipoDocRef" => "1",
                "NumeroRef"  => $datosFE["Consecutivo"],
                "AccionRef"  => $data["AccionRef"],
                "FechaRef"   => date("Y-m-d\TH:i:s"),
                "RazonNota"  => $data["MotivoAjuste"],
            ],
            "Otros" => [
                "Notas" => $data["MotivoAjuste"],
            ],
            "Totales" => [
                "TotalServGravado"            => $datosItems["TotalServGravado"],
                "TotalServExento"             => $datosItems["TotalServExento"],
                "TotalServExonerado"          => $datosItems["TotalServExonerado"],
                "TotalMercaGravada"           => $datosItems["TotalMercaGravada"],
                "TotalMercaExenta"            => $datosItems["TotalMercaExenta"],
                "TotalMercaExonerada"         => $datosItems["TotalMercaExonerada"],
                "TotalGravado"                => $datosItems["TotalGravado"],
                "TotalExento"                 => $datosItems["TotalExento"],
                "TotalExonerado"              => $datosItems["TotalExonerado"],
                "TotalOtrosCargos"            => $datosItems["TotalOtrosCargos"],
                "TotalIVADevuelto"            => $datosItems["TotalIVADevuelto"],
                "TotalVenta"                  => $datosItems["TotalVenta"],
                "TotalDescuento"              => $datosItems["TotalDescuento"],
                "TotalVentaNeta"              => $datosItems["TotalVentaNeta"],
                "TotalImpuesto"               => $datosItems["TotalImpuesto"],
                "TotalComprobante"            => $datosItems["TotalComprobante"],
                "TotalServNoSujeto"           => $datosItems["TotalServNoSujeto"],
                "TotalMercaNoSujeta"          => $datosItems["TotalMercaNoSujeta"],
                "TotalImpuestoAsumidoFabrica" => $datosItems["TotalImpuestoAsumidoFabrica"],
            ],
            "Lineas" => [
                "Impuestos" => $datosItems["impuestos"],
            ],
        ];

        return [
            "error" => null,
            "msg"   => 'Datos Nota correctos',
            "data"  => $nota,
        ];
    } catch (\Throwable $th) {
        return [
            "error" => $th->getMessage() . " Linea: " . $th->getLine(),
            "msg"   => 'Error al obtener datos de nota',
            "data"  => null,
        ];
    }
}

function guardarComprobanteElectronicoNC($response, $idOperacion, $idClienteFe, $tipo)
{
    try {
        global $conn3;
        $TableComprobantes = 'fe_cr_gti_comprobantes_electronicos_nota';

        $NumCarga      = mysqli_real_escape_string($conn3, reem(trim($response['NumCarga'])));
        $Estado        = mysqli_real_escape_string($conn3, reem(trim($response['Estado'])));
        $Error         = mysqli_real_escape_string($conn3, reem(trim($response['Error'])));
        $FechaRes      = mysqli_real_escape_string($conn3, reem(trim($response['Fecha'])));
        $Codigo        = mysqli_real_escape_string($conn3, reem(trim($response['Respuestas']['Codigo'])));
        $NumDoc        = mysqli_real_escape_string($conn3, reem(trim($response['Respuestas']['NumDoc'])));
        $IdDocumento   = mysqli_real_escape_string($conn3, reem(trim($response['Respuestas']['IdDocumento'])));
        $NumInterno    = mysqli_real_escape_string($conn3, reem(trim($response['Respuestas']['NumInterno'])));
        $Consecutivo   = mysqli_real_escape_string($conn3, reem(trim($response['Respuestas']['Consecutivo'])));
        $ClaveNumerica = mysqli_real_escape_string($conn3, reem(trim($response['Respuestas']['ClaveNumerica'])));
        $Error2        = mysqli_real_escape_string($conn3, reem(trim($response['Respuestas']['Error'])));
        $Detalle       = mysqli_real_escape_string($conn3, reem(trim($response['Respuestas']['Detalle'])));

        $CreateTable = "CREATE TABLE IF NOT EXISTS {$TableComprobantes} (
            id int(11) PRIMARY KEY NOT NULL AUTO_INCREMENT,
            fecha_registro datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            fecha_actualizacion datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            NumCarga TEXT NULL,
            Estado TEXT NULL,
            Error TEXT NULL,
            FechaRes TEXT NULL,
            Codigo TEXT NULL,
            NumDoc TEXT NULL,
            IdDocumento TEXT NULL,
            NumInterno TEXT NULL,
            Consecutivo TEXT NULL,
            ClaveNumerica TEXT NULL,
            Error2 TEXT NULL,
            Detalle TEXT NULL,
            XML_Crudo LONGTEXT NULL,
            XML LONGTEXT NULL,
            PDF LONGTEXT NULL,
            tipo VARCHAR(45) NOT NULL,
            soperacioninv_id INT(11) NOT NULL,
            usuario_id INT(11) NOT NULL,
            cliente_fe_id INT(11) NOT NULL,
            ID_principal INT(11) NOT NULL,
            comprobante_produccion INT(11) NOT NULL
        )";

        mysqli_query($conn3, $CreateTable);

        $datosVendedor = obtenerDatosVendedor();

        $InsertComprobante = "INSERT INTO {$TableComprobantes} SET
            NumCarga = '$NumCarga',
            Estado = '$Estado',
            Error = '$Error',
            FechaRes = '$FechaRes',
            Codigo = '$Codigo',
            NumDoc = '$NumDoc',
            IdDocumento = '$IdDocumento',
            NumInterno = '$NumInterno',
            Consecutivo = '$Consecutivo',
            ClaveNumerica = '$ClaveNumerica',
            Error2 = '$Error2',
            Detalle = '$Detalle',
            soperacioninv_id = '$idOperacion',
            tipo = '$tipo',
            usuario_id = '{$_SESSION['ID']}',
            cliente_fe_id = '$idClienteFe',
            comprobante_produccion = '{$datosVendedor['modo']}',
            ID_principal = '{$_SESSION['ID_principal']}'";

        mysqli_query($conn3, $InsertComprobante);

        return [
            "data"  => null,
            "error" => null,
            "msg"   => 'Comprobante creado correctamente',
        ];
    } catch (\Throwable $th) {
        return [
            "data"  => null,
            "error" => $th->getCode() . " On line " . $th->getLine(),
            "msg"   => 'Error al crear comprobante',
        ];
    }
}

function ajustarDatosSOperacionInv($idOperacion, $data)
{
    try {
        global $conn3;

        if ($data["datos_nc"] && !empty($data["datos_nc"])) {
            foreach ($data["datos_nc"] as $key => $item) {
                if ($item["check"] <> "on") {
                    continue;
                }

                $idSDetalleOper     = $item["idSDetalleOper"];
                $Impuesto_Numerico  = $item["Impuesto_Numerico"];
                $base               = $item["base"];
                $totalbase          = $item["totalbase"];
                $Descuento_Textual  = $item["Descuento_Textual"];
                $Descuento_Numerico = $item["Descuento_Numerico"];
                $Total              = $item["Total"];
                $porcentajeImpuesto = $item["porcentajeImpuesto"];

                $UpdateSDetalleOper = "UPDATE sDetalleOper
                                        SET
                                        Impuesto_Textual    = '$porcentajeImpuesto',
                                        Impuesto_Numerico   = '$Impuesto_Numerico',
                                        base                = '$base',
                                        totalbase           = '$totalbase',
                                        Descuento_Textual   = '$Descuento_Textual',
                                        Descuento_Numerico  = '$Descuento_Numerico',
                                        Total               = '$Total'
                                        WHERE id='$idSDetalleOper'
                                        LIMIT 1";

                mysqli_query($conn3, $UpdateSDetalleOper);
            }

            $QuerySumSDetalleOper = "SELECT
                                        SUM(totalbase) as sumTotalbase,
                                        SUM(cantidad) as sumCantidad,
                                        SUM(subTotal) as sumSubTotal,
                                        SUM(Descuento_Numerico) as sumDescuento,
                                        SUM(Impuesto_Numerico) as sumImpuesto,
                                        SUM(Total) as sumTotal
                                    FROM sDetalleOper
                                    WHERE estado = '1'
                                    AND idOperacion = '$idOperacion'";

            $ResultSumSDetalleOper = mysqli_query($conn3, $QuerySumSDetalleOper);

            if ($ResultSumSDetalleOper) {
                while ($rowMotorizado = mysqli_fetch_array($ResultSumSDetalleOper)) {
                    $sumTotalbase = $rowMotorizado['sumTotalbase'];
                    $sumCantidad  = $rowMotorizado['sumCantidad'];
                    $sumDescuento = $rowMotorizado['sumDescuento'];
                    $sumImpuesto  = $rowMotorizado['sumImpuesto'];
                    $sumTotal     = $rowMotorizado['sumTotal'];
                }

                $UpdateSOperacionInv = "UPDATE sOperacionInv
                                        SET
                                            impuestoBase = '$sumImpuesto',
                                            totalBruto = '$sumTotalbase',
                                            totalNeto = '$sumTotal',
                                            cantidadProduc = '$sumCantidad',
                                            descuentos = '$sumDescuento'
                                        WHERE idOperacion = '$idOperacion' LIMIT 1";

                mysqli_query($conn3, $UpdateSOperacionInv);
            }
        }

        return [
            "data"  => null,
            "error" => null,
            "msg"   => 'Datos actualizados correctamente',
        ];
    } catch (\Throwable $th) {
        $error = $th->getMessage() . " On line " . $th->getLine();
        return [
            "data"  => null,
            "error" => $error,
            "msg"   => 'Factura electronica emitida correctamente, ocurrio un error al actualizar los registros locales',
        ];
    }
}
