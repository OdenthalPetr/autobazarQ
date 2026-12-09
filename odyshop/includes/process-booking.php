<?php
/**
 * Zpracování rezervace servisu
 * Odenthal Autobazar
 */

session_start();

// Kontrola POST requestu
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../servis.php');
    exit;
}

// Validace dat
$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$spz = trim($_POST['spz'] ?? '');
$service_type = trim($_POST['service_type'] ?? '');
$preferred_date = trim($_POST['preferred_date'] ?? '');
$note = trim($_POST['note'] ?? '');

// Validace
$errors = [];

if (empty($name)) {
    $errors[] = 'Jméno je povinné.';
}

if (empty($phone) || !preg_match('/^[\d\s\-\+()]+$/', $phone)) {
    $errors[] = 'Zadejte platné telefonní číslo.';
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Zadejte platný email.';
}

if (empty($service_type)) {
    $errors[] = 'Vyberte typ servisu.';
}

if (empty($preferred_date)) {
    $errors[] = 'Vyberte preferovaný termín.';
} else {
    // Kontrola že datum není v minulosti
    $selected_time = strtotime($preferred_date);
    $now = time();
    if ($selected_time < $now) {
        $errors[] = 'Prosím vyberte budoucí termín.';
    }
}

// Pokud jsou chyby, vrať na servis stránku
if (!empty($errors)) {
    $_SESSION['booking_errors'] = $errors;
    header('Location: ../servis.php');
    exit;
}

// Příprava emailu
$to = 'peta.odenthal@gmail.com';
$email_subject = '[Odenthal Autobazar] Nová rezervace servisu';

$email_body = "Nová rezervace servisu:\n\n";
$email_body .= "Jméno: " . htmlspecialchars($name) . "\n";
$email_body .= "Telefon: " . htmlspecialchars($phone) . "\n";
$email_body .= "Email: " . htmlspecialchars($email) . "\n";
$email_body .= "SPZ vozidla: " . htmlspecialchars($spz) . "\n";
$email_body .= "Typ servisu: " . htmlspecialchars($service_type) . "\n";
$email_body .= "Preferovaný termín: " . htmlspecialchars($preferred_date) . "\n";
if (!empty($note)) {
    $email_body .= "Poznámka: " . htmlspecialchars($note) . "\n";
}
$email_body .= "---\n";
$email_body .= "Odesláno: " . date('d.m.Y H:i:s') . "\n";

// Email headers
$headers = "From: " . htmlspecialchars($email) . "\r\n";
$headers .= "Reply-To: " . htmlspecialchars($email) . "\r\n";
$headers .= "Content-Type: text/plain; charset=utf-8\r\n";

// Odeslání emailu
$mail_sent = @mail($to, $email_subject, $email_body, $headers);

// Uložení do JSON logu (jako záloha)
$log_file = dirname(__FILE__) . '/../data/booking-log.json';
$log_entry = [
    'timestamp' => date('Y-m-d H:i:s'),
    'name' => $name,
    'phone' => $phone,
    'email' => $email,
    'spz' => $spz,
    'service_type' => $service_type,
    'preferred_date' => $preferred_date,
    'note' => $note,
    'ip' => $_SERVER['REMOTE_ADDR'] ?? 'Unknown',
    'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'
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
@file_put_contents($log_file, json_encode($logs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// Nastav success zprávu a přesměruj
$_SESSION['booking_success'] = true;
$_SESSION['booking_message'] = 'Vaše rezervace byla úspěšně přijetá! Brzy se vám ozveme.';

header('Location: ../servis.php');
exit;
?>
