<?php
// index.php
// Home page.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as views/shop.php (customer pages)
// Independently developed: same as views/shop.php (customer pages)

$page_title = 'Home';
$show_doodles = false; // hide the background drawings
require_once __DIR__ . '/views/header.php';
?>

<section class="hero hero-video">
    <!-- Background video -->
    <video class="hero-bg" autoplay muted loop playsinline preload="auto"
           poster="<?= BASE_URL ?>images/branding/hero-poster.jpg?v=2" aria-hidden="true">
        <source src="<?= BASE_URL ?>images/branding/hero.mp4?v=2" type="video/mp4">
    </video>

    <h1 class="hero-wordmark">
        <img src="<?= BASE_URL ?>images/branding/wordmark.png" alt="Buzz &amp; Bloom">
    </h1>
    <p class="hero-script">It&rsquo;s cocktail o&rsquo;clock!</p>

    <div class="hero-actions">
        <a class="btn" href="<?= BASE_URL ?>views/shop.php">Shop drinks</a>
        <a class="btn btn-outline" href="<?= BASE_URL ?>views/experience_request.php">Request a curated experience</a>
    </div>
</section>


<?php // ---------- Home page sections ---------- ?>

<!-- Scrolling band -->
<section class="ticker">
    <p class="visually-hidden">Chill Zone, Easy Breeze and E Don Cast. Sip easy, celebrate big.</p>
    <div class="ticker-track" aria-hidden="true">
        <?php for ($i = 0; $i < 2; $i++): ?>
            <span>Chill Zone</span><span class="ticker-dot">&#10038;</span>
            <span>Easy Breeze</span><span class="ticker-dot">&#10038;</span>
            <span>E Don Cast</span><span class="ticker-dot">&#10038;</span>
            <span>Sip easy, celebrate big</span><span class="ticker-dot">&#10038;</span>
        <?php endfor; ?>
    </div>
</section>

<!-- The three house flavours -->
<section class="home-section">
    <div class="section-head">
        <div>
            <span class="eyebrow">Meet the drinks</span>
            <h2>Three flavours. Three ways to sip.</h2>
        </div>
        <a class="btn btn-outline" href="<?= BASE_URL ?>views/shop.php">Shop all drinks</a>
    </div>

    <div class="flavour-row">
        <a class="flavour-card flavour-sankofa" href="<?= BASE_URL ?>views/shop.php?q=Sankofa">
            <span class="flavour-sticker">Sankofa</span>
            <img src="<?= BASE_URL ?>images/drinks/sankofa-e-don-cast.png" alt="A bottle of Sankofa">
            <h3>Sankofa</h3>
            <p>Hibiscus, spices and fruit juice. Deep, warm and proudly local.</p>
            <span class="flavour-link">Shop Sankofa &rarr;</span>
        </a>
        <a class="flavour-card flavour-symphony" href="<?= BASE_URL ?>views/shop.php?q=Sweet+Symphony">
            <span class="flavour-sticker">Sweet Symphony</span>
            <img src="<?= BASE_URL ?>images/drinks/sweet-symphony-chill-zone.png" alt="A bottle of Sweet Symphony">
            <h3>Sweet Symphony</h3>
            <p>Apple juice and strawberry syrup. Sweet, fruity and easy to love.</p>
            <span class="flavour-link">Shop Sweet Symphony &rarr;</span>
        </a>
        <a class="flavour-card flavour-punch" href="<?= BASE_URL ?>views/shop.php?q=Paradise+Punch">
            <span class="flavour-sticker">Paradise Punch</span>
            <img src="<?= BASE_URL ?>images/drinks/paradise-punch-easy-breeze.png" alt="A bottle of Paradise Punch">
            <h3>Paradise Punch</h3>
            <p>Lemonade, apple juice and passion syrup. A tropical holiday in a bottle.</p>
            <span class="flavour-link">Shop Paradise Punch &rarr;</span>
        </a>
    </div>
</section>

<!-- Photo and reasons to choose us -->
<section class="photo-banner">
    <img src="<?= BASE_URL ?>images/home/ice-bucket.jpg" alt="Paradise Punch, Sweet Symphony and Sankofa bottles on ice in a gold bucket by the pool">
    <div class="photo-banner-box">
        <h2>Sealed, chilled and ready to go.</h2>
        <p>Our bottles travel from the cooler to the pool, the party and the ride home without a drop lost.</p>
        <ul class="perk-list">
            <li><strong>Spill-proof</strong> Made for crowds, dance floors and car rides.</li>
            <li><strong>Sealed and safe</strong> Protected until you are ready to open it.</li>
            <li><strong>Party-sized</strong> 350 ml of cocktail in every bottle.</li>
        </ul>
        <a class="btn" href="<?= BASE_URL ?>views/shop.php">Shop drinks</a>
    </div>
