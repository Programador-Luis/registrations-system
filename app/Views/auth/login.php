<div class="auth-card login-card">
    <div class="auth-header">
        <h1>Sistema de Inscripciones</h1>
        <p>Inicia sesión para continuar</p>
    </div>

    <?php require_once APP_PATH . '/Views/components/alerts.php'; ?>

    <form id="loginForm" class="login-form" method="POST" action="<?= url('/login') ?>">
        <div class="form-group" id="emailGroup">
            <label for="email" class="form-label">Correo Electrónico</label>
            <input
                type="email"
                id="email"
                name="email"
                class="form-input"
                placeholder="ejemplo@correo.com"
                value="<?= htmlspecialchars($_SESSION['old_input']['email'] ?? '') ?>"
                required
            >
            <div class="error-message" id="emailError"></div>
        </div>

        <div class="form-group" id="passwordGroup">
            <label for="password" class="form-label">Contraseña</label>
            <input
                type="password"
                id="password"
                name="password"
                class="form-input"
                placeholder="••••••••"
                required
            >
            <div class="error-message" id="passwordError"></div>
        </div>

        <button type="submit" class="btn btn-primary btn-block" id="submitBtn">
            Iniciar Sesión
        </button>

        <div class="auth-loading" id="loading">
            Iniciando sesión...
        </div>
    </form>
</div>

<?php unset($_SESSION['old_input']); ?>

