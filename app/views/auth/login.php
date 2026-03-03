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
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/app.css">
</head>

<body>

    <div class="login-page">
        <div class="login-card card z-depth-4">

            <!-- Header -->
            <div class="login-header">
                <div
                    style="width:64px;height:64px;background:rgba(255,255,255,.2);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px">
                    <i class="material-icons" style="font-size:2.2rem;color:#fff">recycling</i>
                </div>
                <h5>
                    <?= APP_NAME ?>
                </h5>
                <p>Cementos Tequendama S.A.S.</p>
            </div>

            <!-- Form -->
            <div class="card-content">
                <?php if (!empty($error)): ?>
                    <div class="flash-message flash-error" style="margin-bottom:16px">
                        <i class="material-icons">error</i>
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form id="loginForm" method="POST" action="<?= APP_URL ?>?module=auth&action=processLogin" novalidate>
                    <?= CSRF::hiddenField() ?>

                    <div class="input-field">
                        <i class="material-icons prefix" style="color:var(--primary-color)">email</i>
                        <input id="email" name="email" type="email"
                            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required autocomplete="email"
                            class="validate">
                        <label for="email">Correo electrónico</label>
                    </div>

                    <div class="input-field">
                        <i class="material-icons prefix" style="color:var(--primary-color)">lock</i>
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                            class="validate">
                        <label for="password">Contraseña</label>
                        <span id="togglePass"
                            style="position:absolute;right:0;top:10px;cursor:pointer;color:var(--text-secondary)">
                            <i class="material-icons">visibility</i>
                        </span>
                    </div>
                </form>
            </div>

            <div class="card-action">
                <button form="loginForm" type="submit" class="btn btn-large waves-effect waves-light" id="btnLogin">
                    <i class="material-icons left">login</i> Ingresar
                </button>
                <p class="center-align" style="margin-top:16px;font-size:.82rem;color:var(--text-secondary)">
                    ¿Olvidaste tu contraseña? Contacta al administrador del sistema.
                </p>
            </div>

        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <script src="<?= APP_URL ?>/assets/js/app.js"></script>
    <script>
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
    </script>
</body>

</html>