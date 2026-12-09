<?php
$page_title = 'O nás - Odenthal Autobazar | 15 let zkušeností';
include 'includes/header.php';
?>

<main>
    <!-- PAGE HEADER -->
    <section class="page-header">
        <div class="container">
            <h1>O nás</h1>
            <p>15 let zkušeností v oboru prodeje a servisu vozů</p>
        </div>
    </section>

    <div class="container">
        <!-- ABOUT SECTION -->
        <section class="about-section">
            <div class="about-grid">
                <div class="about-text">
                    <h2>Odenthal Autobazar - Váš důvěryhodný partner</h2>
                    <p>Od roku 2011 se věnujeme prodeji kvalitních ojetin a nových vozů. Naším cílem je poskytnout našim zákazníkům transparentní, profesionální a přátelský servis.</p>
                    
                    <h3>Naše hodnoty</h3>
                    <ul class="values-list">
                        <li><strong>Transparentnost:</strong> Bez skrytých nákladů, úplná dokumentace každého vozu</li>
                        <li><strong>Kvalita:</strong> Všechny vozy prošly důkladnou kontrolou technického stavu</li>
                        <li><strong>Zákaznický servis:</strong> Pomoc i po koupi vozidla</li>
                        <li><strong>Profesionalismus:</strong> Certifikovaní pracovníci, moderní vybavení</li>
                    </ul>
                </div>
                
                <div class="about-image">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2547.2508057413283!2d13.568656576839365!3d50.32457189641889!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x470a3db9d60a9c49%3A0xec60ef48c2f2c89!2sBezd%C4%9Bkov%20107%2C%20438%2001%20%C5%BDatec%201!5e0!3m2!1scs!2scz!4v1769077555099!5m2!1scs!2scz" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </section>

        <!-- STATS SECTION -->
        <section class="stats-section">
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>11+</h3>
                    <p>Vozů skladem</p>
                </div>
                <div class="stat-card">
                    <h3>15</h3>
                    <p>Let na trhu</p>
                </div>
                <div class="stat-card">
                    <h3>120</h3>
                    <p>Spokojených zákazníků</p>
                </div>
                <div class="stat-card">
                    <h3>99%</h3>
                    <p>Pozitivních hodnocení</p>
                </div>
            </div>
        </section>

        <!-- TEAM SECTION -->
        <section class="team-section">
            <h2>Náš tým</h2>
            <p class="section-intro">Zkušení profesionálové připravení vám pomoct s výběrem vozu</p>
            
            <div class="team-grid">
                <div class="team-member">
                    <div class="member-image">
                        <img src="/images/placeholder-person.jpg" alt="foto">
                    </div>
                    <h3>Petr Odenthal</h3>
                    <p class="member-role">Majitel, Prodejní specialista</p>
                    <p>Majitel a prodejce</p>
                </div>

                <div class="team-member">
                    <div class="member-image">
                        <img src="/images/placeholder-person.jpg" alt="foto">
                    </div>
                    <h3>Iva Blažková</h3>
                    <p class="member-role">Prodejní manažerka</p>
                    <p>Specialistka na prodej a poradenství</p>
                </div>

                <div class="team-member">
                    <div class="member-image">
                        <img src="/images/placeholder-person.jpg" alt="foto">
                    </div>
                    <h3>Dominik Rouša</h3>
                    <p class="member-role">Vedoucí servisu</p>
                    <p>Certifikovaný automechanik s 8 lety praxe</p>
                </div>
            </div>
        </section>

  

        <!-- CTA SECTION -->
        <section class="about-cta">
            <h2>Máte otázky?</h2>
            <p>Kontaktujte nás a poraďte si s našimi specialisty</p>
            <div class="cta-buttons">
                <a href="kontakt.php" class="btn btn-primary btn-large">Napsat zprávu</a>
                <a href="tel:+420123456789" class="btn btn-outline-dark btn-large">Zavolat</a>
            </div>
        </section>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

<style>
.about-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    padding: 60px 0;
    align-items: center;
}

.about-text h2 {
    font-size: 32px;
    margin-bottom: 20px;
}

.about-text p {
    font-size: 16px;
    line-height: 1.8;
    margin-bottom: 20px;
    color: var(--light-text);
}

.about-text h3 {
    font-size: 20px;
    margin: 30px 0 15px 0;
    color: var(--dark-text);
}

.values-list {
    list-style: none;
}

.values-list li {
    padding: 12px 0;
    border-bottom: 1px solid var(--light-bg);
}

.about-image img {
    width: 100%;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
}

.stats-section {
    padding: 60px 0;
    background: linear-gradient(135deg, var(--primary-color) 0%, #8B0000 100%);
    margin: 40px 0;
    border-radius: 10px;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 30px;
    color: white;
    text-align: center;
}

.stat-card h3 {
    font-size: 48px;
    margin-bottom: 10px;
}

.stat-card p {
    font-size: 16px;
    color: #f0f0f0;
}

.team-section {
    padding: 60px 0;
}

.team-section h2 {
    text-align: center;
    font-size: 32px;
    margin-bottom: 15px;
}

.section-intro {
    text-align: center;
    color: var(--light-text);
    margin-bottom: 40px;
    font-size: 16px;
}

.team-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
}

.team-member {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
    text-align: center;
    transition: transform 0.3s ease;
}

.team-member:hover {
    transform: translateY(-10px);
}

.member-image {
    height: 250px;
    overflow: hidden;
    background: #ccc;
}

.member-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.team-member h3 {
    font-size: 18px;
    margin: 20px 15px 5px;
}

.member-role {
    color: var(--primary-color);
    font-weight: bold;
    margin: 5px 15px;
    font-size: 14px;
}

.team-member p {
    color: var(--light-text);
    padding: 0 15px 20px;
    font-size: 14px;
}

.certifications-section {
    padding: 60px 0;
    border-top: 1px solid var(--border-color);
}

.certifications-section h2 {
    text-align: center;
    font-size: 32px;
    margin-bottom: 40px;
}

.certifications-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 30px;
}

.cert-item {
    background: var(--light-bg);
    padding: 30px;
    border-radius: 10px;
    text-align: center;
}

.cert-item img {
    width: 100px;
    height: 100px;
    margin-bottom: 15px;
}

.cert-item h3 {
    font-size: 16px;
    margin-bottom: 8px;
}

.cert-item p {
    color: var(--light-text);
    font-size: 14px;
}

.about-cta {
    padding: 60px 0;
    text-align: center;
    border-top: 1px solid var(--border-color);
}

.about-cta h2 {
    font-size: 32px;
    margin-bottom: 10px;
}

.about-cta > p {
    font-size: 16px;
    color: var(--light-text);
    margin-bottom: 30px;
}

.cta-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
}

@media (max-width: 768px) {
    .about-grid {
        grid-template-columns: 1fr;
        gap: 30px;
    }

    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .cta-buttons .btn {
        min-width: 200px;
    }
}
</style>
