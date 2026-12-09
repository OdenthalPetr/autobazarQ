<?php
session_start();

/**
 * Admin - Servisní rezervace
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

$bookings_file = dirname(dirname(__FILE__)) . '/data/booking-log.json';
$bookings = file_exists($bookings_file) ? json_decode(file_get_contents($bookings_file), true) : [];
$total_bookings = count($bookings ?? []);

$preview_file = dirname(dirname(__FILE__)) . '/data/preview-log.json';
$previews = file_exists($preview_file) ? json_decode(file_get_contents($preview_file), true) : [];

$page_title = 'Servisní rezervace | Admin';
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
        .messages-list {
            display: grid;
            gap: 20px;
        }
        
        .message-card {
            background: var(--admin-card);
            padding: 25px;
            border-radius: 12px;
            border: 1px solid var(--admin-border);
            border-left: 4px solid var(--admin-accent);
            transition: all 0.3s;
        }
        
        .message-card:hover {
            border-color: var(--admin-accent);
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
        
        .service-type-badge {
            display: inline-block;
            background: rgba(78, 204, 163, 0.2);
            color: var(--admin-accent);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .date-badge {
            display: inline-block;
            background: rgba(255, 193, 7, 0.2);
            color: var(--admin-warning);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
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
                    <a href="inquiries.php" class="admin-nav-link">
                        <span class="icon">❓</span>
                        Dotazy
                    </a>
                    <a href="servis-bookings.php" class="admin-nav-link active">
                        <span class="icon">🔧</span>
                        Servis
                        <?php if ($total_bookings > 0): ?>
                        <span class="badge"><?php echo $total_bookings; ?></span>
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
                        <span>Servisní rezervace</span>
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
                    <h1 class="admin-page-title">🔧 Servisní rezervace</h1>
                    <p class="admin-page-subtitle">Požadavky na servis a údržbu vozidel</p>
                </div>
                
                <div class="messages-list">
                    <?php if (empty($bookings)): ?>
                        <div class="empty">
                            <div class="empty-icon">📭</div>
                            <p>Zatím žádné servisní rezervace</p>
                        </div>
                    <?php else: ?>
                        <?php 
                        $bookings_with_index = [];
                        foreach ($bookings as $idx => $b) {
                            $b['_index'] = $idx;
                            $bookings_with_index[] = $b;
                        }
                        $bookings_with_index = array_reverse($bookings_with_index);
                        ?>
                        <?php foreach ($bookings_with_index as $booking): 
                        $status = $booking['status'] ?? 'new';
                        $assigned = $booking['assigned_admin'] ?? null;
                        $orig_index = $booking['_index'];
                        ?>
                        <div class="message-card" data-index="<?php echo $orig_index; ?>">
                            <div class="message-header">
                                <div>
                                    <div class="message-from"><?php echo htmlspecialchars($booking['name']); ?></div>
                                    <div class="message-time"><?php echo htmlspecialchars($booking['timestamp']); ?></div>
                                    <?php if ($assigned): ?>
                                    <div class="assigned-admin">Řeší: <strong><?php echo htmlspecialchars($assigned); ?></strong></div>
                                    <?php endif; ?>
                                </div>
                                <div class="status-controls">
                                    <select class="status-select" onchange="updateStatus('bookings', <?php echo $orig_index; ?>, this.value, this)">
                                        <option value="new" <?php echo $status === 'new' ? 'selected' : ''; ?>>🆕 Nový</option>
                                        <option value="in_progress" <?php echo $status === 'in_progress' ? 'selected' : ''; ?>>⏳ V řešení</option>
                                        <option value="resolved" <?php echo $status === 'resolved' ? 'selected' : ''; ?>>✅ Vyřešeno</option>
                                    </select>
                                    <span class="service-type-badge"><?php echo htmlspecialchars($booking['service_type']); ?></span>
                                </div>
                            </div>
                            <?php if (!empty($booking['note'])): ?>
                            <div class="message-body"><?php echo nl2br(htmlspecialchars($booking['note'])); ?></div>
                            <?php endif; ?>
                            <div class="message-meta">
                                <div class="meta-item">
                                    <div class="meta-label">Email</div>
                                    <div class="meta-value"><a href="mailto:<?php echo htmlspecialchars($booking['email']); ?>"><?php echo htmlspecialchars($booking['email']); ?></a></div>
                                </div>
                                <div class="meta-item">
                                    <div class="meta-label">Telefon</div>
                                    <div class="meta-value"><?php echo htmlspecialchars($booking['phone']); ?></div>
                                </div>
                                <div class="meta-item">
                                    <div class="meta-label">SPZ vozidla</div>
                                    <div class="meta-value"><?php echo htmlspecialchars($booking['spz'] ?? 'Nezadáno'); ?></div>
                                </div>
                                <div class="meta-item">
                                    <div class="meta-label">Preferovaný termín</div>
                                    <div class="meta-value"><span class="date-badge"><?php echo htmlspecialchars($booking['preferred_date']); ?></span></div>
                                </div>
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
