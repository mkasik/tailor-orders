<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';
requireLogin();

$customers = db()->query("SELECT id, name FROM customers ORDER BY name ASC")->fetchAll();

$statusFilter = $_GET['status'] ?? '';
$sql = "SELECT o.*, c.name AS customer_name FROM orders o JOIN customers c ON c.id = o.customer_id";
$params = [];
if ($statusFilter) {
    $sql .= " WHERE o.status = ?";
    $params[] = $statusFilter;
}
$sql .= " ORDER BY o.due_date IS NULL, o.due_date ASC, o.id DESC";
$stmt = db()->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

require_once __DIR__ . '/includes/layout_header.php';
?>
<div class="atelier-topbar">
    <div>
        <h2>Orders</h2>
        <p>Track each garment from measuring to delivery.</p>
    </div>
    <button class="btn-atelier" data-bs-toggle="modal" data-bs-target="#orderModal" onclick="openOrderModal()">
        <i class="fas fa-plus"></i> New Order
    </button>
</div>

<div class="panel">
    <div class="panel-head">
        <h3>All Orders</h3>
        <div>
            <a href="?" class="btn-atelier-outline btn-atelier-sm <?= !$statusFilter ? 'active' : '' ?>">All</a>
            <a href="?status=measuring" class="btn-atelier-outline btn-atelier-sm">Measuring</a>
            <a href="?status=cutting" class="btn-atelier-outline btn-atelier-sm">Cutting</a>
            <a href="?status=stitching" class="btn-atelier-outline btn-atelier-sm">Stitching</a>
            <a href="?status=ready" class="btn-atelier-outline btn-atelier-sm">Ready</a>
            <a href="?status=delivered" class="btn-atelier-outline btn-atelier-sm">Delivered</a>
        </div>
    </div>
    <div class="panel-body p-0">
        <?php if (!$orders): ?>
        <div class="empty-state"><i class="fas fa-tape"></i><p>No orders found.</p></div>
        <?php else: ?>
        <table class="atelier-table">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Item</th>
                    <th>Due</th>
                    <th>Status</th>
                    <th>Price</th>
                    <th>Payment</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($o['customer_name']) ?></strong></td>
                    <td><?= htmlspecialchars($o['item_type']) ?><br><span class="text-dim fs-13"><?= htmlspecialchars($o['fabric'] ?? '') ?></span></td>
                    <td><?= formatDate($o['due_date']) ?></td>
                    <td><?= orderStatusTag($o['status']) ?></td>
                    <td><?= formatMoney($o['price']) ?></td>
                    <td><?= paymentTag($o['price'], $o['advance_paid']) ?></td>
                    <td>
                        <button class="btn-icon-atelier" onclick='openOrderModal(<?= json_encode($o) ?>)' title="Edit"><i class="fas fa-pen"></i></button>
                        <?php if (isAdmin()): ?>
                        <button class="btn-icon-atelier" onclick="deleteOrder(<?= $o['id'] ?>)" title="Delete"><i class="fas fa-trash"></i></button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="orderModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:14px;border:none;">
            <div class="modal-header" style="border-bottom:1px solid var(--border);">
                <h5 class="modal-title font-display" id="orderModalTitle">New Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="orderForm">
                <div class="modal-body">
                    <input type="hidden" name="id" id="o_id">
                    <div class="mb-3">
                        <label class="form-label">Customer</label>
                        <select name="customer_id" id="o_customer_id" class="form-select" required>
                            <option value="">Select customer…</option>
                            <?php foreach ($customers as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Item Type</label>
                            <input type="text" name="item_type" id="o_item_type" class="form-control" placeholder="e.g. Blouse, Suit, Panjabi" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Fabric</label>
                            <input type="text" name="fabric" id="o_fabric" class="form-control">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Due Date</label>
                            <input type="date" name="due_date" id="o_due_date" class="form-control">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" id="o_status" class="form-select">
                                <option value="measuring">Measuring</option>
                                <option value="cutting">Cutting</option>
                                <option value="stitching">Stitching</option>
                                <option value="ready">Ready</option>
                                <option value="delivered">Delivered</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Price</label>
                            <input type="number" step="0.01" name="price" id="o_price" class="form-control" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Advance Paid</label>
                            <input type="number" step="0.01" name="advance_paid" id="o_advance_paid" class="form-control" value="0">
                        </div>
                    </div>
                    <div class="mb-1">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" id="o_notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid var(--border);">
                    <button type="button" class="btn-atelier-outline" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-atelier">Save Order</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const orderModal = new bootstrap.Modal(document.getElementById('orderModal'));

function openOrderModal(o = null) {
    document.getElementById('orderForm').reset();
    document.getElementById('orderModalTitle').textContent = o ? 'Edit Order' : 'New Order';
    document.getElementById('o_id').value = o ? o.id : '';
    document.getElementById('o_customer_id').value = o ? o.customer_id : '';
    document.getElementById('o_item_type').value = o ? o.item_type : '';
    document.getElementById('o_fabric').value = o ? (o.fabric || '') : '';
    document.getElementById('o_due_date').value = o ? (o.due_date || '') : '';
    document.getElementById('o_status').value = o ? o.status : 'measuring';
    document.getElementById('o_price').value = o ? o.price : '';
    document.getElementById('o_advance_paid').value = o ? o.advance_paid : 0;
    document.getElementById('o_notes').value = o ? (o.notes || '') : '';
    orderModal.show();
}

document.getElementById('orderForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const data = formData(e.target);
    data.action = data.id ? 'update' : 'create';
    const res = await apiPost(SITE_URL + '/ajax/orders.php', data);
    showToast(res.message, res.success ? 'success' : 'error');
    if (res.success) { orderModal.hide(); reloadPage(); }
});

async function deleteOrder(id) {
    if (!confirmAction('Delete this order?')) return;
    const res = await apiPost(SITE_URL + '/ajax/orders.php', { action: 'delete', id });
    showToast(res.message, res.success ? 'success' : 'error');
    if (res.success) reloadPage();
}
</script>

<?php require_once __DIR__ . '/includes/layout_footer.php'; ?>
