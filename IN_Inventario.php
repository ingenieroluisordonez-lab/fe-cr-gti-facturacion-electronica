<?php
include 'header.php';
include 'menu.php';
$ID_principal = $_SESSION['ID_principal'];
$queryList = mysqli_query($conn3, "SELECT moneda FROM config WHERE (ID_Usuario = '{$_SESSION['ID']}' OR ID_Usuario = '{$_SESSION['ID_principal']}') LIMIT 1");
$rowConfig = mysqli_fetch_array($queryList);
$moneda = $rowConfig['moneda'];

$step = "0.01";
$EstiloOcultar = "";

function CargarFotos_Inventario($idproducto, $Documentos)
{
  include 'funciones/conn3.php';
  if (!empty($Documentos['name'])) {
    define('UPLOAD_DIR', 'FotosInventario/');
    $img = $Documentos['tmp_name'];
    $name = $Documentos['name'];
    $name = str_replace(' ', '', $name);
    $name = str_replace('__', '_', $name);
    $name = str_replace("'", "", $name);
    if ($img <> "") {
      $fechahora = date("Y-m-d_H-i-s");
      $nombre_foto = "{$idproducto}__{$fechahora}__{$name}";
      $success = move_uploaded_file($Documentos['tmp_name'], UPLOAD_DIR . $nombre_foto);
      if (!empty($success)) {
        $ArregloDocumentos["Nombre"] = $nombre_foto;
      }
    }
    return $ArregloDocumentos;
  } else {
    return 'No se han seleccionado archivos para subir.<br>';
  }
}

$_POST = DatosIngresarMysqli($_POST);
$Nombre_Tabla = "sinvetrios";

// OPTIMIZACIÓN: Crear índices si no existen
$check_indexes = mysqli_query($conn3, "SHOW INDEX FROM sinvetrios WHERE Key_name = 'idx_principal_estado'");
if (mysqli_num_rows($check_indexes) == 0) {
    mysqli_query($conn3, "ALTER TABLE sinvetrios ADD INDEX idx_principal_estado (ID_principal, estado)");
    mysqli_query($conn3, "ALTER TABLE sinvetrios ADD INDEX idx_tipo (tipo)");
    mysqli_query($conn3, "ALTER TABLE sinvetrios ADD INDEX idx_descripcion (descripcion(100))");
}

// Verificar si hay categorías y depósitos configurados
$qCatCount = mysqli_query($conn3, "SELECT COUNT(*) as total FROM scategoria WHERE (ID_principal = '{$_SESSION['ID']}' OR ID_principal = '{$_SESSION['ID_principal']}') AND Activo = '1'");
$rCatCount = mysqli_fetch_assoc($qCatCount);
$sinCategorias = ($rCatCount['total'] == 0);

$qDepCount = mysqli_query($conn3, "SELECT COUNT(*) as total FROM dep WHERE (ID_principal = '{$_SESSION['ID']}' OR ID_principal = '{$_SESSION['ID_principal']}') AND activo = 1");
$rDepCount = mysqli_fetch_assoc($qDepCount);
$sinDepositos = ($rDepCount['total'] == 0);

#Inicio
if (isset($_POST['Guardar_Informacion_Pagina'])) {

  $tabla = mysqli_query($conn3, "SHOW TABLES LIKE '{$Nombre_Tabla}'");
  $nrowtabla = mysqli_num_rows($tabla);
  if ($nrowtabla == 1) {
    foreach ($_POST["Arreglo"] as $key => $value) {
      $Campo = mysqli_query($conn3, "show COLUMNS from {$Nombre_Tabla} WHERE Field = '{$key}';");
      $nrowCampo = mysqli_num_rows($Campo);
      if ($nrowCampo == 0) {
        mysqli_query($conn3, "ALTER TABLE `{$Nombre_Tabla}` ADD `{$key}` TEXT NULL  COMMENT 'creado desde in_inventario';");
      }
    }
  }

  $Campos = "";
  $Valores = "";
  foreach ($_POST["Arreglo"] as $key => $value) {
    $Campos .= $key . ',';
    $ValoresArray = array();
    if (is_array($value)) {
      foreach ($value as $key1 => $value1) {
        $ValoresArray[] = reem($value1);
      }
      $ListaFinal = json_encode($ValoresArray, JSON_UNESCAPED_UNICODE);
      $Valores .= "'{$ListaFinal}',";
    } else {
      if ($value === '' && (strpos($key, 'fecha') !== false || strpos($key, 'date') !== false)) {
        $Valores .= "NULL,";
      } else {
        $value = reem($value);
        $Valores .= "'{$value}',";
      }
    }
  }
  $Campos = trim($Campos, ',');
  $Valores = trim($Valores, ',');

  $usuario_id = $_POST['usuario_id'];

  $queryList = mysqli_query($conn3, "INSERT INTO {$Nombre_Tabla} (ID_principal,usuario_id,{$Campos}) VALUES ('$ID_principal','$usuario_id',{$Valores});");

  $ruta = htmlentities($_SERVER['PHP_SELF']);
  $idInventario_sincodificar = (mysqli_insert_id($conn3));
  $idInventario = base64_encode(mysqli_insert_id($conn3));

  for ($i = 0; $i < 4; $i++) {
    if ($_FILES["Documentos_$i"]['name'] != "") {
      $ext = explode(".", $_FILES["Documentos_$i"]['name']);
      $ext = strtolower(end($ext));
      if (in_array($ext, ['php', 'html', 'js', 'css', 'exe', 'sh', 'bat', 'pl', 'py', 'rb', 'jar', 'jsp', 'asp', 'aspx', 'cer', 'dll'])) {
        // nada
      } else {
        $DatosDocumentos = CargarFotos_Inventario($idInventario_sincodificar, $_FILES["Documentos_$i"]);
        $Doc_Nombre = $DatosDocumentos["Nombre"];
        $Respuesta = mysqli_query($conn3, "UPDATE {$Nombre_Tabla} SET img$i='$Doc_Nombre' WHERE id = '$idInventario_sincodificar' LIMIT 1;");
      }
    }
  }

  if ($queryList != true) {
    echo "<script language='Javascript'> window.location='{$ruta}?error=Hubo Un Error Al Guardar el inventario'</script>";
  } else {
    echo "<script language='Javascript'> window.location='IN_InventarioCategoria?FAID=$idInventario'</script>";
  }
}

///////////////////////////////////////////////////////////////////////////

