<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../functions.php';
requireLogin();

if (!verifyCsrf()) {
    jsonResponse(false, 'Invalid session token, please refresh and try again.');
}

$action = $_POST['action'] ?? '';
$validStatuses = ['measuring', 'cutting', 'stitching', 'ready', 'delivered'];

try {
    switch ($action) {
        case 'create':
        case 'update':
            $customerId = (int) ($_POST['customer_id'] ?? 0);
            $itemType   = trim($_POST['item_type'] ?? '');
            $status     = $_POST['status'] ?? 'measuring';
            $price      = (float) ($_POST['price'] ?? 0);
            $advance    = (float) ($_POST['advance_paid'] ?? 0);

            if (!$customerId || !$itemType) jsonResponse(false, 'Customer and item type are required.');
            if (!in_array($status, $validStatuses, true)) $status = 'measuring';

            $fields = [
                'customer_id'  => $customerId,
                'item_type'    => $itemType,
                'fabric'       => trim($_POST['fabric'] ?? '') ?: null,
                'due_date'     => trim($_POST['due_date'] ?? '') ?: null,
                'status'       => $status,
                'price'        => $price,
                'advance_paid' => $advance,
                'notes'        => trim($_POST['notes'] ?? '') ?: null,
            ];

            if ($action === 'create') {
                $fields['created_by'] = currentUser()['id'];
                $sql = "INSERT INTO orders (customer_id, item_type, fabric, due_date, status, price, advance_paid, notes, created_by)
                        VALUES (:customer_id, :item_type, :fabric, :due_date, :status, :price, :advance_paid, :notes, :created_by)";
                db()->prepare($sql)->execute($fields);
                jsonResponse(true, 'Order created.');
            } else {
                $id = (int) ($_POST['id'] ?? 0);
                if (!$id) jsonResponse(false, 'Missing order id.');
                $fields['id'] = $id;
                $sql = "UPDATE orders SET customer_id=:customer_id, item_type=:item_type, fabric=:fabric, due_date=:due_date,
                        status=:status, price=:price, advance_paid=:advance_paid, notes=:notes WHERE id=:id";
                db()->prepare($sql)->execute($fields);
                jsonResponse(true, 'Order updated.');
            }
            break;

        case 'delete':
            if (!isAdmin()) jsonResponse(false, 'Only admins can delete orders.');
            $id = (int) ($_POST['id'] ?? 0);
            if (!$id) jsonResponse(false, 'Missing order id.');
            db()->prepare("DELETE FROM orders WHERE id = ?")->execute([$id]);
            jsonResponse(true, 'Order deleted.');
            break;

        default:
            jsonResponse(false, 'Unknown action.');
    }
} catch (Exception $e) {
    jsonResponse(false, 'Error: ' . $e->getMessage());
}
