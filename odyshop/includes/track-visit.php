<?php
/**
 * Sledování návštěvnosti
 * Zaznamenává návštěvy do JSON souboru
 */

function trackVisit() {
    $data_file = dirname(dirname(__FILE__)) . '/data/visits.json';
    
    // Načti existující data
    $visits = [];
    if (file_exists($data_file)) {
        $json = file_get_contents($data_file);
        $visits = json_decode($json, true) ?? [];
    }
    
    // Získej informace o návštěvě
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
    $page = $_SERVER['REQUEST_URI'] ?? '/';
    $referer = $_SERVER['HTTP_REFERER'] ?? '';
    $date = date('Y-m-d');
    $time = date('H:i:s');
    $hour = (int)date('H');
    
    // Detekce zařízení
    $device = 'desktop';
    if (preg_match('/Mobile|Android|iPhone|iPad/i', $user_agent)) {
        $device = 'mobile';
    } elseif (preg_match('/Tablet|iPad/i', $user_agent)) {
        $device = 'tablet';
    }
    
    // Detekce prohlížeče
    $browser = 'other';
    if (strpos($user_agent, 'Chrome') !== false) $browser = 'chrome';
    elseif (strpos($user_agent, 'Firefox') !== false) $browser = 'firefox';
    elseif (strpos($user_agent, 'Safari') !== false) $browser = 'safari';
    elseif (strpos($user_agent, 'Edge') !== false) $browser = 'edge';
    elseif (strpos($user_agent, 'Opera') !== false) $browser = 'opera';
    
    // Geolokace IP - získej zemi a město (cachované)
    $country = 'Neznámá';
    $country_code = 'XX';
    $city = '';
    
    // Zkus získat zemi a město z API (pouze pro nové unikátní IP)
    if (!isset($visits[$date]['unique_ips']) || !in_array($ip, $visits[$date]['unique_ips'])) {
        // Použij ip-api.com (bezplatné, max 45 req/min)
        $geo_url = "http://ip-api.com/json/{$ip}?fields=status,country,countryCode,city&lang=cs";
        $context = stream_context_create(['http' => ['timeout' => 2]]);
        $geo_response = @file_get_contents($geo_url, false, $context);
        
        if ($geo_response) {
            $geo_data = json_decode($geo_response, true);
            if ($geo_data && $geo_data['status'] === 'success') {
                $country = $geo_data['country'] ?? 'Neznámá';
                $country_code = $geo_data['countryCode'] ?? 'XX';
                $city = $geo_data['city'] ?? '';
            }
        }
    }
    
    // Inicializuj strukturu pro dnešek
    if (!isset($visits[$date])) {
        $visits[$date] = [
            'total' => 0,
            'unique_ips' => [],
            'pages' => [],
            'devices' => ['desktop' => 0, 'mobile' => 0, 'tablet' => 0],
            'browsers' => [],
            'hours' => array_fill(0, 24, 0),
            'referers' => [],
            'countries' => [],
            'cities' => []
        ];
    }
    
    // Zpětná kompatibilita - přidej countries a cities pokud neexistuje
    if (!isset($visits[$date]['countries'])) {
        $visits[$date]['countries'] = [];
    }
    if (!isset($visits[$date]['cities'])) {
        $visits[$date]['cities'] = [];
    }
    
    // Zaznamenej návštěvu
    $visits[$date]['total']++;
    $visits[$date]['hours'][$hour]++;
    
    // Je to nový unikátní návštěvník?
    $is_new_visitor = !in_array($ip, $visits[$date]['unique_ips']);
    
    // Unikátní IP
    if ($is_new_visitor) {
        $visits[$date]['unique_ips'][] = $ip;
        
        // Země (pouze pro nové unikátní návštěvníky)
        if ($country !== 'Neznámá') {
            $country_key = $country_code . '|' . $country;
            if (!isset($visits[$date]['countries'][$country_key])) {
                $visits[$date]['countries'][$country_key] = 0;
            }
            $visits[$date]['countries'][$country_key]++;
        }
        
        // Město (pouze pro nové unikátní návštěvníky)
        if (!empty($city)) {
            $city_key = $country_code . '|' . $city;
            if (!isset($visits[$date]['cities'][$city_key])) {
                $visits[$date]['cities'][$city_key] = 0;
            }
            $visits[$date]['cities'][$city_key]++;
        }
        
        // Zařízení (pouze unikátní)
        $visits[$date]['devices'][$device]++;
        
        // Prohlížeče (pouze unikátní)
        if (!isset($visits[$date]['browsers'][$browser])) {
            $visits[$date]['browsers'][$browser] = 0;
        }
        $visits[$date]['browsers'][$browser]++;
        
        // Referer (pouze unikátní)
        if (!empty($referer) && strpos($referer, $_SERVER['HTTP_HOST'] ?? '') === false) {
            $referer_host = parse_url($referer, PHP_URL_HOST) ?? $referer;
            if (!isset($visits[$date]['referers'][$referer_host])) {
                $visits[$date]['referers'][$referer_host] = 0;
            }
            $visits[$date]['referers'][$referer_host]++;
        }
    }
    
    // Stránky (všechna zobrazení)
    if (!isset($visits[$date]['pages'][$page])) {
        $visits[$date]['pages'][$page] = 0;
    }
    $visits[$date]['pages'][$page]++;
    
    // Uchovávej pouze posledních 90 dní
    $cutoff = date('Y-m-d', strtotime('-90 days'));
    foreach (array_keys($visits) as $day) {
        if ($day < $cutoff) {
            unset($visits[$day]);
        }
    }
    
    // Ulož data
    file_put_contents($data_file, json_encode($visits, JSON_PRETTY_PRINT));
}

// Nevolej pro admin stránky a API
$uri = $_SERVER['REQUEST_URI'] ?? '';
if (strpos($uri, '/admin') === false && strpos($uri, '/api') === false) {
    trackVisit();
}