if (isset($_POST['Actualizar_Informacion_Pagina'])) {
  $Campos = "";
  $arreglo_id = $_POST['arreglo_id'];
  
  foreach ($_POST["Arreglo"] as $key => $value) {
    $ValoresArray = array();
    if (is_array($value)) {
      foreach ($value as $key1 => $value1) {
        $ValoresArray[] = $value1;
      }
      $value = json_encode($ValoresArray, JSON_UNESCAPED_UNICODE);
    } else {
      if ($value === '' && (strpos($key, 'fecha') !== false || strpos($key, 'date') !== false)) {
        $Campos .= "{$key} = NULL,";
        continue;
      }
    }
    $Campos .= "{$key} = '{$value}',";
  }
  $Campos = trim($Campos, ',');

  $queryList = mysqli_query($conn3, "UPDATE {$Nombre_Tabla} SET {$Campos} WHERE id = '{$arreglo_id}' LIMIT 1;");
  $errorx = mysqli_error($conn3);

  if ($_POST["Arreglo"]["sustitutos"] == null) {
    $queryList1 = mysqli_query($conn3, "UPDATE {$Nombre_Tabla} SET sustitutos='' WHERE id = '{$arreglo_id}' LIMIT 1;");
  }

  if ($_POST["Arreglo"]["proveedores"] == null) {
    $queryList1 = mysqli_query($conn3, "UPDATE {$Nombre_Tabla} SET proveedores='' WHERE id = '{$arreglo_id}' LIMIT 1;");
  }

  for ($i = 0; $i < 4; $i++) {
    if ($_FILES["Documentos_$i"]['name'] != "") {
      $DatosDocumentos = CargarFotos_Inventario($arreglo_id, $_FILES["Documentos_$i"]);
      $Doc_Nombre = $DatosDocumentos["Nombre"];
      $Respuesta = mysqli_query($conn3, "UPDATE {$Nombre_Tabla} SET img$i='$Doc_Nombre' WHERE id = '$arreglo_id' LIMIT 1;");
    }
  }

  $ruta = htmlentities($_SERVER['PHP_SELF']);
  $idInventario = base64_encode($arreglo_id);

  if ($queryList != true) {
    die("<h1>" . $errorx . "</h1>");
    echo "<script language='Javascript'> window.location='{$ruta}?error=Hubo Un Error Al Actualizar Los Datos'</script>";
  } else {
    echo "<script language='Javascript'> window.location='IN_InventarioCategoria?FAID=$idInventario'</script>";
  }
}
///////////////////////////////////////////////////////////////////////////

///////////////////////////////////////////////////////////////////////////
if (isset($_GET['Editar'])) {
  $buscarTiposAjax = 1;
  $id = $_GET['Editar'];
  
  // OPTIMIZACIÓN: Consulta directa con LIMIT
  $queryList = mysqli_query($conn3, "SELECT * FROM {$Nombre_Tabla} WHERE id=$id LIMIT 1");
  $rowMotorizado = mysqli_fetch_array($queryList);
  $datos = $rowMotorizado;
  $datos_json = json_encode($datos);

  $EstiloOcultar = "style='display:none;'";
}

if ($_GET["msg"] != "") {
  include "plugins/SweetAlert2K/AlertaCorrectaOperacion.php";
}
if ($_GET["error"] != "") {
  include "plugins/SweetAlert2K/AlertaErrorOperacion.php";
}

$usuario_id = $_SESSION['ID'];
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <br>
  <section class="content">
    <div class="box box-info" align="center">
      <div class="card-body col-md-12">
        
        <div class="card-header-title font-size-lg text-capitalize font-weight-normal row">
          <div class="col-md-4">
            <a href="IN_Inventario_Lista" class="btn btn-block btn-outline-primary btn-lg rounded-pill shadow">
              <i class="fa fa-list"></i> Ver Todos los Productos
            </a>
          </div>
          <div class="col-md-4">
            <h2><?= ($_GET['Editar']) ? 'Editar Producto' : 'Nuevo Producto' ?></h2>
          </div>
          <div class="col-md-4">
            <?php if ($_GET['Editar']) : ?>
              <a href="IN_Inventario" class="btn btn-block btn-outline-success btn-lg rounded-pill shadow">
                <i class="fa fa-plus"></i> Crear Nuevo
              </a>
            <?php endif ?>
          </div>
        </div>

        <!-- FORMULARIO COMPLETO (TODO EL CÓDIGO DE TU FORMULARIO ORIGINAL) -->
         <form id="formularioInventario" action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>" method="POST" class="row" enctype="multipart/form-data">
              <div class="col-md-12" id="accordion">
                <div class="card">
                  <div class="card-header card-inf-general" id="headingOne">
                    <h5 class="mb-0">
                      <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne" type="button">
                        Informacion general
                      </button>
                    </h5>
                  </div>

                  <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                    <div class="card-body row">





                    
                      <div align="left" class="form-group col-md-12">
                        <label>Descripción *</label>
                        <input type="text" class="form-control input-lg" name="Arreglo[descripcion]" placeholder="Descripción" required>
                      </div>

<!-- CATEGORÍA -->
<div class="form-group col-md-12">
  <div align="left">Categoría</div>
  <?php if (isset($_GET['Editar'])): 
    // Buscar la categoría del producto actual
    $idCatActual = (int)$datos['tipo'];
    
    $qCat = mysqli_query($conn3, "SELECT tipo, descripcion FROM scategoria WHERE id = '$idCatActual' LIMIT 1");
    $rCat = mysqli_fetch_assoc($qCat);
    $labelCat = $rCat ? "|| T{$rCat['tipo']} || {$rCat['descripcion']}" : 'Categoría no encontrada';
  ?>
    <input type="text" class="form-control input-lg" value="<?= htmlspecialchars($labelCat) ?>" readonly>
    <!-- Enviamos el valor real para que el UPDATE lo conserve -->
    <input type="hidden" name="Arreglo[tipo]" value="<?= $idCatActual ?>">
  <?php else: ?>
    <select name="Arreglo[tipo]" id="tipo" class="form-control input-lg select2"
            onchange="ConsultarTipo(); mostrarPresentacion(this);">
      <?php
      $queryTipo = "SELECT * FROM scategoria 
                    WHERE (ID_principal = '{$_SESSION['ID']}' OR ID_principal = '{$_SESSION['ID_principal']}') 
                    AND Activo = '1'";
      $resultTipo = mysqli_query($conn3, $queryTipo);
      while ($rowTipo = mysqli_fetch_assoc($resultTipo)):
        $data_subc = [];
        $QuerySubCategorias = "SELECT id, descripcion FROM scategoria 
                               WHERE Activo = '1' AND es_subcategoria = 'Si' 
                               AND categoria_principal = '{$rowTipo['id']}'";
        $ResultSubCategorias = mysqli_query($conn3, $QuerySubCategorias);
        if ($ResultSubCategorias) {
          foreach ($ResultSubCategorias as $RowSucCategoria) {
            $data_subc[] = $RowSucCategoria;
          }
        }
        $data_subc = json_encode($data_subc);
      ?>
        <option value="<?= $rowTipo['id'] ?>"
                data-subcategorias='<?= $data_subc ?>'
                data-tipo="<?= $rowTipo['tipo'] ?>">
          || T<?= $rowTipo['tipo'] ?> || <?= $rowTipo['descripcion'] ?>
        </option>
      <?php endwhile; ?>
    </select>
  <?php endif; ?>
