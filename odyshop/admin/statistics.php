<?php
session_start();

/**
 * Admin - Statistiky
 * Odenthal Autobazar
 */

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../admin-login.php');
    exit;
}

require_once dirname(dirname(__FILE__)) . '/includes/json-helper.php';

// Načti data pro sidebar
$cars = getCarsFromJSON();
$total_cars = count($cars);

$messages_file = dirname(dirname(__FILE__)) . '/data/contact-log.json';
$messages = file_exists($messages_file) ? json_decode(file_get_contents($messages_file), true) : [];
$unread_messages = count(array_filter($messages ?? [], fn($m) => empty($m['read'])));

$bookings_file = dirname(dirname(__FILE__)) . '/data/booking-log.json';
$bookings = file_exists($bookings_file) ? json_decode(file_get_contents($bookings_file), true) : [];
$pending_bookings = count(array_filter($bookings ?? [], fn($b) => empty($b['confirmed'])));

$preview_file = dirname(dirname(__FILE__)) . '/data/preview-log.json';
$previews = file_exists($preview_file) ? json_decode(file_get_contents($preview_file), true) : [];

// Načti data návštěvnosti
$data_file = dirname(dirname(__FILE__)) . '/data/visits.json';
$visits = [];
if (file_exists($data_file)) {
    $json = file_get_contents($data_file);
    $visits = json_decode($json, true) ?? [];
}

// Výpočet statistik
$today = date('Y-m-d');
$yesterday = date('Y-m-d', strtotime('-1 day'));

// Dnešní statistiky
$today_stats = $visits[$today] ?? ['total' => 0, 'unique_ips' => [], 'pages' => [], 'devices' => ['desktop' => 0, 'mobile' => 0, 'tablet' => 0], 'browsers' => [], 'hours' => array_fill(0, 24, 0)];
$today_total = $today_stats['total'] ?? 0;
$today_unique = count($today_stats['unique_ips'] ?? []);

// Včerejší statistiky
$yesterday_stats = $visits[$yesterday] ?? ['total' => 0, 'unique_ips' => []];
$yesterday_total = $yesterday_stats['total'] ?? 0;

// Týdenní statistiky
$week_total = 0;
$week_unique = [];
$week_pages = [];
$week_devices = ['desktop' => 0, 'mobile' => 0, 'tablet' => 0];
$week_browsers = [];
$week_daily = [];

$week_countries = [];
$week_cities = [];

for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $day_name = date('D', strtotime("-$i days"));
    $day_stats = $visits[$date] ?? ['total' => 0, 'unique_ips' => []];
    
    $week_daily[$day_name] = $day_stats['total'] ?? 0;
    $week_total += $day_stats['total'] ?? 0;
    $week_unique = array_merge($week_unique, $day_stats['unique_ips'] ?? []);
    
    foreach ($day_stats['pages'] ?? [] as $page => $count) {
        $week_pages[$page] = ($week_pages[$page] ?? 0) + $count;
    }
    foreach ($day_stats['devices'] ?? [] as $device => $count) {
        $week_devices[$device] = ($week_devices[$device] ?? 0) + $count;
    }
    foreach ($day_stats['browsers'] ?? [] as $browser => $count) {
        $week_browsers[$browser] = ($week_browsers[$browser] ?? 0) + $count;
    }
    foreach ($day_stats['countries'] ?? [] as $country => $count) {
        $week_countries[$country] = ($week_countries[$country] ?? 0) + $count;
    }
    foreach ($day_stats['cities'] ?? [] as $city => $count) {
        $week_cities[$city] = ($week_cities[$city] ?? 0) + $count;
    }
}
$week_unique_count = count(array_unique($week_unique));
arsort($week_pages);
arsort($week_browsers);

// Měsíční statistiky
$month_total = 0;
$month_unique = [];
$month_daily = [];

for ($i = 29; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $day_num = date('j', strtotime("-$i days"));
    $day_stats = $visits[$date] ?? ['total' => 0, 'unique_ips' => []];
    
    $month_daily[$day_num] = $day_stats['total'] ?? 0;
    $month_total += $day_stats['total'] ?? 0;
    $month_unique = array_merge($month_unique, $day_stats['unique_ips'] ?? []);
}
$month_unique_count = count(array_unique($month_unique));

// Změna oproti včerejšku
$change_percent = $yesterday_total > 0 ? round((($today_total - $yesterday_total) / $yesterday_total) * 100) : 0;

// Top stránky
$top_pages = array_slice($week_pages, 0, 5, true);

// Top prohlížeče
$top_browsers = array_slice($week_browsers, 0, 5, true);

