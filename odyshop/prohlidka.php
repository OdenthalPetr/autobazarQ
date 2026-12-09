<?php
// Kontrola session zpráv - MUSÍ BÝT ÚPLNĚ PRVNÍ!
session_start();

$page_title = 'Domluvit si prohlídku - Odenthal Autobazar';
require_once 'includes/json-helper.php';
include 'includes/header.php';

// Načti session zprávy
$success_message = $_SESSION['preview_message'] ?? '';
$errors = $_SESSION['preview_errors'] ?? [];
unset($_SESSION['preview_message']);
unset($_SESSION['preview_errors']);

// Načti data vozidla, pokud je ID zadáno
$car = null;
$car_id = isset($_GET['id']) ? (int)$_GET['id'] : null;

if ($car_id) {
    $cars = getCarsFromJSON();
    foreach ($cars as $c) {
        if ($c['id'] === $car_id) {
            $car = $c;
            break;
        }
    }
}
?>

<main>
    <!-- PAGE HEADER -->
    <section class="page-header">
        <div class="container">
            <h1>Domluvit si prohlídku vozidla</h1>
            <p>Vyplňte formulář a brzy se vám ozveme s nabídnutými časy</p>
        </div>
    </section>

    <div class="container" style="max-width: 900px; margin: 50px auto;">
        
        <!-- SUCCESS MESSAGE -->
        <?php if ($success_message): ?>
            <div style="background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 20px; border-radius: 5px; margin-bottom: 30px;">
                <h3 style="margin-top: 0;">✓ <?php echo htmlspecialchars($success_message); ?></h3>
                <p>Vrátit se na <a href="vozovka.php" style="color: #155724; font-weight: bold;">nabídku vozů</a></p>
            </div>
        <?php endif; ?>

        <!-- ERROR MESSAGES -->
        <?php if (!empty($errors)): ?>
            <div style="background-color: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 20px; border-radius: 5px; margin-bottom: 30px;">
                <h3 style="margin-top: 0;">Chyba při odeslání</h3>
                <?php foreach ($errors as $error): ?>
                    <p style="margin: 8px 0;">✗ <?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- FORM CONTAINER -->
        <div style="background-color: #f9f9f9; padding: 40px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            
            <!-- SELECTED CAR INFO -->
            <?php if ($car): ?>
            <div style="background-color: white; padding: 20px; border-radius: 5px; margin-bottom: 30px; border-left: 4px solid #d63031;">
                <p style="margin: 0; color: #666; font-size: 12px; text-transform: uppercase; letter-spacing: 1px;">Vybrané vozidlo</p>
                <h2 style="margin: 10px 0 0 0; font-size: 22px;">
                    <?php echo htmlspecialchars($car['marka'] . ' ' . $car['model']); ?> 
                    <span style="color: #666; font-size: 18px;"><?php echo $car['rok']; ?></span>
                </h2>
                <p style="margin: 10px 0 0 0; color: #d63031; font-weight: bold; font-size: 18px;">
                    <?php echo number_format($car['cena'], 0, ',', ' '); ?> Kč
                </p>
            </div>
            <?php endif; ?>

            <!-- FORM -->
            <form action="includes/process-preview.php" method="POST" onsubmit="return validateForm();">
                
                <input type="hidden" name="car_id" value="<?php echo $car_id ?: ''; ?>">

                <h3 style="margin-bottom: 25px; font-size: 18px; color: #333;">Vaše kontaktní údaje</h3>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">
                        Vaše jméno <span style="color: #d63031;">*</span>
                    </label>
                    <input type="text" name="name" required 
                           placeholder="Petr Novotný" 
                           style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">
                            Telefonní číslo <span style="color: #d63031;">*</span>
                        </label>
                        <input type="tel" name="phone" required 
                               placeholder="+420 725 123 456" 
                               style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">
                            Email <span style="color: #d63031;">*</span>
                        </label>
                        <input type="email" name="email" required 
                               placeholder="petr@email.com" 
                               style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                    </div>
                </div>

                <div style="margin-bottom: 30px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">
                        Vaše zpráva
                    </label>
                    <textarea name="message" rows="5" 
                              placeholder="Napište, co vás zajímá na tomto vozidle, případně své další požadavky..." 
                              style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box; font-family: inherit;"></textarea>
                </div>

                <!-- BUTTONS -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <a href="vozovka.php" class="btn btn-outline" style="text-align: center; padding: 14px; text-decoration: none;">
                        ← Zpět na nabídku
                    </a>
                    <button type="submit" class="btn btn-primary" style="padding: 14px; font-size: 16px; font-weight: 600; cursor: pointer;">
                        Odeslat žádost na prohlídku
                    </button>
                </div>

            </form>
        </div>

    </div>
</main>

<?php include 'includes/footer.php'; ?>

<script>
function validateForm() {
    const name = document.querySelector('input[name="name"]').value.trim();
    const email = document.querySelector('input[name="email"]').value.trim();
    const phone = document.querySelector('input[name="phone"]').value.trim();
    const carId = document.querySelector('input[name="car_id"]').value.trim();

    if (!name) {
        alert('Zadejte prosím vaše jméno');
        return false;
    }
    
    if (!email) {
        alert('Zadejte prosím váš email');
        return false;
    }
    
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert('Zadejte prosím platný email');
        return false;
    }
    
    if (!phone) {
        alert('Zadejte prosím vaše telefonní číslo');
        return false;
    }

    if (!carId) {
        alert('Vozidlo není vybrané. Vraťte se prosím na nabídku a vyberte vozidlo.');
        return false;
    }
    
    return true;
}
</script>
