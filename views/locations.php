<?php
// views/locations.php
// Where to buy page.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as views/shop.php (customer pages)
// Independently developed: same as views/shop.php (customer pages)

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../settings/stockists.php';

// Google Maps link for a place
function directions_url($place)
{
    $parts = array_filter([$place['name'], $place['address'] ?? '', $place['area'] ?? '']);
    return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode(implode(', ', $parts));
}

// Current places and places coming soon
$open_now = array_values(array_filter(STOCKISTS, function ($place) {
    return empty($place['soon']);
}));
$coming_soon = array_values(array_filter(STOCKISTS, function ($place) {
    return !empty($place['soon']);
}));

$page_title = 'Where to buy';
require_once __DIR__ . '/header.php';
?>

<div class="section-head section-head-center locations-head">
    <span class="eyebrow">Where to buy</span>
    <h1>Find Buzz &amp; Bloom near you</h1>
    <p>Pick up a chilled bottle at one of these spots, or order online and we will bring it to you.</p>
</div>

<?php if ($open_now): ?>
    <div class="location-grid">
        <?php foreach ($open_now as $place): ?>
            <article class="location-card">
                <h2><?= e($place['name']) ?></h2>
                <?php if (!empty($place['area'])): ?>
                    <p class="location-area"><?= e($place['area']) ?></p>
                <?php endif; ?>
                <p class="location-stock">
                    <?php if (($place['stock'] ?? '') === 'chill'): ?>
                        <span class="badge level-none">Chill Zone only</span>
                        <span class="hint-inline">non-alcoholic drinks</span>
                    <?php else: ?>
                        <span class="badge level-low">All strengths</span>
                        <span class="hint-inline">alcoholic drinks are 18+ only</span>
                    <?php endif; ?>
                </p>
                <?php if (!empty($place['address'])): ?>
                    <p><?= e($place['address']) ?></p>
                <?php endif; ?>
                <?php if (!empty($place['hours'])): ?>
                    <p class="hint"><?= e($place['hours']) ?></p>
                <?php endif; ?>
                <?php if (!empty($place['note'])): ?>
                    <p class="location-note"><?= e($place['note']) ?></p>
                <?php endif; ?>
                <a class="btn btn-small" href="<?= e(directions_url($place)) ?>" target="_blank" rel="noopener">Get directions</a>
            </article>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="empty-state">
        <p>We are lining up our first stockists right now. Until then, order online and we will deliver,
            or follow us to hear where we pop up next.</p>
        <a class="btn" href="<?= BASE_URL ?>views/shop.php">Shop online</a>
    </div>
<?php endif; ?>

<?php if ($coming_soon): ?>
    <h2 class="locations-subhead">Coming soon</h2>
    <div class="location-grid location-grid-soon">
        <?php foreach ($coming_soon as $place): ?>
            <article class="location-card location-soon">
                <span class="badge soon-badge">Coming soon</span>
                <h2><?= e($place['name']) ?></h2>
                <?php if (!empty($place['area'])): ?>
                    <p class="location-area"><?= e($place['area']) ?></p>
                <?php endif; ?>
                <?php if (!empty($place['note'])): ?>
                    <p class="location-note"><?= e($place['note']) ?></p>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="locations-social">
    <p>New spots are announced on our socials first.</p>
    <?php foreach (SOCIAL_LINKS as $network => $link): ?>
        <a class="btn btn-outline" href="<?= e($link) ?>" target="_blank" rel="noopener">Follow us on <?= e($network) ?></a>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
