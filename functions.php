<?php
function formatMoney($amount) {
    return '৳' . number_format((float) $amount, 2);
}

function formatDate($date, $fmt = 'd M Y') {
    if (!$date) return '—';
    return date($fmt, strtotime($date));
}

function orderStatusTag($status) {
    $map = [
        'measuring'  => ['label' => 'Measuring',  'class' => 'stitch-tag-thread'],
        'cutting'    => ['label' => 'Cutting',    'class' => 'stitch-tag-pin'],
        'stitching'  => ['label' => 'Stitching',  'class' => 'stitch-tag-needle'],
        'ready'      => ['label' => 'Ready',      'class' => 'stitch-tag-ready'],
        'delivered'  => ['label' => 'Delivered',  'class' => 'stitch-tag-delivered'],
    ];
    $s = $map[$status] ?? ['label' => ucfirst($status), 'class' => 'stitch-tag-thread'];
    return '<span class="stitch-tag ' . $s['class'] . '">' . $s['label'] . '</span>';
}

function paymentTag($price, $advance) {
    $due = (float) $price - (float) $advance;
    if ($due <= 0) {
        return '<span class="stitch-tag stitch-tag-ready">Paid</span>';
    } elseif ($advance > 0) {
        return '<span class="stitch-tag stitch-tag-pin">Partial</span>';
    }
    return '<span class="stitch-tag stitch-tag-delivered">Unpaid</span>';
}

function jsonResponse($success, $message = '', $data = []) {
    header('Content-Type: application/json');
    echo json_encode(['success' => $success, 'message' => $message, 'data' => $data]);
    exit;
}
