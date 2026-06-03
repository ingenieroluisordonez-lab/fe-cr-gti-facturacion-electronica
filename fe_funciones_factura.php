<?php

function obtenerDatosVendedor()
{
    global $conn3;

    $ID_principal = $_SESSION["ID_principal"];
    $QueryConfigFe = "SELECT * FROM fe_cr_gti_config WHERE ID_principal = '$ID_principal' AND activo='1'";
    $ResultConfigFe = mysqli_query($conn3, $QueryConfigFe);
    $RowsConfigFE = [];
    if ($ResultConfigFe) {
        $RowsConfigFE = mysqli_fetch_assoc($ResultConfigFe);
    }
    return $RowsConfigFE;
}

function obtenerDatosComprador($client_fe, $type_cliente = 1)
{
    global $conn3;

    $QueryDatosClienteFe = "SELECT * FROM fe_cr_gti_cliente WHERE id = '$client_fe' AND activo='1'";
    $ResultDatosClienteFe = mysqli_query($conn3, $QueryDatosClienteFe);
    $RowsDatosClienteFe = [];
    if ($ResultDatosClienteFe) {
        $RowsDatosClienteFe = mysqli_fetch_assoc($ResultDatosClienteFe);
    }
    return $RowsDatosClienteFe;
}

function obtenerDatosSucursal($sucursal_id)
{
    global $conn3;
    $QueryDatosSucursalFe = "SELECT * FROM fe_cr_gti_sucursales WHERE sucursal_id = '$sucursal_id' AND activo='1'";
    $ResultDatosSucursalFe = mysqli_query($conn3, $QueryDatosSucursalFe);
    $RowsDatosSucursalFe = [];
    if ($ResultDatosSucursalFe) {
        $RowsDatosSucursalFe = mysqli_fetch_assoc($ResultDatosSucursalFe);
    }
    return $RowsDatosSucursalFe;
}

function obtenerDatosComprobanteElectronico($soperacioninv_id)
{
    global $conn3;
    $QueryDatosCE = "SELECT * FROM fe_cr_gti_comprobantes_electronicos WHERE soperacioninv_id = '$soperacioninv_id'";
    $ResultDatosCE = mysqli_query($conn3, $QueryDatosCE);
    $RowsDatosCE = [];
    if ($ResultDatosCE) {
        $RowsDatosCE = mysqli_fetch_assoc($ResultDatosCE);
    }
    return $RowsDatosCE;
}

function obtenerDatosSOperacionInv($idOperacion)
{
    global $conn3;
    $QueryDatosSOper = "SELECT * FROM sOperacionInv WHERE idOperacion = '$idOperacion'";
    $ResultDatoSOper = mysqli_query($conn3, $QueryDatosSOper);
    $RowsDatosSOper = [];
    if ($ResultDatoSOper) {
        $RowsDatosSOper = mysqli_fetch_assoc($ResultDatoSOper);
    }
    return $RowsDatosSOper;
}

