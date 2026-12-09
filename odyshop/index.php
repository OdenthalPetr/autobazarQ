<?php
$page_title = 'Odenthal Autobazar - Najděte svůj perfektní vůz';
require_once 'includes/json-helper.php';
include 'includes/header.php';

// Načti doporučená auta
$featured_cars = getFeaturedCars();
?>

<main>
    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hero-content">
            <h1>Najděte váš perfektní vůz</h1>
            <p class="hero-subtitle">Transparentní ceny, kvalitní vozy, profesionální servis</p>
            <div class="hero-cta">
                <a href="vozovka.php" class="btn btn-primary">Procházet vozidla</a>
                <a href="kontakt.php" class="btn btn-secondary">Domluvit prohlídku</a>
            </div>
            <p class="hero-benefits">✓ Prohlídky vozidel ✓ Bazar  ✓ Servis ✓Komisní prodej </p>
        </div>
    </section>

    <!-- Proč si vybrat Odenthal Autobazar -->
    <section class="why-us">
        <div class="container">
            <div class="section-header">
                <h2>Proč si vybrat Odenthal Autobazar?</h2>
                <p class="section-subtitle">Komplexní řešení pro péči o váš vůz s profesionálním přístupem</p>
            </div>
            <div class="benefits-grid">
                <div class="benefit-card">
                    <div class="benefit-card-inner">
                        <div class="benefit-icon-wrapper">
                            <div class="benefit-icon">🔧</div>
                        </div>
                        <h3>Profesionální servis</h3>
                        <p>Vlastní servisní středisko s certifikovanými mechaniky. Údržba, opravy, STK a registrace - vše na jednom místě.</p>
                        <a href="servis.php" class="btn btn-primary btn-sm">Objednat servis</a>
                    </div>
                </div>
                <div class="benefit-card">
                    <div class="benefit-card-inner">
                        <div class="benefit-icon-wrapper">
                            <div class="benefit-icon">⭐</div>
                        </div>
                        <h3>Prověření vozů</h3>
                        <p>Komplétní kontrola historie vozů, ověření VIN, kontakt na předchozí majitele. Bez překvapení při koupi.</p>
                        <a href="prohlidka.php" class="btn btn-primary btn-sm">Objednat prohlídku</a>
                    </div>
                </div>
                <div class="benefit-card">
                    <div class="benefit-card-inner">
                        <div class="benefit-icon-wrapper">
                            <div class="benefit-icon">🚗</div>
                        </div>
                        <h3>Nabídka vozů</h3>
                        <p>Stále aktualizovaná vozovka s více než 500 vozy. Od ekonomických městských vozů až po luxusní SUV.</p>
                        <a href="vozovka.php" class="btn btn-primary btn-sm">Prohlédnout nabídku</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURED CARS SECTION -->
    <section class="featured-cars">
        <div class="container">
            <h2>Doporučené vozy</h2>
            <p class="section-subtitle">Vybíráme pro vás nejlepší nabídky z naší vozovky</p>
            <div class="cars-grid">
                <?php if (!empty($featured_cars)): ?>
                    <?php foreach (array_slice($featured_cars, 0, 3) as $car): ?>
                    <a href="detail-vozu.php?id=<?php echo $car['id']; ?>" class="car-card car-card-link">
                        <div class="car-image">
                            <img src="<?php echo htmlspecialchars($car['image_path'] ?? 'images/placeholder.jpg'); ?>" alt="<?php echo htmlspecialchars($car['marka'] . ' ' . $car['model']); ?>">
                            <span class="car-type-badge">ojeté</span>
                        </div>
                        <div class="car-info">
                            <h3><?php echo htmlspecialchars($car['marka'] . ' ' . $car['model']); ?></h3>
                            <p class="car-specs-line"><?php echo $car['rok']; ?> • <?php echo number_format($car['najete_km'], 0, ',', ' '); ?> km • <?php echo htmlspecialchars($car['palivo']); ?> • <?php echo htmlspecialchars($car['prevodovka']); ?></p>
                            <div class="car-features">
                                <span class="feature-pill">Klimatizace</span>
                                <span class="feature-pill">Centrál</span>
                                <span class="feature-pill">ABS</span>
                            </div>
                            <div class="car-price-row">
                                <?php if (!empty($car['akce_aktivni']) && !empty($car['cena_akce']) && $car['cena_akce'] < $car['cena']): ?>
                                    <div class="price-main">
                                        <span class="price-old"><?php echo number_format($car['cena'], 0, ',', ' '); ?> Kč</span>
                                        <span class="car-price car-price-action"><?php echo number_format($car['cena_akce'], 0, ',', ' '); ?> Kč</span>
                                    </div>
                                <?php else: ?>
                                    <span class="car-price"><?php echo number_format($car['cena'], 0, ',', ' '); ?> Kč</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="text-align: center; padding: 20px; grid-column: 1 / -1;">Žádné doporučené vozy nejsou dostupné.</p>
                <?php endif; ?>
            </div>
            <div class="view-all">
                <a href="vozovka.php" class="btn btn-primary">Zobrazit všechny vozy</a>
            </div>
        </div>
    </section>

    <!-- SERVICES SECTION -->
    <section class="services-preview">
        <div class="container">
            <h2>Naše služby</h2>
            <div class="services-grid">
                <div class="service-item">
                    <h3>Prodej vozů</h3>
                    <p>Široká nabídka ojetin a nových vozů s kompletní dokumentací a zárukou.</p>
                    <a href="sluzby.php#prodej">Více →</a>
                </div>

                <div class="service-item">
                    <h3>Servis</h3>
                    <p>Komplexní servisní služby od STK až po generální opravy.</p>
                    <a href="servis.php">Více →</a>
                </div>
                <div class="service-item">
                    <h3>Pojištění</h3>
                    <p>Partnerství s pojišťovnami pro kompletní pojištění vozů.</p>
                    <a href="sluzby.php#pojisteni">Více →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section class="cta-section">
        <div class="container">
            <h2>Hledáte konkrétní vůz?</h2>
            <p>Naši specialisté vám pomohou najít přesně ten, který chcete</p>
            <form class="quick-search" action="/vozovka.php" method="GET">
                <select name="marka" placeholder="Značka vozu">
                    <option value="">Vyberte značku...</option>
                    <option value="skoda">Škoda</option>
                    <option value="vw">Volkswagen</option>
                    <option value="hyundai">Hyundai</option>
                </select>
                <input type="number" name="cena_min" placeholder="Cena od (Kč)">
                <input type="number" name="cena_max" placeholder="Cena do (Kč)">
                <button type="submit" class="btn btn-primary">Hledat</button>
            </form>
        </div>
    </section>

   

</main>

<?php include 'includes/footer.php'; ?>
