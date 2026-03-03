<?php
// app/views/logistica/mapa.php
$pageTitle = 'Mapa de Solicitudes – ' . APP_NAME;
$needsLeaflet = true;

$estadoOpciones = [
    '' => 'Todos',
    'PENDIENTE' => 'Pendiente',
    'PROGRAMADA' => 'Programada',
    'RECOLECTADA' => 'Recolectada',
    'CANCELADA' => 'Cancelada',
];
// Colors per status for the map markers
$estadoColors = ['PENDIENTE' => '#fb8c00', 'PROGRAMADA' => '#1e88e5', 'RECOLECTADA' => '#43a047', 'CANCELADA' => '#e53935'];
$pinesJson = json_encode($pines);
$colorsJson = json_encode($estadoColors);
$appUrl = APP_URL;
?>

<div class="page-header">
    <h4><i class="material-icons">map</i> Mapa de Solicitudes</h4>
    <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
        <?php foreach ($estadoOpciones as $k => $v): ?>
            <a href="<?= APP_URL ?>?module=logistica&action=mapa<?= $k ? '&estado=' . $k : '' ?>"
                class="btn btn-small waves-effect <?= $estadoFiltro === $k ? '' : 'btn-outline' ?>">
                <?= $v ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<!-- Legend -->
<div class="filters-bar" style="padding:12px 20px;margin-bottom:12px">
    <div style="display:flex;gap:20px;flex-wrap:wrap;align-items:center">
        <span style="font-weight:600;color:var(--text-secondary);font-size:.85rem">Leyenda:</span>
        <?php foreach (['PENDIENTE' => '#fb8c00', 'PROGRAMADA' => '#1e88e5', 'RECOLECTADA' => '#43a047', 'CANCELADA' => '#e53935'] as $est => $col): ?>
            <span style="display:flex;align-items:center;gap:6px;font-size:.85rem">
                <span
                    style="width:14px;height:14px;border-radius:50%;background:<?= $col ?>;display:inline-block;border:2px solid rgba(0,0,0,.2)"></span>
                <?= $estadoOpciones[$est] ?>
            </span>
        <?php endforeach; ?>
        <span style="margin-left:auto;color:var(--text-secondary);font-size:.82rem">
            <?= count($pines) ?> pin(es) en el mapa
        </span>
    </div>
</div>

<div id="map"></div>

<?php $pageScript = <<<JS
var pines   = $pinesJson;
var colores = $colorsJson;
var appUrl  = '$appUrl';

// Center Colombia
var map = L.map('map').setView([4.5709, -74.2973], 6);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution: '© <a href="https://openstreetmap.org">OpenStreetMap</a>',
  maxZoom: 19
}).addTo(map);

function coloredMarker(color) {
  return L.divIcon({
    html: '<div style="width:18px;height:18px;border-radius:50%;background:' + color + ';border:3px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.4)"></div>',
    iconSize: [18, 18],
    iconAnchor: [9, 9],
    className: ''
  });
}

var bounds = [];

pines.forEach(function(p) {
  if (!p.lat || !p.lng) return;
  var color  = colores[p.estado] || '#607d8b';
  var marker = L.marker([parseFloat(p.lat), parseFloat(p.lng)], { icon: coloredMarker(color) }).addTo(map);
  var popupHtml =
    '<div style="min-width:200px;font-family:Inter,sans-serif">' +
    '<strong style="font-size:1rem">Solicitud #' + p.id + '</strong>' +
    '<div style="margin:4px 0;color:#666">' + p.obra_nombre + '</div>' +
    '<div style="font-size:.82rem;color:#888">' + p.ciudad + '</div>' +
    '<hr style="margin:8px 0">' +
    '<div><b>Cliente:</b> ' + p.razon_social + '</div>' +
    '<div><b>Sacos:</b> ' + p.cantidad_sacos + '</div>' +
    '<div><b>Estado:</b> <span style="font-weight:700;color:' + color + '">' + p.estado + '</span></div>' +
    '<hr style="margin:8px 0">' +
    '<a href="' + appUrl + '?module=logistica&action=detalle&id=' + p.id + '" style="color:#00897b;font-weight:600">Ver / Programar →</a>' +
    '</div>';
  marker.bindPopup(popupHtml, { maxWidth: 260 });
  bounds.push([parseFloat(p.lat), parseFloat(p.lng)]);
});

if (bounds.length > 0) {
  map.fitBounds(bounds, { padding: [40, 40] });
}
JS;