// Top země (dnes)
$today_countries = $today_stats['countries'] ?? [];
arsort($today_countries);
$top_countries = array_slice($today_countries, 0, 10, true);

// Top města (dnes)
$today_cities = $today_stats['cities'] ?? [];
arsort($today_cities);
$top_cities = array_slice($today_cities, 0, 10, true);

// Mapa vlajek podle kódu země
$country_flags = [
    'CZ' => '🇨🇿', 'SK' => '🇸🇰', 'DE' => '🇩🇪', 'AT' => '🇦🇹', 'PL' => '🇵🇱',
    'US' => '🇺🇸', 'GB' => '🇬🇧', 'FR' => '🇫🇷', 'IT' => '🇮🇹', 'ES' => '🇪🇸',
    'NL' => '🇳🇱', 'BE' => '🇧🇪', 'CH' => '🇨🇭', 'UA' => '🇺🇦', 'RU' => '🇷🇺',
    'HU' => '🇭🇺', 'RO' => '🇷🇴', 'HR' => '🇭🇷', 'SI' => '🇸🇮', 'XX' => '🌍'
];

$page_title = 'Statistiky | Admin';
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-6505078474431019">
    <title><?php echo $page_title; ?></title>
    <link rel="icon" type="image/jpeg" href="../images/favico.jpg">
    <link rel="shortcut icon" type="image/jpeg" href="../images/favico.jpg">
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: var(--admin-card);
            border-radius: 12px;
            padding: 25px;
            border: 1px solid var(--admin-border);
            text-align: center;
            transition: all 0.3s;
        }
        
        .stat-card:hover {
            border-color: var(--admin-primary);
            transform: translateY(-2px);
        }
        
        .stat-card.highlight {
            background: linear-gradient(135deg, var(--admin-primary), #ff6b6b);
            border-color: transparent;
        }
        
        .stat-card.highlight .stat-label {
            color: rgba(255,255,255,0.8);
        }
        
        .stat-card.highlight .stat-value {
            color: white;
        }
        
        .stat-icon {
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        .stat-value {
            font-size: 36px;
            font-weight: 700;
            color: var(--admin-text);
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 14px;
            color: var(--admin-text-muted);
        }
        
        .stat-change {
            font-size: 12px;
            margin-top: 10px;
            padding: 4px 10px;
            border-radius: 20px;
            display: inline-block;
        }
        
        .stat-change.up {
            background: rgba(78, 204, 163, 0.2);
            color: var(--admin-accent);
        }
        
        .stat-change.down {
            background: rgba(230, 57, 70, 0.2);
            color: var(--admin-primary);
        }
        
        .stat-change.neutral {
            background: rgba(255, 193, 7, 0.2);
            color: var(--admin-warning);
        }
        
        .charts-row {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .chart-card {
            background: var(--admin-card);
            border-radius: 12px;
            padding: 25px;
            border: 1px solid var(--admin-border);
        }
        
        .chart-card h3 {
            font-size: 16px;
            color: var(--admin-text);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--admin-border);
        }
        
        .bar-chart {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            height: 200px;
            padding: 10px 0;
            gap: 8px;
        }
        
        .bar-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 100%;
        }
        
        .bar {
            width: 100%;
            max-width: 40px;
            background: linear-gradient(180deg, var(--admin-primary), #ff6b6b);
            border-radius: 6px 6px 0 0;
            min-height: 4px;
            transition: all 0.3s;
            margin-top: auto;
            position: relative;
        }
        
        .bar:hover {
            opacity: 0.8;
        }
        
        .bar-value {
            position: absolute;
            top: -25px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 11px;
            color: var(--admin-text-muted);
            font-weight: 600;
            opacity: 0;
            transition: opacity 0.2s;
        }
        
        .bar-wrapper:hover .bar-value {
            opacity: 1;
        }
        
        .bar-label {
            font-size: 11px;
            color: var(--admin-text-muted);
            margin-top: 10px;
        }
        
        .device-stats {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .device-item {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .device-icon {
            font-size: 24px;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0,0,0,0.2);
            border-radius: 10px;
        }
        
        .device-info {
            flex: 1;
        }
        
        .device-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--admin-text);
            margin-bottom: 5px;
        }
        
        .device-bar {
            height: 8px;
            background: rgba(0,0,0,0.2);
            border-radius: 4px;
            overflow: hidden;
        }
        
        .device-fill {
            height: 100%;
            border-radius: 4px;
            transition: width 0.5s ease;
        }
        
        .device-fill.desktop { background: var(--admin-primary); }
        .device-fill.mobile { background: var(--admin-accent); }
        .device-fill.tablet { background: var(--admin-warning); }
        
        .device-percent {
            font-size: 12px;
            color: var(--admin-text-muted);
            margin-top: 5px;
        }
        
        .tables-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .data-table {
            width: 100%;
        }
        
        .data-table th,
        .data-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--admin-border);
        }
        
        .data-table th {
            font-size: 12px;
            font-weight: 600;
            color: var(--admin-text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .data-table td {
            font-size: 14px;
            color: var(--admin-text);
        }
        
        .data-table tbody tr:hover {
            background: rgba(0,0,0,0.1);
        }
        
        .page-badge {
            display: inline-block;
            background: rgba(230, 57, 70, 0.1);
            color: var(--admin-primary);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .browser-icon {
            font-size: 18px;
            margin-right: 8px;
        }
        
        .country-flag {
            font-size: 20px;
            margin-right: 10px;
        }
        
        .country-bar {
            height: 6px;
            background: rgba(0,0,0,0.2);
            border-radius: 3px;
            margin-top: 5px;
            overflow: hidden;
        }
        
        .country-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--admin-primary), #ff6b6b);
            border-radius: 3px;
            transition: width 0.5s ease;
        }
        
        .country-stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        
        .country-item {
            display: flex;
            align-items: center;
            padding: 10px 12px;
            background: rgba(0,0,0,0.1);
            border-radius: 8px;
            transition: all 0.2s;
        }
        
        .country-item:hover {
            background: rgba(0,0,0,0.2);
        }
        
        .country-info {
            flex: 1;
            min-width: 0;
        }
        
        .country-name {
            font-size: 13px;
            font-weight: 500;
            color: var(--admin-text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .country-count {
            font-size: 12px;
            color: var(--admin-text-muted);
        }
        
        .country-percent {
            font-size: 14px;
            font-weight: 600;
            color: var(--admin-primary);
            margin-left: 10px;
        }
        
        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .charts-row,
            .tables-row {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .bar-chart {
                height: 150px;
            }
        }
    </style>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-6505078474431019"
         crossorigin="anonymous"></script>
</head>
<body class="admin-body">
    <div class="admin-wrapper">
        <!-- SIDEBAR -->
        <aside class="admin-sidebar" id="sidebar">
            <div class="admin-sidebar-header">
                <div class="admin-logo">🚗</div>
                <div class="admin-logo-text">
                    <h2>Odenthal</h2>
                    <span>Administrace</span>
                </div>
            </div>
            
            <nav class="admin-nav">
                <div class="admin-nav-section">
                    <div class="admin-nav-title">Menu</div>
                    <a href="dashboard.php" class="admin-nav-link">
                        <span class="icon">📊</span>
                        Dashboard
                    </a>
                    <a href="manage-cars.php" class="admin-nav-link">
                        <span class="icon">🚙</span>
                        Vozidla
                        <span class="badge"><?php echo $total_cars; ?></span>
                    </a>
                    <a href="add-car.php" class="admin-nav-link">
                        <span class="icon">➕</span>
                        Přidat vozidlo
                    </a>
                    <a href="statistics.php" class="admin-nav-link active">
                        <span class="icon">📈</span>
                        Statistiky
                    </a>
                </div>
                
                <div class="admin-nav-section">
                    <div class="admin-nav-title">Komunikace</div>
                    <a href="contacts.php" class="admin-nav-link">
                        <span class="icon">💬</span>
                        Kontakty
                        <?php if ($unread_messages > 0): ?>
                        <span class="badge"><?php echo $unread_messages; ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="inquiries.php" class="admin-nav-link">
                        <span class="icon">❓</span>
                        Dotazy
                    </a>
                    <a href="servis-bookings.php" class="admin-nav-link">
                        <span class="icon">🔧</span>
                        Servis
                        <?php if ($pending_bookings > 0): ?>
                        <span class="badge"><?php echo $pending_bookings; ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="previews.php" class="admin-nav-link">
                        <span class="icon">🚗</span>
                        Prohlídky
                    </a>
                </div>
                
                <?php if (!empty($_SESSION['admin_permissions']['manage_users'])): ?>
                <div class="admin-nav-section">
                    <div class="admin-nav-title">Nastavení</div>
                    <a href="users.php" class="admin-nav-link">
                        <span class="icon">👥</span>
                        Správa uživatelů
                    </a>
                </div>
                <?php endif; ?>
                
                <div class="admin-nav-section">
                    <div class="admin-nav-title">Ostatní</div>
                    <a href="../index.php" class="admin-nav-link" target="_blank">
                        <span class="icon">🌐</span>
                        Zobrazit web
                    </a>
                    <a href="../admin-logout.php" class="admin-nav-link">
                        <span class="icon">🚪</span>
                        Odhlásit se
                    </a>
                </div>
            </nav>
        </aside>
        
        <!-- MAIN CONTENT -->
        <main class="admin-main">
            <header class="admin-topbar">
                <div class="admin-topbar-left">
                    <button class="admin-mobile-toggle" id="mobile-toggle">☰</button>
                    <div class="admin-breadcrumb">
                        <a href="dashboard.php">Admin</a>
                        <span>/</span>
                        <span>Statistiky</span>
                    </div>
                </div>
                <div class="admin-topbar-right">
                    <div class="admin-user-info">
                        <div class="admin-user-avatar">👤</div>
                        <div>
                            <div class="admin-user-name"><?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?></div>
                            <div class="admin-user-role">Administrátor</div>
                        </div>
                    </div>
                </div>
            </header>
            
            <div class="admin-content">
                <div class="admin-page-header">
                    <h1 class="admin-page-title">📈 Statistiky návštěvnosti</h1>
                    <p class="admin-page-subtitle">Přehled návštěvnosti webu a chování uživatelů</p>
                </div>
                
                <!-- Stats Grid -->
                <div class="stats-grid">
                    <div class="stat-card highlight">
                        <div class="stat-icon">👁️</div>
                        <div class="stat-value"><?php echo number_format($today_total); ?></div>
                        <div class="stat-label">Návštěvy dnes</div>
                        <?php if ($change_percent != 0): ?>
                        <div class="stat-change <?php echo $change_percent > 0 ? 'up' : 'down'; ?>">
                            <?php echo $change_percent > 0 ? '↑' : '↓'; ?> <?php echo abs($change_percent); ?>% oproti včerejšku
                        </div>
                        <?php else: ?>
                        <div class="stat-change neutral">― Stejně jako včera</div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">👤</div>
                        <div class="stat-value"><?php echo number_format($today_unique); ?></div>
                        <div class="stat-label">Unikátní návštěvníci dnes</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">📅</div>
                        <div class="stat-value"><?php echo number_format($week_total); ?></div>
                        <div class="stat-label">Návštěvy za týden</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">📆</div>
                        <div class="stat-value"><?php echo number_format($month_total); ?></div>
                        <div class="stat-label">Návštěvy za měsíc</div>
                    </div>
                </div>
                
                <!-- Charts -->
                <div class="charts-row">
                    <div class="chart-card">
                        <h3>📊 Návštěvnost za posledních 7 dní</h3>
                        <div class="bar-chart">
                            <?php 
                            $max_val = max(array_values($week_daily)) ?: 1;
                            foreach ($week_daily as $day => $count): 
                                $height = ($count / $max_val) * 180;
                            ?>
                            <div class="bar-wrapper">
                                <div class="bar" style="height: <?php echo max(4, $height); ?>px;">
                                    <span class="bar-value"><?php echo $count; ?></span>
                                </div>
                                <div class="bar-label"><?php echo $day; ?></div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="chart-card">
                        <h3>📱 Zařízení</h3>
                        <div class="device-stats">
                            <?php 
                            $total_devices = array_sum($week_devices) ?: 1;
                            $device_icons = ['desktop' => '🖥️', 'mobile' => '📱', 'tablet' => '📲'];
                            $device_names = ['desktop' => 'Desktop', 'mobile' => 'Mobil', 'tablet' => 'Tablet'];
                            foreach ($week_devices as $device => $count): 
                                $percent = round(($count / $total_devices) * 100);
                            ?>
                            <div class="device-item">
                                <div class="device-icon"><?php echo $device_icons[$device] ?? '❓'; ?></div>
                                <div class="device-info">
                                    <div class="device-name"><?php echo $device_names[$device] ?? $device; ?></div>
                                    <div class="device-bar">
                                        <div class="device-fill <?php echo $device; ?>" style="width: <?php echo $percent; ?>%;"></div>
                                    </div>
                                    <div class="device-percent"><?php echo $count; ?> návštěv (<?php echo $percent; ?>%)</div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Tables -->
                <div class="tables-row">
                    <div class="chart-card">
                        <h3>📄 Nejnavštěvovanější stránky (týden)</h3>
                        <?php if (empty($top_pages)): ?>
                        <p style="color: var(--admin-text-muted); text-align: center; padding: 30px;">Zatím žádná data</p>
                        <?php else: ?>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Stránka</th>
                                    <th>Návštěvy</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($top_pages as $page => $count): ?>
                                <tr>
                                    <td><span class="page-badge"><?php echo htmlspecialchars($page); ?></span></td>
                                    <td><?php echo number_format($count); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <?php endif; ?>
                    </div>
                    
                    <div class="chart-card">
                        <h3>🌐 Prohlížeče (týden)</h3>
                        <?php if (empty($top_browsers)): ?>
                        <p style="color: var(--admin-text-muted); text-align: center; padding: 30px;">Zatím žádná data</p>
                        <?php else: ?>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Prohlížeč</th>
                                    <th>Návštěvy</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $browser_icons = [
                                    'Chrome' => '🔵',
                                    'Firefox' => '🦊',
                                    'Safari' => '🧭',
                                    'Edge' => '🌐',
                                    'Opera' => '⭕',
                                    'IE' => '📘'
                                ];
                                foreach ($top_browsers as $browser => $count): 
                                    $icon = $browser_icons[$browser] ?? '🌐';
                                ?>
                                <tr>
                                    <td><span class="browser-icon"><?php echo $icon; ?></span><?php echo htmlspecialchars($browser); ?></td>
                                    <td><?php echo number_format($count); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Country Statistics -->
                <div class="chart-card" style="margin-top: 20px;">
                    <h3>🌍 Návštěvnost podle zemí (dnes)</h3>
                    <?php if (empty($top_countries)): ?>
                    <p style="color: var(--admin-text-muted); text-align: center; padding: 30px;">Zatím žádná data o zemích</p>
                    <?php else: ?>
                    <?php 
                    $total_country_visits = array_sum($top_countries);
                    $max_country_visits = max($top_countries) ?: 1;
                    ?>
                    <div class="country-stats-grid">
                        <?php foreach ($top_countries as $country_key => $count): 
                            $parts = explode('|', $country_key);
                            $country_code = $parts[0] ?? 'XX';
                            $country_name = $parts[1] ?? 'Neznámá';
                            $flag = $country_flags[$country_code] ?? '🌍';
                            $percent = round(($count / $total_country_visits) * 100);
                            $bar_width = round(($count / $max_country_visits) * 100);
                        ?>
                        <div class="country-item">
                            <span class="country-flag"><?php echo $flag; ?></span>
                            <div class="country-info">
                                <div class="country-name"><?php echo htmlspecialchars($country_name); ?></div>
                                <div class="country-bar">
                                    <div class="country-fill" style="width: <?php echo $bar_width; ?>%;"></div>
                                </div>
                                <div class="country-count"><?php echo number_format($count); ?> návštěvníků</div>
                            </div>
                            <span class="country-percent"><?php echo $percent; ?>%</span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- City Statistics -->
                <div class="chart-card" style="margin-top: 20px;">
                    <h3>🏙️ Návštěvnost podle měst (dnes)</h3>
                    <?php if (empty($top_cities)): ?>
                    <p style="color: var(--admin-text-muted); text-align: center; padding: 30px;">Zatím žádná data o městech</p>
                    <?php else: ?>
                    <?php 
                    $total_city_visits = array_sum($top_cities);
                    $max_city_visits = max($top_cities) ?: 1;
                    ?>
                    <div class="country-stats-grid">
                        <?php foreach ($top_cities as $city_key => $count): 
                            $parts = explode('|', $city_key);
                            $city_country_code = $parts[0] ?? 'XX';
                            $city_name = $parts[1] ?? 'Neznámé';
                            $city_flag = $country_flags[$city_country_code] ?? '🌍';
                            $city_percent = round(($count / $total_city_visits) * 100);
                            $city_bar_width = round(($count / $max_city_visits) * 100);
                        ?>
                        <div class="country-item">
                            <span class="country-flag"><?php echo $city_flag; ?></span>
                            <div class="country-info">
                                <div class="country-name"><?php echo htmlspecialchars($city_name); ?></div>
                                <div class="country-bar">
                                    <div class="country-fill" style="width: <?php echo $city_bar_width; ?>%;"></div>
                                </div>
                                <div class="country-count"><?php echo number_format($count); ?> návštěvníků</div>
                            </div>
                            <span class="country-percent"><?php echo $city_percent; ?>%</span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
    
    <div class="admin-overlay" id="overlay"></div>
    
    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const mobileToggle = document.getElementById('mobile-toggle');
        
        if (mobileToggle) {
            mobileToggle.addEventListener('click', () => {
                sidebar.classList.toggle('active');
                overlay.classList.toggle('active');
            });
        }
        
        if (overlay) {
            overlay.addEventListener('click', () => {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            });
        }
    </script>
</body>
</html>