function obtenerItemsFE($operacion_id)
{
    global $conn3;
    $QueryDetalleOper = "SELECT * FROM sDetalleOper WHERE idOperacion = '$operacion_id'";
    $ResultDetalleOper = mysqli_query($conn3, $QueryDetalleOper);
    $RowsDetalleOper = [];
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

    if ($ResultDetalleOper) {
        foreach ($ResultDetalleOper as $index => $Row) {
            $idProducto = $Row["idProducto"];
            $categoria = funcionMaster($idProducto, "ID", "tipo", "sinvetrios");
            $tipo_categoria = funcionMaster($categoria, "id", "tipo", "scategoria");
            $descuento = is_numeric($Row["Descuento_Numerico"]) ? floatval($Row["Descuento_Numerico"]) : '0';

            $Impuesto_Numerico = is_numeric($Row["Impuesto_Numerico"]) ? $Row["Impuesto_Numerico"] : '0';
            $Impuesto_Textual  = is_numeric($Row["Impuesto_Textual"]) ? $Row["Impuesto_Textual"] : '0';

            if ($tipo_categoria == '2') { // ? SERVICIO
                if ($Impuesto_Textual > 0) { // ? SE LE APLICO IMPUESTO
                    $TotalServGravado += $Row["subTotal"];
                    $TotalGravado += $Row["subTotal"];
                } else { // ? NO SE LE APLICO IMPUESTO
                    $TotalServExento += $Row["subTotal"];
                    $TotalExento += $Row["subTotal"];
                }
            } else { // ? PRODUCTOS O ITEMS QUE NO SEAN SERVICIOS
                if ($Impuesto_Textual > 0) {
                    $TotalMercaGravada += $Row["subTotal"];
                    $TotalGravado += $Row["subTotal"];
                } else {
                    $TotalMercaExenta += $Row["subTotal"];
                    $TotalExento += $Row["subTotal"];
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

            $itemFe = [
                "Cantidad"              => $Row["cantidad"],
                "UnidadMedida"          => $fe_cr_gti_unidadmedida,
                "Descripcion"           => $Row["descripcion"],
                "PrecioUnitario"        => $Row["base"],
                "CodTipo"               => "1",
                "CodProdServ"           => $referencia,
                "TipoTransaccion"       => "1",
                "Codigo"                => $fe_cr_gti_codigoproducto,
                "MontoDescuento"        => $descuento,
                "CodigoDescuento"       => "99",
                "CodigoDescuentoOTROS"  => "General",
                "DetalleDescuento"      => "General",
                "MontoTotal"            => $Row["subTotal"],
            ];

            $RowsDetalleOper[] = $itemFe;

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
    }

    $TotalVenta     = $TotalGravado + $TotalExento + $TotalExonerado;
    $TotalVentaNeta = $TotalVenta - $TotalDescuento;
    $TotalComprobante = $TotalVentaNeta + $TotalImpuesto + $TotalOtrosCargos - $TotalIVADevuelto;

    $QueryDetalleMetodos = "SELECT metodo_pago, nota_pago FROM sDetalleMetodosPagos WHERE idOperacion = '$operacion_id' AND Activo = '1'";
    $ResultDetalleMetodos = mysqli_query($conn3, $QueryDetalleMetodos);
    $RowsMetodosPagoOper = [];
    if ($ResultDetalleMetodos) {
        foreach ($ResultDetalleMetodos as $RowM) {
            $metodo_pago  = $RowM["metodo_pago"];
            $valor_pago   = $RowM["nota_pago"];

            $metodo_pago_fe     = funcionMaster($metodo_pago, "id", "fe_cr_gti_id", "Medios_Pago");
            $nombre_metodo_pago = funcionMaster($metodo_pago, "id", "Nombre", "Medios_Pago");

            if (!is_numeric($metodo_pago_fe)) {
                $metodo_pago_fe = "99";
            }

            $RowMPFE = [
                "TipoMedioPago"  => $metodo_pago_fe,
                "TotalMedioPago" => $valor_pago,
            ];

            // * SOLO APLICA CUANDO ES UN METODO DE PAGO DESCONOCIDO
            if ($metodo_pago_fe == '99') {
                $RowMPFE["MedioPagoOtros"] = $nombre_metodo_pago;
            }

            $RowsMetodosPagoOper[] = $RowMPFE;
        }
    }

    return [
        "impuestos"                   => $RowsDetalleImpuestos,
        "mediosPago"                  => $RowsMetodosPagoOper,
        "detalle"                     => $RowsDetalleOper,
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
        "fechaVencimiento"            => funcionMaster($operacion_id, "idOperacion", "fechaVencimiento", "sOperacionInv"),
    ];
}

function obtenerJsonFactura($client_fe, $operacion_id, $type_factura = 1, $type_cliente = 1)
{
    try {
        $datosVendedor = obtenerDatosVendedor();
        if (!is_numeric($datosVendedor["id"])) {
            throw new Exception("No existen datos de vendedor, no es posible continuar", 1);
        }

        $datosComprador            = obtenerDatosComprador($client_fe, $type_cliente);
        $datosItems                = obtenerItemsFE($operacion_id);
        $sucursalFactura           = funcionMaster($operacion_id, "idOperacion", "sucursal", "sOperacionInv");
        $fe_cr_gti_condicion_venta = funcionMaster($operacion_id, "idOperacion", "fe_cr_gti_condicion_venta", "sOperacionInv");
        $datosSucursal             = obtenerDatosSucursal($sucursalFactura);

        if (!is_numeric($datosSucursal["id"])) {
            throw new Exception("No existen datos de sucursal, no es posible continuar", 1);
        }

        $fechaVencimiento = $datosItems["fechaVencimiento"] . "T00:00:00";
        $plazoCreditoDias = date("Y-m-d", (strtotime($fechaVencimiento) - strtotime(date("Y-m-d"))));

        $factura = [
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
                "FechaVencimiento" => $datosItems["fechaVencimiento"],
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
            ],
            "Otros" => [
                "Notas" => funcionMaster($operacion_id, "idOperacion", "nota", "sOperacionInv"),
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
            "msg"   => 'Datos FE correctos',
            "data"  => $factura,
        ];
    } catch (\Throwable $th) {
        return [
            "error" => $th->getMessage() . " Linea: " . $th->getLine(),
            "msg"   => 'Error al obtener datos de FE',
            "data"  => null,
        ];
    }
}

function enviarDocumento($data, $isProduction = true)
{
    $url     = "https://www.facturaelectronica.cr/ApiCargaFactura/api/Documentos/CargarDocumento";
    $urlTest = "https://pruebas.gticr.com/AplicacionFEPruebas/4.4/ApiCargaFactura/api/Documentos/CargarDocumento";

    $datosVendedor = obtenerDatosVendedor();
    $query_params  = "?pNumCuenta=" . $datosVendedor["NumCuenta"]
        . "&pUsuario=" . $datosVendedor["api_user"]
        . "&pClave=" . $datosVendedor["api_key"];

    if (!$isProduction) {
        $url = $urlTest;
    }
    $url .= $query_params;

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL            => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING       => '',
        CURLOPT_MAXREDIRS      => 10,
        CURLOPT_TIMEOUT        => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST  => 'POST',
        CURLOPT_POSTFIELDS     => $data,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
    ]);

    $response    = curl_exec($curl);
    $staus_code  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);

    $respuesta = [
        "data"  => $response,
        "error" => null,
        "msg"   => 'Documento enviado',
    ];

    if ($staus_code < 200 || $staus_code > 299) {
        $respuesta = [
            "data"  => $response,
            "error" => $staus_code,
            "msg"   => 'Error al enviar documento',
        ];
    }

    return $respuesta;
}

