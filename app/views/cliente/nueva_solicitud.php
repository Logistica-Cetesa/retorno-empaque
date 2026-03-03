<?php
// app/views/cliente/nueva_solicitud.php
$pageTitle = 'Nueva Solicitud – ' . APP_NAME;
?>

<div class="page-header">
    <h4><i class="material-icons">add_circle_outline</i> Nueva Solicitud de Recolección</h4>
</div>

<?php if (!empty($flash)): ?>
    <div class="flash-message flash-<?= $flash['type'] ?>">
        <i class="material-icons">
            <?= $flash['type'] === 'success' ? 'check_circle' : 'error' ?>
        </i>
        <?= htmlspecialchars($flash['msg']) ?>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col s12 l8 offset-l2">
        <div class="card">
            <div class="card-content">
                <span class="card-title"><i class="material-icons left teal-text">inventory_2</i>Datos de la
                    solicitud</span>
                <p class="grey-text text-darken-1" style="margin-bottom:20px">
                    Complete el formulario. Se requieren exactamente <strong>2 fotografías</strong> de la pila de sacos.
                </p>

                <form id="formSolicitud" method="POST" action="<?= APP_URL ?>?module=cliente&action=saveSolicitud"
                    enctype="multipart/form-data" novalidate>

                    <?= CSRF::hiddenField() ?>

                    <!-- Obra -->
                    <div class="input-field">
                        <i class="material-icons prefix teal-text">business</i>
                        <select id="obra_id" name="obra_id" required>
                            <option value="" disabled selected>Seleccione una obra…</option>
                            <?php foreach ($obras as $o): ?>
                                <option value="<?= $o['id'] ?>">
                                    [
                                    <?= htmlspecialchars($o['codigo']) ?>]
                                    <?= htmlspecialchars($o['nombre']) ?> –
                                    <?= htmlspecialchars($o['ciudad']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <label for="obra_id">Obra</label>
                    </div>

                    <?php if (empty($obras)): ?>
                        <div class="flash-message flash-info">
                            <i class="material-icons">info</i>
                            No tienes obras registradas. Contacta al administrador.
                        </div>
                    <?php endif; ?>

                    <!-- Cantidad de sacos -->
                    <div class="input-field">
                        <i class="material-icons prefix teal-text">inventory</i>
                        <input id="cantidad_sacos" name="cantidad_sacos" type="number" min="1" max="9999" required>
                        <label for="cantidad_sacos">Cantidad de sacos vacíos *</label>
                    </div>

                    <!-- Contacto -->
                    <div class="row" style="margin-bottom:0">
                        <div class="input-field col s12 m6">
                            <i class="material-icons prefix teal-text">person</i>
                            <input id="contacto_nombre" name="contacto_nombre" type="text">
                            <label for="contacto_nombre">Nombre del contacto en obra</label>
                        </div>
                        <div class="input-field col s12 m6">
                            <i class="material-icons prefix teal-text">phone</i>
                            <input id="contacto_tel" name="contacto_tel" type="tel" required>
                            <label for="contacto_tel">Teléfono del contacto *</label>
                        </div>
                    </div>

                    <!-- Fotos -->
                    <div class="row" style="margin-top:8px">
                        <div class="col s12 m6">
                            <p class="grey-text text-darken-2" style="font-weight:600;margin-bottom:8px">
                                <i class="material-icons tiny teal-text">photo_camera</i>
                                Foto frontal de la pila *
                            </p>
                            <div class="upload-zone" onclick="document.getElementById('foto_frente').click()">
                                <i class="material-icons">add_photo_alternate</i>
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
                                <i class="material-icons tiny teal-text">photo_camera</i>
                                Foto lateral de la pila *
                            </p>
                            <div class="upload-zone" onclick="document.getElementById('foto_lado').click()">
                                <i class="material-icons">add_photo_alternate</i>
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
                            <i class="material-icons left">send</i> Enviar Solicitud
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

<?php
$pageScript = <<<JS
  initFotoPreview('foto_frente', 'preview_frente');
  initFotoPreview('foto_lado',   'preview_lado');

  document.getElementById('formSolicitud').addEventListener('submit', function(e) {
    const obra   = document.getElementById('obra_id').value;
    const sacos  = document.getElementById('cantidad_sacos').value;
    const tel    = document.getElementById('contacto_tel').value.trim();
    const f1     = document.getElementById('foto_frente').files.length;
    const f2     = document.getElementById('foto_lado').files.length;

    let errors = [];
    if (!obra)      errors.push('Seleccione una obra.');
    if (!sacos || sacos < 1) errors.push('Ingrese la cantidad de sacos.');
    if (!tel)       errors.push('Ingrese el número de contacto.');
    if (!f1)        errors.push('La foto frontal es obligatoria.');
    if (!f2)        errors.push('La foto lateral es obligatoria.');

    if (errors.length) {
      e.preventDefault();
      M.toast({ html: '⚠️ ' + errors.join(' '), classes: 'red darken-2', displayLength: 5000 });
    }
  });
JS;
