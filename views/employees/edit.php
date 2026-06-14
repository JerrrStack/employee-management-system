<?php
if (!isset($departments, $employee)) {
    header('Location: ../../controllers/EmployeeController.php');
    exit;
}

$currentPage = max(1, (int) ($currentPage ?? $_GET['page'] ?? 1));
$errors = $errors ?? [];

include __DIR__ . '/../layouts/header.php';
?>

<div class="container">
    <h1 class="page-title">Edit Employee</h1>

    <?php if (!empty($errors)): ?>
        <div class="form-alert">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="EmployeeController.php?action=edit&id=<?= (int) $employee['id'] ?>" method="POST">
        <input type="hidden" name="page" value="<?= (int) $currentPage ?>">
        <div class="form-group">
            <label>First Name</label>
            <input type="text" name="first_name" value="<?= htmlspecialchars($employee['first_name']) ?>">
        </div>

        <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="last_name" value="<?= htmlspecialchars($employee['last_name']) ?>">
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($employee['email']) ?>">
        </div>

        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($employee['phone']) ?>">
        </div>

        <div class="form-group">
            <label>Department</label>
            <select name="department_id">
                <?php foreach ($departments as $department): ?>
                    <option value="<?= $department['id'] ?>"
                        <?= (int) $employee['department_id'] === (int) $department['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($department['department_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Position</label>
            <input type="text" name="position" value="<?= htmlspecialchars($employee['position']) ?>">
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status">
                <option value="active" <?= $employee['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                <option value="inactive" <?= $employee['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
            </select>
        </div>

        <button type="submit">Save Changes</button>
    </form>

    <a href="EmployeeController.php?page=<?= (int) $currentPage ?>" class="back-link">&larr; Back to list</a>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