</div>

                      <div class="form-group col-md-12 row" id="Div_CamposAdicionales">

                      </div>
                      <div class="form-group col-md-12" style="display:none" id="Div_Presentacion">
                        <div align="left"> Presentacion <a href="IN_Presentaciones" title="Crear nueva Presentacion"><i class="fas fa-gear"></i></a> <span class="text-danger font-weight-bold">** Obligatorio si la categoria maneja presentaciones, presentación principal**</span></div>
                        <select name="Arreglo[presentacion_id]" id="selectPresentacion" class="form-control input-lg select2" style="width:100%">
                          <option value="">Seleccione</option>
                          <?php
                          $queryPresentaciones = "SELECT * FROM presentaciones_inv where activo = 1 and(ID_principal = '{$_SESSION['ID']}' or ID_principal = '{$_SESSION['ID_principal']}')";
                          $resultPresentaciones = mysqli_query($conn3, $queryPresentaciones);
                          while ($rowPresentaciones = mysqli_fetch_assoc($resultPresentaciones)) {
                          ?>
                            <option value="<?= $rowPresentaciones['id'] ?>"><?= $rowPresentaciones['nombre'] ?> ( <?= $rowPresentaciones['unidad_descontar'] ?> ) Unidades</option>
                          <?php
                          }
                          ?>
                        </select>
                      </div>
<!-- REFERENCIA -->
<div class="form-group col-md-6">
  <div align="left">Referencia *</div>
  <?php if (isset($_GET['Editar'])): ?>
    <input type="text" class="form-control input-lg" 
           value="<?= htmlspecialchars($datos['referencia']) ?>" readonly>
    <input type="hidden" name="Arreglo[referencia]" value="<?= htmlspecialchars($datos['referencia']) ?>">
  <?php else: ?>
    <input type="text" class="form-control input-lg" id="referencia"
           name="Arreglo[referencia]" placeholder="Referencia" required
           onchange="VerificarReferencia(this.value);">
  <?php endif; ?>
