<?php
// app/views/logistica/bandeja.php
$pageTitle = 'Bandeja de Solicitudes – ' . APP_NAME;

$estadoOpciones = ['PENDIENTE' => 'Pendiente', 'PROGRAMADA' => 'Programada', 'RECOLECTADA' => 'Recolectada', 'CANCELADA' => 'Cancelada'];
$estadoColores = ['PENDIENTE' => 'orange', 'PROGRAMADA' => 'blue', 'RECOLECTADA' => 'green', 'CANCELADA' => 'red'];
$estadoIconos = ['PENDIENTE' => 'hourglass_empty', 'PROGRAMADA' => 'event_available', 'RECOLECTADA' => 'check_circle', 'CANCELADA' => 'cancel'];

// Stats
$counts = array_count_values(array_column($solicitudes, 'estado'));
?>

<div class="page-header">
    <h4><i class="material-icons">inbox</i> Bandeja de Solicitudes</h4>
</div>

<!-- Stats -->
<div class="row">
    <?php foreach (['PENDIENTE' => ['orange darken-2', 'hourglass_empty'], 'PROGRAMADA' => ['blue darken-1', 'event_available'], 'RECOLECTADA' => ['green darken-1', 'check_circle'], 'CANCELADA' => ['red darken-1', 'cancel']] as $est => [$cls, $ico]): ?>
        <div class="col s6 m3">
            <div class="stat-card <?= $cls ?>"
                style="background:var(--<?= str_replace(' darken-2', '', str_replace(' darken-1', '', $cls)) === 'orange' ? 'warning' : ($cls === 'blue darken-1' ? 'info' : ($cls === 'green darken-1' ? 'success' : 'error')) ?>)">
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <div>
                        <div class="stat-value">
                            <?= $counts[$est] ?? 0 ?>
                        </div>
                        <div class="stat-label">
                            <?= $estadoOpciones[$est] ?>s
                        </div>
                    </div>
                    <i class="material-icons">
                        <?= $ico ?>
                    </i>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Filters -->
<div class="filters-bar">
    <form method="GET" action="<?= APP_URL ?>" id="filterForm">
        <input type="hidden" name="module" value="logistica">
        <input type="hidden" name="action" value="bandeja">
        <div class="row" style="margin-bottom:0">
            <div class="input-field col s12 m3">
                <select name="estado" id="f_estado">
                    <option value="">Todos los estados</option>
                    <?php foreach ($estadoOpciones as $k => $v): ?>
                        <option value="<?= $k ?>" <?= $filters['estado'] === $k ? 'selected' : '' ?>>
                            <?= $v ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <label>Estado</label>
            </div>
            <div class="input-field col s12 m3">
                <select name="cliente_id" id="f_cliente">
                    <option value="">Todos los clientes</option>
                    <?php foreach ($clientes as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $filters['cliente_id'] == $c['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['razon_social']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <label>Cliente</label>
            </div>
            <div class="input-field col s6 m2">
                <input type="date" name="fecha_desde" id="f_desde"
                    value="<?= htmlspecialchars($filters['fecha_desde'] ?? '') ?>">
                <label class="active" for="f_desde">Desde</label>
            </div>
            <div class="input-field col s6 m2">
                <input type="date" name="fecha_hasta" id="f_hasta"
                    value="<?= htmlspecialchars($filters['fecha_hasta'] ?? '') ?>">
                <label class="active" for="f_hasta">Hasta</label>
            </div>
            <div class="col s12 m2" style="margin-top:20px;display:flex;gap:8px">
                <button type="submit" class="btn waves-effect" style="flex:1"><i
                        class="material-icons left">filter_list</i>Filtrar</button>
                <a href="<?= APP_URL ?>?module=logistica&action=bandeja" class="btn btn-flat">✕</a>
            </div>
        </div>
    </form>
</div>

<!-- Table -->
<?php if (empty($solicitudes)): ?>
    <div class="card" style="text-align:center;padding:40px">
        <i class="material-icons" style="font-size:3.5rem;color:#bdbdbd">inbox</i>
        <p style="color:var(--text-secondary)">No hay solicitudes para los filtros seleccionados.</p>
    </div>
<?php else: ?>
    <div class="card">
        <div class="card-content" style="padding:0">
            <div style="overflow-x:auto">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Cliente</th>
                            <th>Obra / Ciudad</th>
                            <th>Sacos</th>
                            <th>Contacto</th>
                            <th>Estado</th>
                            <th>Fecha Prog.</th>
                            <th>Vehículo</th>
                            <th>Creada</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($solicitudes as $s): ?>
                            <tr>
                                <td><strong>
                                        <?= $s['id'] ?>
                                    </strong></td>
                                <td>
                                    <div style="font-weight:600">
                                        <?= htmlspecialchars($s['razon_social']) ?>
                                    </div>
                                    <div style="font-size:.78rem;color:var(--text-secondary)">
                                        <?= htmlspecialchars($s['nit']) ?>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <?= htmlspecialchars($s['obra_nombre']) ?>
                                    </div>
                                    <div style="font-size:.78rem;color:var(--text-secondary)">
                                        <?= htmlspecialchars($s['obra_ciudad']) ?>
                                    </div>
                                </td>
                                <td><strong>
                                        <?= number_format($s['cantidad_sacos']) ?>
                                    </strong></td>
                                <td style="font-size:.85rem">
                                    <?= htmlspecialchars($s['contacto_tel']) ?>
                                </td>
                                <td>
                                    <span class="badge-estado badge-<?= $s['estado'] ?>">
                                        <i class="material-icons" style="font-size:.9rem">
                                            <?= $estadoIconos[$s['estado']] ?? 'help' ?>
                                        </i>
                                        <?= $estadoOpciones[$s['estado']] ?? $s['estado'] ?>
                                    </span>
                                </td>
                                <td style="font-size:.85rem">
                                    <?= $s['fecha_programada'] ? date('d/m/Y', strtotime($s['fecha_programada'])) : '<span class="grey-text">–</span>' ?>
                                </td>
                                <td style="font-size:.82rem">
                                    <?= htmlspecialchars($s['vehiculo_placa'] ?? '–') ?>
                                </td>
                                <td style="font-size:.78rem;white-space:nowrap">
                                    <?= date('d/m/Y H:i', strtotime($s['created_at'])) ?>
                                </td>
                                <td style="white-space:nowrap">
                                    <a href="<?= APP_URL ?>?module=logistica&action=detalle&id=<?= $s['id'] ?>"
                                        class="btn-flat btn-small teal-text tooltipped" data-position="top"
                                        data-tooltip="Ver / Programar">
                                        <i class="material-icons">open_in_new</i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-action grey lighten-5"
            style="border-top:1px solid #eee;display:flex;gap:12px;flex-wrap:wrap;align-items:center">
            <span style="color:var(--text-secondary);font-size:.85rem"><strong>
                    <?= count($solicitudes) ?>
                </strong> solicitudes</span>
            <a href="<?= APP_URL ?>?module=logistica&action=reportes" class="btn-flat teal-text">
                <i class="material-icons left">bar_chart</i>Reportes
            </a>
            <a href="<?= APP_URL ?>?module=logistica&action=mapa" class="btn-flat teal-text">
                <i class="material-icons left">map</i>Ver en mapa
            </a>
        </div>
    </div>
<?php endif; ?>