<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../functions.php';
requireLogin();

if (!verifyCsrf()) {
    jsonResponse(false, 'Invalid session token, please refresh and try again.');
}

$action = $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'create':
        case 'update':
            if (!isAdmin()) jsonResponse(false, 'Only admins can manage customers.');

            $name  = trim($_POST['name'] ?? '');
            if (!$name) jsonResponse(false, 'Customer name is required.');

            $fields = [
                'name'          => $name,
                'phone'         => trim($_POST['phone'] ?? '') ?: null,
                'address'       => trim($_POST['address'] ?? '') ?: null,
                'chest'         => $_POST['chest'] !== '' ? $_POST['chest'] : null,
                'waist'         => $_POST['waist'] !== '' ? $_POST['waist'] : null,
                'hip'           => $_POST['hip'] !== '' ? $_POST['hip'] : null,
                'shoulder'      => $_POST['shoulder'] !== '' ? $_POST['shoulder'] : null,
                'sleeve_length' => $_POST['sleeve_length'] !== '' ? $_POST['sleeve_length'] : null,
                'inseam'        => $_POST['inseam'] !== '' ? $_POST['inseam'] : null,
                'notes'         => trim($_POST['notes'] ?? '') ?: null,
            ];

            if ($action === 'create') {
                $sql = "INSERT INTO customers (name, phone, address, chest, waist, hip, shoulder, sleeve_length, inseam, notes)
                        VALUES (:name, :phone, :address, :chest, :waist, :hip, :shoulder, :sleeve_length, :inseam, :notes)";
                db()->prepare($sql)->execute($fields);
                jsonResponse(true, 'Customer added.');
            } else {
                $id = (int) ($_POST['id'] ?? 0);
                if (!$id) jsonResponse(false, 'Missing customer id.');
                $fields['id'] = $id;
                $sql = "UPDATE customers SET name=:name, phone=:phone, address=:address, chest=:chest, waist=:waist,
                        hip=:hip, shoulder=:shoulder, sleeve_length=:sleeve_length, inseam=:inseam, notes=:notes
                        WHERE id=:id";
                db()->prepare($sql)->execute($fields);
                jsonResponse(true, 'Customer updated.');
            }
            break;

        case 'delete':
            if (!isAdmin()) jsonResponse(false, 'Only admins can delete customers.');
            $id = (int) ($_POST['id'] ?? 0);
            if (!$id) jsonResponse(false, 'Missing customer id.');

            $check = db()->prepare("SELECT COUNT(*) FROM orders WHERE customer_id = ?");
            $check->execute([$id]);
            if ($check->fetchColumn() > 0) {
                jsonResponse(false, 'Cannot delete: this customer has existing orders.');
            }

            db()->prepare("DELETE FROM customers WHERE id = ?")->execute([$id]);
            jsonResponse(true, 'Customer deleted.');
            break;

        default:
            jsonResponse(false, 'Unknown action.');
    }
} catch (Exception $e) {
    jsonResponse(false, 'Error: ' . $e->getMessage());
}
