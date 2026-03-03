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
        Auth::redirectToDashboard();
    }

    public function logout(): void
    {
        Auth::logout();
        $this->redirect('auth', 'login');
    }
}
