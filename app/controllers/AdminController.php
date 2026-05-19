<?php
// ============================================================
// app/controllers/AdminController.php
// ============================================================

class AdminController extends Controller
{
    private Cliente $clienteModel;
    private Obra $obraModel;
    private Vehiculo $vehiculoModel;
    private Usuario $usuarioModel;
    private UnidadOperativa $unidadOperativaModel;

    public function __construct()
    {
        Auth::requireRole('admin');
        Auth::checkForcePasswordChange();
        $this->clienteModel = new Cliente();
        $this->obraModel = new Obra();
        $this->vehiculoModel = new Vehiculo();
        $this->usuarioModel = new Usuario();
        $this->unidadOperativaModel = new UnidadOperativa();
    }

    public function index(): void
    {
        $this->clientes();
    }

    // ══ USUARIOS ═════════════════════════════════════════════

    public function usuarios(): void
    {
        $usuarios = $this->usuarioModel->getAllWithCliente();
        $clientes = $this->clienteModel->findAll('activo = 1', [], 'razon_social ASC');
        $this->render('admin/usuarios', compact('usuarios', 'clientes'));
    }

    public function saveUsuario(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin', 'usuarios');
        }
        $this->validateCsrf();

        $id = (int) $this->postParam('id');
        $rol = trim($this->postParam('rol'));
        $email = strtolower(trim($this->postParam('email')));

        $data = [
            'nombre' => trim($this->postParam('nombre')),
            'email' => $email,
            'rol' => $rol,
            'cliente_id' => ($rol === 'comercial') ? (int) $this->postParam('cliente_id') : null,
            'activo' => $this->postParam('activo', 1),
        ];

        // Ensure email uniqueness
        $existingUser = $this->usuarioModel->findByEmail($email);
        if ($existingUser && (int) $existingUser['id'] !== $id) {
            $this->flashMessage('error', 'El email ingresado ya está en uso por otro usuario.');
            $this->redirect('admin', 'usuarios');
            return;
        }

        $passwordParam = trim($this->postParam('password', ''));

