<?php
// app/views/cliente/detalle_solicitud.php
$pageTitle = 'Solicitud #' . $sol['id'] . ' – ' . APP_NAME;
$uploadUrl = UPLOAD_URL;
$needsLeaflet = (bool) ($sol['lat'] && $sol['lng']);

$estadoInfo = [
    'PENDIENTE' => ['color' => '#e65100', 'icon' => 'hourglass_empty', 'label' => 'Pendiente', 'desc' => 'Tu solicitud fue recibida y está pendiente de programación.'],
    'PROGRAMADA' => ['color' => '#0d47a1', 'icon' => 'event_available', 'label' => 'Programada', 'desc' => 'La recolección ya tiene fecha y vehículo asignado.'],
    'RECOLECTADA' => ['color' => '#2e7d32', 'icon' => 'check_circle', 'label' => 'Recolectada', 'desc' => 'Los sacos ya fueron recolectados. ¡Gracias!'],
    'CANCELADA' => ['color' => '#b71c1c', 'icon' => 'cancel', 'label' => 'Cancelada', 'desc' => 'Esta solicitud fue cancelada.'],
];
$est = $estadoInfo[$sol['estado']] ?? ['color' => '#607d8b', 'icon' => 'help', 'label' => $sol['estado'], 'desc' => ''];
?>

<div class="page-header">
    <h4>
        <a href="<?= APP_URL ?>?module=cliente&action=misSolicitudes" class="btn-flat "
            style="padding:0;margin-right:8px">
            <i class="material-icons-round">arrow_back</i>
        </a>
        Solicitud #
        <?= $sol['id'] ?>
    </h4>
    <span class="badge-estado badge-<?= $sol['estado'] ?>">
        <i class="material-icons-round" style="font-size:1rem">
            <?= $est['icon'] ?>
        </i>
        <?= $est['label'] ?>
    </span>
</div>

<!-- Status Timeline -->
<div class="card" style="border-left:4px solid <?= $est['color'] ?>">
    <div class="card-content" style="display:flex;align-items:center;gap:16px">
        <i class="material-icons-round" style="font-size:2.5rem;color:<?= $est['color'] ?>">
            <?= $est['icon'] ?>
        </i>
        <div>
            <div style="font-weight:700;font-size:1.05rem;color:<?= $est['color'] ?>">
                <?= $est['label'] ?>
            </div>
            <p style="margin:2px 0;color:var(--text-secondary)">
                <?= $est['desc'] ?>
            </p>
        </div>
    </div>
</div>

<div class="row">
    <!-- Solicitud details -->
    <div class="col s12 l7">
        <div class="card">
            <div class="card-content">
                <span class="card-title"><i class="material-icons-round left ">inventory_2</i>Detalles de la
                    solicitud</span>
                <table style="border:none">
                    <tbody>
                        <tr>
                            <td style="color:var(--text-secondary);width:40%">Obra</td>
                            <td><strong>
                                    <?= htmlspecialchars($sol['obra_nombre']) ?>
                                </strong></td>
                        </tr>
                        <tr>
                            <td style="color:var(--text-secondary)">Ciudad</td>
                            <td>
                                <?= htmlspecialchars($sol['obra_ciudad']) ?>
                            </td>
                        </tr>
                        <tr>
                            <td style="color:var(--text-secondary)">Dirección</td>
                            <td>
                                <?= htmlspecialchars($sol['obra_direccion']) ?>
                            </td>
                        </tr>
                        <tr>
                            <td style="color:var(--text-secondary)">Sacos</td>
                            <td><strong>
                                    <?= number_format($sol['cantidad_sacos']) ?>
                                </strong></td>
                        </tr>
                        <tr>
                            <td style="color:var(--text-secondary)">Contacto</td>
                            <td>
                                <?= htmlspecialchars($sol['contacto_nombre'] ?? '') ?>
                                <?= htmlspecialchars($sol['contacto_tel']) ?>
                            </td>
                        </tr>
                        <tr>
                            <td style="color:var(--text-secondary)">Creado por</td>
                            <td>
                                <?= htmlspecialchars($sol['usuario_nombre'] ?? 'N/A') ?>
                            </td>
                        </tr>
                        <tr>
                            <td style="color:var(--text-secondary)">Enviada el</td>
                            <td>
                                <?= date('d/m/Y H:i', strtotime($sol['created_at'])) ?>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <?php if ($sol['fecha_programada']): ?>
                    <div class="flash-message flash-info" style="margin-top:16px">
                        <i class="material-icons-round">event_available</i>
                        <div>
                            <strong>Fecha de recolección:</strong>
                            <?= date('d/m/Y', strtotime($sol['fecha_programada'])) ?><br>
                            <strong>Vehículo:</strong>
                            <?= htmlspecialchars($sol['vehiculo_tipo'] ?? '') ?> – <strong>
                                <?= htmlspecialchars($sol['vehiculo_placa'] ?? '') ?>
                            </strong>
                            <?php if ($sol['prog_obs']): ?>
                                <br><em>
                                    <?= htmlspecialchars($sol['prog_obs']) ?>
                                </em>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Photos -->
        <div class="card">
            <div class="card-content">
                <span class="card-title"><i class="material-icons-round left ">photo_library</i>Fotografías</span>
                <div style="display:flex;gap:12px;flex-wrap:wrap">
                    <?php foreach (['foto_frente' => 'Vista Frente', 'foto_lado' => 'Vista Lateral'] as $f => $lbl): ?>
                        <?php if (!empty($sol[$f])): ?>
                            <div style="flex:1;min-width:160px">
                                <p style="font-size:.82rem;font-weight:600;color:var(--text-secondary);margin-bottom:6px">
                                    <?= $lbl ?>
                                </p>
                                <a href="<?= $uploadUrl . htmlspecialchars($sol[$f]) ?>" target="_blank">
                                    <img src="<?= $uploadUrl . htmlspecialchars($sol[$f]) ?>" alt="<?= $lbl ?>"
                                        style="width:100%;border-radius:var(--radius);border:2px solid var(--border-color);object-fit:cover;max-height:200px;transition:transform .2s"
                                        onmouseover="this.style.transform='scale(1.02)'"
                                        onmouseout="this.style.transform='scale(1)'">
                                </a>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Map -->
    <?php if ($sol['lat'] && $sol['lng']): ?>
        <div class="col s12 l5">
            <div class="card" style="padding:0;overflow:hidden">
                <div id="map"></div>
            </div>
        </div>
        <?php
        $lat = $sol['lat'];
        $lng = $sol['lng'];
        $obraNombre = htmlspecialchars($sol['obra_nombre']);
        $pageScript = <<<JS
  var map = L.map('map').setView([$lat, $lng], 14);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© Colaboradores de OpenStreetMap'}).addTo(map);
  L.marker([$lat, $lng]).addTo(map).bindPopup('<strong>$obraNombre</strong>').openPopup();
  JS;
    endif;
    ?>
</div>