</div>

                      <div class="form-group col-md-6">
                        <div align="left"> Laboratorio </div>
                        <input type="text" class="form-control input-lg" id="laboratorio" name="Arreglo[laboratorio]" placeholder="Laboratorio">
                      </div>

                      <div class="form-group col-md-12" id="ref_Div">

                      </div>


                      <div class="form-group col-md-6">
                        <div align="left"> Marca </div>
                        <input type="text" class="form-control input-lg" id="marca" name="Arreglo[marca]" placeholder="Marca">
                      </div>

                      <div class="form-group col-md-6">
                        <div align="left"> Producto Controlado </div>
                        <select name="Arreglo[producto_controlado]" id="producto_controlado" class="form-control input-lg">
                          <option value="0">No</option>
                          <option value="1">Si</option>
                        </select>
                      </div>

                      <div class="form-group col-md-6">
                        <div align="left"> Peso </div>
                        <input type="number" value="0" step="0.01" class=" form-control input-lg" id="peso" name="Arreglo[peso]" placeholder="Peso" min="0">
                      </div>

                      <div class="form-group col-md-6">
                        <div align="left"> Capacidad o Contenido</div>
                        <input type="number" value="0" step="0.01" class=" form-control input-lg" id="capacidad" name="Arreglo[capacidad]" placeholder="Capacidad" min="0">
                      </div>

                      <div align="left" class="form-group col-md-6">
                        <label align="left" for="tipo_concentracion">Tipo de Concentración</label>
                        <select class="form-control" id="tipo_concentracion" name="Arreglo[tipo_concentracion]">
                          <option value="mg/ml">mg/ml</option>
                          <option value="g/ml">g/ml</option>
                          <option value="mg/g">mg/g</option>
                          <option value="g/g">g/g</option>
                          <option value="%">%</option>
                          <option value="μg/ ml">μg/ ml</option>
                          <option value="ml">ml</option>
                          <option value="mg">mg</option>
                          <option value="lb">lb</option>
                          <option value="kg">kg</option>
                          <!-- Agrega más opciones según los tipos de concentración que necesites -->
                        </select>
                      </div>
                      <div align="left" class="form-group col-md-6">
                        <label for="concentracion">Concentración</label>
                        <input type="number" value="0" step="0.01" class="form-control input-lg" id="concentracion" name="Arreglo[concentracion]" placeholder="Concentración" min="0">
                      </div>



                       <div align="left" class="form-group col-md-6">
                        <label for="concentracion">Fecha de vencimiento</label>
                        <input type="date"   class="form-control input-lg" id="concentracion" name="Arreglo[fecha_vencimiento]" placeholder="Fecha de vencimiento" >
                      </div>




                      <div align="left" class="form-group col-md-6">
                        <label for="receta">Con receta medica</label>
                        <!-- <select class="form-control" id="recetaSN" name="recetaSN"> -->
                        <select class="form-control" id="recetaSN" name="Arreglo[receta]">
                          <option value="receta medica si">Si</option>
                          <option value="receta medica no">No</option>
                        </select>
                      </div>

                      <div align="left" class="form-group col-md-6">
                        <label for="forma medica">Forma medica</label>
                        <!-- <select class="form-control" id="froma farmaceutica" name="forma farmaceutica"> -->
                        <select class="form-control" id="froma farmaceutica" name="Arreglo[formaFarmaceutica]">
                          <option value="forma farmaceutica capsulas">Comprimidos y/o cápsulas</option>
                          <option value="forma farmaceutica jarabes">Jarabes y/o suspensiones</option>
                          <option value="inyectables">Inyectables</option>
                          <option value="parches transdérmicos">Parches transdérmicos</option>
                          <option value="supositorios">Supositorios</option>
                          <option value="crema/pomada">Crema/Pomada</option>
                          <option value="gel">Gel</option>
                          <option value="spray">Spray</option>
                          <option value="aceites">Aceites</option>
                          <option value="Polvo">Polvo</option>
                          <option value="Gotas">Gotas</option>
                          <option value="Gotas Oftalmicas">Gotas Oftalmicas</option>
                          <option value="<?= reem('Gotas Óticas') ?>">Gotas Óticas</option>
                          <option value="Alimento balanceado">Alimento balanceado</option>
                          <option value="Otros">Otros</option>


                        </select>
                      </div>
                      <div align="left" class="form-group col-md-6">
                        <label for="componentes">Agregar componentes</label>
                        <div id="componentesContainer">
                          <input type="text" id="nuevoComponente">
                          <button onclick="agregarComponente()" type="button">Agregar</button>
                        </div>
                        <div id="componentesAgregados" class="componentes-container">
                          <!-- Aquí se mostrarán los componentes agregados -->
                        </div>
                      </div>
                      <!-- <div align="left" class="form-group col-md-6">
                        <label for="receta">Incentivos</label>
                        <select class="form-control" id="recetaSN" name="recetaSN">
                          <option value="incentivos si">Si</option>
                          <option value="incentivos no">No</option>
                        </select>
                      </div> -->
                      <div align="left" class="form-group col-md-6">
                        <label for="activoMiniSitio">Habilitar en mini sitio web [Tomara los datos actuales]</label>
                        <select class="form-control" onchange="mostrarDescripcionAlterna(this.value)" id="activoMiniSitio" name="Arreglo[activoMiniSitio]">
                          <option value="0">No</option>
                          <option value="1">Si</option>
                        </select>
                      </div>
                      <div align="left" class="form-group col-md-6" id="div_descripcionMiniSitio" style="display:none">
                        <label for="descripcionMiniSitio">Descripción para mini sitio (Opcional)</label>
                        <textarea id="textarea_descripcionMiniSitio" name="Arreglo[descripcionMiniSitio]" class="form-control"></textarea>
                      </div>
                      <script>
                        function mostrarDescripcionAlterna(estado) {
                          var textarea = document.getElementById('textarea_descripcionMiniSitio');
                          var div = document.getElementById('div_descripcionMiniSitio');

                          if (estado == 1) {
                            div.style.display = "block";
                            textarea.value = "";
                          } else {
                            div.style.display = "none";
                            textarea.value = "";
                          }



                        }
                      </script>
                    </div>
                  </div>
                </div>
                <div class="card">
                  <div class="card-header" id="headingTwo">
                    <h5 class="mb-0">
                      <button class="btn btn-link collapse show" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo" type="button">
                        Informacion técnica
                      </button>
                    </h5>
                  </div>
                  <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
                    <div class="card-body row">
                      <div class="form-group col-md-3">
                        <div align="left" id="foto_0" class="preview-container"> Foto 1</div>
                        <input type="file" name="Documentos_0" accept="image/*" onchange="previewImage(this, 'foto_0')" />
                      </div>
                      <div class="form-group col-md-3">
                        <div align="left" id="foto_1" class="preview-container"> Foto 2</div>
                        <input type="file" name="Documentos_1" accept="image/*" onchange="previewImage(this, 'foto_1')" />
                      </div>
                      <div class="form-group col-md-3">
                        <div align="left" id="foto_2" class="preview-container"> Foto 3</div>
                        <input type="file" name="Documentos_2" accept="image/*" onchange="previewImage(this, 'foto_2')" />
                      </div>
                      <div class="form-group col-md-3">
                        <div align="left" id="foto_3" class="preview-container"> Foto 4</div>
                        <input type="file" name="Documentos_3" accept="image/*" onchange="previewImage(this, 'foto_3')" />
                      </div>

                      <div class="form-group col-md-12">
                        <hr>
                      </div>

                      <div class="form-group col-md-12">
                        <div align="left" class="form-group col-md-12">
                          <div class="barcode-input">
                            <img src="https://www.latiendadelasbarras.com/wp-content/uploads/2019/07/codigo-39-barras.jpg" alt="Código de barras">
                            <div class="form-group col-md-10">
                              <input type="text" name="Arreglo[codigoBarra]" id="codigoBarra" placeholder="Ingrese el código de barras" maxlength="50">
                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="form-group col-md-12">
                        <div align="left"> Registro sanitario</div>
                        <input type="text" value="registro sanitario" class=" form-control input-lg" name="Arreglo[registroSanitario]" id="registroSanitario" placeholder="Registro sanitario">
                        <!-- <input type="text" value="registro sanitario" class=" form-control input-lg" id="registroSanitario" placeholder="Registro sanitario"> -->
                      </div>

                      <div class="form-group col-md-12">
                        <div align="left" id="presentacionCompleta" class="preview-container"> Presentación Completa</div>
                        <input type="file" name="Documentos_0" accept="image/*" onchange="previewImage(this, 'presentacionCompleta')" />
                      </div>

                      <div class="form-group col-md-12">
                        <div align="left">Lista Obligatoria DIGEMID </div>
                        <input type="text" value="registro sanitario" class=" form-control input-lg" id="registroSanitario" placeholder="Aplica Solo Perú">
                      </div>
                    </div>
                  </div>
                </div>
                <div class="card">
                  <div class="card-header" id="headingThree">
                    <h5 class="mb-0">
                      <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree" type="button">
                        Costos y cantidades
                      </button>
                    </h5>
                  </div>
                  <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordion">
                    <div class="card-body row">
                      <div class="form-group col-md-6">
                        <div align="left"> Sustitutos</div>
                        <select name="Arreglo[sustitutos][]" id="sustitutos" class="form-control input-lg select2" multiple>

                          <?php
                          $QueryInventario = mysqli_query($conn3, "SELECT * FROM sinvetrios WHERE (usuario_id = '{$_SESSION['ID']}' or usuario_id = '{$_SESSION['ID_SESSION']}') and estado = 1 ");
                          while ($RowInventario = mysqli_fetch_array($QueryInventario)) {
                            $ID = $RowInventario['ID'];
                            $descripcion = $RowInventario['descripcion'];

                            echo "<option value='$ID'> $descripcion </option>";
                          }
                          ?>
                        </select>
                      </div>

                      <div class="form-group col-md-6">
                        <div align="left"> Proveedores </div>
                        <select name="Arreglo[proveedores][]" id="proveedores" class="form-control input-lg select2" multiple>
                          <?php
                          $queryList = mysqli_query($conn3, "SELECT * FROM sproveedores WHERE (usuario_id = '{$_SESSION['ID']}' or usuario_id = '{$_SESSION['ID_principal']}') and Activo = 1 ");
                          while ($RowProveedor = mysqli_fetch_array($queryList)) {
                            $id = $RowProveedor['id'];
                            $nombre = $RowProveedor['nombre'];

                            echo "<option value='$id'> $nombre </option>";
                          }
                          ?>
                        </select>
                      </div>




                      <div class="form-group col-md-6">
                        <div align="left"> Mínimo * </div>
                        <input type="number" step="1" class=" form-control input-lg" id="minimo" name="Arreglo[minimo]" placeholder="Mínimo" required>
                      </div>

                      <div class="form-group col-md-6">
                        <div align="left"> Máximo *</div>
                        <input type="number" step="1" class=" form-control input-lg" id="maximo" name="Arreglo[maximo]" placeholder="Máximo" required>
                      </div>

                      <div class="form-group col-md-12">
                        <hr>
                      </div>

                      <div class="form-group col-md-3">
                        <div align="left"> Costo Actual *</div>
                        <input type="number" value="0" step="0.01" class=" form-control input-lg" onkeyup="calcularPrecio(0)" id="costo" name="Arreglo[costo]" placeholder="Costo" required min="0">
                      </div>

                      <div class="form-group col-md-3">
                        <div align="left"> Costo Anterior *</div>
                        <input type="number" value="0" step="0.01" class=" form-control input-lg" id="costo_anterior" name="Arreglo[costo_anterior]" placeholder="Costo Anterior" required value="0" min="0">
                        <label id="costo_anterior_mensaje"></label>
                      </div>

                      <div class="form-group col-md-3">
                        <div align="left"> Costo Promedio</div>
                        <input type="number" value="0" step="0.01" class=" form-control input-lg" id="costo_promedio" name="Arreglo[costo_promedio]" placeholder="Costo Promedio" readonly value="0" min="0">
                        <label id="costo_promedio_mensaje"></label>
                      </div>

                      <div class="form-group col-md-3">
                        <div align="left"> Iva </div>
                        <select name="Arreglo[Iva_id]" style="width:100%" id="Iva_id" class="form-control input-lg select2" onchange="CargarValorIva()">
                          <option value="0" data-valor='0' selected>Sin Iva</option>
                          <?php
                          $QueryIva = mysqli_query($conn3, "SELECT * FROM Siva WHERE (ID_principal = '{$_SESSION['ID']}' or ID_principal = '{$_SESSION['ID_principal']}') and Activo = 1 ");
                          while ($RowIva = mysqli_fetch_array($QueryIva)) {
                            $id = $RowIva['id'];
                            $nombre = $RowIva['nombre'];
                            if ($nombre != "") {
                              $nombre = $nombre . " - %" . $RowIva['valor'];
                            } else {
                              $nombre = "%" . $RowIva['valor'];
                            }


                            echo "<option value='$id' data-valor='$RowIva[valor]'> $nombre </option>";
                          }
                          ?>
                        </select>
                      </div>

                      <input type="hidden" step="0.01" class="iva_valores form-control input-lg" id="valor-iva" name="Arreglo[iva]" value="0" readonly>
                      <div class="form-group col-md-12">
                        <hr style="margin: 2px">
                      </div>

                      <div class="form-group col-md-12 row">

                        <!-- <hr> -->
                        <!-- // ? PRECIO 1 [INICIO] -->
                        <div class="col-md-3">
                          <div align="left"> Precio * </div>
                          <input type="number" value="0" step="0.01" class=" form-control input-lg" id="precio" oninput="calcularPrecio(2)" name="Arreglo[precio]" placeholder="Precio" required min="0">
                        </div>

                        <div class="col-md-3">
                          <div align="left"> Porcentaje de ganancia</div>
                          <input type="number" value="0" step="0.01" class=" form-control input-lg" id="porcentaje_ganancia" name="Arreglo[porcentaje_ganancia]" placeholder="Porcentaje de ganancia" min="0" onkeyup="calcularPrecio(1, '')">
                          <label id="costo_promedio_mensaje"></label>
                        </div>

                        <!-- <div class="col-md-3">
                          <div align="left"> IVA Valor</div>
                          <input type="number" step="0.01" class="iva_valores form-control input-lg" id="valor-iva" name="Arreglo[iva]" value="0" readonly>
                        </div> -->

                        <div class="col-md-3">
                          <div align="left"> Total Iva</div>
                          <input type="number" step="0.01" class="form-control input-lg" id="total-iva" name="Arreglo[total_iva]" value="0" readonly>
                        </div>

                        <div class="col-md-3">
                          <div align="left"> Precio + Iva</div>
                          <input type="number" step="0.01" class="form-control input-lg" id="precio-mas-iva" name="Arreglo[precio_mas_iva]" value="0" onchange="calcularPrecio(3)">
                        </div>
                        <!-- // ? PRECIO 1 [FIN] -->

                        <!-- // ? PRECIO 2 [INICIO] -->
                        <div class="col-md-3">
                          <div align="left"> Precio 2</div>
                          <input type="number" value="0" step="0.01" class=" form-control input-lg" id="precio2" name="Arreglo[precio2]" placeholder="Precio" min="0">
                        </div>

                        <div class="col-md-3">
                          <div align="left"> Porcentaje de ganancia 2</div>
                          <input type="number" value="0" step="0.01" class=" form-control input-lg" id="porcentaje_ganancia_2" name="Arreglo[porcentaje_ganancia_2]" placeholder="Porcentaje de ganancia" min="0" oninput="calcularPrecio(1, '2')">
                          <label id="costo_promedio_mensaje"></label>
                        </div>

                        <!-- <div class="col-md-3">
                          <div align="left"> IVA Valor 2</div>
                          <input type="number" step="0.01" class="iva_valores form-control input-lg" id="valor-iva-2" name="Arreglo[iva_2]" value="0" readonly>
                        </div> -->

                        <div class="col-md-3">
                          <div align="left"> Total Iva 2</div>
                          <input type="number" step="0.01" class="form-control input-lg" id="total-iva-2" name="Arreglo[total_iva_2]" value="0" readonly>
                        </div>

                        <div class="col-md-3">
                          <div align="left"> Precio + Iva 2</div>
                          <input type="number" step="0.01" class="form-control input-lg" id="precio-mas-iva-2" name="Arreglo[precio_mas_iva_2]" value="0" onchange="calcularPrecio(3, '2')">
                        </div>
                        <!-- // ? PRECIO 2 [FIN] -->

                        <!-- // ? PRECIO 3 [INICIO] -->
                        <div class="col-md-3">
                          <div align="left"> Precio 3</div>
                          <input type="number" value="0" step="0.01" class=" form-control input-lg" id="precio3" name="Arreglo[precio3]" placeholder="Precio" min="0">
                        </div>

                        <div class="col-md-3">
                          <div align="left"> Porcentaje de ganancia 3</div>
                          <input type="number" value="0" step="0.01" class=" form-control input-lg" id="porcentaje_ganancia_3" name="Arreglo[porcentaje_ganancia_3]" placeholder="Porcentaje de ganancia" min="0" oninput="calcularPrecio(1, '3')">
                          <label id="costo_promedio_mensaje"></label>
                        </div>
                        <!-- <div class="col-md-3">
                          <div align="left"> IVA Valor 3</div>
                          <input type="number" step="0.01" class="iva_valores form-control input-lg" id="valor-iva-3" name="Arreglo[iva_3]" value="0" readonly>
                        </div> -->
                        <div class="col-md-3">
                          <div align="left"> Total Iva 3</div>
                          <input type="number" step="0.01" class="form-control input-lg" id="total-iva-3" name="Arreglo[total_iva_3]" value="0" readonly>
                        </div>

                        <div class="col-md-3">
                          <div align="left"> Precio + Iva 3</div>
                          <input type="number" step="0.01" class="form-control input-lg" id="precio-mas-iva-3" name="Arreglo[precio_mas_iva_3]" value="0" onchange="calcularPrecio(3, '3')">
                        </div>
                        <!-- // ? PRECIO 3 [FIN] -->

                        <!-- // ? PRECIO 4 [INCIO] -->
                        <div class="col-md-3">
                          <div align="left"> Precio 4</div>
                          <input type="number" value="0" step="0.01" class=" form-control input-lg" id="precio4" name="Arreglo[precio4]" placeholder="Precio" min="0">
                        </div>

                        <div class="col-md-3">
                          <div align="left"> Porcentaje de ganancia 4</div>
                          <input type="number" value="0" step="0.01" class=" form-control input-lg" id="porcentaje_ganancia_4" name="Arreglo[porcentaje_ganancia_4]" placeholder="Porcentaje de ganancia" min="0" oninput="calcularPrecio(1, '4')">
                          <label id="costo_promedio_mensaje"></label>
                        </div>

                        <!-- <div class="col-md-3">
                          <div align="left"> IVA Valor 4</div>
                          <input type="number" step="0.01" class="iva_valores form-control input-lg" id="valor-iva-4" name="Arreglo[iva_4]" value="0" readonly>
                        </div> -->
                        <div class="col-md-3">
                          <div align="left"> Total Iva 4</div>
                          <input type="number" step="0.01" class="form-control input-lg" id="total-iva-4" name="Arreglo[total_iva_4]" value="0" readonly>
                        </div>

                        <div class="col-md-3">
                          <div align="left"> Precio + Iva 4</div>
                          <input type="number" step="0.01" class="form-control input-lg" id="precio-mas-iva-4" name="Arreglo[precio_mas_iva_4]" value="0" onchange="calcularPrecio(3, '4')">
                        </div>
                        <!-- // ? PRECIO 4 [FIN] -->

                        <!-- // ? PRECIO 5 [INICIO] -->
                        <div class="col-md-3">
                          <div align="left"> Precio 5</div>
                          <input type="number" value="0" step="0.01" class=" form-control input-lg" id="precio5" name="Arreglo[precio5]" placeholder="Precio" min="0">
                        </div>

                        <div class="col-md-3">
                          <div align="left"> Porcentaje de ganancia 5</div>
                          <input type="number" value="0" step="0.01" class=" form-control input-lg" id="porcentaje_ganancia_5" name="Arreglo[porcentaje_ganancia_5]" placeholder="Porcentaje de ganancia" min="0" oninput="calcularPrecio(1, '5')">
                          <label id="costo_promedio_mensaje"></label>
                        </div>

                        <!-- <div class="col-md-3">
                          <div align="left"> IVA Valor 5</div>
                          <input type="number" step="0.01" class="iva_valores form-control input-lg" id="valor-iva-5" name="Arreglo[iva_5]" value="0" readonly>
                        </div> -->

                        <div class="col-md-3">
                          <div align="left"> Total Iva 5</div>
                          <input type="number" step="0.01" class="form-control input-lg" id="total-iva-5" name="Arreglo[total_iva_5]" value="0" readonly>
                        </div>

                        <div class="col-md-3">
                          <div align="left"> Precio + Iva 5</div>
                          <input type="number" step="0.01" class="form-control input-lg" id="precio-mas-iva-5" name="Arreglo[precio_mas_iva_5]" value="0" onchange="calcularPrecio(3, '5')">
                        </div>
                        <!-- // ? PRECIO 5 [FIN] -->

                      </div>

                      <div class="form-group col-md-12">
                        <div align="left"> Notas [información adicional] </div>
                        <textarea name="Arreglo[nota]" class="form-control" id="" cols="10" rows="15"></textarea>
                      </div>
                      <!-- <div align="left"> Precio * </div>
                      <input type="number" value="0" step="0.01" class=" form-control input-lg" id="precio" onkeyup="calcularPrecio(2)" name="Arreglo[precio]" placeholder="Precio" required min="0">

                      <div align="left"> Precio 2</div>
                      <input type="number" value="0" step="0.01" class=" form-control input-lg" id="precio2" name="Arreglo[precio2]" placeholder="Precio" min="0">

                      <div align="left"> Precio 3</div>
                      <input type="number" value="0" step="0.01" class=" form-control input-lg" id="precio3" name="Arreglo[precio3]" placeholder="Precio" min="0">

                      <div align="left"> Precio 4</div>
                      <input type="number" value="0" step="0.01" class=" form-control input-lg" id="precio4" name="Arreglo[precio4]" placeholder="Precio" min="0">

                      <div align="left"> Precio 5</div>
                      <input type="number" value="0" step="0.01" class=" form-control input-lg" id="precio5" name="Arreglo[precio5]" placeholder="Precio" min="0"> 
                      
                      this.value = this.value > 100 ? 100 : this.value;this.value = this.value > 100 ? 100 : this.value;this.value = this.value > 100 ? 100 : this.value;this.value = this.value > 100 ? 100 : this.value; this.value = this.value > 100 ? 100 : this.value;
                      max="100"max="100"max="100"max="100"max="100"

                      -->

                    </div>
                  </div>
                </div>

                <?php

                // * DEIVYD 12 DE JULIO - 2025 => AGREGADO PARA PODER INCLUIR 
                // * CAMPOS ADICIONALES EN EL INVENTARIO SI SE ENCUENTRA LA FACTURACION ELECTRONICA ACTIVA 
                $fe_guia    = funcionMaster($_SESSION["ID_principal"], "ID_Usuario", "fe_guia", "config");
                $fe_folder  = funcionMaster($_SESSION["ID_principal"], "ID_Usuario", "fe_folder", "config");
                $fe_activa  = funcionMaster($_SESSION["ID_principal"], "ID_Usuario", "fe_activa", "config");
                $fe_activa  = intval($fe_activa);

                if ($fe_activa == '1' && $fe_guia <> "" && $fe_guia <> "FE_ECSRI" and $fe_guia <> "FE_SV") {
                  $pathIncludeFE = __DIR__ . "/" . $fe_folder . "/include_inventario.php";
                  try {
                    require_once $pathIncludeFE;
                  } catch (\Throwable $th) {
                    echo "<script>console.warn(`Error al campos adicionales de inventario de facturacion electrónica, path = $pathIncludeFE`)</script>";
                  }
                }


                ?>

              </div>








 

          <?php if (file_exists('includes/formulario_inventario.php')) include 'includes/formulario_inventario.php'; ?>
          
          <input type="hidden" name="ID_principal" value="<?php echo $ID_principal; ?>">
          <input type="hidden" name="usuario_id" value="<?php echo $usuario_id; ?>">

          <?php if ($_GET['Editar'] <> "") : ?>
            <div class="col-sm-12">
              <input type="hidden" name="arreglo_id" value="<?php echo $_GET['Editar'] ?>">
              <center><button type="submit" class="btn btn-block btn-outline-info rounded-pill shadow" name="Actualizar_Informacion_Pagina">
                  <h2> <strong> A c t u a l i z a r </strong> </h2>
                </button></center>
            </div>
          <?php else : ?>
            <div class="col-sm-12">
              <center><button id="btnInventario" type="submit" class="btn btn-block btn-outline-info rounded-pill shadow" name="Guardar_Informacion_Pagina">
                  <h2> <strong> G u a r d a r </strong> </h2>
                </button></center>
            </div>
          <?php endif; ?>
        </form>

      </div>
    </div>
  </section>
