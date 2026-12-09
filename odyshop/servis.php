<?php
// Session MUSÍ BÝT PRVNÍ!
session_start();

$page_title = 'Servis - Odenthal Autobazar | Opravy, údržba, STK';
include 'includes/header.php';

// Kontrola errorů a success zpráv
$booking_errors = $_SESSION['booking_errors'] ?? [];
$booking_success = $_SESSION['booking_success'] ?? false;

// Vyčisti session
unset($_SESSION['booking_errors']);
unset($_SESSION['booking_success']);
?>

<main>
    <section class="page-header">
        <div class="container">
            <h1>Servisní středisko</h1>
            <p>Komplexní péče o váš vůz od údržby až po generální opravy</p>
        </div>
    </section>

    <div class="container">
        <!-- SERVICES -->
        <section class="service-catalog" style="text-align: center;">
            <h2>Naše servisní služby</h2>
            <div class="services-list" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; max-width: 1200px; margin: 40px auto;">
                <div class="service-box">
                    <h3>Technické prohlídky (STK)</h3>
                    <p>Státní technické prohlídky vozidel dle platné legislativy. Autorizováno pro STK i emisní kontroly.</p>
                    <p class="price">od 300 Kč</p>
                </div>
                <div class="service-box">
                    <h3>Pravidelná údržba</h3>
                    <p>Výměna oleje, filtrů a dalších součástí dle katalogu výrobce vozidla.</p>
                    <p class="price">od 1 500 Kč</p>
                </div>
                <div class="service-box">
                    <h3>Brzdový systém</h3>
                    <p>Kontrola, výměna brzdových destiček, rotorů a hydraulických komponent.</p>
                    <p class="price">od 2 000 Kč</p>
                </div>
                <div class="service-box">
                    <h3>Opravy motoru</h3>
                    <p>Diagnostika a opravy motorů - od běžného servisu po generální opravy.</p>
                    <p class="price">od 3 000 Kč</p>
                </div>
                <div class="service-box">
                    <h3>Převodovka</h3>
                    <p>Opravy manuálních i automatických převodovek. Výměna oleje a údržba.</p>
                    <p class="price">od 4 000 Kč</p>
                </div>
                <div class="service-box">
                    <h3>Elektrika a elektronika</h3>
                    <p>Diagnostika a opravy elektrických systémů, elektronických prvků vozidla.</p>
                    <p class="price">od 1 000 Kč</p>
                </div>
                <div class="service-box">
                    <h3>Klimatizace</h3>
                    <p>Údržba, servis a opravy klimatizačních systémů. Plnění klimatizací.</p>
                    <p class="price">od 800 Kč</p>
                </div>
                <div class="service-box">
                    <h3>Pneumatiky a kola</h3>
                    <p>Výměna, vyvážení, opravy pneumatik. Uskladnění na zimní/letní období.</p>
                    <p class="price">od 200 Kč</p>
                </div>
            </div>
        </section>

        <!-- BOOKING -->
        <section class="booking-section" style="text-align: center; width: calc(100% + 40px); margin: 60px -20px; margin-left: calc(-50vw + 50%); margin-right: calc(-50vw + 50%); background: #f9f9f9; padding: 50px 20px; border-radius: 0;">
            <div style="max-width: 100%; padding: 0 20px;">
                <h2>Zarezervujte si čas</h2>
                <p class="section-intro">Objednejte si servis online nebo zavolejte našim specialistům</p>
            
            <?php if ($booking_success): ?>
            <div style="background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 30px;">
                <strong>✅ Úspěch!</strong> Vaše rezervace byla úspěšně přijetá. Brzy se vám ozveme.
            </div>
            <?php endif; ?>
            
            <?php if (!empty($booking_errors)): ?>
            <div style="background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 30px;">
                <strong>❌ Chyba!</strong> Prosím opravte následující:
                <ul style="margin: 10px 0 0 20px;">
                    <?php foreach ($booking_errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
            
            <form class="booking-form" action="includes/process-booking.php" method="POST">
                <div class="form-row">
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
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Email *
                            <input type="email" name="email" required>
                        </label>
                    </div>
                    <div class="form-group">
                        <label>Vozidlo (SPZ)
                            <input type="text" name="spz" placeholder="Např. 1A2 3456">
                        </label>
                    </div>
                </div>

                <div class="form-group full">
                    <label>Typ servisu *
                        <select name="service_type" required>
                            <option value="">-- Vyberte --</option>
                            <option value="inspection">STK / Emisní kontrola</option>
                            <option value="maintenance">Pravidelná údržba</option>
                            <option value="repair">Opravy</option>
                            <option value="diagnostics">Diagnostika</option>
                            <option value="other">Ostatní</option>
                        </select>
                    </label>
                </div>

                <div class="form-group full">
                    <label>Preferovaný termín *
                        <input type="datetime-local" name="preferred_date" required>
                    </label>
                </div>

                <div class="form-group full">
                    <label>Poznámka
                        <textarea name="note" rows="4" placeholder="Popište problém nebo požadavek..."></textarea>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-large">Zarezervovat si čas</button>
            </form>
            </div>
        </section>

        <!-- TEAM -->
        <section class="team-info">
            <h2>Náš servisní tým</h2>
            <p class="section-intro">Certifikovaní mechanici s dlouhými zkušenostmi</p>
            <div class="team-brief">
                <div class="team-item">
                    <div class="avatar">👨‍🔧</div>
                    <h3>Milan Novotný</h3>
                    <p>Vedoucí servisu, Automechanik</p>
                    <p class="skills">Diagnostika, Opravy motorů, Převodovky</p>
                </div>
                <div class="team-item">
                    <div class="avatar">👨‍🔧</div>
                    <h3>Petr Kučera</h3>
                    <p>Automechanik</p>
                    <p class="skills">Brzdový systém, Elektrika, STK</p>
                </div>
                <div class="team-item">
                    <div class="avatar">👨‍🔧</div>
                    <h3>Jan Svoboda</h3>
                    <p>Automechanik</p>
                    <p class="skills">Klimatizace, Pneumatiky, Údržba</p>
                </div>
            </div>
        </section>

        <!-- OPENING HOURS & CONTACT -->
        <section class="contact-info">
            <h2>Kontakt a otevírací doba</h2>
            <div class="contact-grid">
                <div class="contact-box">
                    <h3>📞 Telefon</h3>
                    <p><a href="tel:+420123456789">+420 606 031 358</a></p>
                </div>
                <div class="contact-box">
                    <h3>📧 Email</h3>
                    <p><a href="mailto:servis@odenthal-autobazar.cz">peta.odenthal@gmai.com</a></p>
                </div>
                <div class="contact-box">
                    <h3>🕐 Otevírací doba</h3>
                    <p>Pondělí - Pátek: 8:00 - 18:00<br>Sobota: 9:00 - 14:00<br>Neděle: Zavřeno</p>
                </div>
                <div class="contact-box">
                    <h3>📍 Lokalita</h3>
                    <p>Servisní středisko<br>Bezděkov 107<br>438 01 Žatec</p>
                </div>
            </div>
        </section>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

<style>
.service-catalog {
    padding: 60px 0;
}

.service-catalog h2 {
    text-align: center;
    font-size: 32px;
    margin-bottom: 40px;
}

.services-list {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
}

.service-box {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
    border-left: 4px solid var(--primary-color);
    transition: transform 0.3s ease;
}

.service-box:hover {
    transform: translateY(-5px);
}

.service-box h3 {
    font-size: 18px;
    margin-bottom: 10px;
    color: var(--dark-text);
}

.service-box p {
    color: var(--light-text);
    font-size: 14px;
    margin-bottom: 10px;
}

.service-box .price {
    font-weight: bold;
    color: var(--primary-color);
    margin: 15px 0 0 0;
}

.booking-section {
    padding: 60px 0;
    background: linear-gradient(135deg, var(--light-bg) 0%, #f8f9fa 100%);
    border-radius: 10px;
    margin: 40px 0;
}

.booking-section h2 {
    text-align: center;
    font-size: 32px;
    margin-bottom: 15px;
}

.booking-form {
    max-width: 700px;
    margin: 40px auto 0;
    background: white;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group.full {
    grid-column: 1 / -1;
}

.form-group label {
    display: block;
    font-weight: 500;
    margin-bottom: 8px;
    color: var(--dark-text);
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid var(--border-color);
    border-radius: 5px;
    font-size: 14px;
    font-family: inherit;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(196,30,58,0.1);
}

.team-info {
    padding: 60px 0;
}

.team-info h2 {
    text-align: center;
    font-size: 32px;
    margin-bottom: 15px;
}

.team-brief {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
    margin-top: 40px;
}

.team-item {
    background: white;
    padding: 30px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
}

.avatar {
    font-size: 60px;
    margin-bottom: 15px;
}

.team-item h3 {
    font-size: 18px;
    margin-bottom: 5px;
}

.team-item p {
    color: var(--light-text);
    margin: 5px 0;
    font-size: 14px;
}

.skills {
    color: var(--primary-color);
    font-weight: bold;
}

.contact-info {
    padding: 60px 0;
    border-top: 1px solid var(--border-color);
}

.contact-info h2 {
    text-align: center;
    font-size: 32px;
    margin-bottom: 40px;
}

.contact-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
}

.contact-box {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
    text-align: center;
}

.contact-box h3 {
    font-size: 18px;
    margin-bottom: 15px;
    color: var(--dark-text);
}

.contact-box p {
    color: var(--light-text);
    margin: 0;
}

.contact-box a {
    color: var(--primary-color);
    text-decoration: none;
    font-weight: bold;
}

.contact-box a:hover {
    text-decoration: underline;
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }

    .booking-form {
        padding: 25px;
    }
}
</style>
