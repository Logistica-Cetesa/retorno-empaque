<?php
// ============================================================
// app/controllers/LogisticaController.php
// ============================================================
require_once ROOT_PATH . '/app/core/Mailer.php';

class LogisticaController extends Controller
{
    private Solicitud $solicitudModel;
    private Programacion $progModel;
    private Vehiculo $vehiculoModel;
    private Cliente $clienteModel;
    private UnidadOperativa $unidadOperativaModel;

    public function __construct()
    {
        Auth::requireRole('logistica', 'admin', 'supervisor');
        Auth::checkForcePasswordChange();
        $this->solicitudModel = new Solicitud();
        $this->progModel = new Programacion();
        $this->vehiculoModel = new Vehiculo();
        $this->clienteModel = new Cliente();
        $this->unidadOperativaModel = new UnidadOperativa();
    }

    public function index(): void
    {
        $this->bandeja();
    }

    // ── Bandeja ──────────────────────────────────────────────
    public function bandeja(): void
    {
        $limit = 10;
        $page = $this->getParam('page') ? (int) $this->getParam('page') : 1;
        if ($page < 1)
            $page = 1;
        $offset = ($page - 1) * $limit;

        $filters = [
            'estado' => $this->getParam('estado'),
            'cliente_id' => $this->getParam('cliente_id') ? (int) $this->getParam('cliente_id') : null,
            'fecha_desde' => $this->getParam('fecha_desde'),
            'fecha_hasta' => $this->getParam('fecha_hasta'),
        ];

        $totalRecords = $this->solicitudModel->countAllJoined($filters);
        $totalPages = ceil($totalRecords / $limit);
        $solicitudes = $this->solicitudModel->getAllJoined($filters, $limit, $offset);
        $counts = $this->solicitudModel->getStatsByEstado($filters);

        $clientes = $this->clienteModel->getAllActivos();
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->render('logistica/bandeja', compact('solicitudes', 'clientes', 'filters', 'flash', 'page', 'totalPages', 'totalRecords', 'counts'));
    }

    // ── Detalle ───────────────────────────────────────────────
    public function detalle(): void
    {
        if (Auth::rol() === 'supervisor') {
            $this->redirect('logistica', 'bandeja');
            return;
        }
        $id = (int) $this->getParam('id');
        $sol = $this->solicitudModel->getDetailById($id);
        if (!$sol) {
            http_response_code(404);
            die('Solicitud no encontrada');
        }
        $vehiculos = $this->vehiculoModel->getAllActivos();
        $this->render('logistica/detalle', [
            'sol' => $sol,
            'vehiculos' => $vehiculos,
            'needsLeaflet' => true
        ]);
    }

    // ── Programar (POST) ──────────────────────────────────────
    public function saveProgramacion(): void
    {
        if (Auth::rol() === 'supervisor') {
            $this->redirect('logistica', 'bandeja');
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('logistica', 'bandeja');
        }
        $this->validateCsrf();

        $solicitudId = (int) $this->postParam('solicitud_id');
        $vehiculoId = (int) $this->postParam('vehiculo_id');
        $fecha = $this->postParam('fecha_programada');
        $obs = trim($this->postParam('observaciones'));

        if (!$solicitudId || !$vehiculoId || !$fecha) {
            $this->flashMessage('error', 'Complete todos los campos obligatorios.');
            $this->redirect('logistica', 'detalle', ['id' => $solicitudId]);
            return;
        }

        // Guardar programación
        $this->progModel->upsert($solicitudId, $vehiculoId, $fecha, $obs, Auth::userId());

        // Cambiar estado de la solicitud
        $this->solicitudModel->changeEstado($solicitudId, 'PROGRAMADA');

        // Notificar al cliente por email
        $sol = $this->solicitudModel->getDetailById($solicitudId);
        $prog = $this->progModel->findBySolicitud($solicitudId);
        $obra = (new Obra())->findById((int) $sol['obra_id']);
        $vehiculo = $this->vehiculoModel->findById($vehiculoId);

        if ($sol) {
            Mailer::sendProgramacion(
                $sol['cliente_email'],
                $sol['razon_social'],
                $sol,
                $prog ?? [],
                $obra ?? [],
                $vehiculo ?? []
            );
            // Hook WhatsApp (stub)
            Mailer::sendWhatsapp(
                $sol['contacto_tel'],
                "Su solicitud #{$solicitudId} fue programada para el {$fecha}."
            );
        }

        $this->flashMessage('success', 'Solicitud programada correctamente. Se notificó al cliente.');
        $this->redirect('logistica', 'bandeja');
    }