</div>

<?php include 'footer.php' ?>

<!-- TODOS LOS SCRIPTS DEL FORMULARIO -->
<script>

  function n(v) {
  // soporte por si llega vacío o con coma
  if (v === null || v === undefined) return 0;
  v = ("" + v).replace(",", ".");
  let x = parseFloat(v);
  return isNaN(x) ? 0 : x;
}

function fixed2(x) {
  return (Math.round((x + Number.EPSILON) * 100) / 100).toFixed(2);
}

function getIvaValor() {
  let ivaSelect = document.getElementById('Iva_id');
  if (!ivaSelect) return 0;
  let opt = ivaSelect.options[ivaSelect.selectedIndex];
  return n(opt.getAttribute('data-valor'));
}

// quienCambio: 0=costo, 1=porcentaje, 2=precio, 3=precio+iva
function calcularPrecio(quienCambio, numeroPrecio) {

  // Normalizar sufijos/ids
  if (numeroPrecio === undefined || numeroPrecio === null) numeroPrecio = '';
  numeroPrecio = (numeroPrecio + '').trim();
  const sufPrecio = numeroPrecio;                 // '' o '2' => precio2
  const sufPorc   = numeroPrecio ? '_' + numeroPrecio : ''; // '' o '_2'
  const sufFinal  = numeroPrecio ? '-' + numeroPrecio : ''; // '' o '-2'

  // Lecturas base
  let costo = n(document.getElementById('costo')?.value);
  let ivaValor = getIvaValor(); // %
  let porcentajeGanancia = n(document.getElementById('porcentaje_ganancia' + sufPorc)?.value);
  let precio = n(document.getElementById('precio' + sufPrecio)?.value);
  let precioMasIvaInput = n(document.getElementById('precio-mas-iva' + sufFinal)?.value);

  // 1) Resolver “hacia adelante / hacia atrás” según quién cambió
  if (quienCambio == 0 || quienCambio == 1) {
    // costo o % => calcula precio
    precio = costo + (costo * porcentajeGanancia / 100);
    document.getElementById('precio' + sufPrecio).value = fixed2(precio);

  } else if (quienCambio == 2) {
    // precio => calcula %
    if (costo > 0) {
      porcentajeGanancia = ((precio - costo) / costo) * 100;
      document.getElementById('porcentaje_ganancia' + sufPorc).value = fixed2(porcentajeGanancia);
    }

  } else if (quienCambio == 3) {
    // precio+iva => calcula precio (y %)
    // ✅ IMPORTANTE: si ivaValor == 0, entonces precio = precioMasIva
    if (ivaValor > 0) {
      precio = precioMasIvaInput / (1 + (ivaValor / 100));
    } else {
      precio = precioMasIvaInput; // sin IVA
    }
    document.getElementById('precio' + sufPrecio).value = fixed2(precio);

    if (costo > 0) {
      porcentajeGanancia = ((precio - costo) / costo) * 100;
      document.getElementById('porcentaje_ganancia' + sufPorc).value = fixed2(porcentajeGanancia);
    }
  }

  // 2) Calcular IVA y total final (y guardarlo)
  let totalIva = (ivaValor > 0) ? (precio * (ivaValor / 100)) : 0;
  let precioMasIva = precio + totalIva;

  document.getElementById('total-iva' + sufFinal).value = fixed2(totalIva);
  if (quienCambio !== 3) {
    document.getElementById('precio-mas-iva' + sufFinal).value = fixed2(precioMasIva);
  }

  // opcional: guardar el % IVA en tu hidden
  if (document.getElementById('valor-iva')) {
    document.getElementById('valor-iva').value = fixed2(ivaValor);
  }
}










