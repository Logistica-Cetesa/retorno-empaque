<?php
// app/views/logistica/optimizador.php
$pageTitle = 'Optimización de Rutas – ' . APP_NAME;
$needsLeaflet = true;

// Preparamos los datos para el JS del mapa
$routePoints = [];
if ($result && !empty($result['ruta'])) {
    foreach ($result['ruta'] as $p) {
        $routePoints[] = [
            'id' => $p['id'],
            'lat' => (float) $p['lat'],
            'lng' => (float) $p['lng'],
            'obra' => $p['obra_nombre'],
            'eta' => $p['eta']
        ];
    }
}
$pointsJson = json_encode($routePoints);
?>

<div class="page-header">
    <h4><i class="material-icons-round">route</i> Optimización Inteligente de Rutas</h4>
</div>

<div class="row">
    <!-- Selector de Vehículo y Resumen -->
    <div class="col s12 l4">
        <div class="card">
            <div class="card-content">
                <span class="card-title">Configuración</span>
                <form action="<?= APP_URL ?>" method="GET">
                    <input type="hidden" name="module" value="logistica">
                    <input type="hidden" name="action" value="optimizador">

                    <div class="input-field">
                        <select name="vehiculo_id" required>
                            <option value="" disabled <?= !$selectedVehiculo ? 'selected' : '' ?>>Elija un vehículo
                            </option>
                            <?php foreach ($vehiculos as $v): ?>
                                <option value="<?= $v['id'] ?>" <?= $selectedVehiculo && $selectedVehiculo['id'] == $v['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($v['placa']) ?>
                                    <?= !empty($v['tipo']) ? '(' . htmlspecialchars($v['tipo']) . ')' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <label>Vehículo para la ruta</label>
                    </div>

                    <div class="input-field">
                        <select name="destino_id">
                            <option value="" <?= !$selectedDestino ? 'selected' : '' ?>>Sin Punto Final (Destino)
                            </option>
                            <?php foreach ($unidades as $u): ?>
                                <option value="<?= $u['id'] ?>" <?= $selectedDestino && $selectedDestino['id'] == $u['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($u['nombre']) ?> (<?= $u['tipo'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <label>Planta de Destino (Opcional)</label>
                    </div>

                    <button type="submit" class="btn waves-effect waves-light w-100">
                        <i class="material-icons-round left">auto_fix_high</i> Generar Ruta Óptima
                    </button>
                </form>

                <?php if ($result): ?>
                    <div class="divider" style="margin:20px 0"></div>
                    <h6 style="font-weight:700">Resumen de Eficiencia</h6>
                    <ul class="collection" style="border:none">
                        <li class="collection-item" style="padding:10px 0">
                            <i class="material-icons-round left blue-text">location_on</i> Puntos a visitar: <strong>
                                <?= $result['resumen']['puntos_visitados'] ?>
                            </strong>
                        </li>
                        <li class="collection-item" style="padding:10px 0">
                            <i class="material-icons-round left green-text">inventory_2</i> Carga Total: <strong>
                                <?= number_format($result['resumen']['carga_total_kg'], 1) ?> kg
                            </strong>
                        </li>
                        <li class="collection-item" style="padding:10px 0">
                            <i class="material-icons-round left orange-text">straighten</i> Distancia Total: <strong>
                                <?= number_format($result['resumen']['distancia_total'], 1) ?> km
                            </strong>
                        </li>
                        <li class="collection-item" style="padding:10px 0">
                            <i class="material-icons-round left teal-text">access_time</i> Finaliza aprox: <strong>
                                <?= $result['resumen']['finaliza_aprox'] ?>
                            </strong>
                        </li>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Mapa de la Ruta -->
    <div class="col s12 l8">
        <div class="card" style="padding:0;overflow:hidden">
            <div id="map" style="height:500px"></div>
        </div>
    </div>
</div>

<?php if ($result && !empty($result['ruta'])): ?>
    <div class="card animate-in">
        <div class="card-content">
            <span class="card-title"><i class="material-icons-round left teal-text">list_alt</i> Hoja de Ruta Paso a
                Paso</span>
            <table class="highlight responsive-table">
                <thead>
                    <tr>
                        <th>Parada</th>
                        <th>Tipo / Ubicación</th>
                        <th>Ventana</th>
                        <th>ETA (Llegada)</th>
                        <th>Carga a Recoger</th>
                        <th>Capacidad Libre</th>
                        <th>Dist. Tramo</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($result['ruta'] as $idx => $step): ?>
                        <tr <?= isset($step['is_destination']) ? 'style="background-color: #f5f5f5"' : '' ?>>
                            <td><strong>#
                                    <?= $idx + 1 ?>
                                </strong></td>
                            <td>
                                <?php if (isset($step['is_destination'])): ?>
                                    <span class="badge red white-text"
                                        style="font-size: 0.6rem; border-radius: 4px; padding: 2px 4px;">DESTINO</span><br>
                                <?php endif; ?>
                                <?= htmlspecialchars($step['obra_nombre']) ?><br>
                                <small class="grey-text">
                                    <?= htmlspecialchars($step['razon_social']) ?>
                                </small>
                            </td>
                            <td><span class="badge-estado" style="background:#e0f2f1;color:#00796b;font-size:0.7rem">
                                    <?= $step['ventana_inicio'] ?> -
                                    <?= $step['ventana_fin'] ?>
                                </span></td>
                            <td><span style="font-weight:700;color:var(--primary-color)">
                                    <?= $step['eta'] ?>
                                </span></td>
                            <td>
                                <?= $step['peso_kg'] ?> kg
                            </td>
                            <td>
                                <small>KG:
                                    <?= number_format($step['capacidad_libre_kg'], 1) ?>
                                </small>
                            </td>
                            <td>
                                <?= $step['distancia_tramo'] ?> km
                            </td>
                            <td>
                                <?php if ($step['id']): ?>
                                    <a href="<?= APP_URL ?>?module=logistica&action=detalle&id=<?= $step['id'] ?>"
                                        class="btn-flat btn-small">Detalle</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php elseif ($selectedVehiculo): ?>
    <div class="card-panel center-align">
        <i class="material-icons-round orange-text" style="font-size:3rem">warning_amber</i>
        <p>No se encontraron solicitudes pendientes que puedan ser asignadas a este vehículo respetando las ventanas
            horarias y capacidades.</p>
    </div>
<?php endif; ?>

<?php
// Preparamos los datos para el JS del mapa
$routePoints = [];
if ($result && !empty($result['ruta'])) {
    foreach ($result['ruta'] as $p) {
        $routePoints[] = [
            'id' => $p['id'] ?? 0,
            'lat' => (float) $p['lat'],
            'lng' => (float) $p['lng'],
            'obra' => $p['obra_nombre'],
            'eta' => $p['eta'],
            'is_destination' => $p['is_destination'] ?? false
        ];
    }
}
$pointsJson = json_encode($routePoints);

$pageScript = <<<JS
var points = $pointsJson;

// Base Bogotá
var map = L.map('map').setView([4.6097, -74.0817], 12);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© Colaboradores de OpenStreetMap'
}).addTo(map);

