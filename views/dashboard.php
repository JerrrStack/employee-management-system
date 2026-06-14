<?php
if (!isset($employees)) {
    header('Location: ../controllers/EmployeeController.php');
    exit;
}

$page = max(1, (int) ($page ?? $_GET['page'] ?? 1));
$perPage = (int) ($perPage ?? 1);
$totalEmployees = (int) ($totalEmployees ?? 0);
$totalPages = max(1, (int) ($totalPages ?? 1));

include __DIR__ . '/layouts/header.php';
?>

<div class="container container-wide">
    <div class="dashboard-header">
        <h1 class="page-title">Dashboard</h1>
        <a href="EmployeeController.php?action=create" class="btn-add">+ Add Employee</a>
    </div>

    <div class="table-wrap">
        <table class="employee-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Position</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($employees)): ?>
                    <?php foreach ($employees as $employee): ?>
                        <tr>
                            <td><?= $employee['id'] ?></td>
                            <td><?= htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']) ?></td>
                            <td><?= htmlspecialchars($employee['email']) ?></td>
                            <td><?= htmlspecialchars($employee['position']) ?></td>
                            <td>
                                <span class="badge badge-<?= htmlspecialchars($employee['status']) ?>">
                                    <?= htmlspecialchars($employee['status']) ?>
                                </span>
                            </td>
                            <td class="actions">
                                <a href="EmployeeController.php?action=edit&id=<?= $employee['id'] ?>&page=<?= $page ?>" class="btn-link">Edit</a>
                                <form action="EmployeeController.php?action=delete" method="POST" class="inline-form"
                                    onsubmit="return confirm('Delete this employee?');">
                                    <input type="hidden" name="id" value="<?= $employee['id'] ?>">
                                    <input type="hidden" name="page" value="<?= $page ?>">
                                    <button type="submit" class="btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="empty">No employees found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
        <nav class="pagination">
            <?php if ($page > 1): ?>
                <a href="EmployeeController.php?page=<?= $page - 1 ?>" class="pagination-btn">&laquo; Prev</a>
            <?php else: ?>
                <span class="pagination-btn disabled">&laquo; Prev</span>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php if ($i === $page): ?>
                    <span class="pagination-btn active"><?= $i ?></span>
                <?php else: ?>
                    <a href="EmployeeController.php?page=<?= $i ?>" class="pagination-btn"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <a href="EmployeeController.php?page=<?= $page + 1 ?>" class="pagination-btn">Next &raquo;</a>
            <?php else: ?>
                <span class="pagination-btn disabled">Next &raquo;</span>
            <?php endif; ?>
        </nav>

        <p class="pagination-info">
            Showing <?= (($page - 1) * $perPage) + 1 ?>–<?= min($page * $perPage, $totalEmployees) ?> of <?= $totalEmployees ?> employees
        </p>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/layouts/footer.php'; ?>
