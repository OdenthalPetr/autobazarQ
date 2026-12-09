<?php
/**
 * JSON Data Helper Functions
 * Odenthal Autobazar
 */

/**
 * Načte auta ze JSON souboru
 */
function getCarsFromJSON($filters = []) {
    $jsonPath = dirname(dirname(__FILE__)) . '/data/cars.json';
    
    if (!file_exists($jsonPath)) {
        return [];
    }
    
    $json = file_get_contents($jsonPath);
    $cars = json_decode($json, true);
    
    if (!$cars) {
        return [];
    }
    
    // Aplikuj filtry
    if (!empty($filters)) {
        $cars = filterCars($cars, $filters);
    }
    
    return $cars;
}

/**
 * Filtruje auta podle kritérií
 */
function filterCars($cars, $filters) {
    return array_filter($cars, function($car) use ($filters) {
        // Cena
        if (!empty($filters['price_min']) && $car['cena'] < $filters['price_min']) {
            return false;
        }
        if (!empty($filters['price_max']) && $car['cena'] > $filters['price_max']) {
            return false;
        }
        
        // Rok
        if (!empty($filters['rok_od']) && $car['rok'] < $filters['rok_od']) {
            return false;
        }
        if (!empty($filters['rok_do']) && $car['rok'] > $filters['rok_do']) {
            return false;
        }
        
        // KM
        if (!empty($filters['km_min']) && $car['najete_km'] < $filters['km_min']) {
            return false;
        }
        if (!empty($filters['km_max']) && $car['najete_km'] > $filters['km_max']) {
            return false;
        }
        
        // Palivo
        if (!empty($filters['palivo']) && !in_array($car['palivo'], (array)$filters['palivo'])) {
            return false;
        }
        
        // Převodovka
        if (!empty($filters['prevodovka']) && !in_array($car['prevodovka'], (array)$filters['prevodovka'])) {
            return false;
        }
        
        // Záruka
        if (!empty($filters['s_zarukou']) && !$car['s_zarukou']) {
            return false;
        }
        
        // Financování
        if (!empty($filters['s_financovani']) && !$car['financovani_dostupne']) {
            return false;
        }
        
        return true;
    });
}

/**
 * Seřadí auta
 */
function sortCars(&$cars, $sort = 'newest') {
    usort($cars, function($a, $b) use ($sort) {
        switch ($sort) {
            case 'price_asc':
                return $a['cena'] - $b['cena'];
            case 'price_desc':
                return $b['cena'] - $a['cena'];
            case 'km_asc':
                return $a['najete_km'] - $b['najete_km'];
            case 'year_desc':
                return $b['rok'] - $a['rok'];
            default: // newest
                return 0;
        }
    });
}

/**
 * Načte jedno auto podle ID
 */
function getCarById($id) {
    $cars = getCarsFromJSON();
    foreach ($cars as $car) {
        if ($car['id'] == $id) {
            return $car;
        }
    }
    return null;
}

/**
 * Načte doporučená auta
 */
function getFeaturedCars() {
    $cars = getCarsFromJSON();
    return array_filter($cars, function($car) {
        return $car['featured'] === true;
    });
}

?>
