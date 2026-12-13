<?php
// views/drink_art.php
// A drink's picture in front of a coloured star.
// House drinks flip over to show their ingredients.
// Needs $product to be set.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as views/shop.php (customer pages)
// Independently developed: same as views/shop.php (customer pages)
$drink_img   = drink_image($product);
$ingredients = drink_ingredients($product);
$art_link    = $art_link ?? null;
$flip_id     = 'flip-' . (int) $product['product_id'];
?>
<?php if ($ingredients): ?>
    <div class="drink-art flippable star-<?= e(drink_star_colour($product)) ?>">
        <input type="checkbox" class="flip-toggle visually-hidden" id="<?= $flip_id ?>"
               aria-label="Turn the <?= e(drink_full_name($product)) ?> bottle round to see the ingredients">
        <label class="flip-card" for="<?= $flip_id ?>">
            <span class="flip-inner">
                <span class="flip-face flip-front">
                    <svg class="drink-star" viewBox="0 0 100 100" aria-hidden="true" focusable="false">
                        <polygon points="50,6 61.8,37.3 95.1,38.8 69,59.7 77.9,91.9 50,73.5 22.1,91.9 31,59.7 4.9,38.8 38.2,37.3" />
                    </svg>
                    <?php if ($drink_img): ?>
                        <img src="<?= BASE_URL . e($drink_img) ?>" alt="<?= e(drink_full_name($product)) ?>">
                    <?php else: ?>
                        <span class="can-placeholder" role="img" aria-label="<?= e($product['product_title']) ?> (image coming soon)">
                            <span class="can-name"><?= e($product['product_title']) ?></span>
                            <span class="can-note">Image coming soon</span>
                        </span>
                    <?php endif; ?>
                    <span class="flip-chip" aria-hidden="true">&#8635; Ingredients</span>
                </span>
                <span class="flip-face flip-back">
                    <span class="back-label">
                        <span class="back-title"><?= e($product['product_title']) ?></span>
                        <span class="back-level"><?= e(alcohol_level_label($product['alcohol_level'])) ?></span>
                        <span class="back-heading">Ingredients</span>
                        <?php foreach ($ingredients as $ingredient): ?>
                            <span class="back-item"><?= e($ingredient) ?></span>
                        <?php endforeach; ?>
                    </span>
                    <span class="flip-chip" aria-hidden="true">&#8635; Bottle</span>
                </span>
            </span>
        </label>
    </div>
<?php else: ?>
    <?php if ($art_link): ?><a href="<?= e($art_link) ?>"><?php endif; ?>
    <div class="drink-art star-<?= e(drink_star_colour($product)) ?>">
        <svg class="drink-star" viewBox="0 0 100 100" aria-hidden="true" focusable="false">
            <polygon points="50,6 61.8,37.3 95.1,38.8 69,59.7 77.9,91.9 50,73.5 22.1,91.9 31,59.7 4.9,38.8 38.2,37.3" />
        </svg>
        <?php if ($drink_img): ?>
            <img src="<?= BASE_URL . e($drink_img) ?>" alt="<?= e(drink_full_name($product)) ?>">
        <?php else: ?>
            <span class="can-placeholder" role="img" aria-label="<?= e($product['product_title']) ?> (image coming soon)">
                <span class="can-name"><?= e($product['product_title']) ?></span>
                <span class="can-note">Image coming soon</span>
            </span>
        <?php endif; ?>
    </div>
    <?php if ($art_link): ?></a><?php endif; ?>
<?php endif; ?>