function obtenerYGuardarXml($consecutivo, $isProduction = true)
{
    try {
        global $conn3;

        $url     = "https://www.facturaelectronica.cr/ApiCargaFactura/api/Documentos/ConsultaXMLRespuesta";
        $urlTest = "https://pruebas.gticr.com/AplicacionFEPruebas/4.4/ApiCargaFactura/api/Documentos/ConsultaXMLRespuesta";

        $datosVendedor = obtenerDatosVendedor();
        $query_params  = "?pNumCuenta=" . urlencode($datosVendedor["NumCuenta"])
            . "&pUsuario=" . urlencode($datosVendedor["api_user"])
            . "&pClave=" . urlencode($datosVendedor["api_key"])
            . "&pConsecutivo=" . urlencode($consecutivo);

        if (!$isProduction) {
            $url = $urlTest;
        }
        $url .= $query_params;

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'GET',
            CURLOPT_HTTPHEADER     => ['Accept: application/xml'],
        ]);

        $response    = curl_exec($curl);
        $status_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $curl_error  = curl_error($curl);
        curl_close($curl);

        $respuesta = [
            "data"  => null,
            "error" => null,
            "msg"   => '',
        ];

        if ($curl_error) {
            $respuesta['error'] = $curl_error;
            $respuesta['msg']   = 'Error en la conexión cURL';
            return $respuesta;
        }

        $xml        = null;
        $xml_errors = null;

        if ($response) {
            libxml_use_internal_errors(true);
            $xml        = simplexml_load_string($response);
            $xml_errors = libxml_get_errors();
            libxml_clear_errors();
        }

        if ($status_code >= 200 && $status_code < 300) {
            $respuesta['msg']  = 'Documento obtenido correctamente';
            $respuesta['data'] = [
                'xml_object'   => $xml,
                'raw_response' => $response,
                'xml_errors'   => $xml_errors,
                'status_code'  => $status_code,
            ];
        } else {
            $respuesta['error'] = $status_code;
            $respuesta['msg']   = 'Error al obtener documento';
            $respuesta['data']  = [
                'raw_response' => $response,
                'status_code'  => $status_code,
            ];
        }

        if ($respuesta['error']) {
            return $respuesta;
        }

        $XML_Crudo = mysqli_real_escape_string($conn3, $respuesta['data']["raw_response"]);
        $XML       = mysqli_real_escape_string($conn3, $respuesta['data']["xml_object"]);
        $UpdateXml = "UPDATE fe_cr_gti_comprobantes_electronicos
                      SET XML_Crudo = '$XML_Crudo', XML = '$XML'
                      WHERE Consecutivo = '$consecutivo' LIMIT 1";

        if (!mysqli_query($conn3, $UpdateXml)) {
            throw new Exception("Error al guardar XML: " . $UpdateXml . " . Error => " . mysqli_error($conn3), 1);
        }

        return $respuesta;
    } catch (\Throwable $th) {
        return [
            "data"  => null,
            "error" => $th->getMessage() . " " . $th->getLine(),
            "msg"   => 'Error al obtener documento',
        ];
    }
}

