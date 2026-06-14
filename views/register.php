<?php
require_once '../config/database.php';
include '../views/layouts/header.php';

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);
?>

<div class="page-center">
    <div class="container">
        <h1 class="page-title">Register</h1>

        <?php if (!empty($errors)): ?>
            <div class="form-alert">
                <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="../controllers/AuthController.php?action=register" method="POST">
            <div class="form-group">
                <input type="text" name="full_name" placeholder="Full name"
                    value="<?= htmlspecialchars($old['full_name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <input type="email" name="email" placeholder="Email"
                    value="<?= htmlspecialchars($old['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <input type="password" name="password" placeholder="Password">
            </div>
            <button type="submit">Register</button>
        </form>
    </div>
</div>

<?php include '../views/layouts/footer.php'; ?>
