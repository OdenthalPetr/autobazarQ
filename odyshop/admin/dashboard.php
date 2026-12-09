<?php
session_start();

/**
 * Admin Dashboard - Kompletní správní panel
 * Odenthal Autobazar
 */

// Kontrola přihlášení
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../admin-login.php');
    exit;
}

// Naimportuj json-helper.php pro práci s daty
require_once dirname(dirname(__FILE__)) . '/includes/json-helper.php';

// Načti data
$cars = getCarsFromJSON();
$total_cars = count($cars);
$featured_cars = count(array_filter($cars, fn($c) => !empty($c['featured'])));

// Načti zprávy
$messages_file = dirname(dirname(__FILE__)) . '/data/contact-log.json';
$messages = file_exists($messages_file) ? json_decode(file_get_contents($messages_file), true) : [];
$unread_messages = count(array_filter($messages ?? [], fn($m) => empty($m['read'])));

// Načti rezervace
$bookings_file = dirname(dirname(__FILE__)) . '/data/booking-log.json';
$bookings = file_exists($bookings_file) ? json_decode(file_get_contents($bookings_file), true) : [];
$pending_bookings = count(array_filter($bookings ?? [], fn($b) => empty($b['confirmed'])));

// Načti prohlídky
$preview_file = dirname(dirname(__FILE__)) . '/data/preview-log.json';
$previews = file_exists($preview_file) ? json_decode(file_get_contents($preview_file), true) : [];
$total_previews = count($previews ?? []);

// Statistiky návštěv
$visits_file = dirname(dirname(__FILE__)) . '/data/visits.json';
$visits = file_exists($visits_file) ? json_decode(file_get_contents($visits_file), true) : [];
$total_visits = $visits['total'] ?? 0;

