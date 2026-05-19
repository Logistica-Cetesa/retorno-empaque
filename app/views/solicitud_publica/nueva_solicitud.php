<?php
$csrfToken = CSRF::generate();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= $csrfToken ?>">
    <title>Nueva Solicitud – <?= APP_NAME ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons+Round">
    <link rel="stylesheet" href="<?= APP_URL ?>assets/css/app_v2.css?v=<?= time() ?>">
    <style>
        body { background-color: #f4f6f9; padding-bottom: 40px; }
        .form-card { border-radius: 12px; margin-top: 20px; }
        .upload-zone { border: 2px dashed #9e9e9e; border-radius: 8px; padding: 20px; text-align: center; cursor: pointer; transition: 0.3s; }
        .upload-zone:hover { border-color: var(--primary-color); background: #f9f9f9; }
        .foto-preview { max-width: 100%; max-height: 180px; border-radius: 8px; margin-top: 10px; display: none; }
    </style>
</head>
<body>

    <div class="container" style="max-width: 800px;">
        <div style="margin-top:20px; display:flex; align-items:center; gap:12px;">
            <a href="<?= APP_URL ?>?module=solicitud_publica&action=index" class="btn-floating btn-large waves-effect waves-light white">
                <i class="material-icons-round" style="color:#666;">arrow_back</i>
            </a>
            <h5 style="font-weight:700; color:var(--primary-color); margin:0;">Registro de Solicitud</h5>
        </div>

        <?php if (!empty($flash)): ?>
            <div class="flash-message flash-<?= $flash['type'] ?>" style="margin-top:20px;">
                <i class="material-icons-round"><?= $flash['type'] === 'success' ? 'check_circle' : 'error' ?></i>
                <?= htmlspecialchars($flash['msg']) ?>
            </div>
        <?php endif; ?>

        <div class="card form-card z-depth-2">
            <div class="card-content">
                <span class="card-title" style="font-weight:700;"><i class="material-icons-round left">business</i>Datos de la Obra</span>
                
                <div style="background:#e8f4fd; padding:15px; border-radius:8px; margin-bottom:24px; border-left:4px solid #0288d1;">
                    <p style="margin:0; font-size:0.85rem; color:#01579b;">Obra seleccionada:</p>
                    <h6 style="margin:4px 0 8px; font-weight:700; color:#01579b;"><?= htmlspecialchars($obra['nombre']) ?></h6>
                    
                    <p style="margin:0; font-size:0.85rem; color:#01579b;">Cliente:</p>
                    <p style="margin:2px 0 0; font-weight:600; color:#01579b;"><?= htmlspecialchars($cliente['razon_social']) ?></p>
                </div>

                <form id="formSolicitud" method="POST" action="<?= APP_URL ?>public/index.php?module=solicitud_publica&action=save" enctype="multipart/form-data" novalidate>
                    <?= CSRF::hiddenField() ?>
                    <input type="hidden" name="obra_id" value="<?= $obra['id'] ?>">

                    <!-- Cantidad de sacos -->
                    <div class="row" style="margin-bottom:0">
                        <div class="input-field col s12 m6">
                            <i class="material-icons-round prefix">inventory</i>
                            <input id="cantidad_sacos" name="cantidad_sacos" type="number" min="1" max="9999" required>
                            <label for="cantidad_sacos">Cantidad sacos *</label>
                        </div>
                        <div class="input-field col s12 m6">
                            <i class="material-icons-round prefix">fitness_center</i>
                            <input id="peso_kg" name="peso_kg" type="number" step="0.1" value="0">
                            <label for="peso_kg">Peso est. (kg)</label>
                        </div>
                    </div>

                    <!-- Ventana Horaria -->
                    <div class="row" style="margin-bottom:0">
                        <div class="input-field col s6">
                            <i class="material-icons-round prefix">access_time</i>
                            <input id="ventana_inicio" name="ventana_inicio" type="time" value="08:00">
                            <label for="ventana_inicio">Disponible desde</label>
                        </div>
                        <div class="input-field col s6">
                            <i class="material-icons-round prefix">access_time</i>
                            <input id="ventana_fin" name="ventana_fin" type="time" value="17:00">
                            <label for="ventana_fin">Disponible hasta</label>
                        </div>
                    </div>

                    <!-- Contacto -->
                    <div class="row" style="margin-bottom:0">
                        <div class="input-field col s12 m6">
                            <i class="material-icons-round prefix">person</i>
                            <input id="contacto_nombre" name="contacto_nombre" type="text" placeholder=" ">
                            <label for="contacto_nombre">Nombre del contacto en obra</label>
                        </div>
                        <div class="input-field col s12 m6">
                            <i class="material-icons-round prefix">phone</i>
                            <input id="contacto_tel" name="contacto_tel" type="tel" required placeholder=" ">
                            <label for="contacto_tel">Teléfono del contacto *</label>
                        </div>
                    </div>

                    <!-- Fotos -->
                    <div class="row" style="margin-top:8px">
                        <div class="col s12 m6">
                            <p class="grey-text text-darken-2" style="font-weight:600;margin-bottom:8px">
                                <i class="material-icons-round tiny">photo_camera</i> Foto frontal de la pila *
                            </p>
                            <div class="upload-zone" onclick="document.getElementById('foto_frente').click()">
                                <i class="material-icons-round" style="font-size:2.5rem; color:#9e9e9e;">add_photo_alternate</i>
                                <p style="margin:4px 0; font-size:0.8rem; color:#666;">Clic para subir (Máx <?= UPLOAD_MAX_MB ?> MB)</p>
                            </div>
                            <input id="foto_frente" name="foto_frente" type="file" accept="image/jpeg,image/png,image/webp" style="display:none;" required>
                            <img id="preview_frente" class="foto-preview">
                        </div>

                        <div class="col s12 m6">
                            <p class="grey-text text-darken-2" style="font-weight:600;margin-bottom:8px">
                                <i class="material-icons-round tiny">photo_camera</i> Foto lateral de la pila *
                            </p>
                            <div class="upload-zone" onclick="document.getElementById('foto_lado').click()">
                                <i class="material-icons-round" style="font-size:2.5rem; color:#9e9e9e;">add_photo_alternate</i>
                                <p style="margin:4px 0; font-size:0.8rem; color:#666;">Clic para subir (Máx <?= UPLOAD_MAX_MB ?> MB)</p>
                            </div>
                            <input id="foto_lado" name="foto_lado" type="file" accept="image/jpeg,image/png,image/webp" style="display:none;" required>
                            <img id="preview_lado" class="foto-preview">
                        </div>
                    </div>

                    <div class="card-action" style="border-top:1px solid #eee; margin-top:20px; padding:20px 0 0; text-align:right;">
                        <button type="submit" class="btn btn-large waves-effect waves-light">
                            <i class="material-icons-round left">send</i> Enviar Solicitud
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <script>
        // Preview Images
        function initPreview(inputId, imgId) {
            document.getElementById(inputId).addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = e => {
                        const img = document.getElementById(imgId);
                        img.src = e.target.result;
                        img.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
        initPreview('foto_frente', 'preview_frente');
        initPreview('foto_lado', 'preview_lado');

        // Automatic weight calculation (0.1 kg per saco)
        const inputSacos = document.getElementById('cantidad_sacos');
        const inputPeso = document.getElementById('peso_kg');
        inputSacos.addEventListener('input', function() {
            const sacos = parseInt(this.value, 10);
            if (!isNaN(sacos) && sacos > 0) {
                inputPeso.value = (sacos * 0.1).toFixed(1);
            } else {
                inputPeso.value = '0';
            }
        });

        // Form Validation
        document.getElementById('formSolicitud').addEventListener('submit', function(e) {
            const sacos = document.getElementById('cantidad_sacos').value;
            const tel = document.getElementById('contacto_tel').value.trim();
            const f1 = document.getElementById('foto_frente').files.length;
            const f2 = document.getElementById('foto_lado').files.length;

            let errors = [];
            if (!sacos || sacos < 1) errors.push('Ingrese la cantidad de sacos.');
            if (!tel) errors.push('Ingrese el teléfono de contacto.');
            if (!f1) errors.push('La foto frontal es obligatoria.');
            if (!f2) errors.push('La foto lateral es obligatoria.');

            if (errors.length) {
                e.preventDefault();
                M.toast({ html: '⚠️ ' + errors.join('<br>'), classes: 'red darken-2', displayLength: 5000 });
            }
        });
    </script>
</body>
</html>
