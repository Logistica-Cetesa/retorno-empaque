<?php
// ============================================================
// app/views/layout/header.php
// ============================================================
$csrfToken = CSRF::generate();
$rol = Auth::rol();
$nombre = $_SESSION['user_nombre'] ?? '';
$email = $_SESSION['user_email'] ?? '';

// Sidebar links per role
$menuAdmin = [
    ['icon' => 'people', 'label' => 'Clientes', 'url' => '?module=admin&action=clientes'],
    ['icon' => 'business', 'label' => 'Obras', 'url' => '?module=admin&action=obras'],
    ['icon' => 'local_shipping', 'label' => 'Vehículos', 'url' => '?module=admin&action=vehiculos'],
    ['icon' => 'view_list', 'label' => 'Solicitudes', 'url' => '?module=logistica&action=bandeja'],
];
$menuLogistica = [
    ['icon' => 'inbox', 'label' => 'Bandeja', 'url' => '?module=logistica&action=bandeja'],
    ['icon' => 'map', 'label' => 'Mapa', 'url' => '?module=logistica&action=mapa'],
    ['icon' => 'bar_chart', 'label' => 'Reportes', 'url' => '?module=logistica&action=reportes'],
];
$menuCliente = [
    ['icon' => 'add_circle', 'label' => 'Nueva Solicitud', 'url' => '?module=cliente&action=nuevaSolicitud'],
    ['icon' => 'list_alt', 'label' => 'Mis Solicitudes', 'url' => '?module=cliente&action=misSolicitudes'],
];
$menu = match ($rol) {
    'admin' => $menuAdmin,
    'logistica' => $menuLogistica,
    'cliente' => $menuCliente,
    default => [],
};
$currentUrl = ($_SERVER['REQUEST_URI'] ?? '');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= $csrfToken ?>">
    <title>
        <?= $pageTitle ?? APP_NAME ?>
    </title>

    <!-- Materialize CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <!-- Material Icons -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <!-- App styles -->
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/app.css">
    <!-- Leaflet CSS (loaded when needed) -->
    <?php if (!empty($needsLeaflet)): ?>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <?php endif; ?>
</head>

<body>

    <!-- ── Top Navigation ── -->
    <header>
        <nav>
            <div class="nav-wrapper container">
                <a href="#" data-target="sidenav-main" class="sidenav-trigger"><i class="material-icons">menu</i></a>
                <a href="<?= APP_URL ?>" class="brand-logo hide-on-med-and-down">
                    <i class="material-icons left" style="margin-right:4px">recycling</i>
                    <?= APP_NAME ?>
                </a>
                <a href="<?= APP_URL ?>" class="brand-logo hide-on-large-only center">
                    <i class="material-icons">recycling</i>
                </a>
                <ul class="right hide-on-med-and-down">
                    <li><span style="color:#fff;opacity:.8;font-size:.85rem;line-height:64px">
                            <?= htmlspecialchars($nombre) ?>
                        </span></li>
                    <li>
                        <a href="<?= APP_URL ?>?module=auth&action=logout" class="tooltipped" data-position="bottom"
                            data-tooltip="Cerrar sesión">
                            <i class="material-icons">logout</i>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <!-- ── Sidenav ── -->
    <ul class="sidenav" id="sidenav-main">
        <li>
            <div class="user-view">
                <div class="background"></div>
                <span class="name">
                    <?= htmlspecialchars($nombre) ?>
                </span>
                <span class="email">
                    <?= htmlspecialchars($email) ?>
                </span>
                <span class="new badge <?= $rol === 'admin' ? 'red' : ($rol === 'logistica' ? 'blue' : 'green') ?>"
                    data-badge-caption="" style="margin-top:8px;font-size:.7rem">
                    <?= strtoupper($rol) ?>
                </span>
            </div>
        </li>

        <?php foreach ($menu as $item): ?>
            <?php $active = str_contains($currentUrl, $item['url']) ? 'active' : ''; ?>
            <li>
                <a href="<?= $item['url'] ?>" class="<?= $active ?>">
                    <i class="material-icons">
                        <?= $item['icon'] ?>
                    </i>
                    <?= $item['label'] ?>
                </a>
            </li>
        <?php endforeach; ?>

        <li>
            <div class="divider"></div>
        </li>
        <li>
            <a href="<?= APP_URL ?>?module=auth&action=logout" class="red-text">
                <i class="material-icons red-text">logout</i> Cerrar sesión
            </a>
        </li>
    </ul>

    <!-- ── Main content ── -->
    <main class="main-content animate-in">
        <?php if (!empty($_SESSION['flash'])): ?>
            <?php $flash = $_SESSION['flash'];
            unset($_SESSION['flash']); ?>
            <div class="flash-message flash-<?= $flash['type'] ?>">
                <i class="material-icons">
                    <?= $flash['type'] === 'success' ? 'check_circle' : 'error' ?>
                </i>
                <?= htmlspecialchars($flash['msg']) ?>
            </div>
        <?php endif; ?>