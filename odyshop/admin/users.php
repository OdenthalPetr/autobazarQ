<?php
session_start();

/**
 * Admin - Správa uživatelů
 * Odenthal Autobazar
 */

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../admin-login.php');
    exit;
}

// Kontrola oprávnění
$can_manage_users = $_SESSION['admin_permissions']['manage_users'] ?? false;
if (!$can_manage_users) {
    header('Location: dashboard.php');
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

$preview_file = dirname(dirname(__FILE__)) . '/data/preview-log.json';
$previews = file_exists($preview_file) ? json_decode(file_get_contents($preview_file), true) : [];

// Načti uživatele
$users_file = dirname(dirname(__FILE__)) . '/data/admin-users.json';
$users = file_exists($users_file) ? json_decode(file_get_contents($users_file), true) : [];

// Zpracování akcí
$success_msg = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'create') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'editor';
        
        // Validace
        if (empty($name) || empty($email) || empty($password)) {
            $error_msg = 'Vyplňte všechna povinná pole.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error_msg = 'Zadejte platný email.';
        } elseif (strlen($password) < 6) {
            $error_msg = 'Heslo musí mít alespoň 6 znaků.';
        } else {
            // Kontrola duplicity emailu
            $email_exists = false;
            foreach ($users as $u) {
                if ($u['email'] === $email) {
                    $email_exists = true;
                    break;
                }
            }
            
            if ($email_exists) {
                $error_msg = 'Účet s tímto emailem již existuje.';
            } else {
                // Vytvoř nového uživatele
                $new_id = 1;
                foreach ($users as $u) {
                    if ($u['id'] >= $new_id) $new_id = $u['id'] + 1;
                }
                
                $permissions = [
                    'manage_cars' => isset($_POST['perm_cars']),
                    'manage_users' => isset($_POST['perm_users']),
                    'view_statistics' => isset($_POST['perm_stats']),
                    'manage_contacts' => isset($_POST['perm_contacts']),
                    'manage_bookings' => isset($_POST['perm_bookings']),
                    'manage_previews' => isset($_POST['perm_previews'])
                ];
                
                $new_user = [
                    'id' => $new_id,
                    'email' => $email,
                    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                    'name' => $name,
                    'role' => $role,
                    'permissions' => $permissions,
                    'created_at' => date('Y-m-d H:i:s'),
                    'last_login' => null,
                    'active' => true
                ];
                
                $users[] = $new_user;
                file_put_contents($users_file, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                $success_msg = 'Uživatel byl úspěšně vytvořen.';
            }
        }
    } elseif ($action === 'toggle_active') {
        $user_id = (int)($_POST['user_id'] ?? 0);
        foreach ($users as $idx => $u) {
            if ($u['id'] === $user_id && $u['id'] !== $_SESSION['admin_id']) {
                $users[$idx]['active'] = !$users[$idx]['active'];
                file_put_contents($users_file, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                $success_msg = $users[$idx]['active'] ? 'Účet byl aktivován.' : 'Účet byl deaktivován.';
                break;
            }
        }
    } elseif ($action === 'delete') {
        $user_id = (int)($_POST['user_id'] ?? 0);
        if ($user_id !== $_SESSION['admin_id']) {
            $users = array_values(array_filter($users, fn($u) => $u['id'] !== $user_id));
            file_put_contents($users_file, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            $success_msg = 'Účet byl smazán.';
        } else {
            $error_msg = 'Nemůžete smazat svůj vlastní účet.';
        }
    } elseif ($action === 'change_password') {
        $user_id = (int)($_POST['user_id'] ?? 0);
        $new_password = $_POST['new_password'] ?? '';
        
        if (strlen($new_password) < 6) {
            $error_msg = 'Heslo musí mít alespoň 6 znaků.';
        } else {
            foreach ($users as $idx => $u) {
                if ($u['id'] === $user_id) {
                    $users[$idx]['password_hash'] = password_hash($new_password, PASSWORD_DEFAULT);
                    file_put_contents($users_file, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                    $success_msg = 'Heslo bylo změněno.';
                    break;
                }
            }
        }
    }
    
    // Reload users after changes
    $users = file_exists($users_file) ? json_decode(file_get_contents($users_file), true) : [];
}

$page_title = 'Správa uživatelů | Admin';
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
        .users-grid {
            display: grid;
            gap: 20px;
        }
        
        .user-card {
            background: var(--admin-card);
            padding: 25px;
            border-radius: 12px;
            border: 1px solid var(--admin-border);
            display: grid;
            grid-template-columns: auto 1fr auto;
            gap: 20px;
            align-items: center;
        }
        
        .user-avatar {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--admin-primary), #ff6b6b);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }
        
        .user-info h3 {
            color: var(--admin-text);
            font-size: 18px;
            margin-bottom: 5px;
        }
        
        .user-email {
            color: var(--admin-text-muted);
            font-size: 14px;
            margin-bottom: 10px;
        }
        
        .user-meta {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .user-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .user-badge.admin {
            background: rgba(230, 57, 70, 0.2);
            color: var(--admin-primary);
        }
        
        .user-badge.editor {
            background: rgba(59, 130, 246, 0.2);
            color: #3b82f6;
        }
        
        .user-badge.active {
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
        }
        
        .user-badge.inactive {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
        }
        
        .user-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .btn-small {
            padding: 8px 14px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .btn-small.primary {
            background: var(--admin-primary);
            color: white;
        }
        
        .btn-small.secondary {
            background: var(--admin-border);
            color: var(--admin-text);
        }
        
        .btn-small.danger {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
        }
        
        .btn-small:hover {
            opacity: 0.8;
        }
        
        .create-form {
            background: var(--admin-card);
            padding: 30px;
            border-radius: 12px;
            border: 1px solid var(--admin-border);
            margin-bottom: 30px;
        }
        
        .create-form h3 {
            color: var(--admin-text);
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--admin-border);
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            color: var(--admin-text-muted);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--admin-border);
            border-radius: 8px;
            background: var(--admin-dark);
            color: var(--admin-text);
            font-size: 14px;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--admin-primary);
        }
        
        .permissions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .permission-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            background: rgba(0,0,0,0.2);
            border-radius: 8px;
        }
        
        .permission-item input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
        
        .permission-item label {
            color: var(--admin-text);
            font-size: 13px;
            cursor: pointer;
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .alert.success {
            background: rgba(34, 197, 94, 0.2);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #22c55e;
        }
        
        .alert.error {
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #ef4444;
        }
        
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.7);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .modal.active {
            display: flex;
        }
        
        .modal-content {
            background: var(--admin-card);
            padding: 30px;
            border-radius: 12px;
            max-width: 400px;
            width: 90%;
        }
        
        .modal-content h3 {
            color: var(--admin-text);
            margin-bottom: 20px;
        }
        
        .last-login {
            font-size: 12px;
            color: var(--admin-text-muted);
        }
        
        @media (max-width: 768px) {
            .user-card {
                grid-template-columns: 1fr;
                text-align: center;
            }
            
            .user-avatar {
                margin: 0 auto;
            }
            
            .user-actions {
                justify-content: center;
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
                    </a>
                    <a href="inquiries.php" class="admin-nav-link">
                        <span class="icon">❓</span>
                        Dotazy
                    </a>
                    <a href="servis-bookings.php" class="admin-nav-link">
                        <span class="icon">🔧</span>
                        Servis
                    </a>
                    <a href="previews.php" class="admin-nav-link">
                        <span class="icon">🚗</span>
                        Prohlídky
                    </a>
                </div>
                
                <div class="admin-nav-section">
                    <div class="admin-nav-title">Nastavení</div>
                    <a href="users.php" class="admin-nav-link active">
                        <span class="icon">👥</span>
                        Správa uživatelů
                    </a>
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
                        <span>Správa uživatelů</span>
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
                    <h1 class="admin-page-title">👥 Správa uživatelů</h1>
                    <p class="admin-page-subtitle">Správa přístupů a oprávnění do administrace</p>
                </div>
                
                <?php if ($success_msg): ?>
                <div class="alert success"><?php echo htmlspecialchars($success_msg); ?></div>
                <?php endif; ?>
                
                <?php if ($error_msg): ?>
                <div class="alert error"><?php echo htmlspecialchars($error_msg); ?></div>
                <?php endif; ?>
                
                <!-- Create Form -->
                <div class="create-form">
                    <h3>➕ Vytvořit nový účet</h3>
                    <form method="POST">
                        <input type="hidden" name="action" value="create">
                        
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Jméno *</label>
                                <input type="text" name="name" required placeholder="Jan Novák">
                            </div>
                            <div class="form-group">
                                <label>Email *</label>
                                <input type="email" name="email" required placeholder="jan@firma.cz">
                            </div>
                            <div class="form-group">
                                <label>Heslo *</label>
                                <input type="password" name="password" required placeholder="Min. 6 znaků">
                            </div>
                            <div class="form-group">
                                <label>Role</label>
                                <select name="role">
                                    <option value="editor">Editor</option>
                                    <option value="admin">Administrátor</option>
                                </select>
                            </div>
                        </div>
                        
                        <label style="display: block; color: var(--admin-text-muted); font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 15px;">Oprávnění</label>
                        <div class="permissions-grid">
                            <div class="permission-item">
                                <input type="checkbox" name="perm_cars" id="perm_cars" checked>
                                <label for="perm_cars">🚙 Správa vozidel</label>
                            </div>
                            <div class="permission-item">
                                <input type="checkbox" name="perm_contacts" id="perm_contacts" checked>
                                <label for="perm_contacts">💬 Kontakty</label>
                            </div>
                            <div class="permission-item">
                                <input type="checkbox" name="perm_bookings" id="perm_bookings" checked>
                                <label for="perm_bookings">🔧 Servis</label>
                            </div>
                            <div class="permission-item">
                                <input type="checkbox" name="perm_previews" id="perm_previews" checked>
                                <label for="perm_previews">🚗 Prohlídky</label>
                            </div>
                            <div class="permission-item">
                                <input type="checkbox" name="perm_stats" id="perm_stats">
                                <label for="perm_stats">📈 Statistiky</label>
                            </div>
                            <div class="permission-item">
                                <input type="checkbox" name="perm_users" id="perm_users">
                                <label for="perm_users">👥 Správa uživatelů</label>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn-small primary">Vytvořit účet</button>
                    </form>
                </div>
                
                <!-- Users List -->
                <h3 style="color: var(--admin-text); margin-bottom: 20px;">📋 Existující účty (<?php echo count($users); ?>)</h3>
                <div class="users-grid">
                    <?php foreach ($users as $user): ?>
                    <div class="user-card">
                        <div class="user-avatar">
                            <?php echo mb_substr($user['name'], 0, 1); ?>
                        </div>
                        <div class="user-info">
                            <h3><?php echo htmlspecialchars($user['name']); ?></h3>
                            <div class="user-email"><?php echo htmlspecialchars($user['email']); ?></div>
                            <div class="user-meta">
                                <span class="user-badge <?php echo $user['role']; ?>"><?php echo $user['role'] === 'admin' ? 'Administrátor' : 'Editor'; ?></span>
                                <span class="user-badge <?php echo $user['active'] ? 'active' : 'inactive'; ?>"><?php echo $user['active'] ? 'Aktivní' : 'Neaktivní'; ?></span>
                            </div>
                            <?php if ($user['last_login']): ?>
                            <div class="last-login">Poslední přihlášení: <?php echo htmlspecialchars($user['last_login']); ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="user-actions">
                            <?php if ($user['id'] !== $_SESSION['admin_id']): ?>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="action" value="toggle_active">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <button type="submit" class="btn-small secondary">
                                    <?php echo $user['active'] ? '🔒 Deaktivovat' : '🔓 Aktivovat'; ?>
                                </button>
                            </form>
                            <?php endif; ?>
                            
                            <button type="button" class="btn-small secondary" onclick="openPasswordModal(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['name']); ?>')">
                                🔑 Změnit heslo
                            </button>
                            
                            <?php if ($user['id'] !== $_SESSION['admin_id']): ?>
                            <form method="POST" style="display: inline;" onsubmit="return confirm('Opravdu chcete smazat tento účet?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <button type="submit" class="btn-small danger">🗑️ Smazat</button>
                            </form>
                            <?php else: ?>
                            <span class="btn-small" style="background: rgba(255,255,255,0.1); color: var(--admin-text-muted); cursor: default;">👤 Váš účet</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </main>
    </div>
    
    <!-- Password Change Modal -->
    <div class="modal" id="passwordModal">
        <div class="modal-content">
            <h3>🔑 Změnit heslo pro <span id="modalUserName"></span></h3>
            <form method="POST">
                <input type="hidden" name="action" value="change_password">
                <input type="hidden" name="user_id" id="modalUserId">
                <div class="form-group" style="margin-bottom: 20px;">
                    <label>Nové heslo</label>
                    <input type="password" name="new_password" required placeholder="Min. 6 znaků" minlength="6">
                </div>
                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn-small primary">Uložit</button>
                    <button type="button" class="btn-small secondary" onclick="closePasswordModal()">Zrušit</button>
                </div>
            </form>
        </div>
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
        
        function openPasswordModal(userId, userName) {
            document.getElementById('modalUserId').value = userId;
            document.getElementById('modalUserName').textContent = userName;
            document.getElementById('passwordModal').classList.add('active');
        }
        
        function closePasswordModal() {
            document.getElementById('passwordModal').classList.remove('active');
        }
    </script>
</body>
</html>
