<?php

declare(strict_types=1);

/**
 * Funciones auxiliares globales
 */

/**
 * Verificar si hay una sesión activa y válida
 */
function verificarSesion(): void
{
    if (!isset($_SESSION['last_activity'])) {
        throw new Exception('Sesión no iniciada');
    }

    $inactive_time = time() - $_SESSION['last_activity'];

    if ($inactive_time > SESSION_LIFETIME) {
        session_unset();
        session_destroy();
        throw new Exception('Sesión expirada');
    }

    $_SESSION['last_activity'] = time();
}

/**
 * Verificar si el usuario está autenticado
 */
function estaAutenticado(): bool
{
    return isset($_SESSION['user_id']) && isset($_SESSION['last_activity']);
}

/**
 * Redirigir a una URL
 */
function redirect(string $url): void
{
    header("Location: " . APP_URL . $url);
    exit();
}

/**
 * Obtener la URL base de la aplicación
 */
function url(string $path = ''): string
{
    $path = ltrim($path, '/');
    return $path ? APP_URL . '/' . $path : APP_URL;
}

/**
 * Obtener la URL de un asset
 */
function asset(string $path): string
{
    return APP_URL . '/public/assets/' . ltrim($path, '/');
}

/**
 * Escapar HTML para prevenir XSS
 */
function e(string $string): string
{
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Obtener un valor de la sesión
 */
function session(string $key, $default = null)
{
    return $_SESSION[$key] ?? $default;
}

/**
 * Establecer un valor en la sesión
 */
function setSession(string $key, $value): void
{
    $_SESSION[$key] = $value;
}

/**
 * Eliminar un valor de la sesión
 */
function unsetSession(string $key): void
{
    unset($_SESSION[$key]);
}

/**
 * Obtener un mensaje flash de la sesión
 */
function flash(string $key): ?string
{
    $message = $_SESSION[$key] ?? null;
    unset($_SESSION[$key]);
    return $message;
}

/**
 * Establecer un mensaje flash en la sesión
 */
function setFlash(string $key, string $message): void
{
    $_SESSION[$key] = $message;
}

/**
 * Validar datos de entrada
 */
function validar(array $data, array $rules): array
{
    $errors = [];

    foreach ($rules as $field => $rule) {
        $rulesList = explode('|', $rule);
        
        foreach ($rulesList as $r) {
            if ($r === 'required' && empty($data[$field])) {
                $errors[$field] = "El campo $field es requerido";
            }
            
            if (str_starts_with($r, 'min:')) {
                $min = (int) substr($r, 4);
                if (strlen($data[$field] ?? '') < $min) {
                    $errors[$field] = "El campo $field debe tener al menos $min caracteres";
                }
            }
            
            if (str_starts_with($r, 'max:')) {
                $max = (int) substr($r, 4);
                if (strlen($data[$field] ?? '') > $max) {
                    $errors[$field] = "El campo $field no debe exceder $max caracteres";
                }
            }
            
            if ($r === 'email' && !filter_var($data[$field] ?? '', FILTER_VALIDATE_EMAIL)) {
                $errors[$field] = "El campo $field debe ser un email válido";
            }
        }
    }

    return $errors;
}

/**
 * Responder con JSON
 */
function jsonResponse(array $data, int $statusCode = 200): void
{
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit();
}

/**
 * Obtener datos JSON del body de la petición
 */
function getJsonInput(): array
{
    $json = file_get_contents('php://input');
    return json_decode($json, true) ?? [];
}

/**
 * Debug: imprimir y morir
 */
function dd(...$vars): void
{
    echo '<pre>';
    foreach ($vars as $var) {
        var_dump($var);
    }
    echo '</pre>';
    die();
}

/**
 * Sanitizar string
 */
function sanitize(string $string): string
{
    return trim(strip_tags($string));
}

