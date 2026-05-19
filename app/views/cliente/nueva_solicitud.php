<?php
// app/views/cliente/nueva_solicitud.php
$pageTitle = 'Nueva Solicitud – ' . APP_NAME;
?>

<div class="page-header">
    <h4><i class="material-icons-round">add_circle_outline</i> Nueva Solicitud de Recolección</h4>
</div>

<?php if (!empty($flash)): ?>
    <div class="flash-message flash-<?= $flash['type'] ?>">
        <i class="material-icons-round">
            <?= $flash['type'] === 'success' ? 'check_circle' : 'error' ?>
        </i>
        <?= htmlspecialchars($flash['msg']) ?>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col s12 l8 offset-l2">
        <div class="card">
            <div class="card-content">
                <span class="card-title"><i class="material-icons-round left ">inventory_2</i>Datos de la
                    solicitud</span>
                <p class="grey-text text-darken-1" style="margin-bottom:20px">
                    Complete el formulario. Se requieren exactamente <strong>2 fotografías</strong> de la pila de sacos.
                </p>

                <form id="formSolicitud" method="POST" action="<?= APP_URL ?>?module=cliente&action=saveSolicitud"
                    enctype="multipart/form-data" novalidate>

                    <?= CSRF::hiddenField() ?>

                    <!-- Obra (Buscador Autocomplete) -->
                    <div class="input-field" style="position:relative;">
                        <i class="material-icons-round prefix">business</i>
                        <input type="text" id="obra_autocomplete" class="autocomplete"
                            placeholder="Buscar Cliente u Obra *" autocomplete="off">
                        <input type="hidden" id="obra_id" name="obra_id" required>
                    </div>

                    <?php if (empty($obras)): ?>
                        <div class="flash-message flash-info">
                            <i class="material-icons-round">info</i>
                            No hay obras registradas en el sistema.
                        </div>
                    <?php endif; ?>

                    <!-- Cantidad de sacos -->
                    <div class="row" style="margin-bottom:0">
                        <div class="input-field col s12 m6">
                            <i class="material-icons-round prefix ">inventory</i>
                            <input id="cantidad_sacos" name="cantidad_sacos" type="number" min="1" max="9999" required>
                            <label for="cantidad_sacos">Cantidad sacos *</label>
                        </div>
                        <div class="input-field col s12 m6">
                            <i class="material-icons-round prefix ">fitness_center</i>
                            <input id="peso_kg" name="peso_kg" type="number" step="0.1" value="0">
                            <label for="peso_kg">Peso est. (kg)</label>
                        </div>
                    </div>

                    <!-- Ventana Horaria -->
                    <div class="row" style="margin-bottom:0">
                        <div class="input-field col s6">
                            <i class="material-icons-round prefix ">access_time</i>
                            <input id="ventana_inicio" name="ventana_inicio" type="time" value="08:00">
                            <label for="ventana_inicio">Disponible desde</label>
                        </div>
                        <div class="input-field col s6">
                            <i class="material-icons-round prefix ">access_time</i>
                            <input id="ventana_fin" name="ventana_fin" type="time" value="17:00">
                            <label for="ventana_fin">Disponible hasta</label>
                        </div>
                    </div>

                    <!-- Contacto -->
                    <div class="row" style="margin-bottom:0">
                        <div class="input-field col s12 m6">
                            <i class="material-icons-round prefix ">person</i>
                            <input id="contacto_nombre" name="contacto_nombre" type="text">
                            <label for="contacto_nombre">Nombre del contacto en obra</label>
                        </div>
                        <div class="input-field col s12 m6">
                            <i class="material-icons-round prefix ">phone</i>
                            <input id="contacto_tel" name="contacto_tel" type="tel" required>
                            <label for="contacto_tel">Teléfono del contacto *</label>
                        </div>
                    </div>

                    <!-- Fotos -->
                    <div class="row" style="margin-top:8px">
                        <div class="col s12 m6">
                            <p class="grey-text text-darken-2" style="font-weight:600;margin-bottom:8px">
                                <i class="material-icons-round tiny ">photo_camera</i>
                                Foto frontal de la pila *
                            </p>
                            <div class="upload-zone" onclick="document.getElementById('foto_frente').click()">
                                <i class="material-icons-round">add_photo_alternate</i>
                                <p style="margin:4px 0;color:var(--text-secondary);font-size:.85rem">Clic o toca para
                                    subir (JPG/PNG/WEBP, máx.
                                    <?= UPLOAD_MAX_MB ?>MB)
                                </p>
                            </div>
                            <input id="foto_frente" name="foto_frente" type="file"
                                accept="image/jpeg,image/png,image/webp" style="display:none" required>
                            <img id="preview_frente" class="foto-preview" alt="Vista previa frente">
                        </div>

                        <div class="col s12 m6">
                            <p class="grey-text text-darken-2" style="font-weight:600;margin-bottom:8px">
                                <i class="material-icons-round tiny ">photo_camera</i>
                                Foto lateral de la pila *
                            </p>
                            <div class="upload-zone" onclick="document.getElementById('foto_lado').click()">
                                <i class="material-icons-round">add_photo_alternate</i>
                                <p style="margin:4px 0;color:var(--text-secondary);font-size:.85rem">Clic o toca para
                                    subir (JPG/PNG/WEBP, máx.
                                    <?= UPLOAD_MAX_MB ?>MB)
                                </p>
                            </div>
                            <input id="foto_lado" name="foto_lado" type="file" accept="image/jpeg,image/png,image/webp"
                                style="display:none" required>
                            <img id="preview_lado" class="foto-preview" alt="Vista previa lado">
                        </div>
                    </div>

                    <div class="card-action" style="border-top:1px solid #eee;margin-top:20px;padding:16px 0 0">
                        <button type="submit" class="btn btn-large waves-effect waves-light" <?= empty($obras) ? 'disabled' : '' ?>>
                            <i class="material-icons-round left">send</i> Enviar Solicitud
                        </button>
                        <a href="<?= APP_URL ?>?module=cliente&action=misSolicitudes" class="btn-flat waves-effect"
                            style="margin-left:8px">
                            Cancelar
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<style>
    /* Forzar que el hint (texto visualmente oculto) de Awesomplete desaparezca totalmente
   para evitar cualquier superposición de textos en navegadores estrictos */
    .visually-hidden {
        display: none !important;
    }

    /* Hacer que la lista desplegable sea ancha y cómoda */
    .awesomplete>ul {
        min-width: 100% !important;
        width: max-content !important;
        max-width: none !important;
        white-space: normal !important;
    }

    .awesomplete>ul>li {
        font-size: 1rem !important;
        padding: 16px 20px !important;
    }
