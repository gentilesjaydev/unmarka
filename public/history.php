<?php
require_once __DIR__ . '/../core/session.php';
require_once __DIR__ . '/../core/auth.php';
require_once __DIR__ . '/../core/database.php';

requireLogin();
$user = getCurrentUser();

// Pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage = 10;
$offset = ($page - 1) * $perPage;

$db = db();

// Total count
$stmt = $db->prepare("SELECT COUNT(*) FROM processing_history WHERE user_id = ?");
$stmt->execute([$user['id']]);
$totalCount = $stmt->fetchColumn();
$totalPages = ceil($totalCount / $perPage);

// Fetch records
$stmt = $db->prepare("SELECT * FROM processing_history WHERE user_id = ? ORDER BY created_at DESC LIMIT ? OFFSET ?");
$stmt->bindValue(1, $user['id'], PDO::PARAM_INT);
$stmt->bindValue(2, $perPage, PDO::PARAM_INT);
$stmt->bindValue(3, $offset, PDO::PARAM_INT);
$stmt->execute();
$history = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Processing History</h2>
            <p class="text-muted mb-0">View and download your previously processed images.</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <?php if (count($history) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Date & Time</th>
                                <th>Original File</th>
                                <th>Size</th>
                                <th>Method</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($history as $item): ?>
                            <tr>
                                <td class="ps-4 text-muted">
                                    <div class="fw-medium text-dark"><?= date('M j, Y', strtotime($item['created_at'])) ?></div>
                                    <small><?= date('g:i A', strtotime($item['created_at'])) ?></small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-image text-muted me-3 fs-4"></i>
                                        <span class="fw-medium"><?= htmlspecialchars($item['original_filename']) ?></span>
                                    </div>
                                </td>
                                <td class="text-muted"><?= round($item['file_size'] / 1024, 1) ?> KB</td>
                                <td class="text-muted text-capitalize"><?= htmlspecialchars($item['processing_method']) ?></td>
                                <td>
                                    <?php if($item['status'] === 'success'): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">Success</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3">Failed</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <?php if($item['status'] === 'success'): ?>
                                        <a href="<?= APP_URL ?>/storage/results/<?= $item['result_filename'] ?>" class="btn btn-sm btn-primary shadow-sm" download="unmarka_<?= htmlspecialchars($item['original_filename']) ?>">
                                            <i class="bi bi-download me-1"></i> Download
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-light border" disabled>Failed</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <?php if ($totalPages > 1): ?>
                <div class="p-3 bg-light border-top d-flex justify-content-center">
                    <nav>
                        <ul class="pagination mb-0">
                            <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                                <a class="page-link" href="?page=<?= $page - 1 ?>">Previous</a>
                            </li>
                            <?php for($i = 1; $i <= $totalPages; $i++): ?>
                                <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>
                            <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                                <a class="page-link" href="?page=<?= $page + 1 ?>">Next</a>
                            </li>
                        </ul>
                    </nav>
                </div>
                <?php endif; ?>
                
            <?php else: ?>
                <div class="text-center p-5 my-5">
                    <div class="text-muted mb-4"><i class="bi bi-clock-history display-1"></i></div>
                    <h4 class="fw-bold">No history found</h4>
                    <p class="text-muted mb-4">You haven't processed any images yet.</p>
                    <a href="<?= APP_URL ?>/public/editor" class="btn btn-primary fw-bold px-4">Start Cleaning Images</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
