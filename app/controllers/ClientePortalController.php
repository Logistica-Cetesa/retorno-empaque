<?php
// ============================================================
// app/controllers/ClientePortalController.php
// ============================================================
require_once ROOT_PATH . '/app/core/Mailer.php';

class ClientePortalController extends Controller
{
    private Solicitud $solicitudModel;
    private Obra $obraModel;

    public function __construct()
    {
        Auth::requireRole('cliente');
        $this->solicitudModel = new Solicitud();
        $this->obraModel = new Obra();
    }

    public function index(): void
    {
        $this->misSolicitudes();
    }

    public function nuevaSolicitud(): void
    {
        $clienteId = Auth::clienteId();
        $obras = $this->obraModel->findByCliente($clienteId);
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $this->render('cliente/nueva_solicitud', compact('obras', 'flash'));
    }

    public function saveSolicitud(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('cliente', 'nuevaSolicitud');
        }
        $this->validateCsrf();

        $clienteId = Auth::clienteId();
        $obraId = (int) $this->postParam('obra_id');
        $cantidadSacos = (int) $this->postParam('cantidad_sacos');
        $contactoNombre = trim($this->postParam('contacto_nombre'));
        $contactoTel = trim($this->postParam('contacto_tel'));

        // Validaciones básicas
        $errors = [];
        if ($obraId <= 0)
            $errors[] = 'Seleccione una obra.';
        if ($cantidadSacos <= 0)
            $errors[] = 'Cantidad de sacos debe ser mayor a 0.';
        if (empty($contactoTel))
            $errors[] = 'El número de contacto es obligatorio.';

        // Verificar que la obra pertenece al cliente
        $obra = $this->obraModel->findById($obraId);
        if (!$obra || (int) $obra['cliente_id'] !== $clienteId) {
            $errors[] = 'Obra no válida.';
        }

        // Subida de fotos
        $fotoFrente = $this->uploadFoto('foto_frente', $errors);
        $fotoLado = $this->uploadFoto('foto_lado', $errors);

        if (!empty($errors)) {
            $this->flashMessage('error', implode(' ', $errors));
            $this->redirect('cliente', 'nuevaSolicitud');
            return;
        }

        $this->solicitudModel->insert([
            'cliente_id' => $clienteId,
            'obra_id' => $obraId,
            'cantidad_sacos' => $cantidadSacos,
            'contacto_nombre' => $contactoNombre,
            'contacto_tel' => $contactoTel,
            'foto_frente' => $fotoFrente,
            'foto_lado' => $fotoLado,
            'estado' => 'PENDIENTE',
        ]);

        $this->flashMessage('success', 'Solicitud enviada correctamente. Pronto la programaremos.');
        $this->redirect('cliente', 'misSolicitudes');
    }

    public function misSolicitudes(): void
    {
        $clienteId = Auth::clienteId();
        $solicitudes = $this->solicitudModel->getByCliente($clienteId);
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $this->render('cliente/mis_solicitudes', compact('solicitudes', 'flash'));
    }

    public function detalle(): void
    {
        $id = (int) $this->getParam('id');
        $sol = $this->solicitudModel->getDetailById($id);
        if (!$sol || (int) $sol['cliente_id'] !== Auth::clienteId()) {
            http_response_code(403);
            die('No autorizado');
        }
        $this->render('cliente/detalle_solicitud', ['sol' => $sol]);
    }

    // ─── Helpers ─────────────────────────────────────────────────

    private function uploadFoto(string $field, array &$errors): string
    {
        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
            $errors[] = "La foto '$field' es obligatoria.";
            return '';
        }
        if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "Error al subir la foto '$field'.";
            return '';
        }

        $maxBytes = UPLOAD_MAX_MB * 1024 * 1024;
        if ($_FILES[$field]['size'] > $maxBytes) {
            $errors[] = "La foto '$field' supera el límite de " . UPLOAD_MAX_MB . " MB.";
            return '';
        }

        // Validar tipo MIME
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($_FILES[$field]['tmp_name']);
        if (!in_array($mime, $allowedMimes, true)) {
            $errors[] = "La foto '$field' debe ser JPG, PNG o WEBP.";
            return '';
        }

        $ext = match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        };
        $subdir = 'solicitudes/';
        $filename = $subdir . uniqid('foto_', true) . '.' . $ext;
        $destDir = UPLOAD_DIR . $subdir;

        if (!is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }

        if (!move_uploaded_file($_FILES[$field]['tmp_name'], UPLOAD_DIR . $filename)) {
            $errors[] = "No se pudo guardar la foto '$field'.";
            return '';
        }

        return $filename;
    }
}
