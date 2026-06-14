<?php
if (!isset($departments)) {
    header('Location: ../../controllers/EmployeeController.php?action=create');
    exit;
}

$errors = $errors ?? [];
$old = $old ?? [];

include __DIR__ . '/../layouts/header.php';
?>

<div class="container">
    <h1 class="page-title">Register Employee</h1>

    <?php if (!empty($errors)): ?>
        <div class="form-alert">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="EmployeeController.php?action=create" method="POST">
        <div class="form-group">
            <label>Employee No.</label>
            <input type="text" name="employee_no" placeholder="e.g. EMP004"
                value="<?= htmlspecialchars($old['employee_no'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>First Name</label>
            <input type="text" name="first_name" value="<?= htmlspecialchars($old['first_name'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="last_name" value="<?= htmlspecialchars($old['last_name'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($old['phone'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Department</label>
            <select name="department_id">
                <option value="">Select department</option>
                <?php foreach ($departments as $department): ?>
                    <option value="<?= $department['id'] ?>"
                        <?= (int) ($old['department_id'] ?? 0) === (int) $department['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($department['department_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Position</label>
            <input type="text" name="position" value="<?= htmlspecialchars($old['position'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Salary</label>
            <input type="number" name="salary" step="0.01" min="0"
                value="<?= htmlspecialchars((string) ($old['salary'] ?? 0)) ?>">
        </div>

        <div class="form-group">
            <label>Hire Date</label>
            <input type="date" name="hire_date" value="<?= htmlspecialchars($old['hire_date'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status">
                <option value="active" <?= ($old['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active</option>
                <option value="inactive" <?= ($old['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
            </select>
        </div>

        <button type="submit">Register Employee</button>
    </form>

    <a href="EmployeeController.php" class="back-link">&larr; Back to list</a>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