</section>

<!-- The three strengths -->
<section class="strength-block">
    <div class="section-head section-head-center">
        <h2>Pick your strength</h2>
        <p>Every flavour comes three ways. The gauge on the label tells you which one you are holding.</p>
    </div>
    <div class="strength-row">
        <a class="strength-tile strength-none" href="<?= BASE_URL ?>views/shop.php?level=none">
            <span class="strength-name">Chill Zone</span>
            <span class="strength-amount">No alcohol</span>
            <span class="strength-note">All of the flavour, none of the buzz. For everyone.</span>
        </a>
        <a class="strength-tile strength-low" href="<?= BASE_URL ?>views/shop.php?level=low">
            <span class="strength-name">Easy Breeze</span>
            <span class="strength-amount">3 vodka shots</span>
            <span class="strength-note">A gentle lift for long evenings. 18+ only.</span>
        </a>
        <a class="strength-tile strength-high" href="<?= BASE_URL ?>views/shop.php?level=high">
            <span class="strength-name">E Don Cast</span>
            <span class="strength-amount">8 vodka shots</span>
            <span class="strength-note">When the night is just getting started. 18+ only.</span>
        </a>
    </div>
</section>

<!-- Photos -->
<section class="home-section">
    <div class="section-head section-head-center">
        <span class="eyebrow">#BuzzAndBloom</span>
        <h2>Good drinks. Better company.</h2>
        <p>From garden hangs to late nights out, this is where our bottles end up.</p>
    </div>
    <div class="moments-grid">
        <img class="tilt-left" src="<?= BASE_URL ?>images/home/sharing-a-sip.jpg" alt="Two friends laughing and sharing a bottle of Sweet Symphony">
        <img class="tilt-right" src="<?= BASE_URL ?>images/home/night-out-1.jpg" alt="Two friends taking a selfie at a Buzz &amp; Bloom night event">
        <img class="tilt-left" src="<?= BASE_URL ?>images/home/two-bottles.jpg" alt="A customer holding up a Sweet Symphony and a Paradise Punch">
        <img class="tilt-right" src="<?= BASE_URL ?>images/home/night-out-2.jpg" alt="Two guests smiling at a Buzz &amp; Bloom event, one holding a cocktail glass">
    </div>
</section>

<!-- Curated experiences -->
<section class="home-section experience-feature">
    <div class="experience-photos">
        <img class="photo-wide" src="<?= BASE_URL ?>images/home/cocktail-trio.jpg" alt="Three cocktails on a bar, including a cosmopolitan and a piña colada">
        <img src="<?= BASE_URL ?>images/home/pina-colada.jpg" alt="A piña colada topped with strawberries and a pineapple leaf">
        <img src="<?= BASE_URL ?>images/home/cosmopolitan.jpg" alt="A cosmopolitan with a kiwi slice">
    </div>
    <div class="experience-copy">
        <span class="eyebrow">Curated experiences</span>
        <h2>We bring the bar to your event.</h2>
        <p>Birthdays, weddings, launches and long weekends. Tell us about your event and we will design a cocktail and mocktail menu around it, then pour it on the day.</p>
        <ul class="tick-list">
            <li>A menu built around your theme and guests</li>
            <li>Mocktails for anyone who is not drinking</li>
            <li>Classics like piña coladas and cosmopolitans, or something new</li>
        </ul>
        <a class="btn" href="<?= BASE_URL ?>views/experience_request.php">Request a curated experience</a>
    </div>
</section>

<!-- Closing band -->
<section class="closing-band">
    <h2>Sip easy. Celebrate big.</h2>
    <p>Pick a flavour, pick a strength, and we will handle the rest.</p>
    <div class="hero-actions">
        <a class="btn btn-dark" href="<?= BASE_URL ?>views/shop.php">Shop drinks</a>
        <a class="btn btn-outline-dark" href="<?= BASE_URL ?>views/experience_request.php">Plan an event</a>
    </div>
</section>

<?php require_once __DIR__ . '/views/footer.php'; ?>
