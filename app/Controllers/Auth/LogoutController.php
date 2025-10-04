<?php

declare(strict_types=1);

/**
 * LogoutController
 * 
 * Handles user logout functionality
 * Single Responsibility: Logout operations only
 */
class LogoutController extends Controller
{
    /**
     * Process logout
     * 
     * GET /logout
     */
    public function process(): void
    {
        // Destroy session
        session_unset();
        session_destroy();

        // Start new session for flash messages
        session_start();
        $_SESSION['success'] = 'Has cerrado sesión correctamente';

        $this->redirect('/login');
    }
}

