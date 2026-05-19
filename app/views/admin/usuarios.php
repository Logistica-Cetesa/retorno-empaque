<?php
// app/views/admin/usuarios.php
$pageTitle = 'Administración de Usuarios – ' . APP_NAME;
?>

<div class="page-header">
    <h4><i class="material-icons-round">manage_accounts</i> Usuarios</h4>
    <a href="#modalUsuario" class="btn btn-accent waves-effect modal-trigger" onclick="limpiarModalUsuario()">
        <i class="material-icons-round left">person_add</i> Nuevo usuario
    </a>
</div>

<?php if (empty($usuarios)): ?>
    <div class="card" style="text-align:center;padding:40px">
        <i class="material-icons-round" style="font-size:3rem;color:#bdbdbd">people_outline</i>
        <p>No hay usuarios registrados.</p>
    </div>
<?php else: ?>

    <div class="row" style="margin-bottom:8px">
        <div class="input-field col s12 m4">
            <i class="material-icons-round prefix">search</i>
            <input id="searchUsuarios" type="text" placeholder="">
            <label for="searchUsuarios">Buscar usuario…</label>
        </div>
    </div>

    <?php
    // Agrupar usuarios por rol
    $groupedUsers = [
        'admin' => [],
        'logistica' => [],
        'supervisor' => [],
        'comercial' => []
    ];
    foreach ($usuarios as $u) {
        $r = strtolower($u['rol']);
        if (isset($groupedUsers[$r])) {
            $groupedUsers[$r][] = $u;
        }
    }

    // Helper DRY para las acciones (Editar/Borrar)
    $renderActions = function($u) {
        ob_start();
        ?>
        <td style="white-space:nowrap">
            <a href="#modalUsuario" class="btn-flat btn-small modal-trigger tooltipped"
                data-position="top" data-tooltip="Editar" onclick='populateUsuarioModal(<?= json_encode([
                    "id" => $u['id'],
                    "nombre" => $u['nombre'],
                    "email" => $u['email'],
                    "rol" => $u['rol'],
                    "cliente_id" => $u['cliente_id'],
                    "activo" => $u['activo']
                ]) ?>)'>
                <i class="material-icons-round">edit</i>
            </a>
            <?php if ((int) $u['id'] !== Auth::userId()): ?>
                <form method="POST" action="<?= APP_URL ?>?module=admin&action=deleteUsuario"
                    style="display:inline" id="delUsuario<?= $u['id'] ?>">
                    <?= CSRF::hiddenField() ?>
                    <input type="hidden" name="id" value="<?= $u['id'] ?>">
                    <button type="button" class="btn-flat btn-small red-text tooltipped" data-position="top"
                        data-tooltip="Eliminar"
                        onclick="confirmAction('delUsuario<?= $u['id'] ?>','¿Eliminar permanentemente al usuario «<?= htmlspecialchars($u['nombre']) ?>»? Esta acción no se puede deshacer.')">
                        <i class="material-icons-round" style="pointer-events:none">delete</i>
                    </button>
                </form>
            <?php endif; ?>
        </td>
        <?php
        return ob_get_clean();
    };
    ?>

    <ul class="collapsible expandable" style="box-shadow: 0 2px 2px 0 rgba(0,0,0,0.14), 0 3px 1px -2px rgba(0,0,0,0.12), 0 1px 5px 0 rgba(0,0,0,0.2); border: none; margin-top: 0; border-radius: 8px;">
        
        <!-- Administradores -->
        <li>
            <div class="collapsible-header" style="font-weight: 600; font-size: 1.1em; background-color: #f9f9f9; border-bottom: 1px solid #eee; border-radius: 8px 8px 0 0;">
                <i class="material-icons-round" style="color: var(--primary-color)">admin_panel_settings</i> 
                Administradores <span class="new badge grey" data-badge-caption=""><?= count($groupedUsers['admin']) ?></span>
            </div>
            <div class="collapsible-body" style="padding: 0; border-bottom: none; background-color: white;">
                <div style="overflow-x:auto">
                    <table class="striped admin-table">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($groupedUsers['admin'])): ?>
                                <tr><td colspan="4" style="text-align:center; color:#9e9e9e;">No hay administradores registrados</td></tr>
                            <?php else: ?>
                                <?php foreach ($groupedUsers['admin'] as $u): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($u['nombre']) ?></strong></td>
                                        <td><?= htmlspecialchars($u['email']) ?></td>
                                        <td>
                                            <span class="<?= $u['activo'] ? 'green' : 'red' ?>-text" style="font-weight:600">
                                                <?= $u['activo'] ? '● Activo' : '● Inactivo' ?>
                                            </span>
                                        </td>
                                        <?= $renderActions($u) ?>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </li>

        <!-- Logística -->
        <li>
            <div class="collapsible-header" style="font-weight: 600; font-size: 1.1em; background-color: #f9f9f9; border-bottom: 1px solid #eee;">
                <i class="material-icons-round" style="color: var(--primary-color)">local_shipping</i> 
                Gestores de Logística <span class="new badge grey" data-badge-caption=""><?= count($groupedUsers['logistica']) ?></span>
            </div>
            <div class="collapsible-body" style="padding: 0; border-bottom: none; background-color: white;">
                <div style="overflow-x:auto">
                    <table class="striped logistica-table">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($groupedUsers['logistica'])): ?>
                                <tr><td colspan="4" style="text-align:center; color:#9e9e9e;">No hay gestores de logística registrados</td></tr>
                            <?php else: ?>
                                <?php foreach ($groupedUsers['logistica'] as $u): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($u['nombre']) ?></strong></td>
                                        <td><?= htmlspecialchars($u['email']) ?></td>
                                        <td>
                                            <span class="<?= $u['activo'] ? 'green' : 'red' ?>-text" style="font-weight:600">
                                                <?= $u['activo'] ? '● Activo' : '● Inactivo' ?>
                                            </span>
                                        </td>
                                        <?= $renderActions($u) ?>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </li>

        <!-- Supervisores -->
        <li>
            <div class="collapsible-header" style="font-weight: 600; font-size: 1.1em; background-color: #f9f9f9; border-bottom: 1px solid #eee;">
                <i class="material-icons-round" style="color: var(--primary-color)">visibility</i> 
                Supervisores <span class="new badge grey" data-badge-caption=""><?= count($groupedUsers['supervisor']) ?></span>
            </div>
            <div class="collapsible-body" style="padding: 0; border-bottom: none; background-color: white;">
                <div style="overflow-x:auto">
                    <table class="striped supervisor-table">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($groupedUsers['supervisor'])): ?>
                                <tr><td colspan="4" style="text-align:center; color:#9e9e9e;">No hay supervisores registrados</td></tr>
                            <?php else: ?>
                                <?php foreach ($groupedUsers['supervisor'] as $u): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($u['nombre']) ?></strong></td>
                                        <td><?= htmlspecialchars($u['email']) ?></td>
                                        <td>
                                            <span class="<?= $u['activo'] ? 'green' : 'red' ?>-text" style="font-weight:600">
                                                <?= $u['activo'] ? '● Activo' : '● Inactivo' ?>
                                            </span>
                                        </td>
                                        <?= $renderActions($u) ?>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </li>

        <!-- Comerciales -->
        <li>
            <div class="collapsible-header" style="font-weight: 600; font-size: 1.1em; background-color: #f9f9f9; border-bottom: 1px solid #eee; border-radius: 0 0 8px 8px;">
                <i class="material-icons-round" style="color: var(--primary-color)">storefront</i> 
                Ejecutivos Comerciales <span class="new badge grey" data-badge-caption=""><?= count($groupedUsers['comercial']) ?></span>
            </div>
            <div class="collapsible-body" style="padding: 0; border-bottom: none; background-color: white;">
                <div style="overflow-x:auto">
                    <table class="striped comercial-table">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Empresa / Cliente a Cargo</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($groupedUsers['comercial'])): ?>
                                <tr><td colspan="5" style="text-align:center; color:#9e9e9e;">No hay ejecutivos comerciales registrados</td></tr>
                            <?php else: ?>
                                <?php foreach ($groupedUsers['comercial'] as $u): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($u['nombre']) ?></strong></td>
                                        <td><?= htmlspecialchars($u['email']) ?></td>
                                        <td>
                                            <div class="chip" style="margin:0; height:24px; line-height:24px;">
                                                <i class="material-icons-round" style="font-size:14px; float:left; line-height:24px; margin-right:4px;">business</i>
                                                <?= htmlspecialchars($u['razon_social'] ?? 'Sin asignar') ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="<?= $u['activo'] ? 'green' : 'red' ?>-text" style="font-weight:600">
                                                <?= $u['activo'] ? '● Activo' : '● Inactivo' ?>
                                            </span>
                                        </td>
                                        <?= $renderActions($u) ?>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </li>

    </ul>

    <?php 
    // Javascript snippet to filter text across collapsibles specifically
    $pageScript = "
        document.getElementById('searchUsuarios').addEventListener('input', function(e) {
            let term = e.target.value.toLowerCase();
            document.querySelectorAll('ul.collapsible table tbody tr').forEach(function(row) {
                let text = row.textContent.toLowerCase();
                row.style.display = text.indexOf(term) > -1 ? '' : 'none';
            });
        });
    "; 
    ?>
