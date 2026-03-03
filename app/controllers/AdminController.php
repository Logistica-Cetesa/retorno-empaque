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

    public function __construct()
    {
        Auth::requireRole('admin');
        $this->clienteModel = new Cliente();
        $this->obraModel = new Obra();
        $this->vehiculoModel = new Vehiculo();
        $this->usuarioModel = new Usuario();
    }

    public function index(): void
    {
        $this->clientes();
    }

    // ══ CLIENTES ═════════════════════════════════════════════

    public function clientes(): void
    {
        $clientes = $this->clienteModel->findAll('', [], 'razon_social ASC');
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $this->render('admin/clientes', compact('clientes', 'flash'));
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
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $this->render('admin/obras', compact('obras', 'clientes', 'flash'));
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
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $this->render('admin/vehiculos', compact('vehiculos', 'flash'));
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
}
