<?php
/**
 * DIAGNOSTIKA - Kontrola správnosti struktura projektu
 * Otevřít: https://odyshop.eu/test-struktura.php
 */
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Diagnostika - Odenthal Autobazar</title>
    <link rel="icon" type="image/jpeg" href="images/favico.jpg">
    <link rel="shortcut icon" type="image/jpeg" href="images/favico.jpg">
    <style>
        body { font-family: Arial; max-width: 1000px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
        .status-ok { background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 12px; margin: 10px 0; border-radius: 4px; }
        .status-err { background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 12px; margin: 10px 0; border-radius: 4px; }
        .status-warn { background: #fff3cd; border: 1px solid #ffeaa7; color: #856404; padding: 12px; margin: 10px 0; border-radius: 4px; }
        h1 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        h2 { color: #34495e; margin-top: 30px; }
        code { background: #ecf0f1; padding: 2px 6px; border-radius: 3px; }
        .section { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    </style>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-6505078474431019"
         crossorigin="anonymous"></script>
</head>
<body>

<h1>🔧 Diagnostika - Kontrola struktury projektu</h1>

<div class="section">
    <h2>1️⃣ Základní informace o serveru</h2>
    <?php
    echo "<div class='status-ok'>";
    echo "<strong>PHP verze:</strong> " . phpversion() . "<br>";
    echo "<strong>Operační systém:</strong> " . php_uname() . "<br>";
    echo "<strong>Aktuální skript:</strong> " . $_SERVER['SCRIPT_FILENAME'] . "<br>";
    echo "<strong>Root projektu:</strong> " . dirname(__FILE__) . "<br>";
    echo "</div>";
    ?>
</div>

<div class="section">
    <h2>2️⃣ Kontrola důležitých souborů</h2>
    <?php
    $files = [
        'css/style.css' => 'Hlavní CSS',
        'css/responsive.css' => 'Responsive CSS',
        'includes/header.php' => 'Header include',
        'includes/footer.php' => 'Footer include',
        'includes/json-helper.php' => 'JSON helper',
        'index.php' => 'Domovská stránka',
        'vozovka.php' => 'Vozovka',
        'detail-vozu.php' => 'Detail vozidla',
        'prohlidka.php' => 'Stránka prohlídky',
        'data/cars.json' => 'Vozidla (JSON)',
        'data/preview-log.json' => 'Logy prohlídek',
    ];
    
    foreach ($files as $file => $desc) {
        $path = dirname(__FILE__) . '/' . $file;
        if (file_exists($path)) {
            $size = filesize($path);
            echo "<div class='status-ok'>✓ <strong>$desc</strong> (<code>$file</code>) - " . number_format($size/1024, 2) . " KB</div>";
        } else {
            echo "<div class='status-err'>✗ <strong>$desc</strong> (<code>$file</code>) - CHYBÍ!</div>";
        }
    }
    ?>
</div>

<div class="section">
    <h2>3️⃣ Kontrola CSS</h2>
    <?php
    $css_files = [
        'css/style.css',
        'css/responsive.css'
    ];
    
    echo "<p>Zkontroluj, zda se CSS soubory načítají:</p>";
    foreach ($css_files as $file) {
        $url = '/css/' . basename($file);
        $path = dirname(__FILE__) . '/' . $file;
        if (file_exists($path)) {
            echo "<div class='status-ok'>";
            echo "✓ <strong>" . basename($file) . "</strong><br>";
            echo "Lokální cesta: <code>$path</code><br>";
            echo "URL (otestuj v prohlížeči): <code>" . htmlspecialchars($url) . "</code><br>";
            echo "Nebo: <a href='" . htmlspecialchars($url) . "' target='_blank'>Otevřít v novém okně</a>";
            echo "</div>";
        }
    }
    ?>
</div>

<div class="section">
    <h2>4️⃣ Kontrola obrázků</h2>
    <?php
    $images_dir = dirname(__FILE__) . '/images';
    if (is_dir($images_dir)) {
        $images = glob($images_dir . '/*');
        echo "<div class='status-ok'>✓ Složka <code>/images</code> existuje - " . count($images) . " souborů</div>";
    } else {
        echo "<div class='status-err'>✗ Složka <code>/images</code> CHYBÍ!</div>";
    }
    
    $data_dir = dirname(__FILE__) . '/data';
    if (is_dir($data_dir)) {
        $files = glob($data_dir . '/*.json');
        echo "<div class='status-ok'>✓ Složka <code>/data</code> existuje - " . count($files) . " JSON souborů</div>";
    } else {
        echo "<div class='status-warn'>⚠ Složka <code>/data</code> CHYBÍ! (Data se nebudou ukládat)</div>";
    }
    ?>
</div>

<div class="section">
    <h2>5️⃣ Test PHP includu</h2>
    <?php
    $helper_file = dirname(__FILE__) . '/includes/json-helper.php';
    if (file_exists($helper_file)) {
        echo "<div class='status-ok'>✓ JSON helper existuje</div>";
        
        try {
            include $helper_file;
            if (function_exists('getCarsFromJSON')) {
                $cars = getCarsFromJSON();
                echo "<div class='status-ok'>✓ Funkce getCarsFromJSON() funguje - " . count($cars) . " vozidel</div>";
            } else {
                echo "<div class='status-err'>✗ Funkce getCarsFromJSON() nebyla nalezena</div>";
            }
        } catch (Exception $e) {
            echo "<div class='status-err'>✗ Chyba při loadování json-helper.php: " . $e->getMessage() . "</div>";
        }
    } else {
        echo "<div class='status-err'>✗ JSON helper CHYBÍ!</div>";
    }
    ?>
</div>

<div class="section">
    <h2>6️⃣ Co dělat, pokud CSS nefungují</h2>
    <ol>
        <li><strong>Otevři Developer Tools (F12)</strong> v prohlížeči</li>
        <li><strong>Jdi na Network tab</strong></li>
        <li><strong>Obnov stránku</strong> (Ctrl+R)</li>
        <li><strong>Klikni na prvý CSS soubor</strong> který je RED (nenačítá se)</li>
        <li><strong>V Request URL uvidíš špatnou cestu</strong></li>
        <li><strong>Pošli screenshot s URL, která se načítá</strong></li>
    </ol>
    
    <h3>Nejčastější chyby:</h3>
    <ul>
        <li><code>/odenthal-car-garage/css/style.css</code> ← ✗ CHYBA - špatná absolutní cesta</li>
        <li><code>css/style.css</code> ← ✓ SPRÁVNĚ - relativní cesta</li>
        <li><code>/css/style.css</code> ← ✓ SPRÁVNĚ - absolutní cesta od root</li>
    </ul>
</div>

<div class="section" style="background: #d1ecf1; border-left: 4px solid #0c5460;">
    <h2>⚡ Rychlá kontrola CSS v HTML</h2>
    <p>Pokud CSS nefungují, zkontroluj zdrojový kód stránky (Ctrl+U) a hledej řádky:</p>
    <code>&lt;link rel="stylesheet" href="..."&gt;</code>
    <p>Měly by vypadat takto:</p>
    <code>&lt;link rel="stylesheet" href="css/style.css"&gt;</code><br>
    <code>&lt;link rel="stylesheet" href="css/responsive.css"&gt;</code>
    <p><strong>NIKOLIV:</strong> <code>href="/odenthal-car-garage/css/style.css"</code></p>
</div>

<hr style="margin: 40px 0;">
<p style="text-align: center; color: #7f8c8d;">
    Diagnostika vygenerována: <?php echo date('d.m.Y H:i:s'); ?><br>
    <a href="javascript:location.reload()">Obnovit diagnostiku</a>
</p>

</body>
</html>