$page_title = 'Dashboard | Admin';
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
                    <a href="dashboard.php" class="admin-nav-link active">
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
                    <a href="statistics.php" class="admin-nav-link">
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
            <!-- TOPBAR -->
            <header class="admin-topbar">
                <div class="admin-topbar-left">
                    <button class="admin-mobile-toggle" id="mobile-toggle">☰</button>
                    <div class="admin-breadcrumb">
                        <a href="dashboard.php">Admin</a>
                        <span>/</span>
                        <span>Dashboard</span>
                    </div>
                </div>
                <div class="admin-topbar-right">
                    <a href="add-car.php" class="admin-btn admin-btn-primary admin-btn-sm">
                        ➕ Přidat vozidlo
                    </a>
                    <div class="admin-user-info">
                        <div class="admin-user-avatar">👤</div>
                        <div>
                            <div class="admin-user-name"><?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?></div>
                            <div class="admin-user-role">Administrátor</div>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- CONTENT -->
            <div class="admin-content">
                <div class="admin-page-header">
                    <h1 class="admin-page-title">Dashboard</h1>
                    <p class="admin-page-subtitle">Vítejte zpět! Zde je přehled vašeho autobazaru.</p>
                </div>
                
                <!-- STATS -->
                <div class="admin-stats-grid">
                    <div class="admin-stat-card">
                        <div class="admin-stat-header">
                            <div class="admin-stat-icon">🚗</div>
                        </div>
                        <div class="admin-stat-label">Celkem vozidel</div>
                        <div class="admin-stat-value"><?php echo $total_cars; ?></div>
                        <a href="manage-cars.php" style="color: var(--admin-primary); text-decoration: none; font-size: 13px;">Zobrazit všechna →</a>
                    </div>
                    
                    <div class="admin-stat-card accent-green">
                        <div class="admin-stat-header">
                            <div class="admin-stat-icon">⭐</div>
                        </div>
                        <div class="admin-stat-label">Doporučená</div>
                        <div class="admin-stat-value"><?php echo $featured_cars; ?></div>
                        <span class="admin-stat-change positive">Aktivní propagace</span>
                    </div>
                    
                    <div class="admin-stat-card accent-yellow">
                        <div class="admin-stat-header">
                            <div class="admin-stat-icon">📧</div>
                        </div>
                        <div class="admin-stat-label">Nové zprávy</div>
                        <div class="admin-stat-value"><?php echo $unread_messages; ?></div>
                        <a href="messages.php" style="color: var(--admin-warning); text-decoration: none; font-size: 13px;">Zobrazit zprávy →</a>
                    </div>
                    
                    <div class="admin-stat-card accent-blue">
                        <div class="admin-stat-header">
                            <div class="admin-stat-icon">👁️</div>
                        </div>
                        <div class="admin-stat-label">Návštěvy</div>
                        <div class="admin-stat-value"><?php echo number_format($total_visits, 0, ',', ' '); ?></div>
                        <span class="admin-stat-change positive">Celkem od spuštění</span>
                    </div>
                </div>
                
                <!-- QUICK ACTIONS -->
                <h2 style="color: #fff; font-size: 20px; margin-bottom: 20px; padding-top: 20px; border-top: 1px solid var(--admin-border);">Rychlé akce</h2>
                
                <div class="admin-menu-grid">
                    <a href="add-car.php" class="admin-menu-card">
                        <span class="admin-menu-icon">🚗</span>
                        <div class="admin-menu-title">Přidat vozidlo</div>
                        <div class="admin-menu-desc">Nové vozidlo do nabídky</div>
                    </a>
                    
                    <a href="manage-cars.php" class="admin-menu-card">
                        <span class="admin-menu-icon">📋</span>
                        <div class="admin-menu-title">Spravovat vozidla</div>
                        <div class="admin-menu-desc">Editovat či smazat vozidla</div>
                    </a>
                    
                    <a href="messages.php" class="admin-menu-card">
                        <span class="admin-menu-icon">📧</span>
                        <div class="admin-menu-title">Zprávy</div>
                        <div class="admin-menu-desc">Kontakty od zákazníků</div>
                    </a>
                    
                    <a href="inquiries.php" class="admin-menu-card">
                        <span class="admin-menu-icon">📅</span>
                        <div class="admin-menu-title">Rezervace</div>
                        <div class="admin-menu-desc">Prohlídky a testovací jízdy</div>
                    </a>
                </div>
                
                <!-- RECENT CARS -->
                <?php if (!empty($cars)): ?>
                <div class="admin-table-card" style="margin-top: 30px;">
                    <div class="admin-table-header">
                        <h3 class="admin-table-title">Poslední přidaná vozidla</h3>
                        <a href="manage-cars.php" class="admin-btn admin-btn-secondary admin-btn-sm">Zobrazit vše</a>
                    </div>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Vozidlo</th>
                                <th>Cena</th>
                                <th>Rok</th>
                                <th>Stav</th>
                                <th>Akce</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $recent_cars = array_slice($cars, -5);
                            $recent_cars = array_reverse($recent_cars);
                            foreach ($recent_cars as $car): 
                            ?>
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <img src="../<?php echo htmlspecialchars($car['image_path'] ?? 'images/placeholder.jpg'); ?>" alt="" class="car-thumb">
                                        <span class="car-name"><?php echo htmlspecialchars($car['marka'] . ' ' . $car['model']); ?></span>
                                    </div>
                                </td>
                                <td style="font-weight: 600; color: var(--admin-primary);"><?php echo number_format($car['cena'], 0, ',', ' '); ?> Kč</td>
                                <td><?php echo $car['rok']; ?></td>
                                <td>
                                    <?php if (!empty($car['featured'])): ?>
                                        <span class="admin-badge admin-badge-featured">⭐ Doporučeno</span>
                                    <?php else: ?>
                                        <span class="admin-badge admin-badge-success">Aktivní</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="edit-car.php?id=<?php echo $car['id']; ?>" class="admin-btn admin-btn-secondary admin-btn-sm">Upravit</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
    
    <!-- Overlay for mobile -->
    <div class="admin-overlay" id="overlay"></div>
    
    <script>
        // Mobile sidebar toggle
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
