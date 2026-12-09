<?php
session_start();

/**
 * Admin - Upravit vozidlo
 * Odenthal Autobazar
 */

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../admin-login.php');
    exit;
}

require_once dirname(dirname(__FILE__)) . '/includes/json-helper.php';

// Získej ID vozidla
$car_id = (int)($_GET['id'] ?? 0);
if ($car_id <= 0) {
    header('Location: manage-cars.php');
    exit;
}

// Načti všechna vozidla
$cars = getCarsFromJSON();
$total_cars = count($cars);

// Najdi vozidlo
$car = null;
foreach ($cars as $c) {
    if ($c['id'] == $car_id) {
        $car = $c;
        break;
    }
}

if (!$car) {
    $_SESSION['error_message'] = 'Vozidlo nenalezeno!';
    header('Location: manage-cars.php');
    exit;
}

// Načti data pro sidebar
$messages_file = dirname(dirname(__FILE__)) . '/data/contact-log.json';
$messages = file_exists($messages_file) ? json_decode(file_get_contents($messages_file), true) : [];
$unread_messages = count(array_filter($messages ?? [], fn($m) => empty($m['read'])));

$bookings_file = dirname(dirname(__FILE__)) . '/data/booking-log.json';
$bookings = file_exists($bookings_file) ? json_decode(file_get_contents($bookings_file), true) : [];
$pending_bookings = count(array_filter($bookings ?? [], fn($b) => empty($b['confirmed'])));

$preview_file = dirname(dirname(__FILE__)) . '/data/preview-log.json';
$previews = file_exists($preview_file) ? json_decode(file_get_contents($preview_file), true) : [];

