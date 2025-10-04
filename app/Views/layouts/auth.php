<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Autenticación' ?> - <?= APP_NAME ?></title>
    
    <!-- Core CSS -->
    <link rel="stylesheet" href="<?= asset('css/core/reset.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/core/variables.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/core/utilities.css') ?>">
    
    <!-- Component CSS -->
    <link rel="stylesheet" href="<?= asset('css/components/buttons.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/components/forms.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/components/alerts.css') ?>">
    
    <!-- Layout CSS -->
    <link rel="stylesheet" href="<?= asset('css/layouts/auth.css') ?>">
    
    <!-- Page specific CSS -->
    <?php if (isset($pageStyles)): ?>
        <?php foreach ($pageStyles as $style): ?>
            <link rel="stylesheet" href="<?= asset("css/pages/{$style}.css") ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body class="auth-body">
    <div class="auth-container">
        <?= $content ?? '' ?>
    </div>
    
    <!-- Core JS -->
    <script type="module" src="<?= asset('js/core/api.js') ?>"></script>
    <script type="module" src="<?= asset('js/components/Alert.js') ?>"></script>
    
    <!-- Page specific JS -->
    <?php if (isset($pageScripts)): ?>
        <?php foreach ($pageScripts as $script): ?>
            <script type="module" src="<?= asset("js/modules/{$script}.js") ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>

