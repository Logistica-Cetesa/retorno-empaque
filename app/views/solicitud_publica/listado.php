<?php
// app/views/solicitud_publica/listado.php
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Solicitudes – <?= APP_NAME ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons+Round">
    <link rel="stylesheet" href="<?= APP_URL ?>assets/css/app_v2.css?v=<?= time() ?>">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #e31e24;
            --primary-dark: #b7151a;
            --primary-light: #ffeff0;
            --text-main: #111827;
            --text-secondary: #4b5563;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f3f4f6;
            margin: 0;
            min-height: 100vh;
            padding: 20px;
        }

        .container-custom {
            max-width: 900px;
            margin: 0 auto;
        }

        /* Header */
        .page-header-custom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            padding: 10px 0;
        }

        .page-header-custom h4 {
            font-weight: 800;
            color: var(--text-main);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.8rem;
        }

        .page-header-custom .btn-back {
            background: white;
            color: var(--text-secondary);
            border: 1px solid #ddd;
            border-radius: 12px;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: none;
            transition: all 0.2s;
        }

        .page-header-custom .btn-back:hover {
            background: #f3f4f6;
            color: var(--text-main);
            border-color: #ccc;
        }

        /* INFO CARD */
        .info-card {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            border-radius: 20px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 10px 25px rgba(227, 30, 36, 0.15);
            position: relative;
            overflow: hidden;
        }

        .info-card::after {
            content: 'list_alt';
            font-family: 'Material Icons Round';
            position: absolute;
            right: -20px;
            bottom: -30px;
            font-size: 12rem;
            color: rgba(255, 255, 255, 0.06);
            transform: rotate(-10deg);
        }

        .info-card h6 {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.85;
            margin: 0 0 4px;
            color: white !important;
        }

        .info-card h4 {
            font-weight: 800;
            margin: 0 0 12px;
            font-size: 1.6rem;
            color: white !important;
        }

        .info-card p {
            margin: 0;
            font-size: 0.95rem;
            opacity: 0.9;
            color: white !important;
        }

        /* LIST CARD */
        .list-card {
            background: white;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            border: 1px solid #f3f4f6;
        }

        table {
            border-collapse: separate;
            border-spacing: 0 8px;
        }

        thead th {
            color: var(--text-secondary);
            font-weight: 600;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
            padding: 12px 16px;
        }

        tbody tr {
            background: #fff;
            transition: background 0.2s;
        }

        tbody tr:hover {
            background: #f9f9f9;
        }

        tbody td {
            border: none;
            padding: 16px;
            font-size: 0.95rem;
            color: var(--text-main);
            border-bottom: 1px solid #f3f4f6;
        }

        /* Status Badge */
        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.78rem;
            font-weight: 800;
            text-transform: uppercase;
        }

        .badge-PENDIENTE { background-color: #fff8e1; color: #ff8f00; }
        .badge-PROGRAMADA { background-color: #e3f2fd; color: #1565c0; }
        .badge-RECOLECTADA { background-color: #e8f5e9; color: #2e7d32; }
        .badge-CANCELADA { background-color: #ffe8e8; color: #c62828; }

        .btn-crear-top {
            background: linear-gradient(45deg, var(--primary-color), var(--primary-dark));
            border-radius: 12px;
            padding: 0 20px;
            font-weight: 600;
            text-transform: none;
            height: 44px;
            line-height: 44px;
            box-shadow: 0 6px 12px rgba(227, 30, 36, 0.15);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-crear-top:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(227, 30, 36, 0.25);
        }
    </style>
</head>

<body>

    <div class="container-custom">
        <div class="page-header-custom">
            <div>
                <h4>
                    <a href="<?= APP_URL ?>public/index.php?module=solicitud_publica&action=opciones&id=<?= $obra['id'] ?>" class="btn-back waves-effect">
                        <i class="material-icons-round">arrow_back</i>
                    </a>
                    Mis Solicitudes
                </h4>
            </div>
            <a href="<?= APP_URL ?>public/index.php?module=solicitud_publica&action=nueva&id=<?= $obra['id'] ?>" class="btn btn-crear-top waves-effect waves-light">
                <i class="material-icons-round">add_circle</i> Crear Solicitud
            </a>
        </div>

        <!-- Info Card -->
        <div class="info-card">
            <h6>Obra Seleccionada</h6>
            <h4><?= htmlspecialchars($obra['nombre']) ?></h4>
            <p><strong>Cliente:</strong> <?= htmlspecialchars($cliente['razon_social'] ?? 'Desconocido') ?></p>
        </div>

        <!-- List Card -->
        <div class="list-card">
            <?php if (empty($solicitudes)): ?>
                <div style="text-align:center; padding: 40px; color: var(--text-secondary);">
                    <i class="material-icons-round" style="font-size: 4rem; color: #ccc; margin-bottom:12px;">receipt_long</i>
                    <p>No hay solicitudes registradas para esta obra.</p>
                </div>
            <?php else: ?>
                <table class="responsive-table">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Sacos</th>
                            <th>Contacto</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($solicitudes as $s): ?>
                            <tr>
                                <td style="font-weight: 600;"><?= date('d/m/Y H:i', strtotime($s['created_at'])) ?></td>
                                <td><strong><?= number_format($s['cantidad_sacos']) ?></strong> sacos</td>
                                <td><?= htmlspecialchars($s['contacto_nombre'] ?? 'N/A') ?></td>
                                <td>
                                    <span class="badge-status badge-<?= $s['estado'] ?>">
                                        <?= $s['estado'] ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>

</html>