/*
  function calcularPrecio(quienCambio, numeroPrecio) {
    let costo = parseFloat(document.getElementById('costo').value || 0);
    
    // Si numeroPrecio está vacío, trabajamos con el precio principal
    if (numeroPrecio === '' || numeroPrecio === undefined) {
      numeroPrecio = '';
    }
    
    let porcentajeGanancia = parseFloat(document.getElementById('porcentaje_ganancia' + (numeroPrecio ? '_' + numeroPrecio : '')).value || 0);
    let precio = parseFloat(document.getElementById('precio' + numeroPrecio).value || 0);
    
    // Obtener valor del IVA
    let ivaValor = 0;
    let ivaSelect = document.getElementById('Iva_id');
    if (ivaSelect) {
      let selectedOption = ivaSelect.options[ivaSelect.selectedIndex];
      ivaValor = parseFloat(selectedOption.getAttribute('data-valor') || 0);
    }

    // quienCambio: 0=costo, 1=porcentaje, 2=precio, 3=precio+iva
    if (quienCambio == 0 || quienCambio == 1) {
      // Calcular precio desde costo + porcentaje
      precio = costo + (costo * porcentajeGanancia / 100);
      document.getElementById('precio' + numeroPrecio).value = precio.toFixed(2);
    } else if (quienCambio == 2) {
      // Calcular porcentaje desde precio
      if (costo > 0) {
        porcentajeGanancia = ((precio - costo) / costo) * 100;
        document.getElementById('porcentaje_ganancia' + (numeroPrecio ? '_' + numeroPrecio : '')).value = porcentajeGanancia.toFixed(2);
      }
    } else if (quienCambio == 3) {
      // Calcular precio desde precio+iva
      let precioMasIva = parseFloat(document.getElementById('precio-mas-iva' + (numeroPrecio ? '-' + numeroPrecio : '')).value || 0);
      if (ivaValor > 0) {
        precio = precioMasIva / (1 + (ivaValor / 100));
        document.getElementById('precio' + numeroPrecio).value = precio.toFixed(2);
        if (costo > 0) {
          porcentajeGanancia = ((precio - costo) / costo) * 100;
          document.getElementById('porcentaje_ganancia' + (numeroPrecio ? '_' + numeroPrecio : '')).value = porcentajeGanancia.toFixed(2);
        }
      }
    }

    // Calcular IVA y precio final
    let totalIva = precio * (ivaValor / 100);
    let precioMasIva = precio + totalIva;

    let sufijo = numeroPrecio ? '-' + numeroPrecio : '';
    document.getElementById('total-iva' + sufijo).value = totalIva.toFixed(2);
    document.getElementById('precio-mas-iva' + sufijo).value = precioMasIva.toFixed(2);
  }
 
  function CargarValorIva() {
    // Recalcular todos los precios cuando cambia el IVA
    calcularPrecio(0, '');
    calcularPrecio(0, '2');
    calcularPrecio(0, '3');
    calcularPrecio(0, '4');
    calcularPrecio(0, '5');
  }

  */
