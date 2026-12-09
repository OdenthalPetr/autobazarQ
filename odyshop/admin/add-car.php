<?php
session_start();

/**
 * Admin - Přidat nové vozidlo
 * Odenthal Autobazar
 */

// Kontrola přihlášení
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../admin-login.php');
    exit;
}

// Načti json-helper.php pro získání počtů
require_once dirname(dirname(__FILE__)) . '/includes/json-helper.php';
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

$page_title = 'Přidat vozidlo | Admin';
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
        
        .form-panel {
            display: none;
        }
        
        .form-panel.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .panel-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--admin-text);
            margin-bottom: 25px;
            padding-bottom: 15px;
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
            display: flex;
            align-items: center;
            gap: 5px;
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
            transition: all 0.2s;
            background: var(--admin-dark);
            color: var(--admin-text);
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--admin-primary);
            box-shadow: 0 0 0 4px rgba(230, 57, 70, 0.15);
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
        
        .form-group select option {
            background: var(--admin-dark);
            color: var(--admin-text);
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
            background: rgba(255,255,255,0.05);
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
            font-weight: bold;
            opacity: 0;
            transform: scale(0);
            transition: all 0.2s;
        }
        
        .checkbox-item.checked .checkbox-box::after {
            opacity: 1;
            transform: scale(1);
        }
        
        .checkbox-label {
            font-size: 14px;
            color: var(--admin-text);
        }
        
        /* Photo Upload */
        .upload-area {
            border: 3px dashed var(--admin-border);
            border-radius: 16px;
            padding: 50px 30px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: rgba(0,0,0,0.2);
        }
        
        .upload-area:hover,
        .upload-area.dragover {
            border-color: var(--admin-primary);
            background: rgba(230, 57, 70, 0.05);
        }
        
        .upload-icon {
            font-size: 64px;
            margin-bottom: 20px;
        }
        
        .upload-area h3 {
            font-size: 18px;
            color: var(--admin-text);
            margin-bottom: 8px;
        }
        
        .upload-area p {
            color: var(--admin-text-muted);
            font-size: 14px;
        }
        
        .photo-list {
            margin-top: 25px;
        }
        
        .photo-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            background: rgba(0,0,0,0.2);
            border: 2px solid var(--admin-border);
            border-radius: 12px;
            margin-bottom: 12px;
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
            background: var(--admin-danger);
            color: white;
        }
        
        .photo-summary {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            background: rgba(0,0,0,0.2);
            border-radius: 10px;
            margin-top: 15px;
        }
        
        .photo-count {
            color: var(--admin-text);
            font-weight: 500;
        }
        
        .clear-photos {
            background: none;
            border: none;
            color: var(--admin-danger);
            cursor: pointer;
            font-size: 14px;
            font-family: inherit;
        }
        
        .clear-photos:hover {
            text-decoration: underline;
        }
        
        /* Sale section */
        .sale-section {
            background: rgba(0,0,0,0.2);
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
        }
        
        .sale-section h4 {
            color: var(--admin-text);
            margin-bottom: 20px;
            font-size: 16px;
        }
        
        .sale-grid {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 20px;
            align-items: end;
        }
        
        .sale-toggle {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            padding: 14px 20px;
            background: var(--admin-border);
            border-radius: 10px;
            transition: all 0.3s;
        }
        
        .sale-toggle.active {
            background: var(--admin-primary);
        }
        
        .sale-toggle input {
            display: none;
        }
        
        .toggle-switch {
            width: 44px;
            height: 24px;
            background: rgba(255,255,255,0.2);
            border-radius: 12px;
            position: relative;
            transition: all 0.3s;
        }
        
        .toggle-switch::after {
            content: '';
            position: absolute;
            width: 18px;
            height: 18px;
            background: white;
            border-radius: 50%;
            top: 3px;
            left: 3px;
            transition: all 0.3s;
        }
        
        .sale-toggle.active .toggle-switch::after {
            left: 23px;
        }
        
        .toggle-label {
            color: white;
            font-weight: 600;
            font-size: 14px;
        }
        
        .sale-preview {
            background: var(--admin-primary);
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 16px;
            text-align: center;
            margin-top: 15px;
            opacity: 0;
            transform: translateY(-10px);
            transition: all 0.3s;
        }
        
        .sale-preview.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Form actions */
        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px solid var(--admin-border);
        }
        
        .btn {
            padding: 14px 28px;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        
        .btn-outline {
            background: transparent;
            color: var(--admin-text);
            border: 2px solid var(--admin-border);
        }
        
        .btn-outline:hover {
            background: rgba(255,255,255,0.05);
            border-color: var(--admin-text-muted);
        }
        
        .btn-primary {
            background: var(--admin-primary);
            color: white;
        }
        
        .btn-primary:hover {
            background: #d32f3f;
        }
        
        .btn-success {
            background: var(--admin-accent);
            color: var(--admin-dark);
        }
        
        .btn-success:hover {
            background: #3db88a;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .form-content {
                padding: 25px 20px;
            }
            
            .steps {
                flex-wrap: wrap;
            }
            
            .step {
                flex: 1 1 50%;
                padding: 15px 10px;
            }
            
            .step::after {
                display: none;
            }
            
            .form-grid,
            .form-grid.cols-3 {
                grid-template-columns: 1fr;
            }
            
            .checkbox-grid {
                grid-template-columns: 1fr;
            }
            
            .form-actions {
                flex-direction: column;
                gap: 15px;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
            
            .sale-grid {
                grid-template-columns: 1fr;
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
                    <a href="add-car.php" class="admin-nav-link active">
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
                        <span>Přidat vozidlo</span>
                    </div>
                </div>
                <div class="admin-topbar-right">
                    <a href="manage-cars.php" class="admin-btn admin-btn-secondary admin-btn-sm">
                        📋 Seznam vozidel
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
                    <h1 class="admin-page-title">Přidat nové vozidlo</h1>
                    <p class="admin-page-subtitle">Vyplňte údaje o novém vozidle pro přidání do nabídky</p>
                </div>
                
                <div class="form-card">
                    <!-- Steps Navigation -->
                    <div class="steps">
                        <div class="step active" data-step="1">
                            <div class="step-num">1</div>
                            <div class="step-label">Základní údaje</div>
                        </div>
                        <div class="step" data-step="2">
                            <div class="step-num">2</div>
                            <div class="step-label">Technické</div>
                        </div>
                        <div class="step" data-step="3">
                            <div class="step-num">3</div>
                            <div class="step-label">Fotografie</div>
                        </div>
                        <div class="step" data-step="4">
                            <div class="step-num">4</div>
                            <div class="step-label">Dokončení</div>
                        </div>
                    </div>
                    
                    <form method="POST" action="process-add-car.php" enctype="multipart/form-data" id="carForm">
                        <div class="form-content">
                            
                            <!-- STEP 1: Základní údaje -->
                            <div class="form-panel active" data-panel="1">
                                <h3 class="panel-title">Základní informace o vozidle</h3>
                                
                                <div class="form-grid">
                                    <div class="form-group">
                                        <label>Značka <span class="req">*</span></label>
                                        <input type="text" name="marka" list="marka-list" placeholder="Vyberte nebo napište značku" required autocomplete="off">
                                        <datalist id="marka-list">
                                            <option value="Škoda">
                                            <option value="Volkswagen">
                                            <option value="Audi">
                                            <option value="BMW">
                                            <option value="Mercedes-Benz">
                                            <option value="Ford">
                                            <option value="Toyota">
                                            <option value="Hyundai">
                                            <option value="Kia">
                                            <option value="Peugeot">
                                            <option value="Renault">
                                            <option value="Opel">
                                            <option value="Dacia">
                                            <option value="SEAT">
                                            <option value="Mazda">
                                            <option value="Honda">
                                            <option value="Nissan">
                                            <option value="Volvo">
                                            <option value="Fiat">
                                            <option value="Citroën">
                                            <option value="Alfa Romeo">
                                            <option value="Jeep">
                                            <option value="Land Rover">
                                            <option value="Porsche">
                                            <option value="Mini">
                                            <option value="Suzuki">
                                            <option value="Mitsubishi">
                                            <option value="Subaru">
                                            <option value="Lexus">
                                            <option value="Jaguar">
                                            <option value="Tesla">
                                        </datalist>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Model <span class="req">*</span></label>
                                        <input type="text" name="model" placeholder="např. Octavia, Golf, 3 Series..." required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Rok výroby <span class="req">*</span></label>
                                        <input type="number" name="rok" min="1990" max="2026" placeholder="2020" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Cena (Kč) <span class="req">*</span></label>
                                        <input type="number" name="cena" min="0" step="1000" placeholder="450000" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>VIN <span class="req">*</span></label>
                                        <input type="text" name="vin" placeholder="TMBF123456789ABC" maxlength="17" required>
                                        <small>17-místné identifikační číslo vozidla</small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>SPZ</label>
                                        <input type="text" name="spz" placeholder="1A2 3456">
                                    </div>
                                    
                                    <div class="form-group full">
                                        <label>Popis vozidla</label>
                                        <textarea name="popis" placeholder="Detailní popis stavu vozidla, výbavy, historie servisu..."></textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- STEP 2: Technické parametry -->
                            <div class="form-panel" data-panel="2">
                                <h3 class="panel-title">Technické specifikace</h3>
                                
                                <div class="form-grid cols-3">
                                    <div class="form-group">
                                        <label>Palivo <span class="req">*</span></label>
                                        <select name="palivo" required>
                                            <option value="">Vyberte</option>
                                            <option value="benzin">Benzín</option>
                                            <option value="diesel">Diesel</option>
                                            <option value="lpg">LPG</option>
                                            <option value="cng">CNG</option>
                                            <option value="hybrid">Hybrid</option>
                                            <option value="plugin-hybrid">Plug-in Hybrid</option>
                                            <option value="elektro">Elektro</option>
                                        </select>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Převodovka <span class="req">*</span></label>
                                        <select name="prevodovka" required>
                                            <option value="">Vyberte</option>
                                            <option value="manual">Manuální</option>
                                            <option value="automat">Automatická</option>
                                            <option value="dsg">DSG / S-Tronic</option>
                                            <option value="cvt">CVT</option>
                                        </select>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Najeté km <span class="req">*</span></label>
                                        <input type="number" name="najete_km" min="0" placeholder="45000" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Objem motoru (ccm)</label>
                                        <input type="number" name="objem_motoru" placeholder="1968">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Výkon (kW)</label>
                                        <input type="number" name="vykon_kw" placeholder="110">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Výkon (k)</label>
                                        <input type="number" name="vykon_k" placeholder="150">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Pohon</label>
                                        <select name="pohon">
                                            <option value="">Vyberte</option>
                                            <option value="predni">Přední</option>
                                            <option value="zadni">Zadní</option>
                                            <option value="4x4">4x4 / AWD</option>
                                        </select>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Barva</label>
                                        <input type="text" name="barva" placeholder="Stříbrná metalíza">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Karoserie</label>
                                        <select name="karoserie">
                                            <option value="">Vyberte</option>
                                            <option value="sedan">Sedan</option>
                                            <option value="kombi">Kombi</option>
                                            <option value="hatchback">Hatchback</option>
                                            <option value="suv">SUV</option>
                                            <option value="coupe">Coupé</option>
                                            <option value="cabrio">Kabriolet</option>
                                            <option value="mpv">MPV</option>
                                            <option value="pickup">Pickup</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="form-grid" style="margin-top: 30px;">
                                    <div class="form-group full">
                                        <label>Servisní záznamy</label>
                                        <textarea name="service_records" placeholder="Např.:&#10;06/2024 - Výměna oleje a filtrů (45 000 km)&#10;12/2023 - Výměna brzdových destiček&#10;06/2023 - Velká servisní prohlídka"></textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- STEP 3: Fotografie -->
                            <div class="form-panel" data-panel="3">
                                <h3 class="panel-title">Fotografie vozidla</h3>
                                
                                <div class="photo-section">
                                    <input type="file" name="images[]" id="fileInput" multiple accept="image/*" hidden>
                                    
                                    <div class="upload-area" id="uploadArea">
                                        <div class="upload-icon">📷</div>
                                        <h3>Přetáhněte fotky sem</h3>
                                        <p>nebo klikněte pro výběr souborů • JPG, PNG, WebP</p>
                                    </div>
                                    
                                    <div class="photo-list" id="photoList"></div>
                                </div>
                            </div>
                            
                            <!-- STEP 4: Dokončení -->
                            <div class="form-panel" data-panel="4">
                                <h3 class="panel-title">Cena a volitelné možnosti</h3>
                                
                                <!-- Akční cena sekce -->
                                <div class="sale-section">
                                    <h4>🏷️ Akční nabídka</h4>
                                    <div class="sale-grid">
                                        <div class="form-group">
                                            <label>Akční cena (Kč)</label>
                                            <input type="number" name="cena_akce" id="priceSale" min="0" step="1000" placeholder="Ponechte prázdné pokud není akce">
                                            <small>Zadejte nižší cenu pro vytvoření akční nabídky</small>
                                        </div>
                                        <label class="sale-toggle" id="saleToggle">
                                            <input type="checkbox" name="akce_aktivni" value="1">
                                            <span class="toggle-switch"></span>
                                            <span class="toggle-label">Aktivovat akci</span>
                                        </label>
                                    </div>
                                    <div class="sale-preview" id="salePreview">
                                        🔥 SLEVA <span id="discountPercent">0</span>%
                                    </div>
                                </div>
                                
                                <h4 style="margin: 30px 0 20px; color: var(--admin-text);">Další možnosti</h4>
                                
                                <div class="checkbox-grid">
                                    <label class="checkbox-item">
                                        <input type="checkbox" name="featured" value="1">
                                        <span class="checkbox-box"></span>
                                        <span class="checkbox-label">⭐ Doporučené vozidlo</span>
                                    </label>
                                    
                                    <label class="checkbox-item">
                                        <input type="checkbox" name="s_zarukou" value="1">
                                        <span class="checkbox-box"></span>
                                        <span class="checkbox-label">🛡️ S prodlouženou zárukou</span>
                                    </label>
                                    
                                    <label class="checkbox-item">
                                        <input type="checkbox" name="financovani_dostupne" value="1">
                                        <span class="checkbox-box"></span>
                                        <span class="checkbox-label">💳 Financování dostupné</span>
                                    </label>
                                    
                                    <label class="checkbox-item">
                                        <input type="checkbox" name="bez_upravy" value="1">
                                        <span class="checkbox-box"></span>
                                        <span class="checkbox-label">✅ Bez mechanických úprav</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Navigation Buttons -->
                            <div class="form-actions">
                                <button type="button" class="btn btn-outline" id="prevBtn" style="visibility: hidden;">
                                    ← Zpět
                                </button>
                                <button type="button" class="btn btn-primary" id="nextBtn">
                                    Další →
                                </button>
                                <button type="submit" class="btn btn-success" id="submitBtn" style="display: none;">
                                    💾 Uložit vozidlo
                                </button>
                            </div>
                        </div>
                    </form>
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
        
        // =============================================
        // MULTI-STEP FORM
        // =============================================
        
        let currentStep = 1;
        const totalSteps = 4;

        const steps = document.querySelectorAll('.step');
        const panels = document.querySelectorAll('.form-panel');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const submitBtn = document.getElementById('submitBtn');

        function showStep(step) {
            steps.forEach((s, i) => {
                s.classList.remove('active');
                if (i + 1 < step) s.classList.add('done');
                else s.classList.remove('done');
                if (i + 1 === step) s.classList.add('active');
            });

            panels.forEach(p => {
                p.classList.remove('active');
                if (parseInt(p.dataset.panel) === step) p.classList.add('active');
            });

            prevBtn.style.visibility = step === 1 ? 'hidden' : 'visible';
            
            if (step === totalSteps) {
                nextBtn.style.display = 'none';
                submitBtn.style.display = 'inline-flex';
            } else {
                nextBtn.style.display = 'inline-flex';
                submitBtn.style.display = 'none';
            }

            currentStep = step;
        }

        nextBtn.addEventListener('click', () => {
            if (currentStep < totalSteps) showStep(currentStep + 1);
        });

        prevBtn.addEventListener('click', () => {
            if (currentStep > 1) showStep(currentStep - 1);
        });

        steps.forEach(s => {
            s.addEventListener('click', () => {
                showStep(parseInt(s.dataset.step));
            });
        });

        // =============================================
        // CHECKBOXES
        // =============================================
        
        document.querySelectorAll('.checkbox-item').forEach(item => {
            const input = item.querySelector('input');
            if (input.checked) item.classList.add('checked');
            
            item.addEventListener('click', () => {
                input.checked = !input.checked;
                item.classList.toggle('checked', input.checked);
            });
        });

        // =============================================
        // PHOTO UPLOAD
        // =============================================
        
        const fileInput = document.getElementById('fileInput');
        const uploadArea = document.getElementById('uploadArea');
        const photoList = document.getElementById('photoList');
        
        let photos = [];

        uploadArea.addEventListener('click', () => fileInput.click());
        
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });
        
        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('dragover');
        });
        
        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            addPhotos(e.dataTransfer.files);
        });

        fileInput.addEventListener('change', (e) => {
            addPhotos(e.target.files);
        });

        function addPhotos(files) {
            const newFiles = Array.from(files).filter(f => f.type.startsWith('image/'));
            photos = photos.concat(newFiles);
            renderPhotos();
            syncFileInput();
        }

        function renderPhotos() {
            photoList.innerHTML = '';

            if (photos.length === 0) return;

            photos.forEach((file, i) => {
                const div = document.createElement('div');
                div.className = 'photo-item' + (i === 0 ? ' main' : '');
                div.id = 'photo-item-' + i;
                
                div.innerHTML = `
                    <div class="photo-controls">
                        <button type="button" class="photo-btn" onclick="movePhoto(${i}, -1)" ${i === 0 ? 'disabled' : ''}>▲</button>
                        <button type="button" class="photo-btn" onclick="movePhoto(${i}, 1)" ${i === photos.length - 1 ? 'disabled' : ''}>▼</button>
                    </div>
                    <img src="" class="photo-thumb" id="thumb-${i}" alt="">
                    <div class="photo-info">
                        <div class="photo-name">${file.name}</div>
                        <div class="photo-size">${(file.size / 1024 / 1024).toFixed(2)} MB</div>
                    </div>
                    ${i === 0 ? '<span class="photo-badge">★ Hlavní</span>' : ''}
                    <button type="button" class="photo-delete" onclick="removePhoto(${i})">×</button>
                `;
                
                photoList.appendChild(div);

                // Load thumbnail
                const reader = new FileReader();
                reader.onload = (e) => {
                    const thumb = document.getElementById('thumb-' + i);
                    if (thumb) thumb.src = e.target.result;
                };
                reader.readAsDataURL(file);
            });

            // Summary
            const summary = document.createElement('div');
            summary.className = 'photo-summary';
            summary.innerHTML = `
                <span class="photo-count">📷 Nahráno ${photos.length} ${photos.length === 1 ? 'fotka' : photos.length < 5 ? 'fotky' : 'fotek'}</span>
                <button type="button" class="clear-photos" onclick="clearPhotos()">🗑️ Smazat vše</button>
            `;
            photoList.appendChild(summary);
        }

        function movePhoto(index, direction) {
            const newIndex = index + direction;
            if (newIndex < 0 || newIndex >= photos.length) return;
            [photos[index], photos[newIndex]] = [photos[newIndex], photos[index]];
            renderPhotos();
            syncFileInput();
        }

        function removePhoto(index) {
            photos.splice(index, 1);
            renderPhotos();
            syncFileInput();
        }

        function clearPhotos() {
            if (!confirm('Smazat všechny fotografie?')) return;
            photos = [];
            renderPhotos();
            syncFileInput();
        }

        function syncFileInput() {
            const dt = new DataTransfer();
            photos.forEach(f => dt.items.add(f));
            fileInput.files = dt.files;
        }

        // =============================================
        // SALE TOGGLE
        // =============================================
        
        const saleToggle = document.getElementById('saleToggle');
        const salePreview = document.getElementById('salePreview');
        const priceSale = document.getElementById('priceSale');
        const priceRegular = document.querySelector('input[name="cena"]');
        const saleCheckbox = saleToggle.querySelector('input');

        saleCheckbox.addEventListener('change', () => {
            saleToggle.classList.toggle('active', saleCheckbox.checked);
            updateSalePreview();
        });

        priceSale.addEventListener('input', updateSalePreview);
        priceRegular.addEventListener('input', updateSalePreview);

        function updateSalePreview() {
            const regular = parseInt(priceRegular.value) || 0;
            const sale = parseInt(priceSale.value) || 0;
            const isActive = saleCheckbox.checked;

            if (isActive && sale > 0 && regular > sale) {
                const discount = Math.round((1 - sale / regular) * 100);
                document.getElementById('discountPercent').textContent = discount;
                salePreview.classList.add('visible');
            } else {
                salePreview.classList.remove('visible');
            }
        }
    </script>
</body>
</html>
