<?php

declare(strict_types=1);

/**
 * Application Routes Definition
 *
 * Format: $router->add(method, route, controller, action)
 *
 * Available methods: GET, POST, PUT, DELETE
 * Dynamic parameters: {id}, {slug}, etc.
 *
 * Controller paths support modular structure:
 * - 'Home/HomeController' loads from app/Controllers/Home/HomeController.php
 * - 'Auth/LoginController' loads from app/Controllers/Auth/LoginController.php
 */

// Home routes
$router->get('', 'Home/HomeController', 'index');
$router->get('/', 'Home/HomeController', 'index');

// Authentication routes
$router->get('/login', 'Auth/LoginController', 'show');
$router->post('/login', 'Auth/LoginController', 'process');
$router->get('/logout', 'Auth/LogoutController', 'process');

