<?php // views/footer.php: page footer ?>
<?php
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as views/shop.php (customer pages)
// Independently developed: same as views/shop.php (customer pages)
?>
</main>

<footer class="site-footer">
    <div class="container footer-inner">
        <div class="footer-brand">
            <p>
                <img src="<?= BASE_URL ?>images/branding/logo.png" alt="">
                &copy; <?= date('Y') ?> Buzz &amp; Bloom
            </p>
            <p>Cocktails and mocktails on the go.</p>
        </div>

        <nav class="footer-links" aria-label="Footer">
            <a href="<?= BASE_URL ?>views/shop.php">Shop</a>
            <a href="<?= BASE_URL ?>views/locations.php">Where to buy</a>
            <a href="<?= BASE_URL ?>views/experience_request.php">Curated experiences</a>
        </nav>

        <div class="footer-social">
            <?php foreach (SOCIAL_LINKS as $network => $link): ?>
                <a href="<?= e($link) ?>" target="_blank" rel="noopener" aria-label="Buzz &amp; Bloom on <?= e($network) ?>" title="<?= e($network) ?>">
                    <?php if ($network === 'Instagram'): ?>
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4.2" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.3" cy="6.7" r="1.3" fill="currentColor"/></svg>
                    <?php elseif ($network === 'TikTok'): ?>
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M13.5 3v11.6a3.4 3.4 0 1 1-3.4-3.4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/><path d="M13.5 3c.4 2.6 2.4 4.6 5.5 4.8" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>
                    <?php else: ?>
                        <?= e($network) ?>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</footer>

</body>
</html>
