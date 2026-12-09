<?php
// Kontrola session zpráv - MUSÍ BÝT ÚPLNĚ PRVNÍ!
session_start();

$page_title = 'Nabídka vozů - Odenthal Autobazar | Ojetiny a nové vozy';
require_once 'includes/json-helper.php';
include 'includes/header.php';

// Načti session zprávy
$success_message = $_SESSION['preview_message'] ?? '';
$errors = $_SESSION['preview_errors'] ?? '';
unset($_SESSION['preview_message']);
unset($_SESSION['preview_errors']);

// Načti auta
$cars = getCarsFromJSON();

// Aplikuj řazení, pokud je zadáno
if (!empty($_GET['sort'])) {
    sortCars($cars, $_GET['sort']);
}
?>

<main>
    <!-- PAGE HEADER -->
    <section class="page-header">
        <div class="container">
            <h1>Naše vozovka</h1>
            <p>Procházejte naši nabídku více než 500 vozů. Transparentní ceny, ověřené vozy.</p>
        </div>
    </section>

    <div class="container">
        <!-- SUCCESS MESSAGE -->
        <?php if ($success_message): ?>
            <div style="background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 15px 20px; border-radius: 5px; margin-bottom: 30px; text-align: center; font-size: 16px;">
                ✓ <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>

        <!-- ERROR MESSAGES -->
        <?php if (!empty($errors)): ?>
            <div style="background-color: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 15px 20px; border-radius: 5px; margin-bottom: 30px;">
                <?php foreach ($errors as $error): ?>
                    <p style="margin: 5px 0;">✗ <?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- TOP BAR WITH SORT -->
        <div class="vozovka-toolbar">
            <div class="toolbar-left">
                <p class="results-count">Celkem <strong><?php echo count($cars); ?> vozů</strong></p>
            </div>
            <div class="toolbar-right">
                <label>Řazení:
                    <select id="sort-select" class="sort-select">
                        <option value="newest">Nejnovější</option>
                        <option value="price_asc">Cena (od nejnižší)</option>
                        <option value="price_desc">Cena (od nejvyšší)</option>
                        <option value="km_asc">Najeté km (nejméně)</option>
                        <option value="year_desc">Rok (nejnovější)</option>
                    </select>
                </label>
            </div>
        </div>

        <!-- CARS GRID FULL WIDTH -->
        <section class="vozovka-section">
            <div class="cars-grid-vozovka" id="cars-grid">
                <?php if (!empty($cars)): ?>
                    <?php foreach (array_slice($cars, 0, 18) as $car): ?>
                    <a href="detail-vozu.php?id=<?php echo $car['id']; ?>" class="car-card-vozovka car-card-link">
                        <div class="car-image-container">
                            <img src="<?php echo htmlspecialchars($car['image_path'] ?? 'images/placeholder.jpg'); ?>" alt="<?php echo htmlspecialchars($car['marka'] . ' ' . $car['model']); ?>" class="car-image">
                            <?php if (!empty($car['akce_aktivni']) && !empty($car['cena_akce'])): ?>
                                <span class="car-badge-sale">🔥 AKCE</span>
                            <?php elseif ($car['featured']): ?>
                                <span class="car-badge-featured">DOPORUČENO</span>
                            <?php endif; ?>
                        </div>
                        <div class="car-info">
                            <div class="car-header">
                                <h3><?php echo htmlspecialchars($car['marka'] . ' ' . $car['model']); ?></h3>
                                <span class="car-year"><?php echo $car['rok']; ?></span>
                            </div>
                            <div class="car-specs">
                                <span class="spec-item">
                                    <span class="spec-icon">🔌</span>
                                    <span class="spec-label"><?php echo number_format($car['najete_km'], 0, ',', ' '); ?> km</span>
                                </span>
                                <span class="spec-item">
                                    <span class="spec-icon">⛽</span>
                                    <span class="spec-label"><?php echo htmlspecialchars($car['palivo']); ?></span>
                                </span>
                                <span class="spec-item">
                                    <span class="spec-icon">⚙️</span>
                                    <span class="spec-label"><?php echo htmlspecialchars($car['prevodovka']); ?></span>
                                </span>
                            </div>
                            <div class="car-footer">
                                <?php if (!empty($car['akce_aktivni']) && !empty($car['cena_akce']) && $car['cena_akce'] < $car['cena']): ?>
                                    <div class="price-sale">
                                        <span class="price-old"><?php echo number_format($car['cena'], 0, ',', ' '); ?> Kč</span>
                                        <span class="price-badge">AKCE</span>
                                    </div>
                                    <p class="car-price car-price-action"><?php echo number_format($car['cena_akce'], 0, ',', ' '); ?> Kč</p>
                                <?php else: ?>
                                    <p class="car-price"><?php echo number_format($car['cena'], 0, ',', ' '); ?> Kč</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="text-align: center; padding: 60px 20px; grid-column: 1 / -1; font-size: 18px; color: #666;">Žádná vozidla k dispozici.</p>
                <?php endif; ?>
            </div>

            <!-- PAGINATION - pouze pokud je více než 18 aut -->
            <?php if (count($cars) > 18): ?>
            <div class="pagination">
                <button class="page-btn active">1</button>
                <button class="page-btn">2</button>
                <button class="page-btn">3</button>
                <button class="page-btn">Další →</button>
            </div>
            <?php endif; ?>

        </section>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

<script>
document.getElementById('sort-select').addEventListener('change', function() {
    const sortValue = this.value;
    window.location.href = '?sort=' + sortValue;
});
</script>
