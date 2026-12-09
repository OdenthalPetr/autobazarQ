<?php
/**
 * Zpracování kontaktního formuláře
 * Odenthal Autobazar
 */

session_start();

// Kontrola POST requestu
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../kontakt.php');
    exit;
}

// Validace dat
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$message_type = trim($_POST['message_type'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');
$agree_privacy = isset($_POST['agree_privacy']) ? true : false;

// Validace
$errors = [];

if (empty($name)) {
    $errors[] = 'Jméno je povinné.';
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Zadejte platný email.';
}

if (empty($message_type)) {
    $errors[] = 'Vyberte typ zprávy.';
}

if (empty($subject)) {
    $errors[] = 'Předmět je povinný.';
}

if (empty($message)) {
    $errors[] = 'Zpráva je povinná.';
}

if (!$agree_privacy) {
    $errors[] = 'Musíte souhlasit se zpracováním osobních údajů.';
}

// Pokud jsou chyby, vrať na kontakt stránku
if (!empty($errors)) {
    $_SESSION['contact_errors'] = $errors;
    header('Location: ../kontakt.php');
    exit;
}

// Příprava emailu
$to = 'peta.odenthal@gmail.com';
$email_subject = '[Odenthal Autobazar] ' . htmlspecialchars($subject);

$email_body = "Nová zpráva z kontaktního formuláře:\n\n";
$email_body .= "Jméno: " . htmlspecialchars($name) . "\n";
$email_body .= "Email: " . htmlspecialchars($email) . "\n";
$email_body .= "Telefon: " . htmlspecialchars($phone) . "\n";
$email_body .= "Typ zprávy: " . htmlspecialchars($message_type) . "\n";
$email_body .= "Předmět: " . htmlspecialchars($subject) . "\n";
$email_body .= "---\n";
$email_body .= htmlspecialchars($message) . "\n";
$email_body .= "---\n";
$email_body .= "Odesláno: " . date('d.m.Y H:i:s') . "\n";

// Email headers
$headers = "From: " . htmlspecialchars($email) . "\r\n";
$headers .= "Reply-To: " . htmlspecialchars($email) . "\r\n";
$headers .= "Content-Type: text/plain; charset=utf-8\r\n";

// Odeslání emailu
$mail_sent = @mail($to, $email_subject, $email_body, $headers);

// Uložení do JSON logu (jako záloha)
$log_file = dirname(__FILE__) . '/../data/contact-log.json';
$log_entry = [
    'timestamp' => date('Y-m-d H:i:s'),
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'message_type' => $message_type,
    'subject' => $subject,
    'message' => $message,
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
$_SESSION['contact_success'] = true;
$_SESSION['contact_message'] = 'Vaše zpráva byla úspěšně odeslána! Brzy se vám ozveme.';

header('Location: ../kontakt.php');
exit;
?>
