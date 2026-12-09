<?php
$page_title = 'Detail vozu - Odenthal Autobazar';
require_once 'includes/json-helper.php';
include 'includes/header.php';

// Načti konkrétní vozidlo
$car_id = $_GET['id'] ?? 1;
$car = getCarById($car_id);

if (!$car) {
    echo '<div class="container" style="padding: 40px; text-align: center;"><p>Vozidlo nenalezeno.</p></div>';
    include 'includes/footer.php';
    exit;
}
?>

<main>
    <div class="container">
        <article class="car-detail-new">
            <!-- GALERIE - hlavní obrázek + náhledy -->
            <div class="detail-gallery-new">
                <?php 
                $images = !empty($car['images']) ? $car['images'] : [$car['image_path']];
                ?>
                <div class="main-image-wrapper" id="main-image-wrapper">
                    <?php if (count($images) > 1): ?>
                    <button class="image-nav-btn image-nav-prev" id="image-nav-prev">&#10094;</button>
                    <?php endif; ?>
                    <img id="main-car-image" src="<?php echo htmlspecialchars($images[0]); ?>" alt="<?php echo htmlspecialchars($car['marka'] . ' ' . $car['model']); ?>">
                    <?php if (count($images) > 1): ?>
                    <button class="image-nav-btn image-nav-next" id="image-nav-next">&#10095;</button>
                    <?php endif; ?>
                    <div class="image-zoom-hint">
                        <span>🔍 Klikněte pro zvětšení</span>
                    </div>
                    <div class="image-counter">
                        <span id="image-counter-current">1</span> / <?php echo count($images); ?>
                    </div>
                </div>
                
                <?php if (count($images) > 1): ?>
                <div class="thumbnail-strip">
                    <div class="thumbnail-container" id="thumbnail-container">
                        <?php foreach ($images as $index => $img): ?>
                        <div class="thumb-item <?php echo $index === 0 ? 'active' : ''; ?>" data-index="<?php echo $index; ?>">
                            <img src="<?php echo htmlspecialchars($img); ?>" alt="Náhled <?php echo $index + 1; ?>">
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- INFO & CTA -->
            <div class="detail-info">
                <h1><?php echo htmlspecialchars($car['marka'] . ' ' . $car['model']); ?> <?php echo $car['rok']; ?></h1>
                <?php if (!empty($car['akce_aktivni']) && !empty($car['cena_akce']) && $car['cena_akce'] < $car['cena']): ?>
                    <div class="detail-price-sale">
                        <span class="detail-price-old"><?php echo number_format($car['cena'], 0, ',', ' '); ?> Kč</span>
                        <span class="detail-sale-badge">🔥 SLEVA <?php echo round((1 - $car['cena_akce'] / $car['cena']) * 100); ?>%</span>
                    </div>
                    <p class="car-detail-price car-detail-price-action"><?php echo number_format($car['cena_akce'], 0, ',', ' '); ?> Kč</p>
                <?php else: ?>
                    <p class="car-detail-price"><?php echo number_format($car['cena'], 0, ',', ' '); ?> Kč</p>
                <?php endif; ?>
                
                <div class="detail-specs-main">
                    <div class="spec-row">
                        <span class="spec-label">Rok výroby:</span>
                        <span class="spec-value"><?php echo $car['rok']; ?></span>
                    </div>
                    <div class="spec-row">
                        <span class="spec-label">Najeté km:</span>
                        <span class="spec-value"><?php echo number_format($car['najete_km'], 0, ',', ' '); ?> km</span>
                    </div>
                    <div class="spec-row">
                        <span class="spec-label">Palivo:</span>
                        <span class="spec-value"><?php echo htmlspecialchars($car['palivo']); ?></span>
                    </div>
                    <div class="spec-row">
                        <span class="spec-label">Výkon:</span>
                        <span class="spec-value"><?php echo $car['vykkon_kw']; ?> kW (<?php echo $car['vykkon_k']; ?> k)</span>
                    </div>
                    <div class="spec-row">
                        <span class="spec-label">Převodovka:</span>
                        <span class="spec-value"><?php echo htmlspecialchars($car['prevodovka']); ?></span>
                    </div>
                    <div class="spec-row">
                        <span class="spec-label">Pohon:</span>
                        <span class="spec-value"><?php echo htmlspecialchars($car['pohon']); ?></span>
                    </div>
                    <div class="spec-row">
                        <span class="spec-label">Barva:</span>
                        <span class="spec-value"><?php echo htmlspecialchars($car['barva']); ?></span>
                    </div>
                    <div class="spec-row">
                        <span class="spec-label">VIN:</span>
                        <span class="spec-value"><?php echo htmlspecialchars($car['vin']); ?></span>
                    </div>
                </div>

                <!-- CTA BUTTONS -->
                <div class="detail-cta">
                    <a href="prohlidka.php?id=<?php echo $car_id; ?>" class="btn btn-primary btn-large">Domluvit si prohlídku</a>
                </div>


            </div>
        </article>

        <!-- DETAILED SPECS -->
        <section class="car-specifications">
            <h2>Detailní specifikace</h2>
            <div class="specs-grid">
                <div class="specs-column">
                    <h3>Motor a výkon</h3>
                    <ul>
                        <li><strong>Objem motoru:</strong> <?php echo $car['objem_motoru']; ?> ccm</li>
                        <li><strong>Výkon:</strong> <?php echo $car['vykkon_kw']; ?> kW (<?php echo $car['vykkon_k']; ?> k)</li>
                        <li><strong>Palivo:</strong> <?php echo htmlspecialchars($car['palivo']); ?></li>
                        <li><strong>Převodovka:</strong> <?php echo htmlspecialchars($car['prevodovka']); ?></li>
                        <li><strong>Pohon:</strong> <?php echo htmlspecialchars($car['pohon']); ?></li>
                    </ul>
                </div>
                <div class="specs-column">
                    <h3>Rozměry a údaje</h3>
                    <ul>
                        <li><strong>Rok výroby:</strong> <?php echo $car['rok']; ?></li>
                        <li><strong>Najeté km:</strong> <?php echo number_format($car['najete_km'], 0, ',', ' '); ?> km</li>
                        <li><strong>Barva:</strong> <?php echo htmlspecialchars($car['barva']); ?></li>
                        <li><strong>VIN:</strong> <?php echo htmlspecialchars($car['vin']); ?></li>
                        <li><strong>SPZ:</strong> <?php echo htmlspecialchars($car['spz']); ?></li>
                    </ul>
                </div>
                <div class="specs-column">
                    <h3>Stav vozidla</h3>
                    <ul>
                        <li><?php echo $car['s_zarukou'] ? '✓ <strong>Se zárukou</strong>' : '✗ Bez záruky'; ?></li>
                        <li><?php echo $car['bez_upravy'] ? '✓ <strong>Bez mechanických úprav</strong>' : '⚠ Byla provedena mechanická úprava'; ?></li>
                        <li><?php echo $car['featured'] ? '⭐ <strong>Doporučené vozidlo</strong>' : ''; ?></li>
                    </ul>
                </div>
                <div class="specs-column">
                    <h3>Popis vozidla</h3>
                    <ul>
                        <li><?php echo htmlspecialchars($car['popis'] ?? 'Detailní popis není dostupný'); ?></li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- SERVICE HISTORY -->
        <section class="service-history">
            <h2>Servisní záznamy</h2>
            <div class="history-timeline">
                <p style="text-align: center; color: #666; padding: 20px;">Servisní záznamy pro toto vozidlo nejsou dostupné. Kontaktujte nás pro více informací.</p>
            </div>
        </section>

        <!-- SIMILAR CARS -->
        <section class="similar-cars-section">
            <h2>Další vozy v nabídce</h2>
            <div class="similar-cars-grid">
                <?php 
                // Načti všechna auta kromě aktuálního
                $all_cars = getCarsFromJSON();
                $other_cars = array_filter($all_cars, function($c) use ($car) {
                    return $c['id'] !== $car['id'];
                });
                
                // Zamíchej a vyber 3
                shuffle($other_cars);
                $other_cars = array_slice($other_cars, 0, 3);
                
                if (empty($other_cars)): 
                ?>
                    <p class="no-similar">Momentálně nemáme další vozidla na skladě.</p>
                <?php else: 
                    foreach ($other_cars as $sim_car): 
                ?>
                <a href="detail-vozu.php?id=<?php echo $sim_car['id']; ?>" class="similar-car-card">
                    <div class="similar-car-image">
                        <img src="<?php echo htmlspecialchars($sim_car['image_path'] ?? 'images/placeholder.jpg'); ?>" alt="<?php echo htmlspecialchars($sim_car['marka'] . ' ' . $sim_car['model']); ?>">
                    </div>
                    <div class="similar-car-info">
                        <h3><?php echo htmlspecialchars($sim_car['marka'] . ' ' . $sim_car['model']); ?></h3>
                        <p class="similar-car-specs">
                            <?php echo sprintf('%02d/%d', rand(1,12), $sim_car['rok']); ?>, 
                            <?php echo number_format($sim_car['najete_km'], 0, ' ', ' '); ?> km<br>
                            <?php echo htmlspecialchars($sim_car['palivo']); ?>, 
                            <?php echo htmlspecialchars($sim_car['prevodovka']); ?>, 
                            <?php echo $sim_car['vykkon_kw']; ?> kW, 
                            <?php echo htmlspecialchars($sim_car['pohon']); ?>
                        </p>
                        <p class="similar-car-price"><?php echo number_format($sim_car['cena'], 0, ' ', ' '); ?> Kč</p>
                    </div>
                </a>
                <?php 
                    endforeach;
                endif;
                ?>
            </div>
        </section>

        <!-- PREVIEW MODAL -->
        <div id="preview-modal" class="modal" style="display: none;">
            <div class="modal-content">
                <span class="close" onclick="closeModal()">&times;</span>
                <h2>Domluvit si prohlídku</h2>
                <p class="modal-subtitle">Vyplňte prosím formulář a my vám brzy zavolíme</p>
                <p style="text-align: center; color: #666; padding: 20px;">Formulář se otevře na <a href="prohlidka.php?id=<?php echo $car_id; ?>" style="color: #d63031; font-weight: bold;">samostatné stránce</a>.</p>
            </div>
        </div>

        <!-- TEST DRIVE MODAL -->
        <div id="testdrive-modal" class="modal" style="display: none;">
            <div class="modal-content">
                <span class="close" onclick="closeTestDriveModal()">&times;</span>
                <h2>Zkusit si jízdu</h2>
                <p class="modal-subtitle">Objednejte si zkoušku vozu s našimi specialisty</p>
                <form action="/includes/process-testdrive.php" method="POST">
                    <input type="hidden" name="car_id" value="<?php echo $car_id; ?>">
                    
                    <div class="form-group">
                        <label>Vaše jméno *
                            <input type="text" name="name" required>
                        </label>
                    </div>
                    
                    <div class="form-group">
                        <label>Telefon *
                            <input type="tel" name="phone" required>
                        </label>
                    </div>
                    
                    <div class="form-group">
                        <label>Email *
                            <input type="email" name="email" required>
                        </label>
                    </div>
                    
                    <div class="form-group">
                        <label><input type="checkbox" name="agree" required> Souhlasím s podmínkami zkoušky vozu</label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Objednat si zkoušku</button>
                    <button type="button" class="btn btn-secondary btn-block" onclick="closeTestDriveModal()">Zrušit</button>
                </form>
            </div>
        </div>
    </div>

    <!-- LIGHTBOX -->
    <div id="lightbox" class="lightbox">
        <button class="lightbox-close" id="lightbox-close">&times;</button>
        <button class="lightbox-prev" id="lightbox-prev">&#10094;</button>
        <div class="lightbox-content">
            <img id="lightbox-img" src="" alt="Fotka vozu">
            <div class="lightbox-counter">
                <span id="lightbox-current">1</span> / <span id="lightbox-total"><?php echo count($images); ?></span>
            </div>
        </div>
        <button class="lightbox-next" id="lightbox-next">&#10095;</button>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

