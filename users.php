<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';
requireAdmin();

$users = db()->query("SELECT id, username, email, full_name, role, status, created_at FROM users ORDER BY created_at DESC")->fetchAll();

require_once __DIR__ . '/includes/layout_header.php';
?>
<div class="atelier-topbar">
    <div>
        <h2>Users</h2>
        <p>Manage who can access the studio dashboard.</p>
    </div>
    <button class="btn-atelier" onclick="openUserModal()"><i class="fas fa-plus"></i> Add User</button>
</div>

<div class="panel">
    <div class="panel-body p-0">
        <?php if (!$users): ?>
        <div class="empty-state"><i class="fas fa-user-lock"></i><p>No users found.</p></div>
        <?php else: ?>
        <table class="atelier-table">
            <thead><tr><th>Name</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th></th></tr></thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($u['full_name'] ?? $u['username']) ?></strong></td>
                    <td class="text-dim"><?= htmlspecialchars($u['username']) ?></td>
                    <td class="text-dim"><?= htmlspecialchars($u['email']) ?></td>
                    <td><span class="stitch-tag <?= $u['role'] === 'admin' ? 'stitch-tag-pin' : 'stitch-tag-thread' ?>"><?= ucfirst($u['role']) ?></span></td>
                    <td><span class="stitch-tag <?= $u['status'] ? 'stitch-tag-ready' : 'stitch-tag-delivered' ?>"><?= $u['status'] ? 'Active' : 'Inactive' ?></span></td>
                    <td>
                        <button class="btn-icon-atelier" onclick='openUserModal(<?= json_encode($u) ?>)' title="Edit"><i class="fas fa-pen"></i></button>
                        <?php if ($u['id'] != currentUser()['id']): ?>
                        <button class="btn-icon-atelier" onclick="deleteUser(<?= $u['id'] ?>)" title="Delete"><i class="fas fa-trash"></i></button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:14px;border:none;">
            <div class="modal-header" style="border-bottom:1px solid var(--border);">
                <h5 class="modal-title font-display" id="userModalTitle">Add User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="userForm">
                <div class="modal-body">
                    <input type="hidden" name="id" id="u_id">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" id="u_full_name" class="form-control">
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" id="u_username" class="form-control" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" id="u_email" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password <span id="u_pwd_hint" class="text-dim fs-13"></span></label>
                        <input type="password" name="password" id="u_password" class="form-control" placeholder="Min 6 characters">
                    </div>
                    <div class="row">
                        <div class="col-6 mb-1">
                            <label class="form-label">Role</label>
                            <select name="role" id="u_role" class="form-select">
                                <option value="viewer">Viewer</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="col-6 mb-1">
                            <label class="form-label">Status</label>
                            <select name="status" id="u_status" class="form-select">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid var(--border);">
                    <button type="button" class="btn-atelier-outline" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-atelier" id="u_submit">Save User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const userModal = new bootstrap.Modal(document.getElementById('userModal'));

function openUserModal(u = null) {
    document.getElementById('userForm').reset();
    document.getElementById('userModalTitle').textContent = u ? 'Edit User' : 'Add User';
    document.getElementById('u_submit').textContent = u ? 'Update User' : 'Save User';
    document.getElementById('u_pwd_hint').textContent = u ? '(leave blank to keep current)' : '';
    document.getElementById('u_id').value = u ? u.id : '';
    document.getElementById('u_full_name').value = u ? (u.full_name || '') : '';
    document.getElementById('u_username').value = u ? u.username : '';
    document.getElementById('u_email').value = u ? u.email : '';
    document.getElementById('u_role').value = u ? u.role : 'viewer';
    document.getElementById('u_status').value = u ? u.status : 1;
    userModal.show();
}

document.getElementById('userForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const data = formData(e.target);
    data.action = data.id ? 'update' : 'create';
    const res = await apiPost(SITE_URL + '/ajax/users.php', data);
    showToast(res.message, res.success ? 'success' : 'error');
    if (res.success) { userModal.hide(); reloadPage(); }
});

async function deleteUser(id) {
    if (!confirmAction('Delete this user? This cannot be undone.')) return;
    const res = await apiPost(SITE_URL + '/ajax/users.php', { action: 'delete', id });
    showToast(res.message, res.success ? 'success' : 'error');
    if (res.success) reloadPage();
}
</script>

<?php require_once __DIR__ . '/includes/layout_footer.php'; ?>
