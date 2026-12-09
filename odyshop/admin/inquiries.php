<?php
session_start();

/**
 * Admin - Dotazy na vozidla
 * Odenthal Autobazar
 */

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../admin-login.php');
    exit;
}

require_once dirname(dirname(__FILE__)) . '/includes/json-helper.php';

// Načti auta pro referenci
$all_cars = getCarsFromJSON();
$cars_by_id = [];
foreach ($all_cars as $car) {
    $cars_by_id[$car['id']] = $car;
}
$total_cars = count($all_cars);

$messages_file = dirname(dirname(__FILE__)) . '/data/contact-log.json';
$messages = file_exists($messages_file) ? json_decode(file_get_contents($messages_file), true) : [];

$bookings_file = dirname(dirname(__FILE__)) . '/data/booking-log.json';
$bookings = file_exists($bookings_file) ? json_decode(file_get_contents($bookings_file), true) : [];

$preview_file = dirname(dirname(__FILE__)) . '/data/preview-log.json';
$previews = file_exists($preview_file) ? json_decode(file_get_contents($preview_file), true) : [];

// Dotazy - filtrujeme kontakty které mají typ "dotaz" nebo jsou o konkrétním vozidle
$inquiries_file = dirname(dirname(__FILE__)) . '/data/inquiries-log.json';
$inquiries = file_exists($inquiries_file) ? json_decode(file_get_contents($inquiries_file), true) : [];

// Pokud soubor neexistuje, zkusíme načíst dotazy z contact-log kde typ je dotaz
if (empty($inquiries)) {
    $inquiries = array_filter($messages ?? [], function($m) {
        return isset($m['message_type']) && (
            stripos($m['message_type'], 'dotaz') !== false || 
            stripos($m['message_type'], 'poptávka') !== false ||
            stripos($m['message_type'], 'vozidlo') !== false
        );
    });
}

$total_inquiries = count($inquiries);