</style>

<?php
$pageScript = <<<JS
  initFotoPreview('foto_frente', 'preview_frente');
  initFotoPreview('foto_lado',   'preview_lado');

  // Preparar datos para Awesomplete
  const rawObras = [
JS;

$jsArray = "";
foreach ($obras as $o) {
    $label = "[" . $o['razon_social'] . "] " . $o['nombre'] . " – " . $o['ciudad'];
    $val = $o['id'];
    $nombreCorto = $o['nombre']; // Usamos solo el nombre de la obra/cliente al seleccionar
    $jsArray .= "    { label: '" . addslashes($label) . "', value: '" . $val . "', shortName: '" . addslashes($nombreCorto) . "' },\n";
}

$pageScript .= <<<JS
$jsArray
  ];

  const acInput = document.getElementById('obra_autocomplete');
  const idInput = document.getElementById('obra_id');

  // Inicializar Awesomplete
  const awesomplete = new Awesomplete(acInput, {
      list: rawObras,
      minChars: 0,
      maxItems: 50, // Mostrar suficientes opciones
      autoFirst: true,
      filter: function(text, input) {
          // Filtrado básico ignorando mayúsculas/minúsculas
          return Awesomplete.FILTER_CONTAINS(text.label, input);
      },
      replace: function(text) {
          // 'text' es el objeto que se seleccionó
          // Buscamos su versión original en rawObras para obtener el 'shortName'
          const exactMatch = rawObras.find(o => o.value === text.value);
          if (exactMatch) {
              this.input.value = exactMatch.shortName; // SOLO EL NOMBRE CORTO
          } else {
              this.input.value = text.label;
          }
          idInput.value = text.value;
      }
  });

  // Mostrar la lista completa al hacer clic/enfocar
  function showDropdown() {
      if (awesomplete.ul.childNodes.length === 0) {
          awesomplete.evaluate();
      } else if (awesomplete.ul.hasAttribute('hidden')) {
          awesomplete.open();
      } else {
          awesomplete.close(); // Permitir cerrar al dar clic otra vez si ya está abierto
      }
  }

  acInput.addEventListener('click', showDropdown);
  acInput.addEventListener('focus', function() {
      if (awesomplete.ul.hasAttribute('hidden')) {
          awesomplete.evaluate();
      }
  });

  // Escuchar el evento de selección nativo de Awesomplete
  acInput.addEventListener('awesomplete-selectcomplete', function(e) {
      idInput.value = e.text.value;
  });

  // Limpiar ID si borran el texto o no escriben nada válido
  acInput.addEventListener('input', () => {
      idInput.value = ''; // Se limpiará temporalmente mientras escriben
  });
  acInput.addEventListener('change', () => {
      // Si salen del campo y no hay un ID válido (es decir, no seleccionaron de la lista)
      const exactMatch = rawObras.find(o => o.label === acInput.value);
      if (exactMatch) {
          idInput.value = exactMatch.value;
      } else {
          idInput.value = '';
          // Opcional: mostrar un mini aviso de que debe seleccionar de la lista
      }
  });

  document.getElementById('formSolicitud').addEventListener('submit', function(e) {
    const obraId = idInput.value;
    const sacos  = document.getElementById('cantidad_sacos').value;
    const tel    = document.getElementById('contacto_tel').value.trim();
    const f1     = document.getElementById('foto_frente').files.length;
    const f2     = document.getElementById('foto_lado').files.length;

    let errors = [];
    if (!obraId)    errors.push('Seleccione una obra válida de la lista desplegada.');
    if (!sacos || sacos < 1) errors.push('Ingrese la cantidad de sacos.');
    if (!tel)       errors.push('Ingrese el número de contacto.');
    if (!f1)        errors.push('La foto frontal es obligatoria.');
    if (!f2)        errors.push('La foto lateral es obligatoria.');

    if (errors.length) {
      e.preventDefault();
      M.toast({ html: '⚠️ ' + errors.join(' '), classes: 'red darken-2', displayLength: 5000 });
    }
  });

  // Cálculo automático del peso (100 gramos = 0.1 kg por saco)
  const inputSacos = document.getElementById('cantidad_sacos');
  const inputPeso = document.getElementById('peso_kg');
  inputSacos.addEventListener('input', function() {
      const sacos = parseInt(this.value, 10);
      if (!isNaN(sacos) && sacos > 0) {
          inputPeso.value = (sacos * 0.1).toFixed(1);
      } else {
          inputPeso.value = '0';
      }
      setTimeout(() => M.updateTextFields(), 0);
  });
JS;
?>
