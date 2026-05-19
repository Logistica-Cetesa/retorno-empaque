<?php
// This view is rendered WITHOUT the shared layout (no sidebar needed)
$csrfToken = CSRF::generate();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= $csrfToken ?>">
    <title>Iniciar sesión –
        <?= APP_NAME ?>
    </title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons+Round">
    <link rel="stylesheet" href="<?= APP_URL ?>assets/css/app_v2.css?v=<?= time() ?>">
</head>

<body>

    <div class="login-page">
        <div class="login-card card z-depth-4">

            <!-- Header -->
            <div class="login-header">
                <div
                    style="width:64px;height:64px;background:var(--primary-light);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
                    <i class="material-icons-round" style="font-size:2.2rem;color:var(--primary-color)">recycling</i>
                </div>
                <h5>
                    <?= APP_NAME ?>
                </h5>
                <p>Cementos Tequendama S.A.S. - GAIA</p>
            </div>

            <!-- Form -->
            <div class="card-content">
                <?php if (!empty($error)): ?>
                    <?php
                    $isSuccess = strpos($error, '✅') !== false;
                    $errorText = trim(str_replace('✅', '', $error));
                    $flashClass = $isSuccess ? 'flash-success flash-persistent' : 'flash-error';
                    $iconName = $isSuccess ? 'check_circle' : 'error';
                    ?>
                    <div class="flash-message <?= $flashClass ?>" style="margin-bottom:16px">
                        <i class="material-icons-round"><?= $iconName ?></i>
                        <?= htmlspecialchars($errorText) ?>
                    </div>
                <?php endif; ?>

                <form id="loginForm" method="POST" action="<?= APP_URL ?>?module=auth&action=processLogin" novalidate>
                    <?= CSRF::hiddenField() ?>

                    <div class="input-field">
                        <i class="material-icons-round prefix" style="color:var(--primary-color)">email</i>
                        <input id="email" name="email" type="email"
                            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required autocomplete="email"
                            class="validate">
                        <label for="email">Correo electrónico</label>
                    </div>

                    <div class="input-field">
                        <i class="material-icons-round prefix" style="color:var(--primary-color)">lock</i>
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                            class="validate">
                        <label for="password">Contraseña</label>
                        <span id="togglePass"
                            style="position:absolute;right:0;top:10px;cursor:pointer;color:var(--text-secondary)">
                            <i class="material-icons-round">visibility</i>
                        </span>
                    </div>
                </form>
            </div>

            <div class="card-action">
                <button form="loginForm" type="submit" class="btn btn-large waves-effect waves-light" id="btnLogin">
                    <i class="material-icons-round left">login</i> Ingresar
                </button>
                <p class="center-align" style="margin-top:16px;font-size:.82rem;color:var(--text-secondary)">
                    <a href="#modalForgotPass" class="modal-trigger"
                        style="color:var(--primary-color);font-weight:600;text-decoration:underline">¿Olvidaste tu
                        contraseña? Haz clic aquí</a>
                </p>

                <!-- Polaris Corporate Logo Link -->
                <div style="margin-top:24px; border-top: 1px solid #eee; padding-top: 24px;">
                    <a href="http://ec2-54-157-238-146.compute-1.amazonaws.com/" 
                       style="display:flex; align-items:center; justify-content:center; gap:12px; text-decoration:none; position:relative; padding-bottom:8px;">
                        <div style="display:flex; align-items:center; justify-content:center; position:relative;">
                            <div style="position:absolute; width:40px; height:40px; background:rgba(227,30,36,0.1); filter:blur(10px); border-radius:50%;"></div>
                            <i class="material-icons-round" style="color:var(--primary-color); font-size:2.4rem; position:relative; z-index:1;">flare</i>
                        </div>
                        <div style="text-align:left; line-height:1.1;">
                            <div style="color:#111827; font-size:1.6rem; font-weight:900; letter-spacing:1px;">POLARIS</div>
                            <div style="color:var(--primary-color); font-size:0.7rem; font-weight:700; letter-spacing:2px; text-transform:uppercase;">Portal Corporativo</div>
                        </div>
                        <!-- Red Line -->
                        <div style="position:absolute; bottom:0; left:50%; transform:translateX(-50%); width:100%; height:3px; background:var(--primary-color);"></div>
                    </a>
                </div>
            </div>
        </div>



        <!-- Forgot Password Modal -->
        <div id="modalForgotPass" class="modal" style="max-width:400px;border-radius:12px">
            <div class="modal-content">
                <h5 style="color:var(--primary-color);margin-bottom:20px"><i
                        class="material-icons-round left">vpn_key</i>Recuperar contrase&ntilde;a</h5>
                <p>Ingresa tu correo electr&oacute;nico registrado. Si la cuenta existe, te enviaremos una nueva
                    contrase&ntilde;a temporal de inmediato.</p>
                <form id="forgotPassForm" method="POST" action="<?= APP_URL ?>?module=auth&action=forgotPassword"
                    style="margin-top:20px">
                    <?= CSRF::hiddenField() ?>
                    <div class="input-field">
                        <i class="material-icons-round prefix" style="color:var(--primary-color)">email</i>
                        <input id="recovery_email" name="recovery_email" type="email" required autocomplete="email">
                        <label for="recovery_email">Correo electr&oacute;nico</label>
                    </div>
                </form>
            </div>
            <div class="modal-footer" style="padding-right:24px">
                <a href="#!" class="modal-close btn-flat waves-effect">Cancelar</a>
                <button form="forgotPassForm" type="submit" class="btn waves-effect waves-light"><i
                        class="material-icons-round left">send</i>Enviar clave</button>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <script src="<?= APP_URL ?>assets/js/app.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', fu nction() {
            M.Modal.init(document.querySelectorAll('.modal'), { dismissible: true });
        });

        // Toggle password visibility
        document.getElementById('togglePass')?.addEventListener('click', function () {
            const inp = document.getElementById('password');
            const icon = this.querySelector('i');
            if (inp.type === 'password') { inp.type = 'text'; icon.textContent = 'visibility_off'; }
            else { inp.type = 'password'; icon.textContent = 'visibility'; }
        });

        // Client-side validation
        document.getElementById('loginForm').addEventListener('submit', function (e) {
            const email = document.getElementById('email').value.trim();
            const pass = document.getElementById('password').value;
            if (!email || !pass) {
                e.preventDefault();
                M.toast({ html: '⚠️ Ingresa tu email y contraseña', classes: 'red darken-2' });
            }
        });

        document.getElementById('forgotPassForm').addEventListener('submit', f unction(e) {
            const email = document.getElementById('recovery_email').value.trim();
            if(!email) {
                e.preventDefault();
                M.toast({ html: '⚠️ Debes ingresar un correo', classes: 'red darken-2' });
            } else {
                const btn = this.querySelector('button[type="submit"]');
                btn.innerHTML = '<i class="material-icons-round left">hourglass_empty</i>Enviando...';
                btn.classList.add('disabled');
            }
        });
    </script>
</body>

</html>
