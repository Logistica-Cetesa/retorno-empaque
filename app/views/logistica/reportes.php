<?php
// app/views/logistica/reportes.php
$pageTitle = 'Reportes – ' . APP_NAME;

$estadoOpciones = ['PENDIENTE' => 'Pendiente', 'PROGRAMADA' => 'Programada', 'RECOLECTADA' => 'Recolectada', 'CANCELADA' => 'Cancelada'];
$counts = array_count_values(array_column($solicitudes, 'estado'));
$totalSacos = array_sum(array_column($solicitudes, 'cantidad_sacos'));
?>

<div class="page-header">
    <h4><i class="material-icons-round">bar_chart</i> Reportes de Solicitudes</h4>
    <?php
    $exportParams = http_build_query(array_filter([
        'module' => 'logistica',
        'action' => 'exportCsv',
        'estado' => $filters['estado'] ?? '',
        'cliente_id' => $filters['cliente_id'] ?? '',
        'fecha_desde' => $filters['fecha_desde'] ?? '',
        'fecha_hasta' => $filters['fecha_hasta'] ?? '',
    ]));
    ?>
    <a href="<?= APP_URL ?>?<?= $exportParams ?>" class="btn btn-accent waves-effect">
        <i class="material-icons-round left">download</i> Exportar CSV
    </a>
</div>

<!-- Filters -->
<div class="filters-bar">
    <form method="GET" action="<?= APP_URL ?>">
        <input type="hidden" name="module" value="logistica">
        <input type="hidden" name="action" value="reportes">
        <div class="row" style="margin-bottom:0">
            <div class="input-field col s12 m3">
                <select name="estado">
                    <option value="">Todos los estados</option>
                    <?php foreach ($estadoOpciones as $k => $v): ?>
                        <option value="<?= $k ?>" <?= ($filters['estado'] ?? '') === $k ? 'selected' : '' ?>>
                            <?= $v ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <label>Estado</label>
            </div>
            <div class="input-field col s12 m3">
                <select name="cliente_id">
                    <option value="">Todos los clientes</option>
                    <?php foreach ($clientes as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= ($filters['cliente_id'] ?? '') == $c['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['razon_social']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <label>Cliente</label>
            </div>
            <div class="input-field col s6 m2">
                <input type="date" name="fecha_desde" value="<?= htmlspecialchars($filters['fecha_desde'] ?? '') ?>">
                <label class="active">Desde</label>
            </div>
            <div class="input-field col s6 m2">
                <input type="date" name="fecha_hasta" value="<?= htmlspecialchars($filters['fecha_hasta'] ?? '') ?>">
                <label class="active">Hasta</label>
            </div>
            <div class="col s12 m2" style="margin-top:20px">
                <button type="submit" class="btn waves-effect btn-block"><i
                        class="material-icons-round left">filter_list</i>Aplicar</button>
            </div>
        </div>
    </form>
</div>

<!-- Summary cards -->
<div class="row">
    <div class="col s6 m3">
        <div class="stat-card" style="background:#1565c0">
            <div style="display:flex;justify-content:space-between;align-items:center">
                <div>
                    <div class="stat-value">
                        <?= count($solicitudes) ?>
                    </div>
                    <div class="stat-label">Total</div>
                </div>
                <i class="material-icons-round">list</i>
            </div>
        </div>
    </div>
    <div class="col s6 m3">
        <div class="stat-card" style="background:#e65100">
            <div style="display:flex;justify-content:space-between;align-items:center">
                <div>
                    <div class="stat-value">
                        <?= $counts['PENDIENTE'] ?? 0 ?>
                    </div>
                    <div class="stat-label">Pendientes</div>
                </div>
                <i class="material-icons-round">hourglass_empty</i>
            </div>
        </div>
    </div>
    <div class="col s6 m3">
        <div class="stat-card" style="background:#2e7d32">
            <div style="display:flex;justify-content:space-between;align-items:center">
                <div>
                    <div class="stat-value">
                        <?= $counts['RECOLECTADA'] ?? 0 ?>
                    </div>
                    <div class="stat-label">Recolectadas</div>
                </div>
                <i class="material-icons-round">check_circle</i>
            </div>
        </div>
    </div>
    <div class="col s6 m3">
        <div class="stat-card" style="background:#00695c">
            <div style="display:flex;justify-content:space-between;align-items:center">
                <div>
                    <div class="stat-value">
                        <?= number_format($totalSacos) ?>
                    </div>
                    <div class="stat-label">Total sacos</div>
                </div>
                <i class="material-icons-round">inventory</i>
            </div>
        </div>
    </div>
</div>

<!-- Table -->
<?php if (empty($solicitudes)): ?>
    <div class="card" style="text-align:center;padding:40px">
        <i class="material-icons-round" style="font-size:3rem;color:#bdbdbd">search_off</i>
        <p style="color:var(--text-secondary)">Sin resultados para los filtros aplicados.</p>
    </div>
<?php else: ?>
    <div class="card">
        <div class="card-content" style="padding:0">
            <div style="overflow-x:auto">
                <table id="reporteTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Cliente</th>
                            <th>NIT</th>
                            <th>Obra</th>
                            <th>Ciudad</th>
                            <th>Sacos</th>
                            <th>Estado</th>
                            <th>F.Solicitud</th>
                            <th>F.Programada</th>
                            <th>Vehículo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($solicitudes as $s): ?>
                            <tr>
                                <td>
                                    <?= $s['id'] ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($s['razon_social']) ?>
                                </td>
                                <td style="font-size:.82rem">
                                    <?= htmlspecialchars($s['nit']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($s['obra_nombre']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($s['obra_ciudad']) ?>
                                </td>
                                <td>
                                    <?= number_format($s['cantidad_sacos']) ?>
                                </td>
                                <td><span class="badge-estado badge-<?= $s['estado'] ?>">
                                        <?= $estadoOpciones[$s['estado']] ?? $s['estado'] ?>
                                    </span></td>
                                <td style="font-size:.82rem">
                                    <?= date('d/m/Y', strtotime($s['created_at'])) ?>
                                </td>
                                <td style="font-size:.82rem">
                                    <?= $s['fecha_programada'] ? date('d/m/Y', strtotime($s['fecha_programada'])) : '–' ?>
                                </td>
                                <td style="font-size:.82rem">
                                    <?= htmlspecialchars($s['vehiculo_placa'] ?? '–') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>
