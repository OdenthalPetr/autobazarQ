<?php
session_start();

/**
 * Admin přihlášení
 * Odenthal Autobazar
 */

// Kontrola, pokud je uživatel již přihlášen
if (isset($_SESSION['admin_id'])) {
    header('Location: admin/dashboard.php');
    exit;
}

// Načti uživatele z JSON
$users_file = __DIR__ . '/data/admin-users.json';
$users = [];
if (file_exists($users_file)) {
    $users = json_decode(file_get_contents($users_file), true) ?? [];
}

// Zpracování přihlášení
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Základní ověření
    if (empty($email) || empty($password)) {
        $error = 'Vyplňte všechna pole.';
    } else {
        // Hledej uživatele v JSON
        $logged_user = null;
        foreach ($users as $idx => $user) {
            if ($user['email'] === $email && $user['active'] && password_verify($password, $user['password_hash'])) {
                $logged_user = $user;
                
                // Aktualizuj last_login
                $users[$idx]['last_login'] = date('Y-m-d H:i:s');
                file_put_contents($users_file, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                break;
            }
        }
        
        if ($logged_user) {
            $_SESSION['admin_id'] = $logged_user['id'];
            $_SESSION['admin_email'] = $logged_user['email'];
            $_SESSION['admin_name'] = $logged_user['name'];
            $_SESSION['admin_role'] = $logged_user['role'];
            $_SESSION['admin_permissions'] = $logged_user['permissions'];
            
            // Přesměrování
            header('Location: admin/dashboard.php');
            exit;
        } else {
            $error = 'Nesprávný email nebo heslo, nebo účet je deaktivovaný.';
        }
    }
}

$page_title = 'Přihlášení | Odenthal Autobazar - Admin';
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-6505078474431019">
    <title><?php echo $page_title; ?></title>
    <link rel="icon" type="image/jpeg" href="images/favico.jpg">
    <link rel="shortcut icon" type="image/jpeg" href="images/favico.jpg">
    <style>
        :root {
            --admin-primary: #e63946;
            --admin-dark: #1a1a2e;
            --admin-card: #16213e;
            --admin-border: #2a3a5c;
            --admin-text: #e8e8e8;
            --admin-text-muted: #8892a0;
            --admin-accent: #4ecca3;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--admin-dark);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 80%, rgba(230, 57, 70, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(78, 204, 163, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }
        
        .login-container {
            background: var(--admin-card);
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
            width: 100%;
            max-width: 420px;
            padding: 50px 40px;
            position: relative;
            border: 1px solid var(--admin-border);
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .login-logo {
            font-size: 50px;
            margin-bottom: 15px;
        }
        
        .login-header h1 {
            color: var(--admin-text);
            font-size: 26px;
            margin-bottom: 8px;
            font-weight: 700;
        }
        
        .login-header h1 span {
            color: var(--admin-primary);
        }
        
        .login-header p {
            color: var(--admin-text-muted);
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: var(--admin-text);
            font-weight: 600;
            font-size: 14px;
        }
        
        .form-group input {
            width: 100%;
            padding: 15px 18px;
            border: 2px solid var(--admin-border);
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s;
            background: var(--admin-dark);
            color: var(--admin-text);
        }
        
        .form-group input::placeholder {
            color: var(--admin-text-muted);
        }
        
        .form-group input:focus {
            outline: none;
            border-color: var(--admin-primary);
            box-shadow: 0 0 0 4px rgba(230, 57, 70, 0.15);
        }
        
        .btn-login {
            width: 100%;
            padding: 16px;
            background: var(--admin-primary);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }
        
        .btn-login:hover {
            background: #d32f3f;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(230, 57, 70, 0.3);
        }
        
        .alert {
            padding: 15px 18px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 14px;
            font-weight: 500;
        }
        
        .alert-error {
            background: rgba(239, 68, 68, 0.15);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }
        
        .alert-success {
            background: rgba(78, 204, 163, 0.15);
            color: var(--admin-accent);
            border: 1px solid rgba(78, 204, 163, 0.3);
        }
        
        .login-footer {
            text-align: center;
            margin-top: 30px;
            color: var(--admin-text-muted);
            font-size: 12px;
        }
        
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: var(--admin-text-muted);
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s;
        }
        
        .back-link:hover {
            color: var(--admin-accent);
        }
    </style>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-6505078474431019"
         crossorigin="anonymous"></script>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="login-logo">🚗</div>
            <h1>Odenthal <span>Admin</span></h1>
            <p>Přihlášení do administrace</p>
        </div>
        
        <?php if (!empty($error)): ?>
        <div class="alert alert-error">
            ⚠️ <?php echo htmlspecialchars($error); ?>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
        <div class="alert alert-success">
            ✅ <?php echo htmlspecialchars($success); ?>
        </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="email">Email</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    required
                    placeholder="Zadejte email"
                    autocomplete="email"
                >
            </div>
            
            <div class="form-group">
                <label for="password">Heslo</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required
                    placeholder="Zadejte heslo"
                    autocomplete="current-password"
                >
            </div>
            
            <button type="submit" class="btn-login">Přihlásit se</button>
        </form>
        
        <a href="index.php" class="back-link">← Zpět na web</a>
        
        <div class="login-footer">
            <p>&copy; <?php echo date('Y'); ?> Odenthal Autobazar</p>
        </div>
    </div>
</body>
</html>
