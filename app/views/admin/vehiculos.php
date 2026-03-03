<?php
// app/views/admin/vehiculos.php
$pageTitle = 'Administración de Vehículos – ' . APP_NAME;
?>

<div class="page-header">
    <h4><i class="material-icons">local_shipping</i> Vehículos</h4>
    <a href="#modalVehiculo" class="btn btn-accent waves-effect modal-trigger">
        <i class="material-icons left">add</i> Nuevo vehículo
    </a>
</div>

<div class="card">
    <div class="card-content" style="padding:0">
        <div style="overflow-x:auto">
            <table id="vehiculosTable">
                <thead>
                    <tr>
                        <th>Placa</th>
                        <th>Tipo</th>
                        <th>Capacidad (sacos)</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($vehiculos as $v): ?>
                        <tr>
                            <td><strong>
                                    <?= htmlspecialchars($v['placa']) ?>
                                </strong></td>
                            <td>
                                <?= htmlspecialchars($v['tipo'] ?? '–') ?>
                            </td>
                            <td>
                                <?= $v['capacidad'] ? number_format($v['capacidad']) : '–' ?>
                            </td>
                            <td>
                                <span class="<?= $v['activo'] ? 'green' : 'red' ?>-text" style="font-weight:600">
                                    <?= $v['activo'] ? '● Activo' : '● Inactivo' ?>
                                </span>
                            </td>
                            <td style="white-space:nowrap">
                                <a href="#modalVehiculo" class="btn-flat btn-small teal-text modal-trigger" onclick='populateModal("modalVehiculo",<?= json_encode([
                                    "id" => $v['id'],
                                    "placa" => $v['placa'],
                                    "tipo" => $v['tipo'],
                                    "capacidad" => $v['capacidad'],
                                    "activo" => $v['activo']
                                ]) ?>)'>
                                    <i class="material-icons">edit</i>
                                </a>
                                <form method="POST" action="<?= APP_URL ?>?module=admin&action=deleteVehiculo"
                                    style="display:inline" id="delV<?= $v['id'] ?>">
                                    <?= CSRF::hiddenField() ?>
                                    <input type="hidden" name="id" value="<?= $v['id'] ?>">
                                    <button type="button" class="btn-flat btn-small red-text"
                                        onclick="confirmAction('delV<?= $v['id'] ?>','¿Eliminar el vehículo «<?= htmlspecialchars($v['placa']) ?>»?')">
                                        <i class="material-icons">delete</i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Vehículo -->
<div id="modalVehiculo" class="modal">
    <div class="modal-content">
        <h5><i class="material-icons left teal-text">local_shipping</i>Vehículo</h5>
        <form id="formVehiculo" method="POST" action="<?= APP_URL ?>?module=admin&action=saveVehiculo">
            <?= CSRF::hiddenField() ?>
            <input type="hidden" name="id" value="0">
            <div class="row" style="margin-bottom:0">
                <div class="input-field col s12 m4">
                    <input id="vPlaca" name="placa" type="text" required style="text-transform:uppercase">
                    <label for="vPlaca">Placa *</label>
                </div>
                <div class="input-field col s12 m5">
                    <input id="vTipo" name="tipo" type="text" placeholder="Ej: Camión 2 ejes">
                    <label for="vTipo">Tipo / Descripción</label>
                </div>
                <div class="input-field col s12 m3">
                    <input id="vCapacidad" name="capacidad" type="number" min="1">
                    <label for="vCapacidad">Capacidad (sacos)</label>
                </div>
                <div class="input-field col s12 m4">
                    <select name="activo">
                        <option value="1">Activo</option>
                        <option value="0">Inactivo</option>
                    </select>
                    <label>Estado</label>
                </div>
            </div>
        </form>
    </div>
    <div class="modal-footer">
        <a href="#!" class="modal-close btn-flat">Cancelar</a>
        <button form="formVehiculo" type="submit" class="btn waves-effect"><i
                class="material-icons left">save</i>Guardar</button>
    </div>
</div>