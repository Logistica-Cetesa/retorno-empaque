<?php
// app/views/admin/obras.php
$pageTitle = 'Administración de Obras – ' . APP_NAME;
$needsLeaflet = true;
?>

<div class="page-header">
    <h4><i class="material-icons-round">business</i> Obras</h4>
    <a href="#modalObra" class="btn btn-accent waves-effect modal-trigger">
        <i class="material-icons-round left">add</i> Nueva obra
    </a>
</div>

<div class="row" style="margin-bottom:8px">
    <div class="input-field col s12 m4">
        <i class="material-icons-round prefix">search</i>
        <input id="searchObras" type="text" placeholder="">
        <label for="searchObras">Buscar…</label>
    </div>
</div>

<div class="card">
    <div class="card-content" style="padding:0">
        <div style="overflow-x:auto">
            <table id="obrasTable">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Cliente</th>
                        <th>Ciudad</th>
                        <th>Dirección</th>
                        <th>Lat/Lng</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($obras as $o): ?>
                        <tr>
                            <td><strong>
                                    <?= htmlspecialchars($o['codigo']) ?>
                                </strong></td>
                            <td>
                                <?= htmlspecialchars($o['nombre']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($o['razon_social']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($o['ciudad'] ?? '') ?>
                            </td>
                            <td style="font-size:.82rem">
                                <?= htmlspecialchars($o['direccion'] ?? '') ?>
                            </td>
                            <td style="font-size:.78rem;color:var(--text-secondary)">
                                <?= $o['lat'] ? round($o['lat'], 5) . ', ' . round($o['lng'], 5) : '–' ?>
                            </td>
                            <td>
                                <span class="<?= $o['activa'] ? 'green' : 'red' ?>-text" style="font-weight:600">
                                    <?= $o['activa'] ? '● Activa' : '● Inactiva' ?>
                                </span>
                            </td>
                            <td style="white-space:nowrap">
                                <a href="#modalObra" class="btn-flat btn-small  modal-trigger tooltipped"
                                    data-position="top" data-tooltip="Editar" onclick='populateModal("modalObra",<?= json_encode([
                                        "id" => $o['id'],
                                        "cliente_id" => $o['cliente_id'],
                                        "codigo" => $o['codigo'],
                                        "nombre" => $o['nombre'],
                                        "direccion" => $o['direccion'],
                                        "ciudad" => $o['ciudad'],
                                        "lat" => $o['lat'],
                                        "lng" => $o['lng'],
                                        "activa" => $o['activa']
                                    ]) ?>); initPickerMap(
                                <?= $o['lat'] ?: 4.71 ?>,
                                <?= $o['lng'] ?: -74.07 ?>)'>
                                    <i class="material-icons-round">edit</i>
                                </a>
                                <form method="POST" action="<?= APP_URL ?>?module=admin&action=deleteObra"
                                    style="display:inline" id="delObra<?= $o['id'] ?>">
                                    <?= CSRF::hiddenField() ?>
                                    <input type="hidden" name="id" value="<?= $o['id'] ?>">
                                    <button type="button" class="btn-flat btn-small red-text tooltipped" data-position="top"
                                        data-tooltip="Eliminar"
                                        onclick="confirmAction('delObra<?= $o['id'] ?>','¿Eliminar la obra «<?= htmlspecialchars($o['nombre']) ?>»?')">
                                        <i class="material-icons-round" style="pointer-events:none">delete</i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Obra -->