if (points.length > 0) {
    var latlngs = [];
    var markers = [];

    // Punto de salida (simulado)
    var startMarker = L.marker([4.6097, -74.0817], {
        icon: L.divIcon({
            html: '<i class="material-icons-round" style="color:#d32f2f">home</i>',
            className: 'custom-div-icon',
            iconSize: [24, 24],
            iconAnchor: [12, 12]
        })
    }).addTo(map).bindPopup('Punto de Inicio');
    latlngs.push([4.6097, -74.0817]);

    points.forEach(function(p, i) {
        var markerHtml = '';
        if (p.is_destination) {
             markerHtml = '<i class="material-icons-round" style="color:#d32f2f; font-size: 32px; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3))">flag</i>';
        } else {
             markerHtml = '<div style="background:#00897b;color:#fff;border-radius:50%;width:24px;height:24px;display:flex;align-items:center;justify-content:center;font-weight:bold;border:2px solid #fff">' + (i+1) + '</div>';
        }

        var marker = L.marker([p.lat, p.lng], {
            icon: L.divIcon({
                html: markerHtml,
                className: 'custom-div-icon',
                iconSize: p.is_destination ? [32, 32] : [24, 24],
                iconAnchor: p.is_destination ? [16, 30] : [12, 12]
            })
        }).addTo(map).bindPopup('<b>Parada #' + (i+1) + '</b><br>' + p.obra + '<br>ETA: ' + p.eta);
        
        latlngs.push([p.lat, p.lng]);
    });

    // Dibujar línea de la ruta
    var polyline = L.polyline(latlngs, {color: '#00897b', weight: 4, opacity: 0.6, dashArray: '10, 10'}).addTo(map);

    // Ajustar vista
    map.fitBounds(polyline.getBounds(), {padding: [50, 50]});
}
JS;
?>
?>
<style>
    .custom-div-icon {
        background: none;
        border: none;
    }

    .w-100 {
        width: 100%;
    }
</style>
