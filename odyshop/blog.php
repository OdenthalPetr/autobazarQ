<?php
$page_title = 'Blog - Odenthal Autobazar | Tipy a články o vozech';
include 'includes/header.php';
?>

<main>
    <section class="page-header">
        <div class="container">
            <h1>Blog</h1>
            <p>Tipy, rady a aktuality ze světa automobilů</p>
        </div>
    </section>

    <div class="container">
        <section class="blog-section">
            <div class="blog-grid">
                <article class="blog-card">
                    <div class="blog-image">
                        <img src="/images/placeholder-blog-1.jpg" alt="Jak koupit ojetinu">
                        <span class="blog-date">19. ledna 2026</span>
                    </div>
                    <div class="blog-content">
                        <h3><a href="blog/jak-koupit-ojetinu.php">Jak koupit ojetinu bez rizika</a></h3>
                        <p class="blog-excerpt">Podrobný návod, na co si dát pozor při koupi ojeté vozidla. Důležité tipy od našich specialistů, které vám pomohou vyhnout se problémům.</p>
                        <div class="blog-meta">
                            <span class="author">autor: Jaroslav Odenthal</span>
                            <span class="read-time">čtení: 8 minut</span>
                        </div>
                        <a href="blog/jak-koupit-ojetinu.php" class="btn-read-more">Přečíst více →</a>
                    </div>
                </article>

                <article class="blog-card">
                    <div class="blog-image">
                        <img src="/images/placeholder-blog-2.jpg" alt="Údržba vozu">
                        <span class="blog-date">15. ledna 2026</span>
                    </div>
                    <div class="blog-content">
                        <h3><a href="blog/pravidelna-udrzba.php">Pravidelná údržba - Jak si ušetřit peníze</a></h3>
                        <p class="blog-excerpt">Správná údržba vozidla prodlužuje jeho životnost a šetří peníze. Zjistěte, co dělat a jak často.</p>
                        <div class="blog-meta">
                            <span class="author">autor: Milan Novotný</span>
                            <span class="read-time">čtení: 6 minut</span>
                        </div>
                        <a href="blog/pravidelna-udrzba.php" class="btn-read-more">Přečíst více →</a>
                    </div>
                </article>



                <article class="blog-card">
                    <div class="blog-image">
                        <img src="/images/placeholder-blog-4.jpg" alt="Bezpečnost v autě">
                        <span class="blog-date">5. ledna 2026</span>
                    </div>
                    <div class="blog-content">
                        <h3><a href="blog/bezpecnost-v-aute.php">Bezpečnost v autě - Tipy pro řidiče</a></h3>
                        <p class="blog-excerpt">Důležité bezpečnostní tipy pro řidiče. Jak zvýšit bezpečnost v autě pro sebe i svou rodinu.</p>
                        <div class="blog-meta">
                            <span class="author">autor: Jan Svoboda</span>
                            <span class="read-time">čtení: 7 minut</span>
                        </div>
                        <a href="blog/bezpecnost-v-aute.php" class="btn-read-more">Přečíst více →</a>
                    </div>
                </article>

                <article class="blog-card">
                    <div class="blog-image">
                        <img src="/images/placeholder-blog-5.jpg" alt="Výběr pneumatik">
                        <span class="blog-date">1. ledna 2026</span>
                    </div>
                    <div class="blog-content">
                        <h3><a href="blog/vybor-pneumatik.php">Jak vybrat správné pneumatiky</a></h3>
                        <p class="blog-excerpt">Pokyny pro výběr správných pneumatik do vašeho vozidla. Letní, zimní nebo celoroční?</p>
                        <div class="blog-meta">
                            <span class="author">autor: Petr Kučera</span>
                            <span class="read-time">čtení: 5 minut</span>
                        </div>
                        <a href="blog/vybor-pneumatik.php" class="btn-read-more">Přečíst více →</a>
                    </div>
                </article>

                <article class="blog-card">
                    <div class="blog-image">
                        <img src="/images/placeholder-blog-6.jpg" alt="Příprava na zimu">
                        <span class="blog-date">28. prosince 2025</span>
                    </div>
                    <div class="blog-content">
                        <h3><a href="blog/priprava-na-zimu.php">Příprava vozu na zimní sezónu</a></h3>
                        <p class="blog-excerpt">Checklist pro přípravu vozu na zimu. Co zkontrolovat, aby byl váš vůz bezpečný.</p>
                        <div class="blog-meta">
                            <span class="author">autor: Milan Novotný</span>
                            <span class="read-time">čtení: 6 minut</span>
                        </div>
                        <a href="blog/priprava-na-zimu.php" class="btn-read-more">Přečíst více →</a>
                    </div>
                </article>
            </div>

            <!-- PAGINATION -->
            <div class="blog-pagination">
                <button class="page-btn active">1</button>
                <button class="page-btn">2</button>
                <button class="page-btn">Další →</button>
            </div>
        </section>

        <!-- SUBSCRIBE -->
        <section class="blog-subscribe">
            <h2>Přihlaste se k odběru novinek</h2>
            <p>Buďte mezi prvními, kdo se dozví o nových článcích a slevách</p>
            <form class="subscribe-form" action="/includes/subscribe.php" method="POST">
                <input type="email" name="email" placeholder="Vaš email" required>
                <button type="submit" class="btn btn-primary">Přihlásit se</button>
            </form>
        </section>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

