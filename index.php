<?php

declare(strict_types=1);

// Iniciar sesión
session_start();

// Definir constantes de la aplicación
define('ROOT_PATH', __DIR__);
define('APP_PATH', ROOT_PATH . '/app');
define('CONFIG_PATH', ROOT_PATH . '/config');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('HELPERS_PATH', ROOT_PATH . '/helpers');

// Cargar archivos de configuración
require_once CONFIG_PATH . '/config.php';
require_once HELPERS_PATH . '/helpers.php';

// Cargar el núcleo del framework
require_once APP_PATH . '/Core/Router.php';
require_once APP_PATH . '/Core/Controller.php';
require_once APP_PATH . '/Core/Model.php';
require_once APP_PATH . '/Core/Database.php';

// Crear instancia del router
$router = new Router();

// Cargar las rutas (usa la variable $router)
require_once CONFIG_PATH . '/routes.php';

// Obtener la URL solicitada
$url = $_GET['url'] ?? '';

// Ejecutar el router
$router->dispatch($url);

