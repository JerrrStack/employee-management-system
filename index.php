<?php
require_once './config/database.php';
include './views/layouts/header.php';

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);
?>

<div class="page-center">
    <div class="container">
        <h1 class="page-title">Login</h1>

        <?php if (!empty($errors)): ?>
            <div class="form-alert">
                <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="controllers/AuthController.php" method="post">
            <div class="form-group">
                <input type="text" name="email" placeholder="Email"
                    value="<?= htmlspecialchars($old['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <div class="password-wrap">
                    <input type="password" name="password" id="login-password" placeholder="Password">
                    <button type="button" class="password-toggle" aria-label="Show password" title="Show password">
                        <span class="password-toggle-icon" aria-hidden="true">&#128065;</span>
                    </button>
                </div>
            </div>
            <button type="submit">Login</button>
        </form>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>