function CargarValorIva() {
  calcularPrecio(2, '');
  calcularPrecio(2, '2');
  calcularPrecio(2, '3');
  calcularPrecio(2, '4');
  calcularPrecio(2, '5');
}

  function CalcularCostoAnteriorEditar(idProducto) {
    $.ajax({
      url: 'IN_Ajax.php',
      type: 'POST',
      data: {
        Tipo_Consulta: 'Cargar Costo Anterior',
        idProducto: idProducto
      },
      success: function(response) {
        let data = JSON.parse(response);
        if (data.Base && data.Base != "NULL") {
          $('#costo_anterior').val(data.Base);
          $('#costo_anterior_mensaje').html('<strong class="text-success">Costo anterior: $' + parseFloat(data.Base).toFixed(2) + '</strong>');
        }
      },
      error: function(xhr, status, error) {
        console.error('Error costo anterior:', error);
      }
    });
  }

  function CalcularCostoPromedioEditar(idProducto) {
    $.ajax({
      url: 'IN_Ajax.php',
      type: 'POST',
      data: {
        Tipo_Consulta: 'Cargar Costo Todas Compras',
        idProducto: idProducto
      },
      success: function(response) {
        let data = JSON.parse(response);
        if (data.Promedio) {
          $('#costo_promedio').val(data.Promedio);
          $('#costo_promedio_mensaje').html('<strong class="text-info">Costo promedio: $' + data.Promedio + '</strong>');
        }
      },
      error: function(xhr, status, error) {
        console.error('Error costo promedio:', error);
      }
    });
  }

  function ConsultarTipo() {
    // Función original si existe
  }

  function cargarTipo(id) {
    $.ajax({
      url: 'IN_AjaxCategorias.php',
      type: 'POST',
      dataType: 'json',
      data: {
        Tipo_Consulta: 'Cargar_Categorias'
      },
      success: function(response) {
        if (response.categorias && Array.isArray(response.categorias)) {
          $('#tipo').empty();
          response.categorias.forEach(function(item) {
            $('#tipo').append(
              $('<option></option>')
              .attr('value', item.id)
              .text(`T${item.tipo} || ${item.nombre}`)
              .attr('selected', item.id == id)
              .attr('data-tipo', item.tipo)
            );
          });
        }
      },
      error: function(xhr, status, error) {
        console.error(error);
      }
    });
  }

  function consultarSubCategorias(select) {
    const optionSelected = select.options[select.selectedIndex];
    const categoria = optionSelected.getAttribute('data-subcategorias');
    if (!categoria) return;
    
    const data = JSON.parse(categoria);
    const options = data.map(element => {
      const {id, descripcion} = element;
      return `<option value="${id}">${descripcion}</option>`;
    }).join('');

    $("#subtipo").html(`<option value="0">Ninguno</option>` + options);

    if (data.length > 0) {
      $('#subtipo').select2('open');
      $('#subtipo').focus();
    }
  }

  function mostrarPresentacion(elemento) {
    let opcionSeleccionada = elemento.options[elemento.selectedIndex];
    let tipo = opcionSeleccionada.getAttribute('data-tipo');
    let divPresentaciones = document.getElementById('Div_Presentacion');
    let selectElement = document.getElementById('selectPresentacion');
    
    if (tipo == 9) {
      divPresentaciones.style.display = 'block';
      selectElement.required = true;
    } else {
      divPresentaciones.style.display = 'none';
      selectElement.required = false;
    }
  }

  function previewImage(input, containerId) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function(e) {
        $('#' + containerId).html('<img src="' + e.target.result + '" style="width:100%; max-height:200px; object-fit:contain;">');
      }
      reader.readAsDataURL(input.files[0]);
    }
  }

  function agregarComponente() {
    let componente = document.getElementById('nuevoComponente').value;
    if (componente.trim() !== '') {
      let container = document.getElementById('componentesAgregados');
      let div = document.createElement('div');
      div.className = 'componente-item';
      div.innerHTML = `
        <span>${componente}</span>
        <button type="button" onclick="this.parentElement.remove()">X</button>
        <input type="hidden" name="Arreglo[componentes][]" value="${componente}">
      `;
      container.appendChild(div);
      document.getElementById('nuevoComponente').value = '';
    }
  }

  function VerificarReferencia(referencia) {
    if (referencia.trim() === '') return;
    
    $.ajax({
      url: 'IN_Ajax.php',
      type: 'POST',
      data: {
        Tipo_Consulta: 'Verificar_Referencia',
        referencia: referencia,
        ID_principal: '<?= $ID_principal ?>'
      },
      success: function(response) {
        let data = JSON.parse(response);
        if (data.existe) {
          $('#ref_Div').html('<div class="alert alert-warning">La referencia ya existe para el producto: <strong>' + data.producto + '</strong></div>');
        } else {
          $('#ref_Div').html('');
        }
      }
    });
  }

  $(document).ready(function() {
    $('.select2').select2();

    <?php if (!isset($_GET['Editar'])): ?>
    <?php if ($sinCategorias && $sinDepositos): ?>
    Swal.fire({
      icon: 'warning',
      title: 'Configuración Pendiente',
      html: 'No tienes <strong>categorías</strong> ni <strong>depósitos</strong> registrados.<br>Debes configurarlos antes de registrar productos.',
      confirmButtonText: 'Ir a Categorías',
      showDenyButton: true,
      denyButtonText: 'Ir a Depósitos',
      showCancelButton: true,
      cancelButtonText: 'Cerrar'
    }).then(function(result) {
      if (result.isConfirmed) window.location = 'IN_tipo_inventarios';
      else if (result.isDenied) window.location = 'IN_dep';
    });
    <?php elseif ($sinCategorias): ?>
    Swal.fire({
      icon: 'warning',
      title: 'Sin Categorías',
      html: 'No tienes categorías registradas.<br>Debes crear al menos una antes de registrar productos.',
      confirmButtonText: 'Ir a Categorías',
      showCancelButton: true,
      cancelButtonText: 'Cerrar'
    }).then(function(result) {
      if (result.isConfirmed) window.location = 'IN_tipo_inventarios';
    });
    <?php elseif ($sinDepositos): ?>
    Swal.fire({
      icon: 'warning',
      title: 'Sin Depósitos',
      html: 'No tienes depósitos registrados.<br>Debes crear al menos uno antes de registrar productos.',
      confirmButtonText: 'Ir a Depósitos',
      showCancelButton: true,
      cancelButtonText: 'Cerrar'
    }).then(function(result) {
      if (result.isConfirmed) window.location = 'IN_dep';
    });
    <?php endif; ?>
    <?php endif; ?>
  });