<?php endif; ?>

<!-- Modal nuevo/editar usuario -->
<div id="modalUsuario" class="modal" style="width: 500px">
    <div class="modal-content">
        <h5 id="modalUsuarioTitulo"><i class="material-icons-round left">person_add</i>Registrar Usuario</h5>
        <form id="formUsuario" method="POST" action="<?= APP_URL ?>?module=admin&action=saveUsuario" autocomplete="off">
            <input autocomplete="false" name="hidden" type="text" style="display:none;">
            <?= CSRF::hiddenField() ?>
            <input type="hidden" name="id" id="usuario_id" value="0">
            <div class="row" style="margin-bottom:0">
                <div class="input-field col s12 m12">
                    <input id="nombre" name="nombre" type="text" required>
                    <label for="nombre">Nombre completo *</label>
                </div>
                <div class="input-field col s12 m12">
                    <input id="email" name="email" type="email" autocomplete="new-password" required>
                    <label for="email">Correo electrónico (Usuario) *</label>
                </div>
                <div class="input-field col s12 m12">
                    <input id="password" name="password" type="password" autocomplete="new-password">
                    <label for="password" id="passwordLabel">Contraseña *</label>
                    <span class="helper-text" id="passwordHelper" style="display:none;">Deje en blanco para mantener la
                        clave actual</span>
                </div>
                <div class="input-field col s12 m6">
                    <select name="rol" id="rol" onchange="toggleClienteSelect()" required>
                        <option value="" disabled selected>Seleccione un rol</option>
                        <option value="admin">Administrador</option>
                        <option value="logistica">Logística</option>
                        <option value="supervisor">Supervisor</option>
                        <option value="comercial">Comercial</option>
                    </select>
                    <label>Rol del Sistema *</label>
                </div>
                <div class="input-field col s12 m6">
                    <select name="activo" id="activo_usuario" required>
                        <option value="1">Activo</option>
                        <option value="0">Inactivo</option>
                    </select>
                    <label>Estado</label>
                </div>
                <div class="input-field col s12 m12" id="clienteSelectWrapper" style="display:none;">
                    <select name="cliente_id" id="cliente_id">
                        <option value="" disabled selected>Seleccione una empresa</option>
                        <?php foreach ($clientes as $c): ?>
                            <option value="<?= $c['id'] ?>">
                                <?= htmlspecialchars($c['razon_social']) ?> (NIT:
                                <?= htmlspecialchars($c['nit']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <label>Empresa Asociada (Requerido para Comercial) *</label>
                </div>
            </div>
        </form>
    </div>
    <div class="modal-footer">
        <a href="#!" class="modal-close btn-flat waves-effect">Cancelar</a>
        <button form="formUsuario" type="submit" class="btn waves-effect"><i
                class="material-icons-round left">save</i>Guardar</button>
    </div>
</div>

<script>
    function limpiarModalUsuario() {
        document.getElementById('modalUsuarioTitulo').innerHTML = '<i class="material-icons-round left">person_add</i>Registrar Usuario';
        document.getElementById('usuario_id').value = '0';
        document.getElementById('nombre').value = '';
        document.getElementById('email').value = '';
        document.getElementById('password').value = '';

        M.updateTextFields();

        // Reset Helper and labels
        document.getElementById('passwordLabel').innerText = 'Contraseña *';
        document.getElementById('passwordHelper').style.display = 'none';
        document.getElementById('password').required = true;

        // Reset selects
        var selRol = document.getElementById('rol');
        selRol.value = '';
        M.FormSelect.init(selRol);

        var selActivo = document.getElementById('activo_usuario');
        selActivo.value = '1';
        M.FormSelect.init(selActivo);

        var selCliente = document.getElementById('cliente_id');
        selCliente.value = '';
        M.FormSelect.init(selCliente);

        toggleClienteSelect();
    }

    function populateUsuarioModal(data) {
        document.getElementById('modalUsuarioTitulo').innerHTML = '<i class="material-icons-round left">edit</i>Editar Usuario';
        document.getElementById('usuario_id').value = data.id;
        document.getElementById('nombre').value = data.nombre;
        document.getElementById('email').value = data.email;
        document.getElementById('password').value = '';

        M.updateTextFields();

        // Adjust Password Helper for Updates
        document.getElementById('passwordLabel').innerText = 'Nueva Contraseña (Opcional)';
        document.getElementById('passwordHelper').style.display = 'block';
        document.getElementById('password').required = false;

        var selRol = document.getElementById('rol');
        selRol.value = data.rol;
        M.FormSelect.init(selRol);

        var selActivo = document.getElementById('activo_usuario');
        selActivo.value = data.activo;
        M.FormSelect.init(selActivo);

        var selCliente = document.getElementById('cliente_id');
        if (data.cliente_id) {
            selCliente.value = data.cliente_id;
        } else {
            selCliente.value = '';
        }
        M.FormSelect.init(selCliente);

        toggleClienteSelect();
    }

    function toggleClienteSelect() {
        var rol = document.getElementById('rol').value;
        var wrapper = document.getElementById('clienteSelectWrapper');
        var select = document.getElementById('cliente_id');

        if (rol === 'comercial') {
            wrapper.style.display = 'block';
            select.required = true;
        } else {
            wrapper.style.display = 'none';
            select.required = false;
        }
    }

    // Modal init with form logic wrapper
    document.addEventListener('DOMContentLoaded', function () {
        M.Modal.init(document.querySelectorAll('.modal'), {
            dismissible: false
        });
        M.FormSelect.init(document.querySelectorAll('select'));
        M.Tooltip.init(document.querySelectorAll('.tooltipped'));
        M.Collapsible.init(document.querySelectorAll('.collapsible'), {
            accordion: false
        });
    });
</script>
