<?php
// app/views/solicitud_publica/opciones.php
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selecciona una Opción – <?= APP_NAME ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons+Round">
    <link rel="stylesheet" href="<?= APP_URL ?>assets/css/app_v2.css?v=<?= time() ?>">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #e31e24;
            --primary-dark: #b7151a;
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
        .split-container {
            display: flex;
            height: 100vh;
            width: 100%;
        }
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
            top: -50px; right: -50px;
            width: 300px; height: 300px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            filter: blur(40px);
        }
        .left-panel-content { max-width: 480px; text-align: center; color: white; }
        .brand-icon-wrapper {
            width: 80px; height: 80px;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 24px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .brand-icon-wrapper i { font-size: 3rem; color: white; }
        .left-panel h1 {
            font-size: 3.5rem; font-weight: 800;
            margin: 0 0 12px; letter-spacing: 1px;
            text-shadow: 0 2px 10px rgba(0,0,0,0.15);
            color: white !important;
        }
        .left-panel h5 {
            font-size: 1.15rem; font-weight: 300;
            margin: 0 0 32px; opacity: 0.9; line-height: 1.6;
            color: white !important;
        }
        .obra-info-box {
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 16px;
            padding: 20px 24px;
            text-align: left;
        }
        .obra-info-box small {
            font-size: 0.78rem; text-transform: uppercase;
            letter-spacing: 1px; opacity: 0.75; font-weight: 600;
        }
        .obra-info-box p { margin: 4px 0 16px; font-weight: 700; font-size: 1.1rem; }
        .obra-info-box p:last-child { margin-bottom: 0; }

        /* Panel derecho */
        .right-panel {
            flex: 1;
            display: flex; align-items: center; justify-content: center;
            background: #f9fafb;
            padding: 40px;
        }
        .glass-card {
            width: 100%; max-width: 440px;
            background: white;
            border-radius: 24px; padding: 40px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.05);
            border: 1px solid #f3f4f6;
        }
        .card-title {
            font-weight: 800; font-size: 1.7rem;
            color: var(--text-main);
            margin: 0 0 6px;
            display: flex; align-items: center; gap: 10px;
        }
        .card-title i { color: var(--primary-color); font-size: 2rem; }
        .card-subtitle { color: var(--text-secondary); font-size: 0.95rem; margin: 0 0 28px; }

        /* Tarjetas de opción */
        .option-card {
            display: flex; align-items: center; gap: 16px;
            border-radius: 16px; padding: 20px;
            text-decoration: none;
            transition: all 0.25s ease;
            margin-bottom: 14px;
            border: 1px solid #ececec;
            background: white;
            color: var(--text-main);
        }
        .option-card:last-child { margin-bottom: 0; }
        .option-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(227,30,36,0.1);
            border-color: rgba(227,30,36,0.25);
        }
        .option-card .icon-wrap {
            background: #fff0f1; color: var(--primary-color);
            padding: 14px; border-radius: 14px;
            font-size: 2rem; transition: all 0.25s;
            flex-shrink: 0;
        }
        .option-card:hover .icon-wrap { background: var(--primary-color); color: white; }
        .option-card h6 { margin: 0; font-weight: 700; font-size: 1rem; color: var(--text-main); }
        .option-card .desc { margin: 3px 0 0; font-size: 0.83rem; color: var(--text-secondary); }
        /* Estilo para card roja */
        .option-card.primary-card {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border: none; color: white;
        }
        .option-card.primary-card .icon-wrap { background: rgba(255,255,255,0.2); color: white; }
        .option-card.primary-card:hover .icon-wrap { background: rgba(255,255,255,0.35); color: white; }
        .option-card.primary-card h6 { color: white; }
        .option-card.primary-card .desc { color: rgba(255,255,255,0.85); }
        .option-card.primary-card:hover { box-shadow: 0 12px 28px rgba(183,21,26,0.35); }

        .btn-back-link {
            display: inline-flex; align-items: center; gap: 6px;
            color: var(--text-secondary); font-weight: 600; font-size: 0.9rem;
            text-decoration: none; margin-top: 28px;
            padding: 10px 16px; border: 1px solid #ddd; border-radius: 12px;
            transition: all 0.2s;
        }
        .btn-back-link:hover { background: #f3f4f6; color: var(--text-main); }

        @media (max-width: 850px) {
            .split-container { flex-direction: column; }
            .left-panel { flex: none; height: 30vh; padding: 30px; }
            .left-panel h1 { font-size: 2.4rem; }
            .left-panel h5 { font-size: 0.95rem; margin-bottom: 0; }
            .obra-info-box { display: none; }
            .right-panel { padding: 20px; align-items: flex-start; padding-top: 24px; }
            .glass-card { max-width: 100%; padding: 24px; border-radius: 20px; }
        }
    </style>
</head>

<body>
<div class="split-container">
    <!-- Panel izquierdo -->
    <div class="left-panel">
        <div class="left-panel-content">
            <div class="brand-icon-wrapper">
                <i class="material-icons-round">recycling</i>
            </div>
            <h1><?= APP_NAME ?></h1>
            <h5>Cementos Tequendama S.A.S.<br>Gesti&oacute;n Ambiental e Industrial Aplicada</h5>

            <div class="obra-info-box">
                <small>Obra Seleccionada</small>
                <p><?= htmlspecialchars($obra['nombre']) ?></p>
                <small>Cliente</small>
                <p><?= htmlspecialchars($cliente['razon_social'] ?? 'N/A') ?></p>
            </div>
        </div>
    </div>

    <!-- Panel derecho -->
    <div class="right-panel">
        <div class="glass-card">
            <h4 class="card-title">
                <i class="material-icons-round">list_alt</i> ¿Qué deseas hacer?
            </h4>
            <p class="card-subtitle">Selecciona una opci&oacute;n para continuar con <strong><?= htmlspecialchars($obra['nombre']) ?></strong>.</p>

            <?php if ($hasRequests): ?>
            <a href="<?= APP_URL ?>public/index.php?module=solicitud_publica&action=misSolicitudes&id=<?= $obra['id'] ?>" class="option-card">
                <i class="material-icons-round icon-wrap">visibility</i>
                <div>
                    <h6>Ver mis Solicitudes</h6>
                    <p class="desc">Consulta el estado de tus registros anteriores.</p>
                </div>
            </a>
            <?php endif; ?>

            <a href="<?= APP_URL ?>public/index.php?module=solicitud_publica&action=nueva&id=<?= $obra['id'] ?>" class="option-card primary-card">
                <i class="material-icons-round icon-wrap">add_circle</i>
                <div>
                    <h6>Crear Solicitud</h6>
                    <p class="desc">Registrar un nuevo retorno de empaques.</p>
                </div>
            </a>

            <!-- Boton Instructivo -->
            <a href="#modalInstructivo" class="option-card modal-trigger" style="margin-top:20px; text-align:left;">
                <i class="material-icons-round icon-wrap" style="background:#f3f4f6; color:var(--text-secondary);">help_outline</i>
                <div>
                    <h6>Instructivo</h6>
                    <p class="desc">Aprende cómo crear una solicitud paso a paso.</p>
                </div>
            </a>

            <div style="text-align:center;">
                <a href="<?= APP_URL ?>public/index.php?module=solicitud_publica&action=index" class="btn-back-link">
                    <i class="material-icons-round" style="font-size:1.1rem;">arrow_back</i> Volver al Inicio
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Instructivo -->
<div id="modalInstructivo" class="modal" style="width: 700px; max-width: 90%; border-radius: 16px;">
    <div class="modal-content">
        <h5 style="color: var(--primary-color); font-weight: 800; margin-bottom: 20px;">CREAR NUEVA SOLICITUD</h5>
        <p style="margin-bottom: 24px; color: var(--text-main);">Para solicitar una recolección en una obra, sigue estos pasos:</p>
        
        <ul class="collection" style="border: none; margin: 0;">
            <li class="collection-item avatar" style="border-bottom: 1px solid #eee;">
                <i class="material-icons-round circle" style="background-color: var(--primary-color);">location_on</i>
                <span class="title" style="font-weight: 700; color: var(--text-main);">Seleccionar Obra</span>
                <p style="color: var(--text-secondary); margin-top: 4px;">Elige la obra desde el buscador. El sistema filtrará automáticamente los clientes y ubicaciones disponibles.</p>
            </li>
            <li class="collection-item avatar" style="border-bottom: 1px solid #eee;">
                <i class="material-icons-round circle" style="background-color: var(--primary-color);">inventory_2</i>
                <span class="title" style="font-weight: 700; color: var(--text-main);">Datos de Recolección</span>
                <p style="color: var(--text-secondary); margin-top: 4px;">Ingresa la cantidad aproximada de sacos (Ej: 120) y el peso estimado en Kg.</p>
            </li>
            <li class="collection-item avatar" style="border-bottom: 1px solid #eee;">
                <i class="material-icons-round circle" style="background-color: var(--primary-color);">photo_camera</i>
                <span class="title" style="font-weight: 700; color: var(--text-main);">Evidencia Fotográfica</span>
                <p style="color: var(--text-secondary); margin-top: 4px;">Es obligatorio subir 2 fotos: Una de frente y otra de lado del material apilado para evaluar el volumen y condiciones.</p>
            </li>
            <li class="collection-item avatar" style="border-bottom: none;">
                <i class="material-icons-round circle" style="background-color: var(--primary-color);">contact_phone</i>
                <span class="title" style="font-weight: 700; color: var(--text-main);">Contacto en Obra</span>
                <p style="color: var(--text-secondary); margin-top: 4px;">Proporciona el nombre y teléfono del responsable que entregará el material al transportista.</p>
            </li>
        </ul>
    </div>
    <div class="modal-footer" style="padding: 10px 24px;">
        <a href="#!" class="modal-close btn-flat" style="font-weight: 600;">Entendido</a>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        M.Modal.init(document.querySelectorAll('.modal'));
    });
</script>
</body>
</html>
