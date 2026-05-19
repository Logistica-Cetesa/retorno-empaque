<?php
// ============================================================
// app/views/profile/perfil.php
// ============================================================
$pageTitle = 'Mi Perfil – ' . APP_NAME;
$fotoUrl = !empty($user['foto'])
    ? UPLOAD_URL . 'perfiles/' . htmlspecialchars($user['foto'])
    : null;
$iniciales = strtoupper(mb_substr($user['nombre'] ?? 'U', 0, 1));
?>

<div class="section" style="max-width:760px;margin:0 auto;padding:0 16px 40px">

    <h5 style="font-weight:700;color:var(--primary-color);margin-bottom:24px">
        <i class="material-icons-round left">manage_accounts</i> Mi Perfil
    </h5>

    <!-- ── Card: Datos personales & Foto ─── -->
    <div class="card" style="border-radius:12px;overflow:visible">
        <div class="card-content">
            <span class="card-title" style="font-size:1.1rem;font-weight:600">
                <i class="material-icons-round left" style="color:var(--primary-color)">person</i>
                Datos personales
            </span>

            <div style="display:flex;align-items:center;gap:24px;margin:20px 0">
                <!-- Avatar -->
                <div id="avatarWrap" style="flex-shrink:0">
                    <?php if ($fotoUrl): ?>
                        <img id="avatarPreview" src="<?= $fotoUrl ?>" alt="Foto"
                            style="width:96px;height:96px;border-radius:50%;object-fit:cover;border:3px solid var(--primary-color)">
                    <?php else: ?>
                        <div id="avatarInitials"
                            style="width:96px;height:96px;border-radius:50%;background:var(--primary-color);color:#fff;display:flex;align-items:center;justify-content:center;font-size:2.2rem;font-weight:700">
                            <?= $iniciales ?>
                        </div>
                    <?php endif; ?>
                </div>

                <form id="formProfile" method="POST" action="<?= APP_URL ?>?module=profile&action=saveProfile"
                    enctype="multipart/form-data" style="flex:1">
                    <?= CSRF::hiddenField() ?>

                    <div class="input-field" style="margin-bottom:8px">
                        <i class="material-icons-round prefix" style="color:var(--primary-color)">badge</i>
                        <input id="nombre" name="nombre" type="text" value="<?= htmlspecialchars($user['nombre']) ?>"
                            required>
                        <label for="nombre" class="active">Nombre completo</label>
                    </div>

                    <div class="input-field">
                        <i class="material-icons-round prefix" style="color:var(--primary-color)">photo_camera</i>
                        <input id="fotoInput" name="foto" type="file" accept="image/jpeg,image/png,image/webp"
                            style="padding-top:8px">
                        <label for="fotoInput" class="active">Foto de perfil (JPG/PNG/WEBP, máx
                            <?= UPLOAD_MAX_MB ?> MB)
                        </label>
                    </div>
                </form>
            </div>
        </div>
        <div class="card-action" style="text-align:right">
            <button form="formProfile" type="submit" class="btn waves-effect waves-light">
                <i class="material-icons-round left">save</i>Guardar cambios
            </button>
        </div>
    </div>

    <!-- ── Card: Cambiar contraseña ─── -->
    <div class="card" style="border-radius:12px;margin-top:8px">
        <div class="card-content">
            <span class="card-title" style="font-size:1.1rem;font-weight:600">
                <i class="material-icons-round left" style="color:var(--primary-color)">lock_reset</i>
                Cambiar contraseña
            </span>

            <form id="formPass" method="POST" action="<?= APP_URL ?>?module=profile&action=changePassword"
                style="margin-top:16px">
                <?= CSRF::hiddenField() ?>

                <div class="input-field">
                    <i class="material-icons-round prefix" style="color:var(--primary-color)">lock</i>
                    <input id="current_password" name="current_password" type="password" required>
                    <label for="current_password">Contraseña actual</label>
                </div>

                <div class="input-field">
                    <i class="material-icons-round prefix" style="color:var(--primary-color)">lock_open</i>
                    <input id="new_password" name="new_password" type="password" required minlength="6">
                    <label for="new_password">Nueva contraseña (mín. 6 caracteres)</label>
                </div>

                <div class="input-field">
                    <i class="material-icons-round prefix" style="color:var(--primary-color)">lock_open</i>
                    <input id="confirm_password" name="confirm_password" type="password" required minlength="6">
                    <label for="confirm_password">Confirmar nueva contraseña</label>
                </div>
            </form>
        </div>
        <div class="card-action" style="text-align:right">
            <button form="formPass" type="submit" class="btn waves-effect waves-light">
                <i class="material-icons-round left">key</i>Actualizar contraseña
            </button>
        </div>
    </div>

    <!-- Información de cuenta (solo lectura) -->
    <div class="card" style="border-radius:12px;margin-top:8px;background:var(--surface-alt,#f6f6f6)">
        <div class="card-content" style="padding:16px 24px">
            <p style="margin:0;color:var(--text-secondary);font-size:.87rem">
                <i class="material-icons-round"
                    style="font-size:1rem;vertical-align:middle;color:var(--primary-color)">email</i>
                <strong>Correo:</strong>
                <?= htmlspecialchars($user['email']) ?>
                &nbsp;&nbsp;
                <i class="material-icons-round"
                    style="font-size:1rem;vertical-align:middle;color:var(--primary-color)">admin_panel_settings</i>
                <strong>Rol:</strong>
                <?= strtoupper($user['rol']) ?>
            </p>
        </div>
    </div>
</div>

<script>
    // Live photo preview
    document.getElementById('fotoInput').addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = e => {
            const wrap = document.getElementById('avatarWrap');
            wrap.innerHTML = `<img id="avatarPreview" src="${e.target.result}" alt="Foto"
            style="width:96px;height:96px;border-radius:50%;object-fit:cover;border:3px solid var(--primary-color)">`;
        };
        reader.readAsDataURL(file);
    });

    // Password match check
    document.getElementById('formPass').addEventListener('submit', function (e) {
        const np = document.getElementById('new_password').value;
        const cp = document.getElementById('confirm_password').value;
        if (np !== cp) {
            e.preventDefault();
            M.toast({ html: '⚠️ Las contraseñas nuevas no coinciden', classes: 'red darken-2' });
        }
    });
</script>
