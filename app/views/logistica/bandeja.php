<?php
// app/views/logistica/bandeja.php
$pageTitle = 'Bandeja de Solicitudes – ' . APP_NAME;

$estadoOpciones = ['PENDIENTE' => 'Pendiente', 'PROGRAMADA' => 'Programada', 'RECOLECTADA' => 'Recolectada', 'CANCELADA' => 'Cancelada'];
$estadoColores = ['PENDIENTE' => 'orange', 'PROGRAMADA' => 'blue', 'RECOLECTADA' => 'green', 'CANCELADA' => 'red'];
$estadoIconos = ['PENDIENTE' => 'hourglass_empty', 'PROGRAMADA' => 'event_available', 'RECOLECTADA' => 'check_circle', 'CANCELADA' => 'cancel'];

// Stats - Now based on total records or fetched separately
// For now, if no filters are applied, we show total counts. 
// If filters are applied, stats should ideally reflect the filtered set.
// To keep it simple and efficient, we'll use the counts passed or calculate based on total if helpful.
// However, the current view expects $counts[estado].
// I will modify the controller to pass these counts properly.
?>

<div class="page-header">
    <h4><i class="material-icons-round">inbox</i> Bandeja de Solicitudes</h4>
</div>

<!-- Stats -->
<div class="row">
    <?php foreach (['PENDIENTE' => ['warning', 'hourglass_empty'], 'PROGRAMADA' => ['info', 'event_available'], 'RECOLECTADA' => ['success', 'check_circle'], 'CANCELADA' => ['error', 'cancel']] as $est => [$cls, $ico]): ?>
        <div class="col s6 m3">
            <div class="stat-card">
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <div>
                        <div class="stat-value" style="color:var(--<?= $cls ?>)">
                            <?= $counts[$est] ?? 0 ?>
                        </div>
                        <div class="stat-label">
                            <?= $estadoOpciones[$est] ?>s
                        </div>
                    </div>
                    <i class="material-icons-round" style="color:var(--<?= $cls ?>)">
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
                        class="material-icons-round left">filter_list</i>Filtrar</button>
                <a href="<?= APP_URL ?>?module=logistica&action=bandeja" class="btn btn-flat">✕</a>
            </div>
        </div>
    </form>
</div>

<!-- Table -->
<?php if (empty($solicitudes)): ?>
    <div class="card" style="text-align:center;padding:40px">
        <i class="material-icons-round" style="font-size:3.5rem;color:#bdbdbd">inbox</i>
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
                            <th>Creado Por</th>
                            <th>Creada</th>
                            <?php if ($rol !== 'supervisor'): ?>
                            <th>Acciones</th>
                            <?php endif; ?>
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
                                        <i class="material-icons-round" style="font-size:.9rem">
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
                                <td style="font-size:.85rem;font-weight:600">
                                    <?= htmlspecialchars($s['usuario_nombre'] ?? 'N/A') ?>
                                </td>
                                <td style="font-size:.78rem;white-space:nowrap">
                                    <?= date('d/m/Y H:i', strtotime($s['created_at'])) ?>
                                </td>
                                <?php if ($rol !== 'supervisor'): ?>
                                <td style="white-space:nowrap">
                                    <a href="<?= APP_URL ?>?module=logistica&action=detalle&id=<?= $s['id'] ?>"
                                        class="btn-flat btn-small tooltipped" data-position="top"
                                        data-tooltip="Ver / Programar">
                                        <i class="material-icons-round">open_in_new</i>
                                    </a>
                                </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-action grey lighten-5"
            style="border-top:1px solid #eee;display:flex;gap:12px;flex-wrap:wrap;align-items:center">
            <span style="color:var(--text-secondary);font-size:.85rem"><strong>
                    <?= $totalRecords ?>
                </strong> solicitudes</span>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <ul class="pagination" style="margin:0; flex-grow:1; display:flex; justify-content:center;">
                    <li class="<?= $page <= 1 ? 'disabled' : 'waves-effect' ?>">
                        <a
                            href="<?= $page <= 1 ? '#!' : APP_URL . '?' . http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>">
                            <i class="material-icons-round">chevron_left</i>
                        </a>
                    </li>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="<?= $page == $i ? 'active' : 'waves-effect' ?>">
                            <a href="<?= APP_URL . '?' . http_build_query(array_merge($_GET, ['page' => $i])) ?>">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                    <li class="<?= $page >= $totalPages ? 'disabled' : 'waves-effect' ?>">
                        <a
                            href="<?= $page >= $totalPages ? '#!' : APP_URL . '?' . http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>">
                            <i class="material-icons-round">chevron_right</i>
                        </a>
                    </li>
                </ul>
            <?php endif; ?>

            <a href="<?= APP_URL ?>?module=logistica&action=reportes" class="btn-flat">
                <i class="material-icons-round left">bar_chart</i>Reportes
            </a>
            <?php if ($rol !== 'supervisor'): ?>
            <a href="<?= APP_URL ?>?module=logistica&action=mapa" class="btn-flat">
                <i class="material-icons-round left">map</i>Ver en mapa
            </a>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>
