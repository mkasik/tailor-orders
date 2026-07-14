<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../functions.php';
requireAdmin();

if (!verifyCsrf()) {
    jsonResponse(false, 'Invalid session token, please refresh and try again.');
}

$action = $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'create':
            $fullName = trim($_POST['full_name'] ?? '');
            $username = trim($_POST['username'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $role     = in_array($_POST['role'] ?? '', ['admin', 'viewer'], true) ? $_POST['role'] : 'viewer';
            $status   = (int) ($_POST['status'] ?? 1);

            if (!$username || !$email || !$password) jsonResponse(false, 'Username, email and password are required.');
            if (strlen($password) < 6) jsonResponse(false, 'Password must be at least 6 characters.');
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) jsonResponse(false, 'Invalid email address.');

            $dup = db()->prepare("SELECT id FROM users WHERE username=? OR email=?");
            $dup->execute([$username, $email]);
            if ($dup->fetch()) jsonResponse(false, 'Username or email already exists.');

            $hash = password_hash($password, PASSWORD_DEFAULT);
            db()->prepare("INSERT INTO users (full_name, username, email, password, role, status) VALUES (?,?,?,?,?,?)")
                ->execute([$fullName, $username, $email, $hash, $role, $status]);
            jsonResponse(true, 'User created.');
            break;

        case 'update':
            $id       = (int) ($_POST['id'] ?? 0);
            $fullName = trim($_POST['full_name'] ?? '');
            $username = trim($_POST['username'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $role     = in_array($_POST['role'] ?? '', ['admin', 'viewer'], true) ? $_POST['role'] : 'viewer';
            $status   = (int) ($_POST['status'] ?? 1);

            if (!$id || !$username || !$email) jsonResponse(false, 'Missing required fields.');
            if ($password && strlen($password) < 6) jsonResponse(false, 'Password must be at least 6 characters.');

            $dup = db()->prepare("SELECT id FROM users WHERE (username=? OR email=?) AND id != ?");
            $dup->execute([$username, $email, $id]);
            if ($dup->fetch()) jsonResponse(false, 'Username or email already taken by another user.');

            if ($password) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                db()->prepare("UPDATE users SET full_name=?, username=?, email=?, password=?, role=?, status=? WHERE id=?")
                    ->execute([$fullName, $username, $email, $hash, $role, $status, $id]);
            } else {
                db()->prepare("UPDATE users SET full_name=?, username=?, email=?, role=?, status=? WHERE id=?")
                    ->execute([$fullName, $username, $email, $role, $status, $id]);
            }
            jsonResponse(true, 'User updated.');
            break;

        case 'delete':
            $id = (int) ($_POST['id'] ?? 0);
            if (!$id) jsonResponse(false, 'Invalid id.');
            if ($id === currentUser()['id']) jsonResponse(false, 'Cannot delete your own account.');
            db()->prepare("DELETE FROM users WHERE id=?")->execute([$id]);
            jsonResponse(true, 'User deleted.');
            break;

        default:
            jsonResponse(false, 'Unknown action.');
    }
} catch (Exception $e) {
    jsonResponse(false, 'Error: ' . $e->getMessage());
}