    // ── Cambiar estado rápido ─────────────────────────────────
    public function cambiarEstado(): void
    {
        if (Auth::rol() === 'supervisor') {
            $this->redirect('logistica', 'bandeja');
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('logistica', 'bandeja');
        }
        $this->validateCsrf();

        $id = (int) $this->postParam('id');
        $estado = $this->postParam('estado');

        $this->solicitudModel->changeEstado($id, $estado);
        $this->flashMessage('success', 'Estado actualizado.');
        $this->redirect('logistica', 'bandeja');
    }

    // ── Mapa ─────────────────────────────────────────────────
    public function mapa(): void
    {
        if (Auth::rol() === 'supervisor') {
            $this->redirect('logistica', 'bandeja');
            return;
        }
        $estadoFiltro = $this->getParam('estado');
        $filters = $estadoFiltro ? ['estado' => $estadoFiltro] : [];
        $pines = $this->solicitudModel->getForMap($filters);
        $this->render('logistica/mapa', [
            'pines' => $pines,
            'estadoFiltro' => $estadoFiltro,
            'needsLeaflet' => true
        ]);
    }

    // ── Optimizador de Rutas ─────────────────────────────────
    public function optimizador(): void
    {
        if (Auth::rol() === 'supervisor') {
            $this->redirect('logistica', 'bandeja');
            return;
        }
        $vehiculoId = $this->getParam('vehiculo_id') ? (int) $this->getParam('vehiculo_id') : null;
        $destinoId = $this->getParam('destino_id') ? (int) $this->getParam('destino_id') : null;

        $vehiculos = $this->vehiculoModel->getAllActivos();
        $unidades = $this->unidadOperativaModel->getAllActivas();

        $optimizationResult = null;
        $selectedVehiculo = null;
        $selectedDestino = null;

        if ($vehiculoId) {
            $selectedVehiculo = $this->vehiculoModel->findById($vehiculoId);
            if ($destinoId) {
                $selectedDestino = $this->unidadOperativaModel->findById($destinoId);
            }

            if ($selectedVehiculo) {
                // Traer todas las solicitudes pendientes para optimizar
                $solicitudes = $this->solicitudModel->getForMap(['estado' => 'PENDIENTE']);

                $optimizer = new RouteOptimizer();
                $optimizationResult = $optimizer->optimize($selectedVehiculo, $solicitudes, '08:00:00', $selectedDestino);
            }
        }

        $this->render('logistica/optimizador', [
            'vehiculos' => $vehiculos,
            'unidades' => $unidades,
            'selectedVehiculo' => $selectedVehiculo,
            'selectedDestino' => $selectedDestino,
            'result' => $optimizationResult,
            'needsLeaflet' => true
        ]);
    }

    // ── Reportes ──────────────────────────────────────────────
    public function reportes(): void
    {
        $filters = [
            'estado' => $this->getParam('estado'),
            'cliente_id' => $this->getParam('cliente_id') ? (int) $this->getParam('cliente_id') : null,
            'fecha_desde' => $this->getParam('fecha_desde'),
            'fecha_hasta' => $this->getParam('fecha_hasta'),
        ];
        $solicitudes = $this->solicitudModel->getAllJoined($filters);
        $clientes = $this->clienteModel->getAllActivos();
        $this->render('logistica/reportes', compact('solicitudes', 'clientes', 'filters'));
    }

    // ── Manual ───────────────────────────────────────────────
    public function manual(): void
    {
        $rol = Auth::rol();
        if ($rol === 'supervisor') {
            $this->render('logistica/manual_supervisor');
        } else {
            $this->render('logistica/manual_logistica');
        }
    }

    // ── Export CSV ────────────────────────────────────────────
    public function exportCsv(): void
    {
        $filters = [
            'estado' => $this->getParam('estado'),
            'cliente_id' => $this->getParam('cliente_id') ? (int) $this->getParam('cliente_id') : null,
            'fecha_desde' => $this->getParam('fecha_desde'),
            'fecha_hasta' => $this->getParam('fecha_hasta'),
        ];
        $rows = $this->solicitudModel->getAllJoined($filters);

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="reporte_solicitudes_' . date('Ymd_His') . '.csv"');
        echo "\xEF\xBB\xBF"; // BOM UTF-8

        $out = fopen('php://output', 'w');
        fputcsv($out, ['ID', 'Cliente', 'NIT', 'Obra', 'Ciudad', 'Cantidad Sacos', 'Contacto', 'Estado', 'Fecha Solicitud', 'Fecha Programada', 'Placa Vehículo']);
        foreach ($rows as $r) {
            fputcsv($out, [
                $r['id'],
                $r['razon_social'],
                $r['nit'],
                $r['obra_nombre'],
                $r['obra_ciudad'],
                $r['cantidad_sacos'],
                $r['contacto_tel'],
                $r['estado'],
                $r['created_at'],
                $r['fecha_programada'] ?? '',
                $r['vehiculo_placa'] ?? '',
            ]);
        }
        fclose($out);
        exit;
    }
}
