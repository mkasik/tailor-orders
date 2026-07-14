<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';
requireLogin();

$customers = db()->query("SELECT * FROM customers ORDER BY name ASC")->fetchAll();

require_once __DIR__ . '/includes/layout_header.php';
?>
<div class="atelier-topbar">
    <div>
        <h2>Customers</h2>
        <p>Client profiles with saved body measurements.</p>
    </div>
    <?php if (isAdmin()): ?>
    <button class="btn-atelier" data-bs-toggle="modal" data-bs-target="#customerModal" onclick="openCustomerModal()">
        <i class="fas fa-plus"></i> New Customer
    </button>
    <?php endif; ?>
</div>

<div class="panel">
    <div class="panel-body p-0">
        <?php if (!$customers): ?>
        <div class="empty-state"><i class="fas fa-user-friends"></i><p>No customers yet. Add your first client to save their measurements.</p></div>
        <?php else: ?>
        <table class="atelier-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Chest / Waist / Hip</th>
                    <th>Shoulder / Sleeve / Inseam</th>
                    <?php if (isAdmin()): ?><th></th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($customers as $c): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($c['name']) ?></strong><br><span class="text-dim fs-13"><?= htmlspecialchars($c['address'] ?? '') ?></span></td>
                    <td><?= htmlspecialchars($c['phone'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($c['chest'] ?? '—') ?> / <?= htmlspecialchars($c['waist'] ?? '—') ?> / <?= htmlspecialchars($c['hip'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($c['shoulder'] ?? '—') ?> / <?= htmlspecialchars($c['sleeve_length'] ?? '—') ?> / <?= htmlspecialchars($c['inseam'] ?? '—') ?></td>
                    <?php if (isAdmin()): ?>
                    <td>
                        <button class="btn-icon-atelier" onclick='openCustomerModal(<?= json_encode($c) ?>)' title="Edit"><i class="fas fa-pen"></i></button>
                        <button class="btn-icon-atelier" onclick="deleteCustomer(<?= $c['id'] ?>)" title="Delete"><i class="fas fa-trash"></i></button>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="customerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:14px;border:none;">
            <div class="modal-header" style="border-bottom:1px solid var(--border);">
                <h5 class="modal-title font-display" id="customerModalTitle">New Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="customerForm">
                <div class="modal-body">
                    <input type="hidden" name="id" id="c_id">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" id="c_name" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" id="c_phone" class="form-control">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" id="c_address" class="form-control">
                        </div>
                    </div>
                    <label class="form-label">Measurements (inches)</label>
                    <div class="measure-grid mb-2">
                        <div><label class="form-label">Chest</label><input type="number" step="0.1" name="chest" id="c_chest" class="form-control"></div>
                        <div><label class="form-label">Waist</label><input type="number" step="0.1" name="waist" id="c_waist" class="form-control"></div>
                        <div><label class="form-label">Hip</label><input type="number" step="0.1" name="hip" id="c_hip" class="form-control"></div>
                        <div><label class="form-label">Shoulder</label><input type="number" step="0.1" name="shoulder" id="c_shoulder" class="form-control"></div>
                        <div><label class="form-label">Sleeve</label><input type="number" step="0.1" name="sleeve_length" id="c_sleeve_length" class="form-control"></div>
                        <div><label class="form-label">Inseam</label><input type="number" step="0.1" name="inseam" id="c_inseam" class="form-control"></div>
                    </div>
                    <div class="mb-1">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" id="c_notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid var(--border);">
                    <button type="button" class="btn-atelier-outline" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-atelier">Save Customer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const customerModal = new bootstrap.Modal(document.getElementById('customerModal'));

function openCustomerModal(c = null) {
    document.getElementById('customerForm').reset();
    document.getElementById('customerModalTitle').textContent = c ? 'Edit Customer' : 'New Customer';
    ['id','name','phone','address','chest','waist','hip','shoulder','sleeve_length','inseam','notes'].forEach(f => {
        document.getElementById('c_' + f).value = c && c[f] !== null ? c[f] : '';
    });
    customerModal.show();
}

document.getElementById('customerForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const data = formData(e.target);
    data.action = data.id ? 'update' : 'create';
    const res = await apiPost(SITE_URL + '/ajax/customers.php', data);
    showToast(res.message, res.success ? 'success' : 'error');
    if (res.success) { customerModal.hide(); reloadPage(); }
});

async function deleteCustomer(id) {
    if (!confirmAction('Delete this customer? Orders linked to them will remain.')) return;
    const res = await apiPost(SITE_URL + '/ajax/customers.php', { action: 'delete', id });
    showToast(res.message, res.success ? 'success' : 'error');
    if (res.success) reloadPage();
}
</script>

<?php require_once __DIR__ . '/includes/layout_footer.php'; ?>
