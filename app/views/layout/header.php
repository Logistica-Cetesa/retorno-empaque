<?php
// ============================================================
// app/views/layout/header.php – Original Top Nav layout restored
// ============================================================
$csrfToken = CSRF::generate();
$rol = Auth::rol();
$nombre = $_SESSION['user_nombre'] ?? '';
$email = $_SESSION['user_email'] ?? '';
$userFoto = $_SESSION['user_foto'] ?? null;
$fotoNavUrl = $userFoto ? UPLOAD_URL . 'perfiles/' . htmlspecialchars($userFoto) : null;
$inicialNav = strtoupper(mb_substr($nombre, 0, 1) ?: 'U');

// ── Menus per role ─────────────────────────────────────────────
$menuAdmin = [
    ['icon' => 'people', 'label' => 'Clientes', 'url' => '?module=admin&action=clientes'],
    ['icon' => 'manage_accounts', 'label' => 'Usuarios', 'url' => '?module=admin&action=usuarios'],
    ['icon' => 'business', 'label' => 'Obras', 'url' => '?module=admin&action=obras'],
    ['icon' => 'local_shipping', 'label' => 'Vehículos', 'url' => '?module=admin&action=vehiculos'],
    ['icon' => 'factory', 'label' => 'Unid. Optvs.', 'url' => '?module=admin&action=unidadesOperativas'],
    ['icon' => 'view_list', 'label' => 'Solicitudes', 'url' => '?module=logistica&action=bandeja'],
    ['icon' => 'auto_fix_high', 'label' => 'Optimización', 'url' => '?module=logistica&action=optimizador'],
    ['icon' => 'menu_book', 'label' => 'Manual', 'url' => '?module=admin&action=manual'],
];
$menuLogistica = [
    ['icon' => 'inbox', 'label' => 'Bandeja', 'url' => '?module=logistica&action=bandeja'],
    ['icon' => 'map', 'label' => 'Mapa', 'url' => '?module=logistica&action=mapa'],
    ['icon' => 'auto_fix_high', 'label' => 'Optimización', 'url' => '?module=logistica&action=optimizador'],
    ['icon' => 'bar_chart', 'label' => 'Reportes', 'url' => '?module=logistica&action=reportes'],
    ['icon' => 'menu_book', 'label' => 'Manual', 'url' => '?module=logistica&action=manual'],
];
$menuSupervisor = [
    ['icon' => 'inbox', 'label' => 'Bandeja', 'url' => '?module=logistica&action=bandeja'],
    ['icon' => 'bar_chart', 'label' => 'Reportes', 'url' => '?module=logistica&action=reportes'],
    ['icon' => 'menu_book', 'label' => 'Manual', 'url' => '?module=logistica&action=manual'],
];
$menuCliente = [
    ['icon' => 'add_circle', 'label' => 'Nueva Solicitud', 'url' => '?module=cliente&action=nuevaSolicitud'],
    ['icon' => 'list_alt', 'label' => 'Mis Solicitudes', 'url' => '?module=cliente&action=misSolicitudes'],
    ['icon' => 'menu_book', 'label' => 'Manual', 'url' => '?module=cliente&action=manual'],
];

$menu = match ($rol) {
    'admin' => $menuAdmin,
    'logistica' => $menuLogistica,
    'comercial' => $menuCliente,
    'supervisor' => $menuSupervisor,
    default => [],
};
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= $csrfToken ?>">
    <title><?= $pageTitle ?? APP_NAME ?></title>

    <!-- Materialize CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <!-- Material Icons -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons+Round">
    <!-- Awesomplete CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/awesomplete/1.1.5/awesomplete.min.css" />
    <!-- App styles -->
    <link rel="stylesheet" href="<?= APP_URL ?>assets/css/app_v2.css">
    <!-- Leaflet CSS (loaded when needed) -->
    <?php if (!empty($needsLeaflet)): ?>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <?php endif; ?>
</head>

<body>

    <nav>
        <div class="nav-wrapper container">
            <!-- Brand -->
            <a href="<?= APP_URL ?>" class="brand-logo left" style="display:flex;align-items:center;gap:8px;">
                <i class="material-icons-round">recycling</i>
                <span class="hide-on-small-only"><?= APP_NAME ?></span>
            </a>

            <!-- Sidebar Trigger (Materialize style) -->
            <a href="#" data-target="mobile-nav" class="sidenav-trigger right"><i
                    class="material-icons-round">menu</i></a>

            <!-- Right Menu (Desktop) -->
            <ul class="right hide-on-med-and-down">
                <?php foreach ($menu as $item): ?>
                    <li>
                        <a href="<?= $item['url'] ?>" title="<?= $item['label'] ?>">
                            <i class="material-icons-round"><?= $item['icon'] ?></i>
                        </a>
                    </li>
                <?php endforeach; ?>

                <!-- User Profile -->
                <li>
                    <a href="<?= APP_URL ?>?module=profile&action=index" title="Mi Perfil"
                        style="font-weight: 700; color: var(--primary-color) !important;">
                        <span><?= htmlspecialchars($nombre) ?></span>
                    </a>
                </li>

                <!-- Logout -->
                <li>
                    <a href="<?= APP_URL ?>?module=auth&action=logout" title="Cerrar sesión">
                        <i class="material-icons-round">logout</i>
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Mobile Sidenav (Materialize) -->
    <ul class="sidenav" id="mobile-nav">
        <li>
            <div class="user-view">
                <div class="background" style="background:var(--bg-dark);"></div>
                <a href="<?= APP_URL ?>?module=profile&action=index">
                    <?php if ($fotoNavUrl): ?>
                        <img class="circle" src="<?= $fotoNavUrl ?>">
                    <?php else: ?>
                        <div class="circle"
                            style="background:var(--primary-color);color:#fff;display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:900;">
                            <?= $inicialNav ?>
                        </div>
                    <?php endif; ?>
                </a>
                <a href="<?= APP_URL ?>?module=profile&action=index"><span
                        class="white-text name"><?= htmlspecialchars($nombre) ?></span></a>
                <a href="<?= APP_URL ?>?module=profile&action=index"><span
                        class="white-text email"><?= htmlspecialchars($email) ?></span></a>
            </div>
        </li>
        <?php foreach ($menu as $item): ?>
            <li>
                <a href="<?= $item['url'] ?>">
                    <i class="material-icons-round"><?= $item['icon'] ?></i>
                    <?= $item['label'] ?>
                </a>
            </li>
        <?php endforeach; ?>
        <li>
            <div class="divider"></div>
        </li>
        <li>
            <a href="<?= APP_URL ?>?module=profile&action=index">
                <i class="material-icons-round">manage_accounts</i>
                Mi Perfil
            </a>
        </li>
        <li>
            <a href="<?= APP_URL ?>?module=auth&action=logout">
                <i class="material-icons-round">logout</i>
                Cerrar sesión
            </a>
        </li>
    </ul>

    <!-- ══ MAIN CONTENT ══════════════════════════════════════════ -->
    <main class="container animate-in" style="padding-top:20px;">
        <?php if (!empty($_SESSION['flash'])): ?>
            <?php $flash = $_SESSION['flash'];
            unset($_SESSION['flash']); ?>
            <div class="flash-message flash-<?= $flash['type'] ?>">
                <i class="material-icons-round">
                    <?= $flash['type'] === 'success' ? 'check_circle' : 'error' ?>
                </i>
                <?= htmlspecialchars($flash['msg']) ?>
            </div>
        <?php endif; ?>
