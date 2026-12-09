<?php
session_start();
$page_title = 'Kontakt - Odenthal Autobazar | Napište nám';
include 'includes/header.php';

// Kontrola errorů a success zpráv
$errors = $_SESSION['contact_errors'] ?? [];
$success = $_SESSION['contact_success'] ?? false;

// Vyčisti session
unset($_SESSION['contact_errors']);
unset($_SESSION['contact_success']);
?>

<main>
    <section class="page-header">
        <div class="container">
            <h1>Kontaktujte nás</h1>
            <p>Rádi vám pomohou naši specialisté</p>
        </div>
    </section>

    <div class="container">
        <?php if ($success): ?>
        <div style="background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 30px;">
            <strong>✅ Úspěch!</strong> Vaše zpráva byla úspěšně odeslána. Brzy se vám ozveme.
        </div>
        <?php endif; ?>
        
        <?php if (!empty($errors)): ?>
        <div style="background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 30px;">
            <strong>❌ Chyba!</strong> Prosím opravte následující:
            <ul style="margin: 10px 0 0 20px;">
                <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>
        
        <section class="contact-section">
            <div class="contact-layout">
                <!-- FORM -->
                <div class="contact-form-wrapper">
                    <h2>Zaslat zprávu</h2>
                    <form class="contact-form" action="includes/process-contact.php" method="POST">
                        <div class="form-group">
                            <label>Vaše jméno *
                                <input type="text" name="name" required>
                            </label>
                        </div>

                        <div class="form-group">
                            <label>Email *
                                <input type="email" name="email" required>
                            </label>
                        </div>

                        <div class="form-group">
                            <label>Telefon
                                <input type="tel" name="phone">
                            </label>
                        </div>

                        <div class="form-group">
                            <label>Typ zprávy *
                                <select name="message_type" required>
                                    <option value="">-- Vyberte --</option>
                                    <option value="general">Obecná otázka</option>
                                    <option value="car_inquiry">Dotaz na vozidlo</option>
                                    <option value="service">Servis</option>
                                    <option value="complaint">Stížnost</option>
                                    <option value="other">Ostatní</option>
                                </select>
                            </label>
                        </div>

                        <div class="form-group">
                            <label>Předmět *
                                <input type="text" name="subject" placeholder="O čem chcete mluvit?" required>
                            </label>
                        </div>

                        <div class="form-group full">
                            <label>Vaše zpráva *
                                <textarea name="message" rows="6" placeholder="Napište nám svou zprávu..." required></textarea>
                            </label>
                        </div>

                        <div class="form-group full">
                            <label><input type="checkbox" name="agree_privacy" required> Souhlasím se <a href="ochrana-osobnich-udaju.php">zpracováním osobních údajů</a></label>
                        </div>

                        <button type="submit" class="btn btn-primary btn-large btn-block">Odeslat zprávu</button>
                    </form>
                </div>

                <!-- INFO -->
                <div class="contact-info-wrapper">
                    <h2>Kontaktní informace</h2>
                    
                    <div class="contact-info-box">
                        <h3>📞 Telefon</h3>
                        <p>
                            <a href="tel:+420123456789">+420 606 031 358
                            <span class="hours">Po-Pá: 8:00-18:00, So: 9:00-14:00</span>
                        </p>
                    </div>

                    <div class="contact-info-box">
                        <h3>📧 Email</h3>
                        <p>
                            <a href="mailto:info@odenthal-autobazar.cz">peta.odenthal@gmail.com</a><br>
                            <a href="mailto:servis@odenthal-autobazar.cz"></a>
                        </p>
                    </div>

                    <div class="contact-info-box">
                        <h3>📍 Adresa</h3>
                        <p>
                            Odenthal Autobazar<br>
                            Bezdekov 107<br>
                            438 01 Žatec<br>
                            Česká republika
                        </p>
                    </div>

                    <div class="contact-info-box">
                        <h3>🕐 Otevírací doba</h3>
                        <p>
                            Pondělí - Pátek: 8:00 - 18:00<br>
                            Sobota: 9:00 - 14:00<br>
                            Neděle: Zavřeno
                        </p>
                    </div>

                    <div class="contact-info-box">
                        <h3>🔗 Sociální sítě</h3>
                        <div class="social-links">
                            <a href="https://www.facebook.com/petr.odenthal/" target="_blank">Facebook</a>
                            <a href="https://www.instagram.com/odenthal.petr/" target="_blank">Instagram</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- MAP -->
        <section class="map-section">
            <h2>Kde nás najdete</h2>
            <div class="map-container">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2552.5873845893254!2d14.5395!3d50.6835!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x470b1a7d5d5d5d5d%3A0x5d5d5d5d5d5d5d5d!2zHlavm8OhIExpcGE!5e0!3m2!1scs!2scz!4v1234567890" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </section>

        <!-- QUICK ACTIONS -->
        <section class="quick-actions">
            <h2>Co vás zajímá?</h2>
            <div class="quick-action-grid">
                <a href="vozovka.php" class="action-card">
                    <h3>🚗 Procházet vozovku</h3>
                    <p>Najděte svůj dokonalý vůz</p>
                </a>
                <a href="servis.php" class="action-card">
                    <h3>🔧 Servis</h3>
                    <p>Objednat si údržbu</p>
                </a>
                <a href="faq.php" class="action-card">
                    <h3>❓ FAQ</h3>
                    <p>Odpovědi na otázky</p>
                </a>
            </div>
        </section>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