        if ($id > 0) {
            // Actualizar usuario
            if (!empty($passwordParam)) {
                $data['password_hash'] = password_hash($passwordParam, PASSWORD_BCRYPT, ['cost' => 12]);
            }
            if ($this->usuarioModel->update($id, $data)) {
                $this->flashMessage('success', 'Usuario actualizado exitosamente.');
            } else {
                $this->flashMessage('error', 'Error al actualizar usuario.');
            }
        } else {
            // Crear usuario nuevo
            if (empty($passwordParam)) {
                $this->flashMessage('error', 'La contraseña es obligatoria para usuarios nuevos.');
                $this->redirect('admin', 'usuarios');
                return;
            }
            $data['password'] = $passwordParam; // passed to model to be hashed
            if ($this->usuarioModel->createUser($data)) {
                $this->flashMessage('success', 'Usuario registrado exitosamente.');
            } else {
                $this->flashMessage('error', 'Error al registrar usuario.');
            }
        }
        $this->redirect('admin', 'usuarios');
    }

    public function deleteUsuario(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin', 'usuarios');
        }
        $this->validateCsrf();

        $id = (int) $this->postParam('id');

        // Evitar auto-eliminación
        if ($id === Auth::userId()) {
            $this->flashMessage('error', 'No puedes eliminar tu propia cuenta en uso.');
            $this->redirect('admin', 'usuarios');
            return;
        }

        try {
            if ($this->usuarioModel->delete($id)) {
                $this->flashMessage('success', 'Usuario eliminado correctamente.');
            } else {
                $this->flashMessage('error', 'Error al eliminar usuario.');
            }
        } catch (\PDOException $e) {
            $this->flashMessage('error', 'No se puede eliminar porque tiene registros asociados.');
        }

        $this->redirect('admin', 'usuarios');
    }

    // ══ CLIENTES ═════════════════════════════════════════════

    public function clientes(): void
    {
        $clientes = $this->clienteModel->findAll('', [], 'razon_social ASC');
        $this->render('admin/clientes', compact('clientes'));
    }

    public function saveCliente(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin', 'clientes');
        }
        $this->validateCsrf();

        $id = (int) $this->postParam('id');
        $data = [
            'nit' => trim($this->postParam('nit')),
            'razon_social' => trim($this->postParam('razon_social')),
            'email' => trim($this->postParam('email')),
            'telefono' => trim($this->postParam('telefono')),
            'ciudad' => trim($this->postParam('ciudad')),
            'activo' => $this->postParam('activo', 1),
        ];

        if (empty($data['nit']) || empty($data['razon_social']) || empty($data['email'])) {
            $this->flashMessage('error', 'NIT, razón social y email son obligatorios.');
            $this->redirect('admin', 'clientes');
            return;
        }

        if ($id > 0) {
            $this->clienteModel->update($id, $data);
            $this->flashMessage('success', 'Cliente actualizado.');
        } else {
            $this->clienteModel->insert($data);
            $this->flashMessage('success', 'Cliente creado.');
        }
        $this->redirect('admin', 'clientes');
    }

    public function deleteCliente(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin', 'clientes');
        }
        $this->validateCsrf();
        $id = (int) $this->postParam('id');
        try {
            $this->clienteModel->delete($id);
            $this->flashMessage('success', 'Cliente eliminado.');
        } catch (\PDOException $e) {
            $this->flashMessage('error', 'No se puede eliminar: tiene registros asociados.');
        }
        $this->redirect('admin', 'clientes');
    }

    // ══ OBRAS ════════════════════════════════════════════════

    public function obras(): void
    {
        $obras = $this->obraModel->getAllWithCliente();
        $clientes = $this->clienteModel->getAllActivos();
        $this->render('admin/obras', [
            'obras' => $obras,
            'clientes' => $clientes,
            'needsLeaflet' => true
        ]);
    }

    public function saveObra(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin', 'obras');
        }
        $this->validateCsrf();

        $id = (int) $this->postParam('id');
        $lat = $this->postParam('lat');
        $lng = $this->postParam('lng');

        $data = [
            'cliente_id' => (int) $this->postParam('cliente_id'),
            'codigo' => trim($this->postParam('codigo')),
            'nombre' => trim($this->postParam('nombre')),
            'direccion' => trim($this->postParam('direccion')),
            'ciudad' => trim($this->postParam('ciudad')),
            'lat' => $lat !== '' ? (float) $lat : null,
            'lng' => $lng !== '' ? (float) $lng : null,
            'activa' => $this->postParam('activa', 1),
        ];

        if (!$data['cliente_id'] || empty($data['codigo']) || empty($data['nombre'])) {
            $this->flashMessage('error', 'Cliente, código y nombre son obligatorios.');
            $this->redirect('admin', 'obras');
            return;
        }

        if ($id > 0) {
            $this->obraModel->update($id, $data);
            $this->flashMessage('success', 'Obra actualizada.');
        } else {
            $this->obraModel->insert($data);
            $this->flashMessage('success', 'Obra creada.');
        }
        $this->redirect('admin', 'obras');
    }

    public function deleteObra(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin', 'obras');
        }
        $this->validateCsrf();
        $id = (int) $this->postParam('id');
        try {
            $this->obraModel->delete($id);
            $this->flashMessage('success', 'Obra eliminada.');
        } catch (\PDOException $e) {
            $this->flashMessage('error', 'No se puede eliminar: tiene solicitudes asociadas.');
        }
        $this->redirect('admin', 'obras');
    }

    // ══ VEHÍCULOS ════════════════════════════════════════════

    public function vehiculos(): void
    {
        $vehiculos = $this->vehiculoModel->findAll('', [], 'placa ASC');
        $this->render('admin/vehiculos', compact('vehiculos'));
    }

    public function saveVehiculo(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin', 'vehiculos');
        }
        $this->validateCsrf();

        $id = (int) $this->postParam('id');
        $data = [
            'placa' => strtoupper(trim($this->postParam('placa'))),
            'tipo' => trim($this->postParam('tipo')),
            'capacidad' => $this->postParam('capacidad') !== '' ? (int) $this->postParam('capacidad') : null,
            'capacidad_kg' => $this->postParam('capacidad_kg') !== '' ? (float) $this->postParam('capacidad_kg') : 0.00,
            'activo' => $this->postParam('activo', 1),
        ];

        if (empty($data['placa'])) {
            $this->flashMessage('error', 'La placa es obligatoria.');
            $this->redirect('admin', 'vehiculos');
            return;
        }

        if ($id > 0) {
            $this->vehiculoModel->update($id, $data);
            $this->flashMessage('success', 'Vehículo actualizado.');
        } else {
            $this->vehiculoModel->insert($data);
            $this->flashMessage('success', 'Vehículo creado.');
        }
        $this->redirect('admin', 'vehiculos');
    }

    public function deleteVehiculo(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin', 'vehiculos');
        }
        $this->validateCsrf();
        $id = (int) $this->postParam('id');
        try {
            $this->vehiculoModel->delete($id);
            $this->flashMessage('success', 'Vehículo eliminado.');
        } catch (\PDOException $e) {
            $this->flashMessage('error', 'No se puede eliminar: tiene programaciones asociadas.');
        }
        $this->redirect('admin', 'vehiculos');
    }

    // ══ UNIDADES OPERATIVAS ══════════════════════════════════

    public function unidadesOperativas(): void
    {
        $unidades = $this->unidadOperativaModel->findAll('', [], 'nombre ASC');
        $this->render('admin/unidades_operativas', [
            'unidades' => $unidades,
            'needsLeaflet' => true
        ]);
    }

    public function saveUnidadOperativa(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin', 'unidadesOperativas');
        }
        $this->validateCsrf();

        $id = (int) $this->postParam('id');
        $lat = $this->postParam('lat');
        $lng = $this->postParam('lng');

        $data = [
            'codigo' => trim($this->postParam('codigo')),
            'nombre' => trim($this->postParam('nombre')),
            'tipo' => trim($this->postParam('tipo')),
            'direccion' => trim($this->postParam('direccion')),
            'lat' => $lat !== '' ? (float) $lat : null,
            'lng' => $lng !== '' ? (float) $lng : null,
            'activo' => $this->postParam('activo', 1),
        ];

        if (empty($data['codigo']) || empty($data['nombre']) || empty($data['tipo'])) {
            $this->flashMessage('error', 'Código, nombre y tipo son obligatorios.');
            $this->redirect('admin', 'unidadesOperativas');
            return;
        }

        if ($id > 0) {
            $this->unidadOperativaModel->update($id, $data);
            $this->flashMessage('success', 'Unidad Operativa actualizada.');
        } else {
            // Verificar código duplicado
            if ($this->unidadOperativaModel->findByCodigo($data['codigo'])) {
                $this->flashMessage('error', 'El código ya existe.');
                $this->redirect('admin', 'unidadesOperativas');
                return;
            }
            $this->unidadOperativaModel->insert($data);
            $this->flashMessage('success', 'Unidad Operativa creada.');
        }
        $this->redirect('admin', 'unidadesOperativas');
    }

    public function deleteUnidadOperativa(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin', 'unidadesOperativas');
        }
        $this->validateCsrf();
        $id = (int) $this->postParam('id');
        try {
            $this->unidadOperativaModel->delete($id);
            $this->flashMessage('success', 'Unidad Operativa eliminada.');
        } catch (\PDOException $e) {
            $this->flashMessage('error', 'No se puede eliminar: tiene registros asociados.');
        }
        $this->redirect('admin', 'unidadesOperativas');
    }

    // ══ MANUAL ══════════════════════════════════════════════
    public function manual(): void
    {
        $this->render('admin/manual');
    }
}
