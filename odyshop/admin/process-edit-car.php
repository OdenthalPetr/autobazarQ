<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../admin-login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: manage-cars.php');
    exit;
}

require_once dirname(dirname(__FILE__)) . '/includes/json-helper.php';

$car_id = (int)($_POST['car_id'] ?? 0);
if ($car_id <= 0) {
    header('Location: manage-cars.php');
    exit;
}

// Načti vozidla
$json_file = dirname(dirname(__FILE__)) . '/data/cars.json';
$cars = getCarsFromJSON();

// Najdi vozidlo
$car_index = null;
foreach ($cars as $index => $car) {
    if ($car['id'] == $car_id) {
        $car_index = $index;
        break;
    }
}

if ($car_index === null) {
    $_SESSION['error_message'] = 'Vozidlo nenalezeno!';
    header('Location: manage-cars.php');
    exit;
}

// Zpracuj existující obrázky (pořadí, smazané)
$existing_images = json_decode($_POST['existing_images'] ?? '[]', true) ?: [];

// Zpracuj nové obrázky
$images_dir = dirname(dirname(__FILE__)) . '/images/cars';
if (!is_dir($images_dir)) {
    mkdir($images_dir, 0755, true);
}

$new_image_paths = [];
if (isset($_FILES['new_images']) && !empty($_FILES['new_images']['name'][0])) {
    foreach ($_FILES['new_images']['tmp_name'] as $key => $tmp_name) {
        if (empty($tmp_name)) continue;
        
        $file_type = $_FILES['new_images']['type'][$key];
        $file_size = $_FILES['new_images']['size'][$key];
        
        if (!in_array($file_type, ['image/jpeg', 'image/png', 'image/webp'])) continue;
        if ($file_size > 50000000) continue;
        
        $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $extension = $extensions[$file_type] ?? 'jpg';
        $unique_name = time() . '_' . $key . '_' . uniqid() . '.' . $extension;
        $file_path = $images_dir . '/' . $unique_name;
        
        if (move_uploaded_file($tmp_name, $file_path)) {
            $new_image_paths[] = 'images/cars/' . $unique_name;
        }
    }
}

// Sloučit existující a nové obrázky
$all_images = array_merge($existing_images, $new_image_paths);
$main_image = !empty($all_images) ? $all_images[0] : 'images/placeholder.jpg';

// Zpracuj akční cenu
$cena = (int)($_POST['cena'] ?? 0);
$cena_akce = null;
$akce_aktivni = false;
if (isset($_POST['akce_aktivni']) && isset($_POST['cena_akce']) && $_POST['cena_akce'] !== '') {
    $cena_akce = (int)$_POST['cena_akce'];
    $akce_aktivni = true;
}

// Aktualizuj vozidlo
$cars[$car_index] = [
    'id' => $car_id,
    'marka' => trim($_POST['marka'] ?? ''),
    'model' => trim($_POST['model'] ?? ''),
    'rok' => (int)($_POST['rok'] ?? 0),
    'cena' => $cena,
    'cena_akce' => $cena_akce,
    'akce_aktivni' => $akce_aktivni,
    'vin' => trim($_POST['vin'] ?? ''),
    'spz' => trim($_POST['spz'] ?? ''),
    'palivo' => trim($_POST['palivo'] ?? ''),
    'objem_motoru' => (int)($_POST['objem_motoru'] ?? 0),
    'vykkon_kw' => (int)($_POST['vykkon_kw'] ?? 0),
    'vykkon_k' => (int)($_POST['vykkon_k'] ?? 0),
    'najete_km' => (int)($_POST['najete_km'] ?? 0),
    'prevodovka' => trim($_POST['prevodovka'] ?? ''),
    'pohon' => trim($_POST['pohon'] ?? ''),
    'barva' => trim($_POST['barva'] ?? ''),
    'karoserie' => trim($_POST['karoserie'] ?? ''),
    'popis' => trim($_POST['popis'] ?? ''),
    's_zarukou' => isset($_POST['s_zarukou']),
    'financovani_dostupne' => isset($_POST['financovani_dostupne']),
    'bez_upravy' => isset($_POST['bez_upravy']),
    'featured' => isset($_POST['featured']),
    'service_records' => trim($_POST['service_records'] ?? ''),
    'image_path' => $main_image,
    'images' => $all_images,
    'created_at' => $cars[$car_index]['created_at'] ?? date('Y-m-d H:i:s'),
    'updated_at' => date('Y-m-d H:i:s')
];

// Ulož
if (@file_put_contents($json_file, json_encode($cars, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
    $_SESSION['success_message'] = 'Vozidlo bylo úspěšně aktualizováno!';
    header('Location: manage-cars.php');
    exit;
} else {
    $_SESSION['error_message'] = 'Chyba při ukládání!';
    header('Location: edit-car.php?id=' . $car_id);
    exit;
}
?>
