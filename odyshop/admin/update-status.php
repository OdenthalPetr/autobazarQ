<?php
session_start();

/**
 * API pro aktualizaci statusu položek v komunikaci
 */

if (!isset($_SESSION['admin_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Neautorizováno']);
    exit;
}

header('Content-Type: application/json');

$type = $_POST['type'] ?? '';
$index = isset($_POST['index']) ? (int)$_POST['index'] : -1;
$status = $_POST['status'] ?? '';
$admin_name = $_SESSION['admin_name'] ?? 'Admin';

$valid_types = ['contacts', 'bookings', 'previews', 'inquiries'];
$valid_statuses = ['new', 'in_progress', 'resolved'];

if (!in_array($type, $valid_types) || !in_array($status, $valid_statuses) || $index < 0) {
    echo json_encode(['error' => 'Neplatné parametry']);
    exit;
}

// Mapování typů na soubory
$files = [
    'contacts' => dirname(dirname(__FILE__)) . '/data/contact-log.json',
    'bookings' => dirname(dirname(__FILE__)) . '/data/booking-log.json',
    'previews' => dirname(dirname(__FILE__)) . '/data/preview-log.json',
    'inquiries' => dirname(dirname(__FILE__)) . '/data/inquiries-log.json'
];

$file = $files[$type];

// Načti data
$data = [];
if (file_exists($file)) {
    $data = json_decode(file_get_contents($file), true) ?? [];
}

if (!isset($data[$index])) {
    echo json_encode(['error' => 'Položka nenalezena']);
    exit;
}

// Aktualizuj status
$data[$index]['status'] = $status;
$data[$index]['assigned_admin'] = ($status === 'new') ? null : $admin_name;
$data[$index]['status_updated'] = date('Y-m-d H:i:s');

// Ulož
file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo json_encode([
    'success' => true,
    'status' => $status,
    'admin' => $data[$index]['assigned_admin'],
    'updated' => $data[$index]['status_updated']
]);