<script>
// Galerie a Lightbox
(function() {
    const images = <?php echo json_encode($images); ?>;
    let currentMainIndex = 0;
    let currentLightboxIndex = 0;

    const mainImageWrapper = document.getElementById('main-image-wrapper');
    const mainCarImage = document.getElementById('main-car-image');
    const imageCounterCurrent = document.getElementById('image-counter-current');
    const thumbnailContainer = document.getElementById('thumbnail-container');
    const thumbScrollLeft = document.getElementById('thumb-scroll-left');
    const thumbScrollRight = document.getElementById('thumb-scroll-right');
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxCurrent = document.getElementById('lightbox-current');
    const lightboxClose = document.getElementById('lightbox-close');
    const lightboxPrev = document.getElementById('lightbox-prev');
    const lightboxNext = document.getElementById('lightbox-next');
    const thumbItems = document.querySelectorAll('.thumb-item');
    const imageNavPrev = document.getElementById('image-nav-prev');
    const imageNavNext = document.getElementById('image-nav-next');

    // Změna hlavního obrázku
    function changeMainImage(index) {
        currentMainIndex = index;
        mainCarImage.src = images[index];
        if (imageCounterCurrent) {
            imageCounterCurrent.textContent = index + 1;
        }
        
        // Aktualizuj aktivní náhled
        thumbItems.forEach((thumb, i) => {
            thumb.classList.toggle('active', i === index);
        });
        
        // Scroll k aktivnímu náhledu
        if (thumbnailContainer && thumbItems[index]) {
            thumbItems[index].scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
        }
    }

    // Přepínání obrázků šipkami
    function navigateImage(direction) {
        let newIndex = currentMainIndex + direction;
        if (newIndex >= images.length) newIndex = 0;
        if (newIndex < 0) newIndex = images.length - 1;
        changeMainImage(newIndex);
    }

    // Scrollování náhledů
    function scrollThumbnails(direction) {
        if (thumbnailContainer) {
            thumbnailContainer.scrollBy({ left: direction * 200, behavior: 'smooth' });
        }
    }

    // Otevření lightboxu
    function openLightbox(index) {
        currentLightboxIndex = index;
        lightboxImg.src = images[index];
        lightboxCurrent.textContent = index + 1;
        lightbox.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    // Zavření lightboxu
    function closeLightbox() {
        lightbox.style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    // Změna obrázku v lightboxu
    function changeLightboxImage(direction) {
        currentLightboxIndex += direction;
        if (currentLightboxIndex >= images.length) currentLightboxIndex = 0;
        if (currentLightboxIndex < 0) currentLightboxIndex = images.length - 1;
        
        lightboxImg.src = images[currentLightboxIndex];
        lightboxCurrent.textContent = currentLightboxIndex + 1;
    }

    // Event listenery
    if (mainCarImage) {
        mainCarImage.addEventListener('click', function(e) {
            e.stopPropagation();
            openLightbox(currentMainIndex);
        });
    }

    // Šipky pro přepínání obrázků na hlavním obrázku
    if (imageNavPrev) {
        imageNavPrev.addEventListener('click', function(e) {
            e.stopPropagation();
            navigateImage(-1);
        });
    }

    if (imageNavNext) {
        imageNavNext.addEventListener('click', function(e) {
            e.stopPropagation();
            navigateImage(1);
        });
    }

    thumbItems.forEach(function(thumb) {
        thumb.addEventListener('click', function() {
            const index = parseInt(this.dataset.index);
            changeMainImage(index);
        });
    });

    if (thumbScrollLeft) {
        thumbScrollLeft.addEventListener('click', function() {
            scrollThumbnails(-1);
        });
    }

    if (thumbScrollRight) {
        thumbScrollRight.addEventListener('click', function() {
            scrollThumbnails(1);
        });
    }

    if (lightboxClose) {
        lightboxClose.addEventListener('click', closeLightbox);
    }

    if (lightboxPrev) {
        lightboxPrev.addEventListener('click', function(e) {
            e.stopPropagation();
            changeLightboxImage(-1);
        });
    }

    if (lightboxNext) {
        lightboxNext.addEventListener('click', function(e) {
            e.stopPropagation();
            changeLightboxImage(1);
        });
    }

    lightbox.addEventListener('click', function(e) {
        if (e.target === lightbox) {
            closeLightbox();
        }
    });

    // Klávesnice
    document.addEventListener('keydown', function(e) {
        if (lightbox.style.display === 'flex') {
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowRight') changeLightboxImage(1);
            if (e.key === 'ArrowLeft') changeLightboxImage(-1);
        }
    });
})();

// Modaly pro testovací jízdu
function requestTestDrive(carId) {
    document.getElementById('testdrive-modal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeTestDriveModal() {
    document.getElementById('testdrive-modal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

function closeModal() {
    var modal = document.getElementById('preview-modal');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}

// Zavřít modal při kliknutí mimo něj
window.onclick = function(event) {
    var modal = document.getElementById('preview-modal');
    var testdriveModal = document.getElementById('testdrive-modal');
    if (modal && event.target === modal) {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
    if (testdriveModal && event.target === testdriveModal) {
        testdriveModal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}
</script>
