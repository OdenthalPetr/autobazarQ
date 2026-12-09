<?php
// includes/header.php
// Detekuj zda jsme v admin sekci a nastavit správné cesty
$is_admin_page = isset($admin_page) && $admin_page === true;

// Sledování návštěvnosti (pouze pro veřejné stránky)
if (!$is_admin_page) {
    require_once __DIR__ . '/track-visit.php';
}

// Automatické zjistění base_path - funguje na localhost i na serveru
$script_dir = dirname($_SERVER['SCRIPT_NAME']);
$base_path = ($script_dir !== '/' && $script_dir !== '\\') ? rtrim($script_dir, '/') . '/' : '/';

// CSS cesty - relativní oproti aktuálnímu umístění
if ($is_admin_page) {
    // Admin stránka je v /admin/ složce
    $css_path = '../css';
} else {
    // Veřejné stránky jsou v root
    $css_path = 'css';
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, viewport-fit=cover">
    <meta name="format-detection" content="telephone=no">
    <meta name="theme-color" content="#c41e3a">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="description" content="Odenthal Autobazar - Prodej ojetin a nových vozů se zárukou. Servis, transparentní ceny.">
    <meta name="keywords" content="autobazar, ojetiny, prodej aut, servis">
    <meta name="google-adsense-account" content="ca-pub-6505078474431019">
    <title><?php echo $page_title ?? 'Odenthal Autobazar - Vaše důvěryhodný partner'; ?></title>
    <link rel="icon" type="image/jpeg" href="images/favico.jpg">
    <link rel="shortcut icon" type="image/jpeg" href="images/favico.jpg">
    <link rel="stylesheet" href="<?php echo $css_path; ?>/style.css">
    <link rel="stylesheet" href="<?php echo $css_path; ?>/responsive.css">
    <!-- Preconnect pro rychlejší načítání -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <!-- Schema.org markup -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org/",
      "@type": "AutoDealer",
      "name": "Odenthal Autobazar",
      "url": "https://odenthal-autobazar.cz",
      "telephone": "+420 123 456 789",
      "email": "info@odenthal-autobazar.cz",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "ulice",
        "addressLocality": "Žatec",
        "postalCode": "438 01",
        "addressCountry": "CZ"
      },
      "sameAs": ["https://www.facebook.com/odenthal-autobazar"]
    }
    </script>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-6505078474431019"
     crossorigin="anonymous"></script>
</head>
<body>
    <?php if (!$is_admin_page): ?>
    <header class="main-header">
        <div class="header-top">
            <div class="container">
                <div class="header-contact">
                    <span>📞 +420 606 031 358</span>
                    <span>📧 peta.odenthal@gmail.com</span>
                    <span>🕐 Po-Pá: 8:00-18:00, So: 9:00-14:00</span>
                </div>
            </div>
        </div>
        
        <nav class="main-nav">
            <div class="container">
                <div class="logo">
                    <h1>ODENTHAL AUTOBAZAR</h1>
                    <p class="tagline">Váš důvěryhodný partner</p>
                </div>
                
                <button class="hamburger" id="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                
                <ul class="nav-menu" id="nav-menu">
                    <li><a href="<?php echo $base_path; ?>index.php">Domů</a></li>
                    <li><a href="<?php echo $base_path; ?>vozovka.php">Nabídka vozů</a></li>
                    <li><a href="<?php echo $base_path; ?>sluzby.php">Služby</a></li>
                    <li><a href="<?php echo $base_path; ?>servis.php">Servis</a></li>
                    <li><a href="<?php echo $base_path; ?>o-nas.php">O nás</a></li>
                    <li><a href="<?php echo $base_path; ?>faq.php">FAQ</a></li>
                    <li><a href="<?php echo $base_path; ?>kontakt.php">Kontakt</a></li>
                </ul>
            </div>
        </nav>
    </header>
    <?php else: ?>
    <!-- Admin Header -->
    <header class="main-header" style="background: #2c3e50;">
        <nav class="main-nav">
            <div class="container">
                <div class="logo">
                    <h1>ADMIN PANEL</h1>
                    <p class="tagline">Správa webu</p>
                </div>
                <ul class="nav-menu" id="nav-menu" style="justify-content: flex-end;">
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="manage-cars.php">Vozidla</a></li>
                    <li><a href="add-car.php">Přidat vozidlo</a></li>
                    <li><a href="messages.php">Zprávy</a></li>
                    <li><a href="statistics.php">📊 Statistiky</a></li>
                    <li><a href="../index.php" style="color: #27ae60;">← Veřejná stránka</a></li>
                    <li><a href="../admin-logout.php" style="color: #c41e3a;">Odhlásit se</a></li>
                </ul>
            </div>
        </nav>
    </header>
    <?php endif; ?>