<style>
.blog-section {
    padding: 60px 0;
}

.blog-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 30px;
    margin-bottom: 50px;
}

.blog-card {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    display: flex;
    flex-direction: column;
}

.blog-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.blog-image {
    position: relative;
    height: 200px;
    overflow: hidden;
    background: #ccc;
}

.blog-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.blog-date {
    position: absolute;
    top: 10px;
    right: 10px;
    background: var(--primary-color);
    color: white;
    padding: 6px 12px;
    border-radius: 5px;
    font-size: 12px;
    font-weight: bold;
}

.blog-content {
    padding: 25px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.blog-content h3 {
    font-size: 18px;
    margin-bottom: 12px;
}

.blog-content h3 a {
    color: var(--dark-text);
    text-decoration: none;
    transition: color 0.3s ease;
}

.blog-content h3 a:hover {
    color: var(--primary-color);
}

.blog-excerpt {
    color: var(--light-text);
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 15px;
    flex: 1;
}

.blog-meta {
    display: flex;
    gap: 20px;
    font-size: 12px;
    color: var(--light-text);
    margin-bottom: 15px;
    border-top: 1px solid var(--light-bg);
    padding-top: 12px;
}

.btn-read-more {
    color: var(--primary-color);
    text-decoration: none;
    font-weight: bold;
    transition: color 0.3s ease;
}

.btn-read-more:hover {
    color: #a01830;
}

/* PAGINATION */
.blog-pagination {
    display: flex;
    gap: 10px;
    justify-content: center;
    padding: 40px 0;
}

.page-btn {
    padding: 10px 15px;
    border: 1px solid var(--border-color);
    background: white;
    cursor: pointer;
    border-radius: 5px;
    transition: all 0.3s ease;
}

.page-btn:hover,
.page-btn.active {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

/* SUBSCRIBE -->
.blog-subscribe {
    padding: 60px 0;
    text-align: center;
    background: linear-gradient(135deg, var(--primary-color) 0%, #8B0000 100%);
    color: white;
    border-radius: 10px;
    margin-top: 60px;
}

.blog-subscribe h2 {
    color: white;
    font-size: 32px;
    margin-bottom: 10px;
}

.blog-subscribe > p {
    color: #f0f0f0;
    margin-bottom: 30px;
    font-size: 16px;
}

.subscribe-form {
    display: flex;
    max-width: 500px;
    margin: 0 auto;
    gap: 10px;
}

.subscribe-form input {
    flex: 1;
    padding: 12px 15px;
    border: none;
    border-radius: 5px;
    font-size: 14px;
}

.subscribe-form button {
    padding: 12px 30px;
}

@media (max-width: 768px) {
    .blog-grid {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    }

    .subscribe-form {
        flex-direction: column;
    }

    .subscribe-form input {
        width: 100%;
    }

    .subscribe-form button {
        width: 100%;
    }
}
</style>
