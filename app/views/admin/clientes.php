<?php
// app/views/admin/clientes.php
$pageTitle = 'Administración de Clientes – ' . APP_NAME;
?>

<div class="page-header">
    <h4><i class="material-icons-round">people</i> Clientes</h4>
    <a href="#modalCliente" class="btn btn-accent waves-effect modal-trigger">
        <i class="material-icons-round left">add</i> Nuevo cliente
    </a>
</div>

<?php if (empty($clientes)): ?>
    <div class="card" style="text-align:center;padding:40px">
        <i class="material-icons-round" style="font-size:3rem;color:#bdbdbd">group_add</i>
        <p>No hay clientes registrados.</p>
    </div>
<?php else: ?>

    <div class="row" style="margin-bottom:8px">
        <div class="input-field col s12 m4">
            <i class="material-icons-round prefix">search</i>
            <input id="searchClientes" type="text" placeholder="">
            <label for="searchClientes">Buscar cliente…</label>
        </div>
    </div>

    <div class="card">
        <div class="card-content" style="padding:0">
            <div style="overflow-x:auto">
                <table id="clientesTable">
                    <thead>
                        <tr>
                            <th>NIT</th>
                            <th>Razón Social</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th>Ciudad</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clientes as $c): ?>
                            <tr>
                                <td><strong>
                                        <?= htmlspecialchars($c['nit']) ?>
                                    </strong></td>
                                <td>
                                    <?= htmlspecialchars($c['razon_social']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($c['email']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($c['telefono'] ?? '') ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($c['ciudad'] ?? '') ?>
                                </td>
                                <td>
                                    <span class="<?= $c['activo'] ? 'green' : 'red' ?>-text" style="font-weight:600">
                                        <?= $c['activo'] ? '● Activo' : '● Inactivo' ?>
                                    </span>
                                </td>
                                <td style="white-space:nowrap">
                                    <a href="#modalCliente" class="btn-flat btn-small  modal-trigger tooltipped"
                                        data-position="top" data-tooltip="Editar" onclick='populateModal("modalCliente",<?= json_encode([
                                            "id" => $c['id'],
                                            "nit" => $c['nit'],
                                            "razon_social" => $c['razon_social'],
                                            "email" => $c['email'],
                                            "telefono" => $c['telefono'],
                                            "ciudad" => $c['ciudad'],
                                            "activo" => $c['activo']
                                        ]) ?>)'>
                                        <i class="material-icons-round">edit</i>
                                    </a>
                                    <form method="POST" action="<?= APP_URL ?>?module=admin&action=deleteCliente"
                                        style="display:inline" id="delCliente<?= $c['id'] ?>">
                                        <?= CSRF::hiddenField() ?>
                                        <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                        <button type="button" class="btn-flat btn-small red-text tooltipped" data-position="top"
                                            data-tooltip="Eliminar"
                                            onclick="confirmAction('delCliente<?= $c['id'] ?>','¿Eliminar el client «<?= htmlspecialchars($c['razon_social']) ?>»? Esta acción no se puede deshacer.')">
                                            <i class="material-icons-round" style="pointer-events:none">delete</i>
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
    <?php $pageScript = "filterTable('searchClientes','clientesTable');"; ?>
<?php endif; ?>

<!-- Modal nuevo/editar cliente -->
<div id="modalCliente" class="modal">
    <div class="modal-content">
        <h5 id="modalClienteTitulo"><i class="material-icons-round left ">person_add</i>Cliente</h5>
        <form id="formCliente" method="POST" action="<?= APP_URL ?>?module=admin&action=saveCliente">
            <?= CSRF::hiddenField() ?>
            <input type="hidden" name="id" value="0">
            <div class="row" style="margin-bottom:0">
                <div class="input-field col s12 m6">
                    <input id="nit" name="nit" type="text" required>
                    <label for="nit">NIT *</label>
                </div>
                <div class="input-field col s12 m6">
                    <input id="razon_social" name="razon_social" type="text" required>
                    <label for="razon_social">Razón social *</label>
                </div>
                <div class="input-field col s12 m6">
                    <input id="email" name="email" type="email" required>
                    <label for="email">Email *</label>
                </div>
                <div class="input-field col s12 m6">
                    <input id="telefono" name="telefono" type="tel">
                    <label for="telefono">Teléfono</label>
                </div>
                <div class="input-field col s12 m6">
                    <input id="ciudad" name="ciudad" type="text">
                    <label for="ciudad">Ciudad</label>
                </div>
                <div class="input-field col s12 m6">
                    <select name="activo" id="activo">
                        <option value="1">Activo</option>
                        <option value="0">Inactivo</option>
                    </select>
                    <label>Estado</label>
                </div>
            </div>
        </form>
    </div>
    <div class="modal-footer">
        <a href="#!" class="modal-close btn-flat waves-effect">Cancelar</a>
        <button form="formCliente" type="submit" class="btn waves-effect"><i
                class="material-icons-round left">save</i>Guardar</button>
    </div>
</div>
