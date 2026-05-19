<?php
$csrfToken = CSRF::generate();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= $csrfToken ?>">
    <title>Ingreso por Código – <?= APP_NAME ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons+Round">
    <link rel="stylesheet" href="<?= APP_URL ?>assets/css/app_v2.css?v=<?= time() ?>">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #e31e24; /* Rojo Cementos Tequendama */
            --primary-dark: #b7151a;
            --primary-light: #ffeff0;
            --text-main: #111827;
            --text-secondary: #4b5563;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f3f4f6;
            margin: 0;
            height: 100vh;
            overflow: hidden;
        }

        /* Layout Dividido */
        .split-container {
            display: flex;
            height: 100vh;
            width: 100%;
        }

        /* Panel Izquierdo (Branding / Gradiente) */
        .left-panel {
            flex: 1.2;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            color: white;
            padding: 60px;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            filter: blur(40px);
        }

        .left-panel-content {
            max-width: 480px;
            text-align: center;
        }

        .brand-icon-wrapper {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .brand-icon-wrapper i {
            font-size: 3rem;
            color: white;
        }

        .left-panel h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin: 0 0 12px;
            letter-spacing: 1px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
            color: white !important;
        }

        .left-panel h5 {
            font-size: 1.25rem;
            font-weight: 300;
            margin: 0 0 32px;
            opacity: 0.9;
            line-height: 1.6;
            color: white !important;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 16px;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 16px;
            text-align: left;
            transition: transform 0.3s ease;
        }

        .feature-item:hover {
            transform: translateY(-3px);
            background: rgba(255, 255, 255, 0.12);
        }

        .feature-item i {
            background: rgba(255, 255, 255, 0.2);
            padding: 8px;
            border-radius: 10px;
            font-size: 1.5rem;
        }

        /* Panel Derecho (Formulario) */
        .right-panel {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f9fafb;
            padding: 40px;
        }

        .glass-card {
            width: 100%;
            max-width: 420px;
            background: white;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.05);
            border: 1px solid #f3f4f6;
            position: relative;
        }

        .glass-card::before {
            content: '';
            position: absolute;
            top: -3px;
            left: -3px;
            right: -3px;
            bottom: -3px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            z-index: -1;
            border-radius: 26px;
            opacity: 0.03;
        }

        .card-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .card-header h4 {
            font-weight: 800;
            color: var(--text-main);
            margin: 0 0 8px;
            font-size: 1.8rem;
        }

        .card-header p {
            color: var(--text-secondary);
            margin: 0;
            font-size: 0.95rem;
        }

        /* Estilos de Formulario Materialize Custom */
        .input-field {
            margin-bottom: 24px !important;
        }

        .input-field label {
            color: var(--text-secondary);
            font-weight: 400;
        }

        .input-field input[type=text]:focus+label {
            color: var(--primary-color) !important;
        }

        .input-field input[type=text]:focus {
            border-bottom: 2px solid var(--primary-color) !important;
            box-shadow: 0 1px 0 0 var(--primary-color) !important;
        }

        .input-field .prefix.active {
            color: var(--primary-color) !important;
        }

        /* Botón Custom */
        .btn-submit {
            width: 100%;
            background: linear-gradient(45deg, var(--primary-color), var(--primary-dark));
            border-radius: 14px;
            height: 56px;
            line-height: 56px;
            font-weight: 600;
            font-size: 1.05rem;
            text-transform: none;
            box-shadow: 0 10px 20px rgba(227, 30, 36, 0.2);
            margin-top: 12px;
            transition: all 0.3s ease;
            gap: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 25px rgba(227, 30, 36, 0.3);
            background: linear-gradient(45deg, var(--primary-dark), var(--primary-color));
        }

        /* Notificaciones Materialize */
        #toast-container {
            top: 20px !important;
            right: 20px !important;
            left: auto !important;
        }

        .toast {
            border-radius: 12px;
            font-weight: 400;
        }

        @media (max-width: 850px) {
            .split-container {
                flex-direction: column;
            }

            .left-panel {
                flex: none;
                height: 35vh;
                padding: 30px;
            }

            .left-panel h1 {
                font-size: 2.2rem;
            }

            .left-panel h5 {
                font-size: 1rem;
                margin-bottom: 0;
            }

            .feature-list {
                display: none;
            }

            .right-panel {
                flex: 1;
                padding: 20px;
                align-items: flex-start;
                padding-top: 40px;
            }

            .glass-card {
                max-width: 100%;
                border-radius: 20px;
                padding: 24px;
            }
        }
    </style>
</head>

