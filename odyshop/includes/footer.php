<?php
// includes/footer.php
?>
    <footer class="main-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-section">
                    <h3>O nás</h3>
                    <p>Odenthal Autobazar - váš důvěryhodný partner pro nákup vozů s 15 lety zkušeností. Transparentnost, kvalita a zákaznický servis jsou naší prioritou.</p>
                </div>
                
                <div class="footer-section">
                    <h3>Rychlé odkazy</h3>
                    <ul>
                        <li><a href="vozovka.php">Vozovka</a></li>
                        <li><a href="sluzby.php">Služby</a></li>
                        <li><a href="servis.php">Servis</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Informace</h3>
                    <ul>
                        <li><a href="o-nas.php">O nás</a></li>
                        <li><a href="blog.php">Blog</a></li>
                        <li><a href="faq.php">FAQ</a></li>
                        <li><a href="kontakt.php">Kontakt</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Kontakt</h3>
                    <p>📞 +420 606 031 358</p>
                    <p>📧 peta.odenthal@gmail.com</p>
                    <p>📍  438 01 Žatec</p>
                    <p>🕐 Po-Pá: 8:00-18:00, So: 9:00-14:00</p>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2026 Odenthal Autobazar. Všechna práva vyhrazena.</p>
                <p><a href="podminky.php">Podmínky</a> | <a href="ochrana-osobnich-udaju.php">Ochrana osobních údajů</a> | <a href="admin-login.php" style="color: #666;">Admin</a></p>
            </div>
        </div>
    </footer>
    
    <!-- Cookie Banner -->
    <div id="cookieBanner" class="cookie-banner">
        <div class="cookie-content">
            <div class="cookie-text">
                <span class="cookie-icon">🍪</span>
                <p>Tento web používá cookies pro zlepšení vašeho zážitku. Používáním webu souhlasíte s jejich použitím.</p>
            </div>
            <div class="cookie-buttons">
                <button id="cookieAccept" class="cookie-btn cookie-accept">Přijmout vše</button>
                <button id="cookieReject" class="cookie-btn cookie-reject">Odmítnout</button>
                <a href="ochrana-osobnich-udaju.php" class="cookie-link">Více informací</a>
            </div>
        </div>
    </div>
    
    <script src="js/script.js"></script>
    
    <script>
    // Cookie Banner
    (function() {
        const banner = document.getElementById('cookieBanner');
        const acceptBtn = document.getElementById('cookieAccept');
        const rejectBtn = document.getElementById('cookieReject');
        
        // Zkontroluj, jestli už uživatel rozhodl
        if (!localStorage.getItem('cookieConsent')) {
            banner.classList.add('show');
        }
        
        acceptBtn.addEventListener('click', function() {
            localStorage.setItem('cookieConsent', 'accepted');
            banner.classList.remove('show');
        });
        
        rejectBtn.addEventListener('click', function() {
            localStorage.setItem('cookieConsent', 'rejected');
            banner.classList.remove('show');
        });
    })();
    </script>
</body>
</html>