<div id="modalObra" class="modal" style="max-width:760px;width:95%">
    <div class="modal-content">
        <h5><i class="material-icons-round left ">add_business</i>Obra</h5>
        <form id="formObra" method="POST" action="<?= APP_URL ?>?module=admin&action=saveObra">
            <?= CSRF::hiddenField() ?>
            <input type="hidden" name="id" value="0">
            <div class="row" style="margin-bottom:0">
                <div class="input-field col s12 m6">
                    <select name="cliente_id" id="obraCliente" required>
                        <option value="" disabled selected>Seleccione cliente…</option>
                        <?php foreach ($clientes as $c): ?>
                            <option value="<?= $c['id'] ?>">
                                <?= htmlspecialchars($c['razon_social']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <label>Cliente *</label>
                </div>
                <div class="input-field col s12 m3">
                    <input id="obraCodigo" name="codigo" type="text" required>
                    <label for="obraCodigo">Código *</label>
                </div>
                <div class="input-field col s12 m3">
                    <select name="activa" id="obraActiva">
                        <option value="1">Activa</option>
                        <option value="0">Inactiva</option>
                    </select>
                    <label>Estado</label>
                </div>
                <div class="input-field col s12">
                    <input id="obraNombre" name="nombre" type="text" required>
                    <label for="obraNombre">Nombre de la obra *</label>
                </div>
                <div class="input-field col s12 m8">
                    <input id="obraDireccion" name="direccion" type="text">
                    <label for="obraDireccion">Dirección</label>
                </div>
                <div class="input-field col s12 m4">
                    <input id="obraCiudad" name="ciudad" type="text">
                    <label for="obraCiudad">Ciudad</label>
                </div>
                <!-- Coords -->
                <div class="col s12">
                    <p class="grey-text" style="margin:0 0 4px;font-size:.85rem">Coordenadas</p>
                </div>
                <div class="input-field col s6 m3">
                    <input id="obraLat" name="lat" type="number" step="0.0000001" placeholder="4.6097">
                    <label class="active" for="obraLat">Latitud</label>
                </div>
                <div class="input-field col s6 m3">
                    <input id="obraLng" name="lng" type="number" step="0.0000001" placeholder="-74.0817">
                    <label class="active" for="obraLng">Longitud</label>
                </div>
                <div class="col s12 m6" style="padding-top:8px">
                    <p style="font-size:.82rem;color:var(--text-secondary)">💡 Haz clic en el mapa para seleccionar la
                        ubicación exacta</p>
                </div>
                <!-- Mini map picker -->
                <div class="col s12" style="margin-top:8px">
                    <div id="pickerMap"
                        style="height:240px;border-radius:var(--radius);border:2px solid var(--border-color)"></div>
                </div>
            </div>
        </form>
    </div>
    <div class="modal-footer">
        <a href="#!" class="modal-close btn-flat">Cancelar</a>
        <button form="formObra" type="submit" class="btn waves-effect"><i
                class="material-icons-round left">save</i>Guardar</button>
    </div>
</div>

<?php
$pageScript = <<<JS
filterTable('searchObras','obrasTable');

var pickerMap, pickerMarker;

function initPickerMap(lat, lng) {
  lat = lat || 4.71;
  lng = lng || -74.07;

  setTimeout(function() {
    if (pickerMap) {
      pickerMap.remove();
      pickerMap = null;
    }
    pickerMap = L.map('pickerMap').setView([lat, lng], lat !== 4.71 ? 14 : 6);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap'}).addTo(pickerMap);

    function updateInputs(ll) {
        document.getElementById('obraLat').value = ll.lat.toFixed(7);
        document.getElementById('obraLng').value = ll.lng.toFixed(7);
        M.updateTextFields();
    }

    if (lat !== 4.71) {
      pickerMarker = L.marker([lat, lng], { draggable: true }).addTo(pickerMap);
      pickerMarker.on('dragend', function(e) {
          updateInputs(e.target.getLatLng());
      });
    }

    pickerMap.on('click', function(e) {
      var ll = e.latlng;
      updateInputs(ll);
      if (pickerMarker) pickerMap.removeLayer(pickerMarker);
      
      pickerMarker = L.marker([ll.lat, ll.lng], { draggable: true }).addTo(pickerMap);
      pickerMarker.on('dragend', function(e) {
          updateInputs(e.target.getLatLng());
      });
    });
  }, 300);
}

// Open new obra modal → init map at Colombia center
document.querySelector('[href="#modalObra"]')?.addEventListener('click', function() {
  if (!this.dataset.poblated) initPickerMap(4.71, -74.07);
});
JS;