$page_title = 'Dotazy na vozidla | Admin';
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="google-adsense-account" content="ca-pub-6505078474431019">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="icon" type="image/jpeg" href="../images/favico.jpg">
    <link rel="shortcut icon" type="image/jpeg" href="../images/favico.jpg">
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        .messages-list {
            display: grid;
            gap: 20px;
        }
        
        .message-card {
            background: var(--admin-card);
            padding: 25px;
            border-radius: 12px;
            border: 1px solid var(--admin-border);
            border-left: 4px solid var(--admin-primary);
            transition: all 0.3s;
        }
        
        .message-card:hover {
            border-color: var(--admin-primary);
        }
        
        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 15px;
        }
        
        .message-from {
            font-size: 16px;
            font-weight: 700;
            color: var(--admin-text);
        }
        
        .message-time {
            font-size: 12px;
            color: var(--admin-text-muted);
            margin-top: 5px;
        }
        
        .message-body {
            color: var(--admin-text);
            line-height: 1.6;
            margin-bottom: 15px;
            padding: 15px;
            background: rgba(0,0,0,0.2);
            border-radius: 8px;
        }
        
        .message-meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            padding-top: 15px;
            border-top: 1px solid var(--admin-border);
        }
        
        .meta-item {
            font-size: 13px;
        }
        
        .meta-label {
            font-weight: 600;
            color: var(--admin-text-muted);
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
        }
        
        .meta-value {
            color: var(--admin-text);
            margin-top: 5px;
        }
        
        .meta-value a {
            color: var(--admin-primary);
            text-decoration: none;
        }
        
        .meta-value a:hover {
            text-decoration: underline;
        }
        
        .inquiry-badge {
            display: inline-block;
            background: rgba(230, 57, 70, 0.2);
            color: var(--admin-primary);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .car-info-box {
            background: rgba(0,0,0,0.2);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .car-info-box img {
            width: 100px;
            height: 70px;
            object-fit: cover;
            border-radius: 6px;
        }
        
        .car-info-details h4 {
            color: var(--admin-text);
            font-size: 16px;
            margin-bottom: 5px;
        }
        
        .car-info-details .price {
            color: var(--admin-primary);
            font-weight: 700;
            font-size: 15px;
        }
        
        .car-link-btn {
            display: inline-block;
            margin-top: 8px;
            background: var(--admin-primary);
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.2s;
        }
        
        .car-link-btn:hover {
            background: #d32f3f;
            color: white;
        }
        
        .empty {
            text-align: center;
            padding: 60px 40px;
            color: var(--admin-text-muted);
            background: var(--admin-card);
            border-radius: 12px;
            border: 1px solid var(--admin-border);
        }
        
        .empty-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }
        
        @media (max-width: 768px) {
            .message-meta {
                grid-template-columns: 1fr;
            }
            
            .car-info-box {
                flex-direction: column;
                text-align: center;
            }
        }
        
        /* Status styles */
        .status-controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .status-select {
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px solid var(--admin-border);
            background: var(--admin-dark);
            color: var(--admin-text);
            font-size: 13px;
            cursor: pointer;
        }
        
        .status-select:focus {
            outline: none;
            border-color: var(--admin-primary);
        }
        
        .assigned-admin {
            font-size: 12px;
            color: var(--admin-text-muted);
            margin-top: 5px;
        }
        
        .assigned-admin strong {
            color: var(--admin-accent);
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
                        <?php if (count($messages) > 0): ?>
                        <span class="badge"><?php echo count($messages); ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="inquiries.php" class="admin-nav-link active">
                        <span class="icon">❓</span>
                        Dotazy
                        <?php if ($total_inquiries > 0): ?>
                        <span class="badge"><?php echo $total_inquiries; ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="servis-bookings.php" class="admin-nav-link">
                        <span class="icon">🔧</span>
                        Servis
                        <?php if (count($bookings) > 0): ?>
                        <span class="badge"><?php echo count($bookings); ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="previews.php" class="admin-nav-link">
                        <span class="icon">🚗</span>
                        Prohlídky
                        <?php if (count($previews) > 0): ?>
                        <span class="badge"><?php echo count($previews); ?></span>
                        <?php endif; ?>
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
                        <span>Dotazy na vozidla</span>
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
                    <h1 class="admin-page-title">❓ Dotazy na vozidla</h1>
                    <p class="admin-page-subtitle">Dotazy a poptávky zákazníků ohledně vozidel</p>
                </div>
                
                <div class="messages-list">
                    <?php if (empty($inquiries)): ?>
                        <div class="empty">
                            <div class="empty-icon">📭</div>
                            <p>Zatím žádné dotazy na vozidla</p>
                            <p style="font-size: 13px; margin-top: 10px; color: var(--admin-text-muted);">Dotazy se zde zobrazí, jakmile zákazníci pošlou poptávku na konkrétní vozidlo.</p>
                        </div>
                    <?php else: ?>
                        <?php 
                        $inquiries_arr = is_array($inquiries) ? array_values($inquiries) : [];
                        $inquiries_with_index = [];
                        foreach ($inquiries_arr as $idx => $inq) {
                            $inq['_index'] = $idx;
                            $inquiries_with_index[] = $inq;
                        }
                        $inquiries_with_index = array_reverse($inquiries_with_index);
                        ?>
                        <?php foreach ($inquiries_with_index as $inquiry): 
                        $status = $inquiry['status'] ?? 'new';
                        $assigned = $inquiry['assigned_admin'] ?? null;
                        $orig_index = $inquiry['_index'];
                        $car_id = $inquiry['car_id'] ?? null;
                        $car = isset($cars_by_id[$car_id]) ? $cars_by_id[$car_id] : null;
                        ?>
                        <div class="message-card" data-index="<?php echo $orig_index; ?>">
                            <div class="message-header">
                                <div>
                                    <div class="message-from"><?php echo htmlspecialchars($inquiry['name']); ?></div>
                                    <div class="message-time"><?php echo htmlspecialchars($inquiry['timestamp']); ?></div>
                                    <?php if ($assigned): ?>
                                    <div class="assigned-admin">Řeší: <strong><?php echo htmlspecialchars($assigned); ?></strong></div>
                                    <?php endif; ?>
                                </div>
                                <div class="status-controls">
                                    <select class="status-select" onchange="updateStatus('inquiries', <?php echo $orig_index; ?>, this.value, this)">
                                        <option value="new" <?php echo $status === 'new' ? 'selected' : ''; ?>>🆕 Nový</option>
                                        <option value="in_progress" <?php echo $status === 'in_progress' ? 'selected' : ''; ?>>⏳ V řešení</option>
                                        <option value="resolved" <?php echo $status === 'resolved' ? 'selected' : ''; ?>>✅ Vyřešeno</option>
                                    </select>
                                    <span class="inquiry-badge"><?php echo htmlspecialchars($inquiry['message_type'] ?? 'Dotaz'); ?></span>
                                </div>
                            </div>
                            
                            <?php if ($car): ?>
                            <div class="car-info-box">
                                <img src="../<?php echo htmlspecialchars($car['image_path'] ?? 'images/placeholder.jpg'); ?>" alt="">
                                <div class="car-info-details">
                                    <h4><?php echo htmlspecialchars($car['marka'] . ' ' . $car['model']); ?> (<?php echo $car['rok']; ?>)</h4>
                                    <div class="price"><?php echo number_format($car['cena'], 0, ',', ' '); ?> Kč</div>
                                    <a href="../detail-vozu.php?id=<?php echo $car['id']; ?>" target="_blank" class="car-link-btn">🔍 Zobrazit vozidlo</a>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($inquiry['message'])): ?>
                            <div class="message-body"><?php echo nl2br(htmlspecialchars($inquiry['message'])); ?></div>
                            <?php endif; ?>
                            
                            <div class="message-meta">
                                <div class="meta-item">
                                    <div class="meta-label">Email</div>
                                    <div class="meta-value"><a href="mailto:<?php echo htmlspecialchars($inquiry['email']); ?>"><?php echo htmlspecialchars($inquiry['email']); ?></a></div>
                                </div>
                                <div class="meta-item">
                                    <div class="meta-label">Telefon</div>
                                    <div class="meta-value"><?php echo htmlspecialchars($inquiry['phone'] ?? 'Nezadáno'); ?></div>
                                </div>
                                <?php if (!empty($inquiry['subject'])): ?>
                                <div class="meta-item">
                                    <div class="meta-label">Předmět</div>
                                    <div class="meta-value"><?php echo htmlspecialchars($inquiry['subject']); ?></div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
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
        
        function updateStatus(type, index, status, selectEl) {
            const card = selectEl.closest('.message-card');
            
            fetch('update-status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `type=${type}&index=${index}&status=${status}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    let adminEl = card.querySelector('.assigned-admin');
                    if (data.admin) {
                        if (!adminEl) {
                            adminEl = document.createElement('div');
                            adminEl.className = 'assigned-admin';
                            card.querySelector('.message-time').after(adminEl);
                        }
                        adminEl.innerHTML = 'Řeší: <strong>' + data.admin + '</strong>';
                    } else if (adminEl) {
                        adminEl.remove();
                    }
                    selectEl.style.borderColor = '#22c55e';
                    setTimeout(() => selectEl.style.borderColor = '', 1000);
                } else {
                    alert('Chyba: ' + data.error);
                    location.reload();
                }
            })
            .catch(err => {
                alert('Chyba při aktualizaci');
                location.reload();
            });
        }
    </script>
</body>
</html>
