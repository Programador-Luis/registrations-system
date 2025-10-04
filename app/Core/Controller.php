<?php

declare(strict_types=1);

/**
 * Controller - Clase base para todos los controladores
 * 
 * Proporciona métodos comunes para todos los controladores
 */
class Controller
{
    /**
     * Cargar un modelo
     */
    protected function model(string $modelName): object
    {
        $modelFile = APP_PATH . '/Models/' . $modelName . '.php';

        if (!file_exists($modelFile)) {
            die("Error: El modelo '$modelName' no existe en '$modelFile'");
        }

        require_once $modelFile;

        if (!class_exists($modelName)) {
            die("Error: La clase del modelo '$modelName' no existe");
        }

        return new $modelName();
    }

    /**
     * Cargar una vista
     */
    protected function view(string $viewName, array $data = []): void
    {
        $viewFile = APP_PATH . '/Views/' . $viewName . '.php';

        if (!file_exists($viewFile)) {
            die("Error: La vista '$viewName' no existe en '$viewFile'");
        }

        // Extraer los datos para que estén disponibles en la vista
        extract($data);

        // Incluir la vista
        require_once $viewFile;
    }

    /**
     * Cargar una vista con layout
     */
    protected function viewWithLayout(string $viewName, string $layoutName, array $data = []): void
    {
        $viewFile = APP_PATH . '/Views/' . $viewName . '.php';
        $layoutFile = APP_PATH . '/Views/' . $layoutName . '.php';

        if (!file_exists($viewFile)) {
            die("Error: La vista '$viewName' no existe en '$viewFile'");
        }

        if (!file_exists($layoutFile)) {
            die("Error: El layout '$layoutName' no existe en '$layoutFile'");
        }

        // Extraer los datos para que estén disponibles en la vista
        extract($data);

        // Capturar el contenido de la vista
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        // Incluir el layout con el contenido
        require $layoutFile;
    }

    /**
     * Redirigir a una URL
     */
    protected function redirect(string $url): void
    {
        redirect($url);
    }

    /**
     * Responder con JSON
     */
    protected function json(array $data, int $statusCode = 200): void
    {
        jsonResponse($data, $statusCode);
    }

    /**
     * Verificar si la petición es AJAX
     */
    protected function isAjax(): bool
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    /**
     * Verificar si la petición es POST
     */
    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    /**
     * Verificar si la petición es GET
     */
    protected function isGet(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'GET';
    }

    /**
     * Obtener datos del POST
     */
    protected function post(string $key = null, $default = null)
    {
        if ($key === null) {
            return $_POST;
        }

        return $_POST[$key] ?? $default;
    }

    /**
     * Obtener datos del GET
     */
    protected function get(string $key = null, $default = null)
    {
        if ($key === null) {
            return $_GET;
        }

        return $_GET[$key] ?? $default;
    }

    /**
     * Obtener datos JSON del body
     */
    protected function getJsonInput(): array
    {
        return getJsonInput();
    }

    /**
     * Verificar autenticación
     */
    protected function requireAuth(): void
    {
        if (!estaAutenticado()) {
            $this->redirect('/login');
        }

        try {
            verificarSesion();
        } catch (Exception $e) {
            $this->redirect('/login');
        }
    }

    /**
     * Require specific role(s) to access
     *
     * @param array $allowedRoles Array of allowed roles (e.g., ['admin', 'operator'])
     * @return void
     */
    protected function requireRole(array $allowedRoles): void
    {
        // First ensure user is authenticated
        $this->requireAuth();

        // Get user role from session
        $userRole = $_SESSION['user_role'] ?? null;

        if (!$userRole || !in_array($userRole, $allowedRoles)) {
            // User doesn't have required role
            if ($this->isAjax()) {
                $this->json([
                    'ok' => false,
                    'message' => 'No tienes permisos para acceder a este recurso'
                ], 403);
            } else {
                // Redirect to home or show 403 page
                http_response_code(403);
                die('Acceso denegado: No tienes permisos para acceder a este recurso');
            }
        }
    }

    /**
     * Validar datos
     */
    protected function validate(array $data, array $rules): array
    {
        return validar($data, $rules);
    }
}

