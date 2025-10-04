<?php
/**
 * Alerts Component
 * Displays flash messages from session
 */
?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-error alert-dismissible">
        <span><?= htmlspecialchars($_SESSION['error']) ?></span>
        <button class="alert-close" onclick="this.parentElement.remove()">×</button>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible">
        <span><?= htmlspecialchars($_SESSION['success']) ?></span>
        <button class="alert-close" onclick="this.parentElement.remove()">×</button>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['warning'])): ?>
    <div class="alert alert-warning alert-dismissible">
        <span><?= htmlspecialchars($_SESSION['warning']) ?></span>
        <button class="alert-close" onclick="this.parentElement.remove()">×</button>
    </div>
    <?php unset($_SESSION['warning']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['info'])): ?>
    <div class="alert alert-info alert-dismissible">
        <span><?= htmlspecialchars($_SESSION['info']) ?></span>
        <button class="alert-close" onclick="this.parentElement.remove()">×</button>
    </div>
    <?php unset($_SESSION['info']); ?>
<?php endif; ?>