<body>

    <div class="split-container">
        <!-- Panel Izquierdo -->
        <div class="left-panel">
            <div class="left-panel-content">
                <div class="brand-icon-wrapper">
                    <i class="material-icons-round">recycling</i>
                </div>
                <h1><?= APP_NAME ?></h1>
                <h5>Cementos Tequendama S.A.S.<br>Gesti&oacute;n Ambiental e Industrial Aplicada</h5>

                <div class="feature-list">
                    <div class="feature-item">
                        <i class="material-icons-round">qr_code_2</i>
                        <div>
                            <div style="font-weight:600; font-size:1rem;">Acceso veloz</div>
                            <div style="font-size:0.85rem; opacity:0.85;">Sin credenciales, s&oacute;lo el c&oacute;digo de tu obra.</div>
                        </div>
                    </div>
                    <div class="feature-item">
                        <i class="material-icons-round">fact_check</i>
                        <div>
                            <div style="font-weight:600; font-size:1rem;">Confirmaci&oacute;n asistida</div>
                            <div style="font-size:0.85rem; opacity:0.85;">Verifica que la obra coincida con tu ubicación.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel Derecho -->
        <div class="right-panel">
            <div class="glass-card">
                <div class="card-header">
                    <h4>Ingreso por C&oacute;digo</h4>
                    <p>Ingresa la llave de acceso proporcionada</p>
                </div>

                <?php if (!empty($flash)): ?>
                    <div class="flash-message flash-<?= $flash['type'] ?> flash-persistent" style="margin-bottom:24px; border-radius:12px;">
                        <i class="material-icons-round"><?= $flash['type'] === 'success' ? 'check_circle' : 'error' ?></i>
                        <?= htmlspecialchars($flash['msg']) ?>
                    </div>
                <?php endif; ?>

                <form id="formCode" novalidate>
                    <div class="input-field">
                        <i class="material-icons-round prefix" style="font-size:1.8rem;">vpn_key</i>
                        <input id="code" type="text" required autocomplete="off" style="text-transform:uppercase; font-size:1.1rem; letter-spacing:1px; font-weight:600;">
                        <label for="code">C&oacute;digo de la Obra</label>
                    </div>

                    <button type="submit" class="btn btn-large btn-submit waves-effect waves-light">
                        <i class="material-icons-round">arrow_forward</i> Verificar e Ingresar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de Confirmación -->
    <div id="modalConfirm" class="modal" style="max-width:420px; border-radius:18px;">
        <!-- Paso 1: Verificar Obra -->
        <div id="modal-step-1">
            <div class="modal-content" style="padding: 30px;">
                <h5 style="color:var(--primary-color); font-weight:800; margin-top:0;"><i class="material-icons-round left" style="font-size:2.2rem;">task_alt</i> Verificar Obra</h5>
                <p style="color:var(--text-secondary); margin-top:8px;">Has ingresado una obra existente en nuestro sistema:</p>

                <div style="background:#f9f9f9; padding: 20px; border-radius:14px; border-left: 5px solid var(--primary-color); margin: 20px 0; box-shadow:inset 0 2px 4px rgba(0,0,0,0.02);">
                    <p style="margin:0; font-size:0.82rem; color:var(--text-secondary); letter-spacing:0.5px; text-transform:uppercase; font-weight:600;">Nombre de la Obra:</p>
                    <h6 style="margin:4px 0 16px; font-weight:800; font-size:1.15rem; color:var(--text-main);" id="txtObra">---</h6>

                    <p style="margin:0; font-size:0.82rem; color:var(--text-secondary); letter-spacing:0.5px; text-transform:uppercase; font-weight:600;">Cliente Asignado:</p>
                    <h6 style="margin:4px 0 0; font-weight:600; font-size:1rem; color:var(--text-secondary);" id="txtCliente">---</h6>
                </div>

                <p style="font-weight:600; color:var(--text-main);">¿Es esta la obra para la cual deseas registrar la solicitud?</p>
            </div>
            <div class="modal-footer" style="padding: 0 30px 24px; border:none; display:flex; gap:12px; justify-content:flex-end; background:none;">
                <a href="#!" class="modal-close btn-flat waves-effect" style="border:1px solid #ddd; border-radius:10px; text-transform:none; font-weight:600; color:var(--text-secondary);">No, Corregir</a>
                <a href="#!" id="btnConfirm" class="btn waves-effect waves-light" style="background:linear-gradient(45deg, var(--primary-color), var(--primary-dark)); border-radius:10px; text-transform:none; font-weight:600; box-shadow:0 6px 15px rgba(227,30,36,0.2);">S&iacute;, es esta</a>
            </div>
        </div>

        <!-- Paso 2: Opciones -->
        <div id="modal-step-2" style="display:none;">
            <div class="modal-content" style="padding: 30px;">
                <h5 style="color:var(--primary-color); font-weight:800; margin-top:0;"><i class="material-icons-round left" style="font-size:2.2rem;">list_alt</i> Selecciona una Opci&oacute;n</h5>
                <p style="color:var(--text-secondary); margin-top:8px;">¿Qu&eacute; deseas hacer hoy con esta obra?</p>

                <div style="margin-top: 24px; display: flex; flex-direction: column; gap: 12px;">
                    <!-- Botón Ver Solicitudes -->
                    <a href="#!" id="btnVer" class="btn btn-large waves-effect waves-light" style="width:100%; border-radius:14px; text-transform:none; font-weight:600; background:#fff; color:var(--text-main); border:1px solid #ddd; box-shadow:none; display:flex; align-items:center; justify-content:center; gap:10px; height:56px;">
                        <i class="material-icons-round" style="color:var(--primary-color); font-size:1.8rem;">visibility</i>
                        Ver mis Solicitudes
                    </a>

                    <!-- Botón Crear Solicitud -->
                    <a href="#!" id="btnCrear" class="btn btn-large waves-effect waves-light" style="width:100%; border-radius:14px; text-transform:none; font-weight:600; background:linear-gradient(45deg, var(--primary-color), var(--primary-dark)); box-shadow:0 6px 15px rgba(227,30,36,0.2); display:flex; align-items:center; justify-content:center; gap:10px; height:56px;">
                        <i class="material-icons-round" style="font-size:1.8rem;">add_circle</i>
                        Crear nueva Solicitud
                    </a>
                </div>
            </div>
            <div class="modal-footer" style="padding: 0 30px 24px; border:none; display:flex; gap:12px; justify-content:flex-end; background:none;">
                <a href="#!" id="btnVolver" class="btn-flat waves-effect" style="border:1px solid #ddd; border-radius:10px; text-transform:none; font-weight:600; color:var(--text-secondary);">Volver</a>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            M.Modal.init(document.querySelectorAll('.modal'), { dismissible: false });
        });

        const form = document.getElementById('formCode');
        const inputCode = document.getElementById('code');
        
        let currentObraId = null;
        let hasRequests = false;

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const code = inputCode.value.trim().toUpperCase();
            if (!code) {
                M.toast({ html: '⚠️ Por favor ingrese un código', classes: 'red darken-2' });
                return;
            }

            const btn = form.querySelector('button');
            const originalHtml = btn.innerHTML;
            btn.innerHTML = '<i class="material-icons-round left">hourglass_empty</i> Buscando...';
            btn.classList.add('disabled');

            fetch(`index.php?module=solicitud_publica&action=validateCode`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `code=${encodeURIComponent(code)}&_csrf_token=${document.querySelector('meta[name="csrf-token"]').getAttribute('content')}`,
                credentials: 'same-origin'
            })
                .then(response => response.text())
                .then(text => {
                    try {
                        const start = text.indexOf('{');
                        const end = text.lastIndexOf('}') + 1;
                        if (start === -1 || end <= start) {
                            throw new Error("No se encontró estructura JSON");
                        }
                        const cleanedText = text.substring(start, end);
                        const data = JSON.parse(cleanedText);

                        if (data.success) {
                            currentObraId = data.id;
                            hasRequests = data.has_requests;

                            document.getElementById('txtObra').textContent = data.nombre;
                            document.getElementById('txtCliente').textContent = data.cliente;

                            // Reset modal steps
                            document.getElementById('modal-step-1').style.display = 'block';
                            document.getElementById('modal-step-2').style.display = 'none';

                            const modalInst = M.Modal.getInstance(document.getElementById('modalConfirm'));
                            modalInst.open();
                        } else {
                            M.toast({ html: '❌ ' + (data.error || 'Error de validación'), classes: 'red darken-2' });
                        }
                    } catch (err) {
                        const sample = (typeof cleanedText !== 'undefined') ? cleanedText : text;
                        M.toast({ html: '⚠️ Error: ' + err.message + '<br>Texto: ' + sample.substring(0, 80), classes: 'orange darken-2', displayLength: 10000 });
                        console.error("Raw response:", text);
                    }
                })
                .catch(err => {
                    M.toast({ html: '❌ Error de red o conexión', classes: 'red darken-2' });
                })
                .finally(() => {
                    btn.innerHTML = originalHtml;
                    btn.classList.remove('disabled');
                });
        });

        // Al confirmar la obra, redirigir a la página de opciones
        document.getElementById('btnConfirm').addEventListener('click', function(e) {
            e.preventDefault();
            window.location.href = `index.php?module=solicitud_publica&action=opciones&id=${currentObraId}`;
        });

        document.getElementById('btnVolver').addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('modal-step-1').style.display = 'block';
            document.getElementById('modal-step-2').style.display = 'none';
        });

        document.getElementById('btnCrear').addEventListener('click', function(e) {
            e.preventDefault();
            window.location.href = `index.php?module=solicitud_publica&action=nueva&id=${currentObraId}`;
        });

        document.getElementById('btnVer').addEventListener('click', function(e) {
            e.preventDefault();
            window.location.href = `index.php?module=solicitud_publica&action=misSolicitudes&id=${currentObraId}`;
        });
    </script>
</body>

</html>
