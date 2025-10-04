<?php

declare(strict_types=1);

/**
 * HomeController
 * 
 * Handles home/dashboard page
 */
class HomeController extends Controller
{
    /**
     * Show home/dashboard
     * 
     * GET /
     */
    public function index(): void
    {
        // Require authentication
        $this->requireAuth();

        // Get user data from session
        $userData = [
            'id' => $_SESSION['user_id'] ?? null,
            'name' => $_SESSION['user_name'] ?? '',
            'last_name' => $_SESSION['user_last_name'] ?? '',
            'email' => $_SESSION['user_email'] ?? '',
            'role' => $_SESSION['user_role'] ?? ''
        ];

        // Render dashboard view
        $this->view('home/index', [
            'title' => 'Dashboard',
            'user' => $userData
        ]);
    }
}

