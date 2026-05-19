<?php
// app/views/logistica/detalle.php
$pageTitle = 'Solicitud #' . $sol['id'] . ' – ' . APP_NAME;
$uploadUrl = UPLOAD_URL;
?>

<div class="page-header">
  <h4>
    <a href="<?= APP_URL ?>?module=logistica&action=bandeja" class="btn-flat " style="padding:0;margin-right:8px">
      <i class="material-icons-round">arrow_back</i>
    </a>
    <i class="material-icons-round">receipt_long</i>
    Solicitud #<?= $sol['id'] ?>
    <span class="badge-estado badge-<?= $sol['estado'] ?>" style="margin-left:12px;font-size:.85rem">
      <?= $sol['estado'] ?>
    </span>
  </h4>
</div>

<div class="row">
  <!-- Left: solicitud info -->
  <div class="col s12 l6">
    <div class="card">
      <div class="card-content">
        <span class="card-title"><i class="material-icons-round left ">inventory_2</i>Datos de la solicitud</span>
        <table style="border:none">
          <tbody>
            <tr>
              <td style="color:var(--text-secondary)">Cliente</td>
              <td><strong><?= htmlspecialchars($sol['razon_social']) ?></strong> (<?= htmlspecialchars($sol['nit']) ?>)
              </td>
            </tr>
            <tr>
              <td style="color:var(--text-secondary)">Obra</td>
              <td><?= htmlspecialchars($sol['obra_nombre']) ?></td>
            </tr>
            <tr>
              <td style="color:var(--text-secondary)">Ciudad</td>
              <td><?= htmlspecialchars($sol['obra_ciudad']) ?></td>
            </tr>
            <tr>
              <td style="color:var(--text-secondary)">Dirección</td>
              <td><?= htmlspecialchars($sol['obra_direccion']) ?></td>
            </tr>
            <tr>
              <td style="color:var(--text-secondary)">Sacos</td>
              <td><strong><?= number_format($sol['cantidad_sacos']) ?></strong></td>
            </tr>
            <tr>
              <td style="color:var(--text-secondary)">Contacto</td>
              <td><?= htmlspecialchars($sol['contacto_nombre'] ?? '') ?> – <?= htmlspecialchars($sol['contacto_tel']) ?>
              </td>
            </tr>
            <tr>
              <td style="color:var(--text-secondary)">Creado por</td>
              <td><?= htmlspecialchars($sol['usuario_nombre'] ?? 'N/A') ?></td>
            </tr>
            <tr>
              <td style="color:var(--text-secondary)">Fecha Creación</td>
              <td><?= date('d/m/Y H:i', strtotime($sol['created_at'])) ?></td>
            </tr>
          </tbody>
        </table>

        <!-- Fotos -->
        <p style="font-weight:600;margin:20px 0 8px">Fotografías</p>
        <div style="display:flex;gap:12px;flex-wrap:wrap">
          <?php foreach (['foto_frente' => 'Frente', 'foto_lado' => 'Lado'] as $fld => $lbl): ?>
            <?php if (!empty($sol[$fld])): ?>
              <div style="flex:1;min-width:140px">
                <p style="font-size:.82rem;font-weight:600;color:var(--text-secondary)"><?= $lbl ?></p>
                <a href="<?= $uploadUrl . $sol[$fld] ?>" target="_blank">
                  <img src="<?= $uploadUrl . htmlspecialchars($sol[$fld]) ?>" alt="Foto <?= $lbl ?>"
                    style="width:100%;border-radius:8px;border:1px solid #ddd;object-fit:cover;max-height:180px">
                </a>
              </div>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Right: scheduling -->
  <div class="col s12 l6">
    <!-- Mini map -->
    <?php if ($sol['lat'] && $sol['lng']): ?>
      <div class="card" style="padding:0;overflow:hidden">
        <div id="minimap" style="height:220px;border-radius:var(--radius-lg)"></div>
      </div>
      <?php $needsLeaflet = true; ?>
    <?php endif; ?>

    <!-- Program form -->
    <div class="card">
      <div class="card-content">
        <span class="card-title"><i class="material-icons-round left ">event</i>Programar recolección</span>

        <?php if ($sol['fecha_programada']): ?>
          <div class="flash-message flash-info" style="margin-bottom:16px">
            <i class="material-icons-round">event_available</i>
            Actualmente programada para <strong><?= date('d/m/Y', strtotime($sol['fecha_programada'])) ?></strong>
            con <?= htmlspecialchars($sol['vehiculo_tipo'] ?? '') ?>
            <strong><?= htmlspecialchars($sol['vehiculo_placa'] ?? '') ?></strong>.
          </div>
        <?php endif; ?>

        <form method="POST" action="<?= APP_URL ?>?module=logistica&action=saveProgramacion">
          <?= CSRF::hiddenField() ?>
          <input type="hidden" name="solicitud_id" value="<?= $sol['id'] ?>">

          <div class="input-field">
            <i class="material-icons-round prefix ">event</i>
            <input type="date" name="fecha_programada" id="fecha_prog" required min="<?= date('Y-m-d') ?>"
              value="<?= htmlspecialchars($sol['fecha_programada'] ?? '') ?>">
            <label class="active" for="fecha_prog">Fecha de recolección *</label>
          </div>

          <div class="input-field">
            <i class="material-icons-round prefix ">local_shipping</i>
            <select name="vehiculo_id" required>
              <option value="" disabled selected>Seleccione vehículo…</option>
              <?php foreach ($vehiculos as $v): ?>
                <option value="<?= $v['id'] ?>"><?= htmlspecialchars($v['placa']) ?> –
                  <?= htmlspecialchars($v['tipo'] ?? '') ?> (cap. <?= $v['capacidad'] ?> sacos)
                </option>
              <?php endforeach; ?>
            </select>
            <label>Vehículo *</label>
          </div>

          <div class="input-field">
            <i class="material-icons-round prefix ">notes</i>
            <textarea name="observaciones" class="materialize-textarea"
              style="min-height:80px"><?= htmlspecialchars($sol['prog_obs'] ?? '') ?></textarea>
            <label>Observaciones</label>
          </div>

          <button type="submit" class="btn btn-large waves-effect">
            <i class="material-icons-round left">save</i> Guardar programación
          </button>
        </form>
      </div>
    </div>

    <!-- Change status -->
    <?php if (in_array($sol['estado'], ['PROGRAMADA', 'PENDIENTE'])): ?>
      <div class="card">
        <div class="card-content">
          <span class="card-title"><i class="material-icons-round left orange-text">swap_horiz</i>Cambiar estado</span>
          <div style="display:flex;gap:8px;flex-wrap:wrap">
            <?php $transiciones = ['RECOLECTADA', 'CANCELADA'] + (['PENDIENTE'] ?? []); ?>
            <?php foreach (['RECOLECTADA', 'CANCELADA', 'PENDIENTE'] as $est): ?>
              <?php if ($est !== $sol['estado']): ?>
                <form method="POST" action="<?= APP_URL ?>?module=logistica&action=cambiarEstado" style="display:inline">
                  <?= CSRF::hiddenField() ?>
                  <input type="hidden" name="id" value="<?= $sol['id'] ?>">
                  <input type="hidden" name="estado" value="<?= $est ?>">
                  <button type="submit"
                    class="btn btn-small waves-effect <?= $est === 'CANCELADA' ? 'red' : ($est === 'RECOLECTADA' ? 'green' : 'orange') ?> lighten-1"
                    onclick="return confirm('¿Cambiar estado a <?= $est ?>?')">
                    <?= $est ?>
                  </button>
                </form>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php if ($sol['lat'] && $sol['lng']):
  $lat = $sol['lat'];
  $lng = $sol['lng'];
  $obraNombre = htmlspecialchars($sol['obra_nombre']);
  $pageScript = <<<JS
  var map = L.map('minimap').setView([$lat, $lng], 14);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© Colaboradores de OpenStreetMap'}).addTo(map);
  L.marker([$lat, $lng]).addTo(map).bindPopup('<strong>$obraNombre</strong>').openPopup();
JS;
endif;
