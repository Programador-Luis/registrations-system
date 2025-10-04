<?php

declare(strict_types=1);

/**
 * LoginController
 * 
 * Handles user login functionality
 * Single Responsibility: Login operations only
 */
class LoginController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = $this->model('User');
    }

    /**
     * Show login form
     *
     * GET /login
     */
    public function show(): void
    {
        // If already authenticated, redirect to home
        if (estaAutenticado()) {
            $this->redirect('/');
            return;
        }

        // Render login view with auth layout
        $this->viewWithLayout('auth/login', 'layouts/auth', [
            'title' => 'Iniciar Sesión',
            'pageStyles' => ['auth/login'],
            'pageScripts' => ['auth/login']
        ]);
    }

    /**
     * Process login
     * 
     * POST /login
     * Accepts: form data or JSON
     * Returns: JSON response or redirect
     */
    public function process(): void
    {
        // If already authenticated, redirect to home
        if (estaAutenticado()) {
            if ($this->isAjax()) {
                $this->json([
                    'ok' => true,
                    'message' => 'Ya has iniciado sesión',
                    'redirect' => '/'
                ]);
            } else {
                $this->redirect('/');
            }
            return;
        }

        // Get input data (JSON or form)
        $data = $this->isAjax() ? $this->getJsonInput() : $_POST;

        // Validate input
        $errors = $this->validateLoginData($data);

        if (!empty($errors)) {
            if ($this->isAjax()) {
                $this->json([
                    'ok' => false,
                    'message' => 'Datos inválidos',
                    'errors' => $errors
                ], 400);
            } else {
                // For non-AJAX, redirect back with errors (flash session)
                $_SESSION['errors'] = $errors;
                $_SESSION['old_input'] = $data;
                $this->redirect('/login');
            }
            return;
        }

        $email = trim($data['email']);
        $password = $data['password'];

        // Find user by email
        $user = $this->userModel->findByEmail($email);

        if (!$user) {
            $this->handleLoginFailure('Usuario o contraseña incorrectos');
            return;
        }

        // Check if user is active
        if ($user['status'] !== 'active') {
            $this->handleLoginFailure('Tu cuenta está inactiva. Contacta al administrador', 403);
            return;
        }

        // Verify password
        if (!$this->userModel->verifyPassword($password, $user['password'])) {
            $this->handleLoginFailure('Usuario o contraseña incorrectos');
            return;
        }

        // Login successful - create session
        $this->createUserSession($user);

        // Update last login timestamp
        $this->userModel->updateLastLogin((int)$user['id']);

        // Respond
        if ($this->isAjax()) {
            $this->json([
                'ok' => true,
                'message' => 'Inicio de sesión exitoso',
                'user' => [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'last_name' => $user['last_name'],
                    'email' => $user['email'],
                    'role' => $user['role']
                ],
                'redirect' => '/'
            ]);
        } else {
            $_SESSION['success'] = 'Bienvenido, ' . $user['name'];
            $this->redirect('/');
        }
    }

    /**
     * Validate login data
     * 
     * @param array $data
     * @return array Errors array
     */
    private function validateLoginData(array $data): array
    {
        $errors = [];

        // Email validation
        if (empty($data['email'])) {
            $errors['email'] = 'El correo electrónico es requerido';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'El correo electrónico no es válido';
        } elseif (strlen($data['email']) > 150) {
            $errors['email'] = 'El correo electrónico es demasiado largo';
        }

        // Password validation
        if (empty($data['password'])) {
            $errors['password'] = 'La contraseña es requerida';
        } elseif (strlen($data['password']) < 8) {
            $errors['password'] = 'La contraseña debe tener al menos 8 caracteres';
        }

        return $errors;
    }

    /**
     * Create user session after successful login
     * 
     * @param array $user
     * @return void
     */
    private function createUserSession(array $user): void
    {
        // Regenerate session ID for security
        session_regenerate_id(true);

        // Set session data
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_last_name'] = $user['last_name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['last_activity'] = time();
    }

    /**
     * Handle login failure
     * 
     * @param string $message
     * @param int $statusCode
     * @return void
     */
    private function handleLoginFailure(string $message, int $statusCode = 401): void
    {
        if ($this->isAjax()) {
            $this->json([
                'ok' => false,
                'message' => $message
            ], $statusCode);
        } else {
            $_SESSION['error'] = $message;
            $this->redirect('/login');
        }
    }
}

