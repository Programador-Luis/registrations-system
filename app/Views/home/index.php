<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard' ?> - Sistema de Inscripciones</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: #f5f5f5;
        }
        .navbar {
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar-brand {
            font-size: 20px;
            font-weight: 600;
            color: #667eea;
        }
        .navbar-user {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .user-info {
            text-align: right;
        }
        .user-name {
            font-weight: 600;
            color: #333;
        }
        .user-role {
            font-size: 12px;
            color: #666;
            text-transform: capitalize;
        }
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .badge-admin {
            background: #667eea;
            color: white;
        }
        .badge-operator {
            background: #48bb78;
            color: white;
        }
        .btn-logout {
            padding: 8px 16px;
            background: #e74c3c;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            transition: background 0.3s;
        }
        .btn-logout:hover {
            background: #c0392b;
        }
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .welcome-card {
            background: white;
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            text-align: center;
        }
        .welcome-card h1 {
            color: #333;
            margin-bottom: 10px;
        }
        .welcome-card p {
            color: #666;
            font-size: 16px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .stat-card h3 {
            color: #666;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 10px;
        }
        .stat-card .number {
            font-size: 32px;
            font-weight: 700;
            color: #667eea;
        }
        .alert {
            padding: 15px 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">
            Sistema de Inscripciones
        </div>
        <div class="navbar-user">
            <div class="user-info">
                <div class="user-name">
                    <?= htmlspecialchars($user['name'] . ' ' . $user['last_name']) ?>
                    <span class="badge badge-<?= $user['role'] ?>">
                        <?= $user['role'] === 'admin' ? 'Administrador' : 'Operador' ?>
                    </span>
                </div>
                <div class="user-role">
                    <?= htmlspecialchars($user['email']) ?>
                </div>
            </div>
            <a href="<?= url('/logout') ?>" class="btn-logout">Cerrar Sesión</a>
        </div>
    </nav>

    <div class="container">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($_SESSION['success']) ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <div class="welcome-card">
            <h1>¡Bienvenido al Sistema de Inscripciones!</h1>
            <p>Has iniciado sesión correctamente como <strong><?= $user['role'] === 'admin' ? 'Administrador' : 'Operador' ?></strong></p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Estudiantes Registrados</h3>
                <div class="number">0</div>
            </div>
            <div class="stat-card">
                <h3>Inscripciones Activas</h3>
                <div class="number">0</div>
            </div>
            <div class="stat-card">
                <h3>Cursos Disponibles</h3>
                <div class="number">0</div>
            </div>
            <?php if ($user['role'] === 'admin'): ?>
            <div class="stat-card">
                <h3>Usuarios del Sistema</h3>
                <div class="number">1</div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

