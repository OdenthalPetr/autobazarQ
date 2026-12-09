<?php
/**
 * API - Filtrování vozů (JSON verze)
 * Odenthal Autobazar
 */

header('Content-Type: application/json; charset=utf-8');

require_once '../includes/json-helper.php';

// Kontrola metody (musí být POST nebo GET)
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    die(json_encode(['error' => 'Metoda není povolena']));
}

// Přečtení dat (POST nebo GET)
$input = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
} else {
    $input = $_GET;
}

try {
    // Načti všechna auta
    $cars = getCarsFromJSON();
    
    // Aplikuj filtry
    $filters = [];
    if (!empty($input['price_min'])) $filters['price_min'] = (int)$input['price_min'];
    if (!empty($input['price_max'])) $filters['price_max'] = (int)$input['price_max'];
    if (!empty($input['rok_od'])) $filters['rok_od'] = (int)$input['rok_od'];
    if (!empty($input['rok_do'])) $filters['rok_do'] = (int)$input['rok_do'];
    if (!empty($input['km_min'])) $filters['km_min'] = (int)$input['km_min'];
    if (!empty($input['km_max'])) $filters['km_max'] = (int)$input['km_max'];
    if (!empty($input['palivo'])) $filters['palivo'] = is_array($input['palivo']) ? $input['palivo'] : [$input['palivo']];
    if (!empty($input['prevodovka'])) $filters['prevodovka'] = is_array($input['prevodovka']) ? $input['prevodovka'] : [$input['prevodovka']];
    if (!empty($input['s_zarukou'])) $filters['s_zarukou'] = true;
    if (!empty($input['s_financovani'])) $filters['s_financovani'] = true;
    
    $cars = filterCars($cars, $filters);
    
    // Řazení
    if (!empty($input['sort'])) {
        sortCars($cars, $input['sort']);
    }
    
    // Stránkování
    $page = !empty($input['page']) ? (int)$input['page'] : 1;
    $per_page = !empty($input['per_page']) ? (int)$input['per_page'] : 12;
    $offset = ($page - 1) * $per_page;
    
    $total_cars = count($cars);
    $cars_page = array_slice($cars, $offset, $per_page);
    $total_pages = ceil($total_cars / $per_page);
    
    // Odpověď
    echo json_encode([
        'success' => true,
        'cars' => $cars_page,
        'total' => $total_cars,
        'pages' => $total_pages,
        'current_page' => $page,
        'per_page' => $per_page
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Chyba serveru: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}

?>
