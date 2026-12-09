<?php
/**
 * Zpracování požadavku na prohlídku vozidla
 */

session_start();

// Kontrola POST requestu
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../vozovka.php');
    exit;
}

// Validace dat
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$car_id = trim($_POST['car_id'] ?? '');
$message = trim($_POST['message'] ?? '');

// Validace
$errors = [];

if (empty($name) || strlen($name) < 2) {
    $errors[] = 'Jméno je povinné a musí mít alespoň 2 znaky.';
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Zadejte platný email.';
}

if (empty($phone) || strlen($phone) < 6) {
    $errors[] = 'Zadejte platné telefonní číslo.';
}

if (empty($car_id)) {
    $errors[] = 'Vozidlo není vybrané.';
}

// Pokud jsou chyby, ulož je a vrať na stránku prohlídky
if (!empty($errors)) {
    $_SESSION['preview_errors'] = $errors;
    header('Location: ../prohlidka.php?id=' . urlencode($car_id));
    exit;
}

// Uložení do JSON logu
$log_file = dirname(__FILE__) . '/../data/preview-log.json';
$log_entry = [
    'id' => uniqid(),
    'timestamp' => date('Y-m-d H:i:s'),
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'car_id' => (int)$car_id,
    'message' => $message,
    'ip' => $_SERVER['REMOTE_ADDR'] ?? 'Unknown',
    'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown',
    'status' => 'pending'
];

// Přečti existující logy
$logs = [];
if (file_exists($log_file)) {
    $json = file_get_contents($log_file);
    $logs = json_decode($json, true) ?? [];
}

// Přidej nový záznam
$logs[] = $log_entry;

// Ulož zpět do JSON
if (!is_dir(dirname($log_file))) {
    mkdir(dirname($log_file), 0755, true);
}
file_put_contents($log_file, json_encode($logs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// Nastav success zprávu a přesměruj na vozovku
$_SESSION['preview_message'] = 'Váš požadavek na prohlídku byl úspěšně přijat! Brzy se vám ozveme na kontaktní číslo.';

header('Location: ../vozovka.php');
exit;
?>
