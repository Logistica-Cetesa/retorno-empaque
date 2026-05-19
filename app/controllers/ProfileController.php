<?php
// ============================================================
// app/controllers/ProfileController.php
// ============================================================

class ProfileController extends Controller
{
    private Usuario $userModel;

    public function __construct()
    {
        Auth::requireLogin();
        $this->userModel = new Usuario();
    }

    public function index(): void
    {
        $user = $this->userModel->findOne('id = ?', [Auth::userId()]);
        $this->render('profile/perfil', ['user' => $user]);
    }

    // ── Save name & photo ─────────────────────────────────────
    public function saveProfile(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('profile', 'index');
        }
        $this->validateCsrf();

        $id = Auth::userId();
        $nombre = trim($this->postParam('nombre'));

        if (empty($nombre)) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'El nombre no puede estar vacío.'];
            $this->redirect('profile', 'index');
        }

        $data = ['nombre' => $nombre];

        // Handle photo upload
        if (!empty($_FILES['foto']['tmp_name'])) {
            $allowed = ['image/jpeg', 'image/png', 'image/webp'];
            $ftype = mime_content_type($_FILES['foto']['tmp_name']);

            if (!in_array($ftype, $allowed)) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Solo se permiten imágenes JPG, PNG o WEBP.'];
                $this->redirect('profile', 'index');
            }

            $maxBytes = UPLOAD_MAX_MB * 1024 * 1024;
            if ($_FILES['foto']['size'] > $maxBytes) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'La imagen supera el límite de ' . UPLOAD_MAX_MB . ' MB.'];
                $this->redirect('profile', 'index');
            }

            $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $filename = 'perfil_' . $id . '_' . time() . '.' . strtolower($ext);
            $dest = UPLOAD_DIR . 'perfiles/' . $filename;

            if (!is_dir(UPLOAD_DIR . 'perfiles')) {
                mkdir(UPLOAD_DIR . 'perfiles', 0755, true);
            }

            if (move_uploaded_file($_FILES['foto']['tmp_name'], $dest)) {
                // Delete old photo
                $old = $this->userModel->findOne('id = ?', [$id]);
                if (!empty($old['foto'])) {
                    $oldPath = UPLOAD_DIR . 'perfiles/' . $old['foto'];
                    if (file_exists($oldPath)) {
                        unlink($oldPath);
                    }
                }
                $data['foto'] = $filename;
            }
        }

        $this->userModel->updateProfile($id, $data);

        // Refresh session name
        $_SESSION['user_nombre'] = $nombre;
        if (isset($data['foto'])) {
            $_SESSION['user_foto'] = $data['foto'];
        }

        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Perfil actualizado correctamente.'];
        $this->redirect('profile', 'index');
    }

    // ── Change password ───────────────────────────────────────
    public function changePassword(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('profile', 'index');
        }
        $this->validateCsrf();

        $id = Auth::userId();
        $current = $this->postParam('current_password');
        $new = $this->postParam('new_password');
        $confirm = $this->postParam('confirm_password');

        $user = $this->userModel->findOne('id = ?', [$id]);

        if (!$this->userModel->verifyPassword($current, $user['password_hash'])) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'La contraseña actual es incorrecta.'];
            $this->redirect('profile', 'index');
        }

        if (strlen($new) < 6) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'La nueva contraseña debe tener al menos 6 caracteres.'];
            $this->redirect('profile', 'index');
        }

        if ($new !== $confirm) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Las contraseñas nuevas no coinciden.'];
            $this->redirect('profile', 'index');
        }

        $this->userModel->updatePassword($id, $new);

        // Clear the forced-change flag in DB and session
        $this->userModel->update($id, ['must_change_password' => 0]);
        unset($_SESSION['force_password_change']);

        $_SESSION['flash'] = ['type' => 'success', 'msg' => '¡Contraseña actualizada correctamente! Ya puedes usar GAIA libremente.'];
        Auth::redirectToDashboard();
    }
}
