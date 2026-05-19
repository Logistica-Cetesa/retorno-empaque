<?php
// ============================================================
// app/controllers/AuthController.php
// ============================================================

class AuthController extends Controller
{
    private Usuario $userModel;

    public function __construct()
    {
        $this->userModel = new Usuario();
    }

    public function index(): void
    {
        $this->login();
    }

    public function login(): void
    {
        if (Auth::isLoggedIn()) {
            Auth::redirectToDashboard();
        }
        $error = $_SESSION['login_error'] ?? null;
        unset($_SESSION['login_error']);
        $this->render('auth/login', ['error' => $error]);
    }

    public function processLogin(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('auth', 'login');
        }

        $this->validateCsrf();

        $email = trim($this->postParam('email'));
        $password = $this->postParam('password');

        if (empty($email) || empty($password)) {
            $_SESSION['login_error'] = 'Por favor ingrese email y contraseña.';
            $this->redirect('auth', 'login');
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !$this->userModel->verifyPassword($password, $user['password_hash'])) {
            $_SESSION['login_error'] = 'Email o contraseña incorrectos.';
            $this->redirect('auth', 'login');
        }

        if (!$user['activo']) {
            $_SESSION['login_error'] = 'Tu cuenta está desactivada. Contacta al administrador.';
            $this->redirect('auth', 'login');
        }

        Auth::login($user);

        // Force password change if flagged (e.g. after recovery email)
        if (!empty($user['must_change_password'])) {
            $_SESSION['force_password_change'] = true;
            header('Location: ' . APP_URL . '?module=profile&action=index');
            exit;
        }

        Auth::redirectToDashboard();
    }

    public function logout(): void
    {
        Auth::logout();
        $this->redirect('auth', 'login');
    }

    public function forgotPassword(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('auth', 'login');
        }

        $this->validateCsrf();

        $email = strtolower(trim($this->postParam('recovery_email')));
        if (empty($email)) {
            $_SESSION['login_error'] = 'El correo electrónico es obligatorio para recuperar la contraseña.';
            $this->redirect('auth', 'login');
        }

        $user = $this->userModel->findByEmail($email);

        // Si el usuario existe y está activo, procedemos
        if ($user && $user['activo']) {
            // Generar una contraseña temporal segura de 8 caracteres
            $newPassword = bin2hex(random_bytes(4));

            // Hashear y actualizar + marcar cambio obligatorio
            $hash = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]);
            $this->userModel->update($user['id'], [
                'password_hash' => $hash,
                'must_change_password' => 1,
            ]);

            // Enviar correo
            Mailer::sendPasswordRecovery($user['email'], $user['nombre'], $newPassword);
        }

        // Siempre mostramos un mensaje genérico de error falso/éxito para evitar enumeración de usuarios
        // Pero como es un app interno, usaremos un flash message claro para el usuario válido.
        // Para usar Toast en login que no tiene layout, usamos el login_error o podemos meter un login_success.
        $_SESSION['login_error'] = '✅ Si el correo existe en nuestro sistema, hemos enviado una nueva contraseña temporal.';

        $this->redirect('auth', 'login');
    }
}
