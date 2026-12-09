<?php
$page_title = 'Služby - Odenthal Autobazar | Prodej, Servis, Pojištění';
include 'includes/header.php';
?>

<main>
    <!-- PAGE HEADER -->
    <section class="page-header">
        <div class="container">
            <h1>Naše služby</h1>
            <p>Komplexní řešení pro nákup a péči o váš vůz</p>
        </div>
    </section>

    <div class="container">
        <!-- PRODEJ VOZŮ -->
        <section class="service-detail" id="prodej">
            <h2>Prodej vozů</h2>
            <div class="service-content">
                <div class="service-text">
                    <h3>Najděte svůj vůz</h3>
                    <p>Máme stále aktualizovanou nabídku více než 500 vozů. Od ekonomických městských vozů až po luxusní SUV, máme v naší vozovce něco pro každého.</p>
                    
                    <h4>Co získáte při nákupu:</h4>
                    <ul class="service-features">
                        <li>✓ Kompletní diagnostika vozů</li>
                        <li>✓ Původní dokumenty a doklady</li>
                        <li>✓ Ověření VIN a historie vozidla</li>
                        <li>✓ Prodloužená záruka na vybrané vozy</li>
                        <li>✓ Soupis vad a hlášení o technickém stavu</li>
                        <li>✓ Pomoc s registrací</li>
                        <li>✓ Doživotní technická podpora</li>
                    </ul>
                </div>
                <div class="service-image">
                    <img src="images/duke.jpg" alt="Prodej vozů" style="max-width: 300px; height: auto;">
                </div>
            </div>
            <div class="service-cta">
                <a href="vozovka.php" class="btn btn-primary">Procházet vozovku</a>
            </div>
        </section>



        <!-- SERVIS -->
        <section class="service-detail" id="servis">
            <h2>Servis a údržba</h2>
            <div class="service-content">
                <div class="service-text">
                    <h3>Péče o váš vůz</h3>
                    <p>Provozujeme vlastní servisní středisko s moderním vybavením a certifikovanými mechaniky. Zabezpečujeme údržbu, opravy a speciální služby.</p>
                    
                    <h4>Servisní služby:</h4>
                    <ul class="service-features">
                        <li>✓ Pravidelná údržba a inspekce</li>
                        <li>✓ Výměna oleje a filtrů</li>
                        <li>✓ Opravy motoru a převodovky</li>
                        <li>✓ Brzdový systém</li>
                        <li>✓ Klimatizace a topení</li>
                        <li>✓ Elektrika a elektronika</li>
                        <li>✓ Pneumatiky a kola</li>
                        <li>✓ Karoserie a lakování</li>
                    </ul>
                </div>
                <div class="service-image">
                    <img src="images/placeholder-service-3.jpg" alt="Servis">
                </div>
            </div>
            <div class="service-cta">
                <a href="servis.php" class="btn btn-primary">O servisu</a>
            </div>
        </section>

       <!-- STK A EMISNÍ KONTROLA -->
        <section class="service-detail">
            <h2>STK a emisní kontrola</h2>
            <div class="service-content">
                <div class="service-text">
                    <h3>Technické prohlídky</h3>
                    <p>Provádíme státní technické prohlídky vozidel dle platné legislativy. Máme autorizaci pro STK i emisní kontroly.</p>
                    
                    <h4>Naše nabídka:</h4>
                    <ul class="service-features">
                        <li>✓ Státní technická prohlídka (STK)</li>
                        <li>✓ Emisní kontrola EU</li>
                        <li>✓ Registrační záležitosti</li>
                        <li>✓ Výměna registračních značek</li>
                        <li>✓ Doklady o technickém stavu</li>
                        <li>✓ Pondělí-pátek: 8:00-18:00</li>
                        <li>✓ Sobota: 9:00-14:00</li>
                    </ul>
                </div>
                <div class="service-image">
                    <img src="" alt="STK">
                </div>
            </div>
        </section>
       
       
       
        <!-- POJIŠTĚNÍ -->
        <section class="service-detail" id="pojisteni">
            <h2>Pojištění</h2>
            <div class="service-content">
                <div class="service-image">
                    <img src="images/placeholder-service-4.jpg" alt="Pojištění">
                </div>
                <div class="service-text">
                    <h3>Pojistný servis</h3>
                    <p>Jsme partnerem vybraných pojišťoven a můžeme vám pomoci vybrat vhodné pojistné krytí pro váš vůz. Nabízíme oba druhy pojištění: povinné ručení a havarijní pojištění.</p>
                    
                    <h4>Pojistné služby:</h4>
                    <ul class="service-features">
                        <li>✓ Povinné ručení</li>
                        <li>✓ Havarijní pojištění</li>
                        <li>✓ Asistence 24/7</li>
                        <li>✓ Pojistné služby bez spoluúčasti</li>
                        <li>✓ Možnost slev za loajalitu</li>
                        <li>✓ Pojistka během jednoho dne</li>
                        <li>✓ Zprostředkování pojistného podání</li>
                    </ul>
                </div>
            </div>
        </section>

        

        <!-- CONTACT CTA -->
        <section class="services-cta">
            <h2>Zájmá vás některá ze služeb?</h2>
            <p>Kontaktujte nás a my vám rádi poskytneme více informací a najdeme pro vás best řešení</p>
            <div class="contact-methods">
                <a href="tel:+420123456789" class="contact-method">
                    <h3>📞 Zavolat</h3>
                    <p>+420 123 456 789</p>
                </a>
                <a href="mailto:info@odenthal-autobazar.cz" class="contact-method">
                    <h3>📧 Email</h3>
                    <p>info@odenthal-autobazar.cz</p>
                </a>
                <a href="kontakt.php" class="contact-method">
                    <h3>💬 Formulář</h3>
                    <p>Zaslat zprávu</p>
                </a>
            </div>
        </section>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

<style>
.service-detail {
    padding: 60px 0;
    border-bottom: 1px solid var(--border-color);
}

.service-detail h2 {
    font-size: 32px;
    margin-bottom: 40px;
    color: var(--dark-text);
}

.service-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    align-items: center;
    margin-bottom: 30px;
}

.service-text h3 {
    font-size: 24px;
    margin-bottom: 15px;
    color: var(--dark-text);
}

.service-text p {
    color: var(--light-text);
    margin-bottom: 20px;
    line-height: 1.8;
}

.service-text h4 {
    font-size: 16px;
    margin: 20px 0 15px;
    color: var(--secondary-color);
}

.service-features {
    list-style: none;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.service-features li {
    padding: 8px 0;
    color: var(--dark-text);
}

.service-image img {
    width: 100%;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
}

.service-cta {
    text-align: center;
}

.services-cta {
    padding: 60px 0;
    text-align: center;
    background: linear-gradient(135deg, var(--light-bg) 0%, #f8f9fa 100%);
    border-radius: 10px;
    margin: 40px 0;
}

.services-cta h2 {
    font-size: 32px;
    margin-bottom: 15px;
}

.services-cta > p {
    color: var(--light-text);
    margin-bottom: 40px;
    font-size: 16px;
}

.contact-methods {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
}

.contact-method {
    background: white;
    padding: 30px;
    border-radius: 10px;
    text-decoration: none;
    color: inherit;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

.contact-method:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.contact-method h3 {
    font-size: 18px;
    margin-bottom: 8px;
    color: var(--primary-color);
}

.contact-method p {
    color: var(--light-text);
    margin: 0;
}

@media (max-width: 768px) {
    .service-content {
        grid-template-columns: 1fr;
        gap: 25px;
    }

    .service-features {
        grid-template-columns: 1fr;
    }
}
</style>
