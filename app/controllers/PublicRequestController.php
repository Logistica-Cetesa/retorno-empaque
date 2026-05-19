<?php
// ============================================================
// app/controllers/PublicRequestController.php
// ============================================================

class PublicRequestController extends Controller
{
    private Obra $obraModel;
    private Solicitud $solicitudModel;

    public function __construct()
    {
        $this->obraModel = new Obra();
        $this->solicitudModel = new Solicitud();
    }

    public function index(): void
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $this->renderPartial('solicitud_publica/ingreso_codigo', compact('flash'));
    }

    public function validateCode(): void
    {
        $this->validateCsrf();
        $code = trim($this->postParam('code', $this->getParam('code')));
        if (empty($code)) {
            $this->jsonResponse(['success' => false, 'error' => 'Por favor ingrese un código.']);
        }

        $obra = $this->obraModel->findOne('codigo = ? AND activa = 1', [$code]);
        if (!$obra) {
            $this->jsonResponse(['success' => false, 'error' => 'Código de obra no encontrado o inactivo.']);
        }

        $clienteModel = new Cliente();
        $cliente = $clienteModel->findById($obra['cliente_id']);

        // Contar solicitudes existentes
        $count = $this->solicitudModel->count('obra_id = ?', [$obra['id']]);

        if (ob_get_length()) ob_clean();

        $this->jsonResponse([
            'success' => true,
            'id' => $obra['id'],
            'nombre' => $obra['nombre'],
            'cliente' => $cliente['razon_social'] ?? 'Desconocido',
            'has_requests' => $count > 0
        ]);
    }

    public function misSolicitudes(): void
    {
        $id = (int) $this->getParam('id');
        $obra = $this->obraModel->findById($id);
        if (!$obra || !$obra['activa']) {
            die('Obra no válida o inactiva.');
        }

        $clienteModel = new Cliente();
        $cliente = $clienteModel->findById($obra['cliente_id']);

        $solicitudes = $this->solicitudModel->findAll('obra_id = ?', [$id], 'created_at DESC');

        $this->renderPartial('solicitud_publica/listado', compact('obra', 'cliente', 'solicitudes'));
    }

    public function opciones(): void
    {
        $id = (int) $this->getParam('id');
        $obra = $this->obraModel->findById($id);
        if (!$obra || !$obra['activa']) {
            die('Obra no válida o inactiva.');
        }

        $clienteModel = new Cliente();
        $cliente = $clienteModel->findById($obra['cliente_id']);

        $count = $this->solicitudModel->count('obra_id = ?', [$id]);
        $hasRequests = $count > 0;

        $this->renderPartial('solicitud_publica/opciones', compact('obra', 'cliente', 'hasRequests'));
    }

    public function nueva(): void
    {
        $id = (int) $this->getParam('id');
        $obra = $this->obraModel->findById($id);
        if (!$obra || !$obra['activa']) {
            die('Obra no válida o inactiva.');
        }

        $clienteModel = new Cliente();
        $cliente = $clienteModel->findById($obra['cliente_id']);

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->renderPartial('solicitud_publica/nueva_solicitud', compact('obra', 'cliente', 'flash'));
    }

    public function save(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('solicitud_publica', 'index');
        }
        $this->validateCsrf();

        $obraId = (int) $this->postParam('obra_id');
        $cantidadSacos = (int) $this->postParam('cantidad_sacos');
        $pesoKg = (float) $this->postParam('peso_kg', 0);
        $ventanaInicio = $this->postParam('ventana_inicio', '08:00');
        $ventanaFin = $this->postParam('ventana_fin', '17:00');
        $contactoNombre = trim($this->postParam('contacto_nombre'));
        $contactoTel = trim($this->postParam('contacto_tel'));

        $errors = [];
        if ($obraId <= 0) $errors[] = 'Obra no válida.';
        if ($cantidadSacos <= 0) $errors[] = 'Cantidad de sacos debe ser mayor a 0.';
        if (empty($contactoTel)) $errors[] = 'El teléfono de contacto es obligatorio.';

        $obra = $this->obraModel->findById($obraId);
        if (!$obra) $errors[] = 'Obra no encontrada.';

        $fotoFrente = $this->uploadFoto('foto_frente', $errors);
        $fotoLado = $this->uploadFoto('foto_lado', $errors);

        if (!empty($errors)) {
            $this->flashMessage('error', implode(' ', $errors));
            $this->redirect('solicitud_publica', 'nueva', ['id' => $obraId]);
            return;
        }

        $this->solicitudModel->insert([
            'cliente_id' => $obra['cliente_id'],
            'obra_id' => $obraId,
            'cantidad_sacos' => $cantidadSacos,
            'peso_kg' => $pesoKg,
            'ventana_inicio' => $ventanaInicio,
            'ventana_fin' => $ventanaFin,
            'contacto_nombre' => $contactoNombre,
            'contacto_tel' => $contactoTel,
            'foto_frente' => $fotoFrente,
            'foto_lado' => $fotoLado,
            'usuario_id' => null, // Público
            'estado' => 'PENDIENTE'
        ]);

        $this->flashMessage('success', '✅ Solicitud enviada correctamente.');
        $this->redirect('solicitud_publica', 'index');
    }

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

        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        $imageInfo = @getimagesize($_FILES[$field]['tmp_name']);
        if (!$imageInfo || !in_array($imageInfo['mime'], $allowedMimes, true)) {
            $errors[] = "La foto '$field' debe ser JPG, PNG o WEBP.";
            return '';
        }

        $ext = match ($imageInfo['mime']) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        };
        $subdir = 'solicitudes/';
        $filename = $subdir . uniqid('foto_pub_', true) . '.' . $ext;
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
