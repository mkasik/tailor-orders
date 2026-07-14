<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';
requireLogin();

$pdo = db();

$monthly = $pdo->query("
    SELECT DATE_FORMAT(created_at, '%Y-%m') ym, SUM(price) revenue
    FROM orders
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
    GROUP BY ym ORDER BY ym ASC
")->fetchAll();

$labels = [];
$values = [];
foreach ($monthly as $m) {
    $labels[] = date('M Y', strtotime($m['ym'] . '-01'));
    $values[] = (float) $m['revenue'];
}

$topItems = $pdo->query("
    SELECT item_type, COUNT(*) cnt, SUM(price) total
    FROM orders GROUP BY item_type ORDER BY cnt DESC LIMIT 6
")->fetchAll();

require_once __DIR__ . '/includes/layout_header.php';
?>
<div class="atelier-topbar">
    <div>
        <h2>Reports</h2>
        <p>Revenue trends and popular garment types.</p>
    </div>
</div>

<div class="panel">
    <div class="panel-head"><h3>Order Value — Last 6 Months</h3></div>
    <div class="panel-body">
        <canvas id="revenueChart" height="90"></canvas>
    </div>
</div>

<div class="panel">
    <div class="panel-head"><h3>Popular Item Types</h3></div>
    <div class="panel-body p-0">
        <?php if (!$topItems): ?>
        <div class="empty-state"><i class="fas fa-scroll"></i><p>No orders recorded yet.</p></div>
        <?php else: ?>
        <table class="atelier-table">
            <thead><tr><th>Item Type</th><th>Orders</th><th>Total Value</th></tr></thead>
            <tbody>
                <?php foreach ($topItems as $t): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($t['item_type']) ?></strong></td>
                    <td><?= (int) $t['cnt'] ?></td>
                    <td><?= formatMoney($t['total']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.font.family = "'Lato', sans-serif";
Chart.defaults.color = '#9a8574';

new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
            label: 'Order Value',
            data: <?= json_encode($values) ?>,
            backgroundColor: '#8b2942',
            borderRadius: 6,
            maxBarThickness: 42,
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false } },
            y: { grid: { color: '#e9ddcc' }, beginAtZero: true }
        }
    }
});
</script>

<?php require_once __DIR__ . '/includes/layout_footer.php'; ?>