<style>
.contact-section {
    padding: 60px 0;
}

.contact-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
}

.contact-form-wrapper h2,
.contact-info-wrapper h2 {
    font-size: 24px;
    margin-bottom: 25px;
    color: var(--dark-text);
}

.contact-form {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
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

.form-group a {
    color: var(--primary-color);
    text-decoration: none;
}

.contact-info-wrapper {
    display: flex;
    flex-direction: column;
}

.contact-info-box {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
    margin-bottom: 20px;
}

.contact-info-box h3 {
    font-size: 16px;
    margin-bottom: 12px;
    color: var(--primary-color);
}

.contact-info-box p {
    color: var(--dark-text);
    margin: 0;
    line-height: 1.8;
}

.contact-info-box a {
    color: var(--primary-color);
    text-decoration: none;
    font-weight: bold;
}

.contact-info-box a:hover {
    text-decoration: underline;
}

.hours {
    display: block;
    color: var(--light-text);
    font-size: 12px;
    margin-top: 5px;
}

.social-links {
    display: flex;
    gap: 15px;
}

.social-links a {
    display: inline-block;
    padding: 8px 15px;
    background: var(--light-bg);
    border-radius: 5px;
    transition: all 0.3s ease;
}

.social-links a:hover {
    background: var(--primary-color);
    color: white;
}

.map-section {
    padding: 60px 0;
    border-top: 1px solid var(--border-color);
}

.map-section h2 {
    text-align: center;
    font-size: 28px;
    margin-bottom: 30px;
}

.map-container {
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
}

.quick-actions {
    padding: 60px 0;
    text-align: center;
    border-top: 1px solid var(--border-color);
}

.quick-actions h2 {
    font-size: 28px;
    margin-bottom: 40px;
}

.quick-action-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 25px;
}

.action-card {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
    text-decoration: none;
    color: inherit;
    transition: all 0.3s ease;
    border-top: 4px solid var(--primary-color);
}

.action-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.action-card h3 {
    font-size: 18px;
    margin-bottom: 8px;
}

.action-card p {
    color: var(--light-text);
    margin: 0;
}

@media (max-width: 768px) {
    .contact-layout {
        grid-template-columns: 1fr;
        gap: 30px;
    }

    .contact-form {
        padding: 20px;
    }

    .quick-action-grid {
        grid-template-columns: 1fr;
    }
}
</style>