function obtenerYGuardarPdf($consecutivo, $isProduction = true, $tipo)
{
    try {
        global $conn3;

        $url     = "https://www.facturaelectronica.cr/ApiCargaFactura/api/Documentos/ObtenerBytesPdfEmision";
        $urlTest = "https://pruebas.gticr.com/AplicacionFEPruebas/ApiCargaFactura/api/Documentos/ObtenerBytesPdfEmision";

        $datosVendedor = obtenerDatosVendedor();
        $query_params  = "?numCuenta=" . urlencode($datosVendedor["NumCuenta"])
            . "&usuario=" . urlencode($datosVendedor["api_user"])
            . "&clave=" . urlencode($datosVendedor["api_key"])
            . "&consecutivo=" . urlencode($consecutivo);

        if (!$isProduction) {
            $url = $urlTest;
        }
        $url .= $query_params;

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'GET',
            CURLOPT_HTTPHEADER     => ['Accept: application/json'],
        ]);

        $response    = curl_exec($curl);
        $status_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $curl_error  = curl_error($curl);
        curl_close($curl);

        $respuesta = [
            "data"  => null,
            "error" => null,
            "msg"   => '',
        ];

        if ($curl_error) {
            $respuesta['error'] = $curl_error;
            $respuesta['msg']   = 'Error en la conexión cURL';
            return $respuesta;
        }

        $json_response = json_decode($response, true);

        if ($status_code >= 200 && $status_code < 300) {
            if (isset($json_response['Datos'])) {
                $pdf_content = $json_response['Datos'];

                $pdf_escaped = mysqli_real_escape_string($conn3, $pdf_content);
                $updateQuery = "UPDATE fe_cr_gti_comprobantes_electronicos
                                SET PDF = '$pdf_escaped'
                                WHERE Consecutivo = '$consecutivo' LIMIT 1";

                if (!mysqli_query($conn3, $updateQuery)) {
                    throw new Exception("Error al guardar PDF: " . mysqli_error($conn3), 1);
                }

                $respuesta['msg']  = 'PDF obtenido y guardado correctamente';
                $respuesta['data'] = [
                    'consecutivo' => $consecutivo,
                    'status_code' => $status_code,
                    'tamano_pdf'  => strlen($pdf_content),
                ];
            } else {
                $respuesta['error'] = 'Estructura JSON inesperada';
                $respuesta['msg']   = 'La respuesta no contiene el nodo Datos esperado';
                $respuesta['data']  = [
                    'raw_response'  => $response,
                    'json_response' => $json_response,
                    'status_code'   => $status_code,
                ];
            }
        } else {
            $respuesta['error'] = $status_code;
            $respuesta['msg']   = 'Error al obtener PDF';
            $respuesta['data']  = [
                'raw_response'  => $response,
                'json_response' => $json_response,
                'status_code'   => $status_code,
            ];
        }

        return $respuesta;
    } catch (\Throwable $th) {
        return [
            "data"  => null,
            "error" => $th->getMessage() . " " . $th->getLine(),
            "msg"   => 'Error al obtener documento',
        ];
    }
}