$page_title = 'Upravit vozidlo | Admin';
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
        /* Form specific styles */
        .form-card {
            background: var(--admin-card);
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid var(--admin-border);
        }
        
        .steps {
            display: flex;
            background: rgba(0,0,0,0.2);
            border-bottom: 1px solid var(--admin-border);
        }
        
        .step {
            flex: 1;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
            position: relative;
        }
        
        .step:not(:last-child)::after {
            content: '';
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 1px;
            height: 40px;
            background: var(--admin-border);
        }
        
        .step:hover {
            background: rgba(255,255,255,0.03);
        }
        
        .step.active {
            background: rgba(255,255,255,0.05);
            border-bottom-color: var(--admin-primary);
        }
        
        .step-num {
            width: 32px;
            height: 32px;
            background: var(--admin-border);
            color: var(--admin-text-muted);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 8px;
            transition: all 0.3s;
        }
        
        .step.active .step-num {
            background: var(--admin-primary);
            color: white;
        }
        
        .step.done .step-num {
            background: var(--admin-accent);
            color: white;
        }
        
        .step-label {
            font-size: 13px;
            color: var(--admin-text-muted);
            font-weight: 500;
        }
        
        .step.active .step-label {
            color: var(--admin-text);
        }
        
        .form-content {
            padding: 40px;
        }
        
        .tab-panel {
            display: none;
        }
        
        .tab-panel.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--admin-text);
            margin-bottom: 25px;
            padding-bottom: 12px;
            border-bottom: 2px solid var(--admin-border);
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }
        
        .form-grid.cols-3 {
            grid-template-columns: repeat(3, 1fr);
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
        }
        
        .form-group.full {
            grid-column: 1 / -1;
        }
        
        .form-group label {
            font-size: 13px;
            font-weight: 600;
            color: var(--admin-text);
            margin-bottom: 8px;
        }
        
        .form-group label .req {
            color: var(--admin-primary);
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            padding: 14px 16px;
            border: 2px solid var(--admin-border);
            border-radius: 10px;
            font-size: 15px;
            font-family: inherit;
            background: rgba(0,0,0,0.2);
            color: var(--admin-text);
            transition: all 0.2s;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--admin-primary);
            box-shadow: 0 0 0 4px rgba(230, 57, 70, 0.1);
        }
        
        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: var(--admin-text-muted);
        }
        
        .form-group select option {
            background: var(--admin-card);
            color: var(--admin-text);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        .form-group small {
            font-size: 12px;
            color: var(--admin-text-muted);
            margin-top: 6px;
        }
        
        /* Akční cena */
        .price-section {
            background: rgba(255, 193, 7, 0.1);
            border: 2px solid rgba(255, 193, 7, 0.3);
            border-radius: 12px;
            padding: 25px;
            margin-top: 25px;
        }
        
        .price-section h4 {
            color: var(--admin-warning);
            font-size: 16px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .price-grid {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 20px;
            align-items: end;
        }
        
        .sale-toggle {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            background: rgba(0,0,0,0.2);
            border: 2px solid var(--admin-border);
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .sale-toggle:hover {
            border-color: var(--admin-warning);
        }
        
        .sale-toggle.active {
            background: rgba(255, 193, 7, 0.15);
            border-color: var(--admin-warning);
        }
        
        .sale-toggle input {
            display: none;
        }
        
        .toggle-switch {
            width: 50px;
            height: 28px;
            background: var(--admin-border);
            border-radius: 20px;
            position: relative;
            transition: all 0.3s;
        }
        
        .toggle-switch::after {
            content: '';
            position: absolute;
            width: 22px;
            height: 22px;
            background: white;
            border-radius: 50%;
            top: 3px;
            left: 3px;
            transition: all 0.3s;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        
        .sale-toggle.active .toggle-switch {
            background: var(--admin-warning);
        }
        
        .sale-toggle.active .toggle-switch::after {
            left: 25px;
        }
        
        .toggle-label {
            font-weight: 600;
            color: var(--admin-text);
        }
        
        .sale-badge-preview {
            display: none;
            background: var(--admin-primary);
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
            text-align: center;
            margin-top: 15px;
        }
        
        .sale-badge-preview.visible {
            display: block;
        }
        
        /* Checkboxes */
        .checkbox-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        
        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px;
            background: rgba(0,0,0,0.2);
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s;
            border: 2px solid transparent;
        }
        
        .checkbox-item:hover {
            background: rgba(0,0,0,0.3);
        }
        
        .checkbox-item.checked {
            background: rgba(230, 57, 70, 0.1);
            border-color: var(--admin-primary);
        }
        
        .checkbox-item input {
            display: none;
        }
        
        .checkbox-box {
            width: 24px;
            height: 24px;
            border: 2px solid var(--admin-border);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            flex-shrink: 0;
        }
        
        .checkbox-item.checked .checkbox-box {
            background: var(--admin-primary);
            border-color: var(--admin-primary);
        }
        
        .checkbox-box::after {
            content: '✓';
            color: white;
            font-size: 14px;
            opacity: 0;
            transform: scale(0);
            transition: all 0.2s;
        }
        
        .checkbox-item.checked .checkbox-box::after {
            opacity: 1;
            transform: scale(1);
        }
        
        .checkbox-item span:last-child {
            color: var(--admin-text);
            font-weight: 500;
        }
        
        /* Photo Management */
        .current-photos {
            margin-bottom: 30px;
        }
        
        .current-photos > h4 {
            font-size: 14px;
            color: var(--admin-text-muted);
            margin-bottom: 15px;
        }
        
        .photo-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .photo-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            background: rgba(0,0,0,0.2);
            border: 2px solid var(--admin-border);
            border-radius: 12px;
            transition: all 0.2s;
        }
        
        .photo-item:hover {
            border-color: var(--admin-primary);
        }
        
        .photo-item.main {
            border-color: var(--admin-primary);
            background: rgba(230, 57, 70, 0.1);
        }
        
        .photo-controls {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        
        .photo-btn {
            width: 30px;
            height: 22px;
            border: none;
            background: var(--admin-border);
            border-radius: 5px;
            cursor: pointer;
            font-size: 11px;
            color: var(--admin-text-muted);
            transition: all 0.15s;
        }
        
        .photo-btn:hover:not(:disabled) {
            background: var(--admin-primary);
            color: white;
        }
        
        .photo-btn:disabled {
            opacity: 0.3;
            cursor: not-allowed;
        }
        
        .photo-thumb {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }
        
        .photo-info {
            flex: 1;
            min-width: 0;
        }
        
        .photo-name {
            font-weight: 600;
            font-size: 14px;
            color: var(--admin-text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .photo-size {
            font-size: 12px;
            color: var(--admin-text-muted);
            margin-top: 3px;
        }
        
        .photo-badge {
            background: var(--admin-primary);
            color: white;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .photo-delete {
            width: 36px;
            height: 36px;
            border: none;
            background: none;
            color: var(--admin-text-muted);
            font-size: 24px;
            cursor: pointer;
            border-radius: 8px;
            transition: all 0.2s;
        }
        
        .photo-delete:hover {
            background: var(--admin-primary);
            color: white;
        }
        
        .photo-summary {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            background: rgba(0,0,0,0.2);
            border-radius: 10px;
            margin-top: 20px;
        }
        
        .photo-count {
            font-weight: 600;
            color: var(--admin-text);
        }
        
        .clear-photos {
            background: none;
            border: 1px solid var(--admin-primary);
            color: var(--admin-primary);
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            transition: all 0.2s;
        }
        
        .clear-photos:hover {
            background: var(--admin-primary);
            color: white;
        }
        
        .upload-area {
            border: 3px dashed var(--admin-border);
            border-radius: 12px;
            padding: 40px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: rgba(0,0,0,0.2);
        }
        
        .upload-area:hover {
            border-color: var(--admin-primary);
            background: rgba(230, 57, 70, 0.05);
        }
        
        .upload-area.dragover {
            border-color: var(--admin-primary);
            background: rgba(230, 57, 70, 0.1);
        }
        
        .upload-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }
        
        .upload-area h4 {
            font-size: 16px;
            color: var(--admin-text);
            margin-bottom: 5px;
        }
        
        .upload-area p {
            color: var(--admin-text-muted);
            font-size: 13px;
        }
        
        /* Form Actions */
        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px solid var(--admin-border);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .form-content {
                padding: 25px 20px;
            }
            
            .form-grid,
            .form-grid.cols-3 {
                grid-template-columns: 1fr;
            }
            
            .checkbox-grid {
                grid-template-columns: 1fr;
            }
            
            .price-grid {
                grid-template-columns: 1fr;
            }
            
            .form-actions {
                flex-direction: column;
                gap: 15px;
            }
            
            .form-actions .admin-btn {
                width: 100%;
                justify-content: center;
            }
            
            .steps {
                flex-wrap: wrap;
            }
            
            .step {
                flex: 1 1 50%;
                padding: 15px 10px;
            }
            
            .step:not(:last-child)::after {
                display: none;
            }
            
            .step-label {
                font-size: 11px;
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
            <header class="admin-topbar">
                <div class="admin-topbar-left">
                    <button class="admin-mobile-toggle" id="mobile-toggle">☰</button>
                    <div class="admin-breadcrumb">
                        <a href="dashboard.php">Admin</a>
                        <span>/</span>
                        <a href="manage-cars.php">Vozidla</a>
                        <span>/</span>
                        <span>Upravit</span>
                    </div>
                </div>
                <div class="admin-topbar-right">
                    <a href="manage-cars.php" class="admin-btn admin-btn-secondary admin-btn-sm">
                        ← Zpět na seznam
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
            
            <div class="admin-content">
                <div class="admin-page-header">
                    <h1 class="admin-page-title">✏️ Upravit: <?php echo htmlspecialchars($car['marka'] . ' ' . $car['model']); ?></h1>
                    <p class="admin-page-subtitle">Úprava informací o vozidle ID #<?php echo $car['id']; ?></p>
                </div>
                
                <div class="form-card">
                    <div class="steps">
                        <div class="step active" data-tab="basic">
                            <div class="step-num">1</div>
                            <div class="step-label">Základní</div>
                        </div>
                        <div class="step" data-tab="tech">
                            <div class="step-num">2</div>
                            <div class="step-label">Technické</div>
                        </div>
                        <div class="step" data-tab="price">
                            <div class="step-num">3</div>
                            <div class="step-label">Cena</div>
                        </div>
                        <div class="step" data-tab="photos">
                            <div class="step-num">4</div>
                            <div class="step-label">Fotografie</div>
                        </div>
                        <div class="step" data-tab="options">
                            <div class="step-num">5</div>
                            <div class="step-label">Možnosti</div>
                        </div>
                    </div>
                    
                    <form method="POST" action="process-edit-car.php" enctype="multipart/form-data" id="editForm">
                        <input type="hidden" name="car_id" value="<?php echo $car['id']; ?>">
                        
                        <div class="form-content">
                            <!-- TAB: Základní údaje -->
                            <div class="tab-panel active" data-panel="basic">
                                <h3 class="section-title">📋 Základní informace</h3>
                                
                                <div class="form-grid">
                                    <div class="form-group">
                                        <label>Značka <span class="req">*</span></label>
                                        <select name="marka" required>
                                            <option value="">Vyberte značku</option>
                                            <?php
                                            $brands = ['skoda'=>'Škoda','vw'=>'Volkswagen','audi'=>'Audi','bmw'=>'BMW','mercedes'=>'Mercedes-Benz','ford'=>'Ford','toyota'=>'Toyota','hyundai'=>'Hyundai','kia'=>'Kia','peugeot'=>'Peugeot','renault'=>'Renault','opel'=>'Opel','dacia'=>'Dacia','seat'=>'SEAT','mazda'=>'Mazda','honda'=>'Honda','nissan'=>'Nissan','volvo'=>'Volvo','fiat'=>'Fiat','citroen'=>'Citroën'];
                                            foreach ($brands as $key => $name):
                                            ?>
                                            <option value="<?php echo $key; ?>" <?php echo ($car['marka'] == $key) ? 'selected' : ''; ?>><?php echo $name; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Model <span class="req">*</span></label>
                                        <input type="text" name="model" value="<?php echo htmlspecialchars($car['model']); ?>" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Rok výroby <span class="req">*</span></label>
                                        <input type="number" name="rok" value="<?php echo $car['rok']; ?>" min="1990" max="2026" required>
                                    </div>

                                    <div class="form-group">
                                        <label>VIN <span class="req">*</span></label>
                                        <input type="text" name="vin" value="<?php echo htmlspecialchars($car['vin']); ?>" maxlength="17" required>
                                    </div>

                                    <div class="form-group">
                                        <label>SPZ</label>
                                        <input type="text" name="spz" value="<?php echo htmlspecialchars($car['spz'] ?? ''); ?>">
                                    </div>

                                    <div class="form-group">
                                        <label>Najeté km <span class="req">*</span></label>
                                        <input type="number" name="najete_km" value="<?php echo $car['najete_km']; ?>" min="0" required>
                                    </div>

                                    <div class="form-group full">
                                        <label>Popis vozidla</label>
                                        <textarea name="popis" placeholder="Zadejte podrobný popis vozidla..."><?php echo htmlspecialchars($car['popis'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- TAB: Technické -->
                            <div class="tab-panel" data-panel="tech">
                                <h3 class="section-title">⚙️ Technické specifikace</h3>
                                
                                <div class="form-grid cols-3">
                                    <div class="form-group">
                                        <label>Palivo <span class="req">*</span></label>
                                        <select name="palivo" required>
                                            <option value="">Vyberte</option>
                                            <?php
                                            $fuels = ['benzin'=>'Benzín','diesel'=>'Diesel','lpg'=>'LPG','cng'=>'CNG','hybrid'=>'Hybrid','plugin-hybrid'=>'Plug-in Hybrid','elektro'=>'Elektro'];
                                            foreach ($fuels as $key => $name):
                                            ?>
                                            <option value="<?php echo $key; ?>" <?php echo ($car['palivo'] == $key) ? 'selected' : ''; ?>><?php echo $name; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Převodovka <span class="req">*</span></label>
                                        <select name="prevodovka" required>
                                            <option value="">Vyberte</option>
                                            <?php
                                            $trans = ['manual'=>'Manuální','automat'=>'Automatická','dsg'=>'DSG / S-Tronic','cvt'=>'CVT'];
                                            foreach ($trans as $key => $name):
                                            ?>
                                            <option value="<?php echo $key; ?>" <?php echo ($car['prevodovka'] == $key) ? 'selected' : ''; ?>><?php echo $name; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Pohon</label>
                                        <select name="pohon">
                                            <option value="">Vyberte</option>
                                            <?php
                                            $drives = ['predni'=>'Přední','zadni'=>'Zadní','4x4'=>'4x4 / AWD'];
                                            foreach ($drives as $key => $name):
                                            ?>
                                            <option value="<?php echo $key; ?>" <?php echo (($car['pohon'] ?? '') == $key) ? 'selected' : ''; ?>><?php echo $name; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Objem motoru (ccm)</label>
                                        <input type="number" name="objem_motoru" value="<?php echo $car['objem_motoru'] ?? ''; ?>" placeholder="např. 1968">
                                    </div>

                                    <div class="form-group">
                                        <label>Výkon (kW)</label>
                                        <input type="number" name="vykkon_kw" value="<?php echo $car['vykkon_kw'] ?? ''; ?>" placeholder="např. 110">
                                    </div>

                                    <div class="form-group">
                                        <label>Výkon (k)</label>
                                        <input type="number" name="vykkon_k" value="<?php echo $car['vykkon_k'] ?? ''; ?>" placeholder="např. 150">
                                    </div>

                                    <div class="form-group">
                                        <label>Barva</label>
                                        <input type="text" name="barva" value="<?php echo htmlspecialchars($car['barva'] ?? ''); ?>" placeholder="např. Černá metalíza">
                                    </div>

                                    <div class="form-group">
                                        <label>Karoserie</label>
                                        <select name="karoserie">
                                            <option value="">Vyberte</option>
                                            <?php
                                            $bodies = ['sedan'=>'Sedan','kombi'=>'Kombi','hatchback'=>'Hatchback','suv'=>'SUV','coupe'=>'Coupé','cabrio'=>'Kabriolet','mpv'=>'MPV','pickup'=>'Pickup'];
                                            foreach ($bodies as $key => $name):
                                            ?>
                                            <option value="<?php echo $key; ?>" <?php echo (($car['karoserie'] ?? '') == $key) ? 'selected' : ''; ?>><?php echo $name; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-grid" style="margin-top: 25px;">
                                    <div class="form-group full">
                                        <label>Servisní záznamy</label>
                                        <textarea name="service_records" placeholder="Historie servisu, provedené opravy..."><?php echo htmlspecialchars($car['service_records'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- TAB: Cena & Akce -->
                            <div class="tab-panel" data-panel="price">
                                <h3 class="section-title">💰 Cena a akční nabídka</h3>
                                
                                <div class="form-grid">
                                    <div class="form-group">
                                        <label>Běžná cena (Kč) <span class="req">*</span></label>
                                        <input type="number" name="cena" id="priceRegular" value="<?php echo $car['cena']; ?>" min="0" step="1000" required>
                                    </div>
                                </div>

                                <div class="price-section">
                                    <h4>🏷️ Akční nabídka</h4>
                                    
                                    <div class="price-grid">
                                        <div class="form-group">
                                            <label>Akční cena (Kč)</label>
                                            <input type="number" name="cena_akce" id="priceSale" value="<?php echo $car['cena_akce'] ?? ''; ?>" min="0" step="1000" placeholder="Ponechte prázdné pokud není akce">
                                        </div>

                                        <label class="sale-toggle <?php echo !empty($car['cena_akce']) ? 'active' : ''; ?>" id="saleToggle">
                                            <input type="checkbox" name="akce_aktivni" value="1" <?php echo !empty($car['cena_akce']) ? 'checked' : ''; ?>>
                                            <span class="toggle-switch"></span>
                                            <span class="toggle-label">Aktivovat akci</span>
                                        </label>
                                    </div>

                                    <div class="sale-badge-preview <?php echo !empty($car['cena_akce']) ? 'visible' : ''; ?>" id="saleBadge">
                                        🔥 SLEVA <span id="discountPercent"><?php 
                                            if (!empty($car['cena_akce']) && $car['cena'] > 0) {
                                                echo round((1 - $car['cena_akce'] / $car['cena']) * 100);
                                            } else {
                                                echo '0';
                                            }
                                        ?></span>% — Ušetříte <span id="discountAmount"><?php echo number_format(($car['cena'] - ($car['cena_akce'] ?? $car['cena'])), 0, ',', ' '); ?></span> Kč
                                    </div>
                                </div>
                            </div>

                            <!-- TAB: Fotografie -->
                            <div class="tab-panel" data-panel="photos">
                                <h3 class="section-title">📷 Fotografie vozidla</h3>
                                
                                <div class="current-photos">
                                    <h4>Aktuální fotografie (<span id="photoCount"><?php echo count($car['images'] ?? []); ?></span>)</h4>
                                    <div class="photo-list" id="photoList"></div>
                                    <input type="hidden" name="existing_images" id="existingImages" value='<?php echo json_encode($car['images'] ?? []); ?>'>
                                </div>

                                <input type="file" name="new_images[]" id="fileInput" multiple accept="image/*" hidden>
                                
                                <div class="upload-area" id="uploadArea">
                                    <div class="upload-icon">📷</div>
                                    <h4>Přidat nové fotografie</h4>
                                    <p>Klikněte pro výběr nebo přetáhněte soubory</p>
                                </div>

                                <div class="photo-list" id="newPhotosList" style="margin-top: 20px;"></div>
                            </div>

                            <!-- TAB: Možnosti -->
                            <div class="tab-panel" data-panel="options">
                                <h3 class="section-title">⚡ Volitelné možnosti</h3>
                                
                                <div class="checkbox-grid">
                                    <label class="checkbox-item <?php echo ($car['featured'] ?? false) ? 'checked' : ''; ?>">
                                        <input type="checkbox" name="featured" value="1" <?php echo ($car['featured'] ?? false) ? 'checked' : ''; ?>>
                                        <span class="checkbox-box"></span>
                                        <span>⭐ Doporučené vozidlo</span>
                                    </label>

                                    <label class="checkbox-item <?php echo ($car['s_zarukou'] ?? false) ? 'checked' : ''; ?>">
                                        <input type="checkbox" name="s_zarukou" value="1" <?php echo ($car['s_zarukou'] ?? false) ? 'checked' : ''; ?>>
                                        <span class="checkbox-box"></span>
                                        <span>🛡️ S prodlouženou zárukou</span>
                                    </label>

                                    <label class="checkbox-item <?php echo ($car['financovani_dostupne'] ?? false) ? 'checked' : ''; ?>">
                                        <input type="checkbox" name="financovani_dostupne" value="1" <?php echo ($car['financovani_dostupne'] ?? false) ? 'checked' : ''; ?>>
                                        <span class="checkbox-box"></span>
                                        <span>💳 Financování dostupné</span>
                                    </label>

                                    <label class="checkbox-item <?php echo ($car['bez_upravy'] ?? false) ? 'checked' : ''; ?>">
                                        <input type="checkbox" name="bez_upravy" value="1" <?php echo ($car['bez_upravy'] ?? false) ? 'checked' : ''; ?>>
                                        <span class="checkbox-box"></span>
                                        <span>✅ Bez mechanických úprav</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Form Actions -->
                            <div class="form-actions">
                                <a href="manage-cars.php" class="admin-btn admin-btn-secondary">← Zrušit</a>
                                <button type="submit" class="admin-btn admin-btn-primary">💾 Uložit změny</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
    
    <div class="admin-overlay" id="overlay"></div>

    <script>
        // === MOBILE SIDEBAR ===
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
        
        // === TABS ===
        document.querySelectorAll('.step').forEach(step => {
            step.addEventListener('click', () => {
                document.querySelectorAll('.step').forEach(s => s.classList.remove('active'));
                document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
                step.classList.add('active');
                document.querySelector(`[data-panel="${step.dataset.tab}"]`).classList.add('active');
            });
        });

        // === CHECKBOXES ===
        document.querySelectorAll('.checkbox-item').forEach(item => {
            item.addEventListener('click', (e) => {
                if (e.target.tagName === 'INPUT') return;
                const input = item.querySelector('input');
                input.checked = !input.checked;
                item.classList.toggle('checked', input.checked);
            });
        });

        // === SALE TOGGLE ===
        const saleToggle = document.getElementById('saleToggle');
        const saleBadge = document.getElementById('saleBadge');
        const priceRegular = document.getElementById('priceRegular');
        const priceSale = document.getElementById('priceSale');
        const saleCheckbox = saleToggle.querySelector('input');

        saleCheckbox.addEventListener('change', () => {
            saleToggle.classList.toggle('active', saleCheckbox.checked);
            updateSaleBadge();
        });

        priceRegular.addEventListener('input', updateSaleBadge);
        priceSale.addEventListener('input', updateSaleBadge);

        function updateSaleBadge() {
            const regular = parseInt(priceRegular.value) || 0;
            const sale = parseInt(priceSale.value) || 0;
            const isActive = saleCheckbox.checked;

            if (isActive && sale > 0 && regular > sale) {
                const discount = Math.round((1 - sale / regular) * 100);
                const savings = regular - sale;
                document.getElementById('discountPercent').textContent = discount;
                document.getElementById('discountAmount').textContent = savings.toLocaleString('cs-CZ');
                saleBadge.classList.add('visible');
            } else {
                saleBadge.classList.remove('visible');
            }
        }

        // === PHOTO MANAGEMENT ===
        let existingImages = <?php echo json_encode($car['images'] ?? []); ?>;
        let newPhotos = [];
        
        const fileInput = document.getElementById('fileInput');
        const uploadArea = document.getElementById('uploadArea');
        const photoList = document.getElementById('photoList');
        const newPhotosList = document.getElementById('newPhotosList');

        // Upload area events
        uploadArea.addEventListener('click', () => fileInput.click());
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });
        uploadArea.addEventListener('dragleave', () => uploadArea.classList.remove('dragover'));
        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            addNewPhotos(e.dataTransfer.files);
        });

        fileInput.addEventListener('change', (e) => {
            addNewPhotos(e.target.files);
        });

        function addNewPhotos(files) {
            const newFiles = Array.from(files).filter(f => f.type.startsWith('image/'));
            newPhotos = newPhotos.concat(newFiles);
            renderNewPhotos();
            syncNewFileInput();
        }

        // Render existing photos
        function renderExistingPhotos() {
            photoList.innerHTML = '';
            document.getElementById('photoCount').textContent = existingImages.length;

            if (existingImages.length === 0) {
                photoList.innerHTML = '<p style="color: var(--admin-text-muted); text-align: center; padding: 20px;">Žádné fotografie</p>';
                return;
            }

            existingImages.forEach((img, i) => {
                const div = document.createElement('div');
                div.className = 'photo-item' + (i === 0 ? ' main' : '');
                div.innerHTML = `
                    <div class="photo-controls">
                        <button type="button" class="photo-btn" onclick="moveExistingPhoto(${i}, -1)" ${i === 0 ? 'disabled' : ''}>▲</button>
                        <button type="button" class="photo-btn" onclick="moveExistingPhoto(${i}, 1)" ${i === existingImages.length - 1 ? 'disabled' : ''}>▼</button>
                    </div>
                    <img src="../${img}" class="photo-thumb" alt="">
                    <div class="photo-info">
                        <div class="photo-name">${img.split('/').pop()}</div>
                    </div>
                    ${i === 0 ? '<span class="photo-badge">★ Hlavní</span>' : ''}
                    <button type="button" class="photo-delete" onclick="deleteExistingPhoto(${i})">×</button>
                `;
                photoList.appendChild(div);
            });

            document.getElementById('existingImages').value = JSON.stringify(existingImages);
        }

        function moveExistingPhoto(index, direction) {
            const newIndex = index + direction;
            if (newIndex < 0 || newIndex >= existingImages.length) return;
            [existingImages[index], existingImages[newIndex]] = [existingImages[newIndex], existingImages[index]];
            renderExistingPhotos();
        }

        function deleteExistingPhoto(index) {
            if (!confirm('Smazat tuto fotografii?')) return;
            existingImages.splice(index, 1);
            renderExistingPhotos();
        }

        // Render new photos
        function renderNewPhotos() {
            newPhotosList.innerHTML = '';
            if (newPhotos.length === 0) return;

            const title = document.createElement('h4');
            title.style.cssText = 'font-size: 14px; color: var(--admin-text-muted); margin-bottom: 15px;';
            title.textContent = `Nové fotografie k nahrání (${newPhotos.length})`;
            newPhotosList.appendChild(title);

            newPhotos.forEach((file, i) => {
                const div = document.createElement('div');
                div.className = 'photo-item';
                div.id = 'new-photo-' + i;
                div.innerHTML = `
                    <div class="photo-controls">
                        <button type="button" class="photo-btn" onclick="moveNewPhoto(${i}, -1)" ${i === 0 ? 'disabled' : ''}>▲</button>
                        <button type="button" class="photo-btn" onclick="moveNewPhoto(${i}, 1)" ${i === newPhotos.length - 1 ? 'disabled' : ''}>▼</button>
                    </div>
                    <img src="" class="photo-thumb" id="new-thumb-${i}" alt="">
                    <div class="photo-info">
                        <div class="photo-name">${file.name}</div>
                        <div class="photo-size">${(file.size / 1024 / 1024).toFixed(2)} MB</div>
                    </div>
                    <button type="button" class="photo-delete" onclick="removeNewPhoto(${i})">×</button>
                `;
                newPhotosList.appendChild(div);

                const reader = new FileReader();
                reader.onload = (e) => {
                    const thumb = document.getElementById('new-thumb-' + i);
                    if (thumb) thumb.src = e.target.result;
                };
                reader.readAsDataURL(file);
            });

            // Summary
            const summary = document.createElement('div');
            summary.className = 'photo-summary';
            summary.innerHTML = `
                <span class="photo-count">📷 ${newPhotos.length} nových fotek</span>
                <button type="button" class="clear-photos" onclick="clearNewPhotos()">🗑️ Smazat vše</button>
            `;
            newPhotosList.appendChild(summary);
        }

        function moveNewPhoto(index, direction) {
            const newIndex = index + direction;
            if (newIndex < 0 || newIndex >= newPhotos.length) return;
            [newPhotos[index], newPhotos[newIndex]] = [newPhotos[newIndex], newPhotos[index]];
            renderNewPhotos();
            syncNewFileInput();
        }

        function removeNewPhoto(index) {
            newPhotos.splice(index, 1);
            renderNewPhotos();
            syncNewFileInput();
        }

        function clearNewPhotos() {
            if (!confirm('Smazat všechny nové fotografie?')) return;
            newPhotos = [];
            renderNewPhotos();
            syncNewFileInput();
        }

        function syncNewFileInput() {
            const dt = new DataTransfer();
            newPhotos.forEach(f => dt.items.add(f));
            fileInput.files = dt.files;
        }

        // Init
        renderExistingPhotos();
    </script>
</body>
</html>
