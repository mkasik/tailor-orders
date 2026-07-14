<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';
requireLogin();

$pdo = db();

$statusCounts = $pdo->query("SELECT status, COUNT(*) c FROM orders GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
$activeOrders = array_sum(array_diff_key($statusCounts, ['delivered' => 0]));
$readyCount   = $statusCounts['ready'] ?? 0;

$revStmt = $pdo->prepare("SELECT COALESCE(SUM(advance_paid),0) FROM orders WHERE MONTH(created_at)=MONTH(CURDATE()) AND YEAR(created_at)=YEAR(CURDATE())");
$revStmt->execute();
$monthCollected = (float) $revStmt->fetchColumn();

$dueSoonStmt = $pdo->prepare("SELECT o.*, c.name AS customer_name FROM orders o JOIN customers c ON c.id=o.customer_id
    WHERE o.status != 'delivered' AND o.due_date IS NOT NULL AND o.due_date <= DATE_ADD(CURDATE(), INTERVAL 5 DAY)
    ORDER BY o.due_date ASC LIMIT 8");
$dueSoonStmt->execute();
$dueSoon = $dueSoonStmt->fetchAll();

$customerCount = (int) $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();

require_once __DIR__ . '/includes/layout_header.php';
?>
<div class="atelier-topbar">
    <div>
        <h2>Studio Overview</h2>
        <p>Welcome back, <?= htmlspecialchars(currentUser()['fullname']) ?>.</p>
    </div>
</div>

<div class="stat-row">
    <div class="stat-card accent-plum">
        <div class="stat-label">Active Orders</div>
        <div class="stat-value"><?= (int) $activeOrders ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Ready for Pickup</div>
        <div class="stat-value"><?= (int) $readyCount ?></div>
    </div>
    <div class="stat-card accent-sage">
        <div class="stat-label">Collected This Month</div>
        <div class="stat-value"><?= formatMoney($monthCollected) ?></div>
    </div>
    <div class="stat-card accent-rust">
        <div class="stat-label">Total Customers</div>
        <div class="stat-value"><?= $customerCount ?></div>
    </div>
</div>

<div class="panel">
    <div class="panel-head">
        <h3>Due Soon</h3>
        <a href="<?= SITE_URL ?>/orders.php" class="btn-atelier-outline btn-atelier-sm">View All Orders</a>
    </div>
    <div class="panel-body p-0">
        <?php if (!$dueSoon): ?>
        <div class="empty-state"><i class="fas fa-scroll"></i><p>Nothing due in the next 5 days.</p></div>
        <?php else: ?>
        <table class="atelier-table">
            <thead>
                <tr><th>Customer</th><th>Item</th><th>Due</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php foreach ($dueSoon as $o): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($o['customer_name']) ?></strong></td>
                    <td><?= htmlspecialchars($o['item_type']) ?></td>
                    <td><?= formatDate($o['due_date']) ?></td>
                    <td><?= orderStatusTag($o['status']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/layout_footer.php'; ?>