function log_fe($response, $idOperacion, $idClienteFe, $typeCliente = 1)
{
    try {
        global $conn3;
        $TableLog = 'fe_cr_gti_error_log';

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

        $status_log = $response["Error"] != 'OK' ? "error" : "success";

        $CreateTable = "CREATE TABLE IF NOT EXISTS {$TableLog} (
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
            estado VARCHAR(45) NOT NULL,
            soperacioninv_id INT(11) NOT NULL,
            usuario_id INT(11) NOT NULL,
            cliente_fe_id INT(11) NOT NULL,
            type_cliente_fe INT(2) NOT NULL COMMENT '1 = cliente, 2 = proveedor',
            ID_principal INT(11) NOT NULL
        )";

        mysqli_query($conn3, $CreateTable);

        $InsertLog = "INSERT INTO {$TableLog} SET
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
            estado = '{$status_log}',
            soperacioninv_id = '$idOperacion',
            usuario_id = '{$_SESSION['ID']}',
            cliente_fe_id = '$idClienteFe',
            type_cliente_fe = '$typeCliente',
            ID_principal = '{$_SESSION['ID_principal']}'";

        mysqli_query($conn3, $InsertLog);

        return [
            "data"  => null,
            "error" => null,
            "msg"   => 'Log creado',
        ];
    } catch (\Throwable $th) {
        return [
            "data"  => null,
            "error" => $th->getCode() . " On line " . $th->getLine(),
            "msg"   => 'Error al crear log',
        ];
    }
}

function guardarComprobanteElectronico($response, $idOperacion, $idClienteFe, $type_comprobante)
{
    try {
        global $conn3;
        $TableComprobantes = 'fe_cr_gti_comprobantes_electronicos';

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
            soperacioninv_id INT(11) NOT NULL,
            usuario_id INT(11) NOT NULL,
            cliente_fe_id INT(11) NOT NULL,
            ID_principal INT(11) NOT NULL
        )";

        mysqli_query($conn3, $CreateTable);

        $datosVendedor = obtenerDatosVendedor();

        $AddColumns = "ALTER TABLE {$TableComprobantes}
                        ADD COLUMN IF NOT EXISTS comprobante_produccion TINYINT(1) NOT NULL DEFAULT 0,
                        ADD COLUMN IF NOT EXISTS comprobante_tipo VARCHAR(45) NULL DEFAULT NULL";
        mysqli_query($conn3, $AddColumns);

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
            usuario_id = '{$_SESSION['ID']}',
            cliente_fe_id = '$idClienteFe',
            comprobante_produccion = '{$datosVendedor['modo']}',
            comprobante_tipo = '$type_comprobante',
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
