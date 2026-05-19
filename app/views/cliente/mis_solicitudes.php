<?php
// app/views/cliente/mis_solicitudes.php
$pageTitle = 'Mis Solicitudes – ' . APP_NAME;

$estadoLabels = [
    'PENDIENTE' => ['label' => 'Pendiente', 'icon' => 'hourglass_empty'],
    'PROGRAMADA' => ['label' => 'Programada', 'icon' => 'event_available'],
    'RECOLECTADA' => ['label' => 'Recolectada', 'icon' => 'check_circle'],
    'CANCELADA' => ['label' => 'Cancelada', 'icon' => 'cancel'],
];
?>

<div class="page-header">
    <h4><i class="material-icons-round">list_alt</i> Mis Solicitudes</h4>
    <a href="<?= APP_URL ?>?module=cliente&action=nuevaSolicitud" class="btn btn-accent waves-effect waves-light">
        <i class="material-icons-round left">add</i> Nueva Solicitud
    </a>
</div>

<?php if (empty($solicitudes)): ?>
    <div class="card" style="text-align:center;padding:48px 24px">
        <i class="material-icons-round" style="font-size:4rem;color:#bdbdbd">inbox</i>
        <p style="color:var(--text-secondary);font-size:1rem">Aún no tienes solicitudes. ¡Crea tu primera!</p>
        <a href="<?= APP_URL ?>?module=cliente&action=nuevaSolicitud" class="btn waves-effect">
            <i class="material-icons-round left">add</i> Crear solicitud
        </a>
    </div>
<?php else: ?>

    <div class="row" style="margin-bottom:8px">
        <div class="input-field col s12 m4">
            <i class="material-icons-round prefix">search</i>
            <input id="searchInput" type="text" placeholder="Buscar obra, estado…">
            <label for="searchInput" class="">Buscar</label>
        </div>
    </div>

    <div class="card">
        <div class="card-content" style="padding:0">
            <div class="responsive-table" style="overflow-x:auto">
                <table id="solicitudesTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Obra</th>
                            <th>Ciudad</th>
                            <th>Sacos</th>
                            <th>Estado</th>
                            <th>Fecha Programada</th>
                            <th>Vehículo</th>
                            <th>Creada</th>
                            <th>Detalle</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($solicitudes as $s): ?>
                            <?php $est = $estadoLabels[$s['estado']] ?? ['label' => $s['estado'], 'icon' => 'help']; ?>
                            <tr>
                                <td><strong>
                                        <?= $s['id'] ?>
                                    </strong></td>
                                <td>
                                    <?= htmlspecialchars($s['obra_nombre']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($s['ciudad'] ?? $s['obra_ciudad'] ?? '') ?>
                                </td>
                                <td>
                                    <?= number_format($s['cantidad_sacos']) ?>
                                </td>
                                <td>
                                    <span class="badge-estado badge-<?= $s['estado'] ?>">
                                        <i class="material-icons-round" style="font-size:.95rem">
                                            <?= $est['icon'] ?>
                                        </i>
                                        <?= $est['label'] ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($s['fecha_programada']): ?>
                                        <strong>
                                            <?= date('d/m/Y', strtotime($s['fecha_programada'])) ?>
                                        </strong>
                                    <?php else: ?>
                                        <span class="grey-text">Pendiente</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($s['vehiculo_placa']): ?>
                                        <span class="chip" style="background:var(--primary-light);color:var(--primary-dark)">
                                            <i class="material-icons-round tiny">local_shipping</i>
                                            <?= htmlspecialchars($s['vehiculo_tipo'] ?? '') ?>
                                            <?= htmlspecialchars($s['vehiculo_placa']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="grey-text">–</span>
                                    <?php endif; ?>
                                </td>
                                <td style="white-space:nowrap;font-size:.82rem">
                                    <?= date('d/m/Y H:i', strtotime($s['created_at'])) ?>
                                </td>
                                <td>
                                    <a href="<?= APP_URL ?>?module=cliente&action=detalle&id=<?= $s['id'] ?>"
                                        class="btn-flat btn-small  tooltipped" data-position="left"
                                        data-tooltip="Ver detalle">
                                        <i class="material-icons-round">open_in_new</i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php $pageScript = "filterTable('searchInput','solicitudesTable');"; ?>
<?php endif; ?>
