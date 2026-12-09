<?php
session_start();

/**
 * Zpracování přidání nového vozidla
 * Odenthal Autobazar
 */

// Kontrola přihlášení
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../admin-login.php');
    exit;
}

// Kontrola POST requestu
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: add-car.php');
    exit;
}

// Vytvoř images složku pokud neexistuje
$images_dir = dirname(dirname(__FILE__)) . '/images/cars';
if (!is_dir($images_dir)) {
    mkdir($images_dir, 0755, true);
}

// Zpracuj nahraté obrázky
$image_paths = [];
if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
    foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
        if (empty($tmp_name)) continue;
        
        $file_name = $_FILES['images']['name'][$key];
        $file_type = $_FILES['images']['type'][$key];
        $file_size = $_FILES['images']['size'][$key];
        
        // Validace
        if (!in_array($file_type, ['image/jpeg', 'image/png'])) {
            continue; // Přeskoči nevalidní formáty
        }
        
        if ($file_size > 50000000) {
            continue; // Přeskoči příliš velké soubory (> 50MB)
        }
        
        // Generuj bezpečný název
        $extension = $file_type === 'image/jpeg' ? 'jpg' : 'png';
        $unique_name = time() . '_' . $key . '.' . $extension;
        $file_path = $images_dir . '/' . $unique_name;
        
        // Ulož soubor
        if (move_uploaded_file($tmp_name, $file_path)) {
            $image_paths[] = 'images/cars/' . $unique_name;
        }
    }
}

// Použij první obrázek jako hlavní, nebo placeholder
$main_image = !empty($image_paths) ? $image_paths[0] : 'images/placeholder.jpg';

// Načti JSON soubor
$json_file = dirname(dirname(__FILE__)) . '/data/cars.json';
$cars = [];

if (file_exists($json_file)) {
    $json = file_get_contents($json_file);
    $cars = json_decode($json, true) ?? [];
}

// Zjisti největší ID
$max_id = 0;
foreach ($cars as $car) {
    if ($car['id'] > $max_id) {
        $max_id = $car['id'];
    }
}

// Zpracuj akční cenu
$cena = (int)($_POST['cena'] ?? 0);
$cena_akce = null;
$akce_aktivni = false;
if (isset($_POST['akce_aktivni']) && isset($_POST['cena_akce']) && $_POST['cena_akce'] !== '') {
    $cena_akce = (int)$_POST['cena_akce'];
    $akce_aktivni = true;
}

// Vytvoř nové vozidlo
$new_car = [
    'id' => $max_id + 1,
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
    'images' => $image_paths,
    'created_at' => date('Y-m-d H:i:s')
];

// Přidej nové vozidlo
$cars[] = $new_car;

// Ulož zpět do JSON
if (@file_put_contents($json_file, json_encode($cars, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
    $_SESSION['success_message'] = 'Vozidlo bylo úspěšně přidáno!';
    header('Location: manage-cars.php');
    exit;
} else {
    $_SESSION['error_message'] = 'Chyba při ukládání vozidla!';
    header('Location: add-car.php');
    exit;
}
?>

