<?php

declare(strict_types=1);

/**
 * Router - Sistema de enrutamiento
 * 
 * Maneja las rutas de la aplicación y despacha las peticiones
 * a los controladores correspondientes
 */
class Router
{
    private array $routes = [];
    private array $params = [];

    /**
     * Agregar una ruta GET
     */
    public function get(string $path, string $controller, string $action): void
    {
        $this->add('GET', $path, $controller, $action);
    }

    /**
     * Agregar una ruta POST
     */
    public function post(string $path, string $controller, string $action): void
    {
        $this->add('POST', $path, $controller, $action);
    }

    /**
     * Agregar una ruta PUT
     */
    public function put(string $path, string $controller, string $action): void
    {
        $this->add('PUT', $path, $controller, $action);
    }

    /**
     * Agregar una ruta DELETE
     */
    public function delete(string $path, string $controller, string $action): void
    {
        $this->add('DELETE', $path, $controller, $action);
    }

    /**
     * Agregar una ruta al router
     */
    public function add(string $method, string $path, string $controller, string $action): void
    {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $path,
            'controller' => $controller,
            'action' => $action
        ];
    }

    /**
     * Despachar la petición a la ruta correspondiente
     */
    public function dispatch(string $url): void
    {
        // Limpiar la URL
        $url = $this->cleanUrl($url);
        
        // Obtener el método HTTP
        $method = $_SERVER['REQUEST_METHOD'];

        // Buscar la ruta que coincida
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            // Convertir la ruta en una expresión regular
            $pattern = $this->convertToRegex($route['path']);

            // Verificar si la URL coincide con el patrón
            if (preg_match($pattern, $url, $matches)) {
                // Extraer los parámetros de la URL
                array_shift($matches); // Remover el primer elemento (la URL completa)
                $this->params = $matches;

                // Llamar al controlador y acción
                $this->callController($route['controller'], $route['action']);
                return;
            }
        }

        // Si no se encuentra la ruta, mostrar error 404
        $this->notFound();
    }

    /**
     * Limpiar la URL
     */
    private function cleanUrl(string $url): string
    {
        // Si la URL está vacía, devolver cadena vacía
        if (empty($url)) {
            return '';
        }

        // Remover query string
        $cleanUrl = strtok($url, '?');

        // Si strtok devuelve false, usar la URL original
        if ($cleanUrl === false) {
            $cleanUrl = $url;
        }

        // Remover slashes al inicio y final
        $cleanUrl = trim($cleanUrl, '/');

        return $cleanUrl;
    }

    /**
     * Convertir la ruta en una expresión regular
     */
    private function convertToRegex(string $path): string
    {
        // Limpiar la ruta
        $path = trim($path, '/');
        
        // Reemplazar parámetros dinámicos {param} por expresiones regulares
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([a-zA-Z0-9_-]+)', $path);
        
        // Agregar delimitadores y anclas
        return '#^' . $pattern . '$#';
    }

    /**
     * Call controller and execute action
     * Supports both flat structure (HomeController) and modular structure (Auth/LoginController)
     */
    private function callController(string $controllerName, string $action): void
    {
        // Extract class name from path (e.g., "Auth/LoginController" -> "LoginController")
        $className = basename(str_replace('\\', '/', $controllerName));

        // Build controller file path
        $controllerFile = APP_PATH . '/Controllers/' . $controllerName . '.php';

        // Check if file exists
        if (!file_exists($controllerFile)) {
            die("Error: Controller file '$controllerName' does not exist at '$controllerFile'");
        }

        // Include controller file
        require_once $controllerFile;

        // Check if class exists
        if (!class_exists($className)) {
            die("Error: Controller class '$className' does not exist");
        }

        // Create controller instance
        $controller = new $className();

        // Check if method exists
        if (!method_exists($controller, $action)) {
            die("Error: Method '$action' does not exist in controller '$className'");
        }

        // Call method with parameters
        call_user_func_array([$controller, $action], $this->params);
    }

    /**
     * Mostrar página de error 404
     */
    private function notFound(): void
    {
        http_response_code(404);
        
        // Verificar si existe una vista personalizada de 404
        $notFoundView = APP_PATH . '/Views/errors/404.php';
        
        if (file_exists($notFoundView)) {
            require_once $notFoundView;
        } else {
            echo '<h1>404 - Página no encontrada</h1>';
            echo '<p>La página que buscas no existe.</p>';
        }
        
        exit();
    }

    /**
     * Obtener los parámetros de la ruta
     */
    public function getParams(): array
    {
        return $this->params;
    }
}

