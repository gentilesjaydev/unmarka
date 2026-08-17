<?php
require_once __DIR__ . '/../core/session.php';
require_once __DIR__ . '/../core/auth.php';
require_once __DIR__ . '/../core/database.php';

requireAdmin();
$db = db();

// Pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage = 20;
$offset = ($page - 1) * $perPage;

$search = $_GET['search'] ?? '';
$where = "";
$params = [];

if ($search) {
    $where = "WHERE name LIKE ? OR email LIKE ?";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$stmt = $db->prepare("SELECT COUNT(*) FROM users $where");
$stmt->execute($params);
$total = $stmt->fetchColumn();
$totalPages = ceil($total / $perPage);

$sql = "
    SELECT u.*, p.name as plan_name 
    FROM users u 
    LEFT JOIN plans p ON u.plan_id = p.id 
    $where 
    ORDER BY u.created_at DESC 
    LIMIT ? OFFSET ?
";

// Add limits to params
$stmt = $db->prepare($sql);
$i = 1;
foreach($params as $param) {
    $stmt->bindValue($i++, $param);
}
$stmt->bindValue($i++, $perPage, PDO::PARAM_INT);
$stmt->bindValue($i, $offset, PDO::PARAM_INT);
$stmt->execute();
$users = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Manage Users</h2>
            <p class="text-muted mb-0">View and manage platform users.</p>
        </div>
        <a href="<?= APP_URL ?>/admin/index" class="btn btn-outline-secondary px-4 fw-bold">Back to Dashboard</a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <div class="card-header bg-white p-4 border-bottom d-flex justify-content-between align-items-center">
            <form method="GET" class="d-flex gap-2 w-50">
                <input type="text" name="search" class="form-control" placeholder="Search by name or email..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn btn-primary fw-bold">Search</button>
                <?php if($search): ?>
                    <a href="?" class="btn btn-light border">Clear</a>
                <?php endif; ?>
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>User</th>
                            <th>Role</th>
                            <th>Stripe Plan</th>
                            <th>Effective Plan</th>
                            <th>Registered</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($users as $u): ?>
                        <tr>
                            <td class="ps-4 text-muted">#<?= $u['id'] ?></td>
                            <td>
                                <div class="fw-medium text-dark"><?= htmlspecialchars($u['name']) ?></div>
                                <div class="small text-muted"><?= htmlspecialchars($u['email']) ?></div>
                            </td>
                            <td>
                                <?php if($u['role'] === 'admin'): ?>
                                    <span class="badge bg-danger rounded-pill">Admin</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary rounded-pill">User</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border"><?= htmlspecialchars($u['plan_name']) ?></span>
                            </td>
                            <td>
                                <?php 
                                    if ($u['role'] === 'admin') {
                                        echo '<span class="badge bg-primary rounded-pill"><i class="bi bi-star-fill me-1"></i>Premium (Admin)</span>';
                                    } elseif ($u['manual_premium'] == 1) {
                                        echo '<span class="badge bg-info text-dark rounded-pill"><i class="bi bi-gift-fill me-1"></i>Premium (Granted)</span>';
                                    } else {
                                        echo '<span class="text-muted">Same as Stripe</span>';
                                    }
                                ?>
                            </td>
                            <td class="text-muted small"><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
                            <td class="text-end pe-4">
                                <a href="<?= APP_URL ?>/admin/user-details.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-primary fw-bold">Manage</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if(count($users) === 0): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">No users found.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