</script>

<?php if (isset($_GET['Editar'])) { ?>
<script>
window.onload = function() {
  var Arreglo = <?php echo $datos_json ?>;
  
  var Departamento_TipoProducto = Arreglo['tipo'];
  let buscarTiposAjax = '<?= $buscarTiposAjax ?>';
  
  // Solo intentar cargar el select si NO estamos en modo editar
  // (en editar el campo tipo es hidden, no hay select)
  <?php if (!isset($_GET['Editar'])): ?>
  if (buscarTiposAjax == '1') {
    document.getElementsByName("tipo")[0].value = Departamento_TipoProducto;
    cargarTipo(Departamento_TipoProducto);
  }
  <?php endif; ?>

  // Cargar datos en formulario
  for (index in Arreglo) {
    if (document.getElementsByName("Arreglo[" + index + "]")[0] != undefined) {
      if ((document.getElementsByName("Arreglo[" + index + "]")[0].tagName == "INPUT" || 
           document.getElementsByName("Arreglo[" + index + "]")[0].tagName == "TEXTAREA") && 
           document.getElementsByName("Arreglo[" + index + "]")[0].type != "checkbox") {
        document.getElementsByName("Arreglo[" + index + "]")[0].value = Arreglo[index];
      } else {
        var name = document.getElementsByName("Arreglo[" + index + "]")[0].name;
        var classe = document.getElementsByName("Arreglo[" + index + "]")[0].className;
        
        if (classe.indexOf("select2") > -1) {
          $("select[name='" + name + "'] > option[value='" + Arreglo[index] + "']").attr("selected", true);
          $("select[name='" + name + "']").select2();
        } else {
          $("select[name='" + name + "']").val(Arreglo[index]);
        }
      }
    }

    // Sustitutos
    if (index == "sustitutos" && Arreglo[index] != "") {
      var select = document.querySelector('select[id="sustitutos"]');
      if (select) {
        var Valor = JSON.parse(Arreglo[index]);
        if (Valor != undefined) {
          Valor.forEach(function(elemento) {
            $('select[id="sustitutos"] > option[value="' + elemento + '"]').attr("selected", true);
          });
          $('select[id="sustitutos"]').select2();
        }
      }
    }

    // Proveedores
    if (index == "proveedores" && Arreglo[index] != "") {
      var select = document.querySelector('select[id="proveedores"]');
      if (select) {
        var Valor = JSON.parse(Arreglo[index]);
        if (Valor != undefined) {
          Valor.forEach(function(elemento) {
            $('select[id="proveedores"] > option[value="' + elemento + '"]').attr("selected", true);
          });
          $('select[id="proveedores"]').select2();
        }
      }
    }

    // Imágenes
    for(var i = 0; i <= 3; i++) {
      if (index == "img" + i && Arreglo[index]) {
        var valorInput = "FotosInventario/" + Arreglo[index];
        var imagen = document.createElement("img");
        imagen.src = valorInput;
        imagen.style.width = "100%";
        imagen.onerror = function() { this.style.display = 'none'; };
        $("#foto_" + i).html(imagen);
      }
    }
  }

  CalcularCostoAnteriorEditar(<?= $id; ?>);
  CalcularCostoPromedioEditar(<?= $id; ?>);
}
</script>
<?php } ?>