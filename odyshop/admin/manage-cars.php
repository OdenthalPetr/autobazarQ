<?php
session_start();

/**
 * Admin - Správa vozidel
 * Odenthal Autobazar
 */

// Kontrola přihlášení
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../admin-login.php');
    exit;
}

// Načti json-helper.php
require_once dirname(dirname(__FILE__)) . '/includes/json-helper.php';

// Zpracování akcí
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $car_id = (int)($_POST['car_id'] ?? 0);
    
    if ($action === 'delete' && $car_id > 0) {
        // Smazání vozidla
        $cars = getCarsFromJSON();
        $cars = array_filter($cars, function($car) use ($car_id) {
            return $car['id'] != $car_id;
        });
        
        $json_file = dirname(dirname(__FILE__)) . '/data/cars.json';
        if (@file_put_contents($json_file, json_encode(array_values($cars), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
            $_SESSION['success_message'] = 'Vozidlo bylo odstraněno!';
        }
    }
    
    // Toggle featured
    if ($action === 'toggle_featured' && $car_id > 0) {
        $cars = getCarsFromJSON();
        foreach ($cars as &$car) {
            if ($car['id'] == $car_id) {
                $car['featured'] = !($car['featured'] ?? false);
                break;
            }
        }
        $json_file = dirname(dirname(__FILE__)) . '/data/cars.json';
        if (@file_put_contents($json_file, json_encode(array_values($cars), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
            $_SESSION['success_message'] = 'Status vozidla byl změněn!';
        }
    }
}

// Načti všechna vozidla
$cars = getCarsFromJSON();
$total_cars = count($cars);
$featured_cars = count(array_filter($cars, fn($c) => !empty($c['featured'])));

// Načti počty pro badges
$messages_file = dirname(dirname(__FILE__)) . '/data/contact-log.json';
$messages = file_exists($messages_file) ? json_decode(file_get_contents($messages_file), true) : [];
$unread_messages = count(array_filter($messages ?? [], fn($m) => empty($m['read'])));

$bookings_file = dirname(dirname(__FILE__)) . '/data/booking-log.json';
$bookings = file_exists($bookings_file) ? json_decode(file_get_contents($bookings_file), true) : [];
$pending_bookings = count(array_filter($bookings ?? [], fn($b) => empty($b['confirmed'])));

$preview_file = dirname(dirname(__FILE__)) . '/data/preview-log.json';
$previews = file_exists($preview_file) ? json_decode(file_get_contents($preview_file), true) : [];

$page_title = 'Spravovat vozidla | Admin';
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
                    <a href="dashboard.php" class="admin-nav-link">
                        <span class="icon">📊</span>
                        Dashboard
                    </a>
                    <a href="manage-cars.php" class="admin-nav-link active">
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
                        <span>Vozidla</span>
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
                    <h1 class="admin-page-title">Spravovat vozidla</h1>
                    <p class="admin-page-subtitle">Editujte, mažte nebo zveřejňujte vozidla v nabídce</p>
                </div>
                
                <?php if (isset($_SESSION['success_message'])): ?>
                <div class="admin-alert admin-alert-success">
                    ✅ <?php echo htmlspecialchars($_SESSION['success_message']); ?>
                </div>
                <?php unset($_SESSION['success_message']); endif; ?>
                
                <!-- STATS -->
                <div class="admin-stats-grid" style="grid-template-columns: repeat(2, 1fr); margin-bottom: 30px;">
                    <div class="admin-stat-card">
                        <div class="admin-stat-header">
                            <div class="admin-stat-icon">🚗</div>
                        </div>
                        <div class="admin-stat-label">Celkem vozidel</div>
                        <div class="admin-stat-value"><?php echo $total_cars; ?></div>
                    </div>
                    
                    <div class="admin-stat-card accent-green">
                        <div class="admin-stat-header">
                            <div class="admin-stat-icon">⭐</div>
                        </div>
                        <div class="admin-stat-label">Doporučená</div>
                        <div class="admin-stat-value"><?php echo $featured_cars; ?></div>
                    </div>
                </div>
                
                <!-- CARS TABLE -->
                <div class="admin-table-card">
                    <div class="admin-table-header">
                        <h3 class="admin-table-title">Seznam vozidel</h3>
                    </div>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Vozidlo</th>
                                <th>Cena</th>
                                <th>Rok</th>
                                <th>Najeto</th>
                                <th>Status</th>
                                <th>Akce</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($cars)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px; color: var(--admin-text-muted);">
                                    📭 Zatím nejsou přidána žádná vozidla.<br><br>
                                    <a href="add-car.php" class="admin-btn admin-btn-primary">Přidat první vozidlo</a>
                                </td>
                            </tr>
                            <?php else: ?>
                                <?php foreach ($cars as $car): ?>
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 12px;">
                                            <img src="../<?php echo htmlspecialchars($car['image_path'] ?? 'images/placeholder.jpg'); ?>" alt="" class="car-thumb">
                                            <div>
                                                <span class="car-name"><?php echo htmlspecialchars($car['marka'] . ' ' . $car['model']); ?></span>
                                                <?php if ($car['featured'] ?? false): ?>
                                                <span class="admin-badge admin-badge-featured" style="margin-left: 8px;">⭐</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if (!empty($car['cena_akce'])): ?>
                                        <span style="text-decoration: line-through; color: var(--admin-text-muted); font-size: 12px;"><?php echo number_format($car['cena'], 0, ',', ' '); ?> Kč</span><br>
                                        <span style="color: var(--admin-primary); font-weight: bold;"><?php echo number_format($car['cena_akce'], 0, ',', ' '); ?> Kč</span>
                                        <span class="admin-badge admin-badge-danger" style="margin-left: 5px;">AKCE</span>
                                        <?php else: ?>
                                        <span style="font-weight: 600; color: var(--admin-primary);"><?php echo number_format($car['cena'], 0, ',', ' '); ?> Kč</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo $car['rok']; ?></td>
                                    <td><?php echo number_format($car['najete_km'], 0, ',', ' '); ?> km</td>
                                    <td>
                                        <?php if ($car['featured'] ?? false): ?>
                                            <span class="admin-badge admin-badge-featured">⭐ Doporučeno</span>
                                        <?php else: ?>
                                            <span class="admin-badge admin-badge-success">Aktivní</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                            <a href="edit-car.php?id=<?php echo $car['id']; ?>" class="admin-btn admin-btn-secondary admin-btn-sm">✏️ Upravit</a>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="toggle_featured">
                                                <input type="hidden" name="car_id" value="<?php echo $car['id']; ?>">
                                                <button type="submit" class="admin-btn admin-btn-secondary admin-btn-sm" style="background: var(--admin-warning); border-color: var(--admin-warning);">
                                                    <?php echo ($car['featured'] ?? false) ? '⭐' : '☆'; ?>
                                                </button>
                                            </form>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Opravdu chcete smazat toto vozidlo?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="car_id" value="<?php echo $car['id']; ?>">
                                                <button type="submit" class="admin-btn admin-btn-danger admin-btn-sm">🗑️</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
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
