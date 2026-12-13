<?php
// views/experience_request.php
// Experience request form.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as views/shop.php (customer pages)
// Independently developed: same as views/shop.php (customer pages)

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../controllers/experience_controller.php';

$errors = $_SESSION['request_errors'] ?? [];
$old    = $_SESSION['request_old'] ?? [];
unset($_SESSION['request_errors'], $_SESSION['request_old']);

$page_title = 'Curated experiences';
require_once __DIR__ . '/header.php';
?>

<section class="request-intro">
    <span class="eyebrow">Curated experiences</span>
    <h1>Drinks designed around your event</h1>
    <p>
        Weddings, birthdays, launches, campus events: tell us what you are planning and we will put
        together a cocktail and mocktail menu for it, sealed and spill-proof like everything we make.
        We reply with a quote, usually within two working days.
    </p>
</section>

<?php if (!is_logged_in()): ?>
    <div class="form-card">
        <h2>Log in to send a request</h2>
        <p>We keep your requests and our quotes in your account, so you need one to send a request.</p>
        <a class="btn" href="<?= BASE_URL ?>views/login.php?return=views/experience_request.php">Log in</a>
        <p style="text-align:center; margin: 20px 0 0;">
            New here? <a href="<?= BASE_URL ?>views/register.php">Create an account</a>, then log in.
        </p>
    </div>

<?php elseif (is_admin()): ?>
    <div class="form-card">
        <h2>You are logged in as an admin</h2>
        <p>Customers send requests from this page. You can see and answer them on the requests page.</p>
        <a class="btn" href="<?= BASE_URL ?>admin/requests.php">View requests</a>
    </div>

<?php else: ?>
    <div class="form-card form-card-wide">
        <h2>Request a curated experience</h2>
        <p class="hint">
            Already sent one? <a href="<?= BASE_URL ?>views/my_requests.php">See your requests</a>
        </p>

        <?php if ($errors): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <div><?= e($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>actions/experience_request_action.php" method="post" novalidate>
            <label for="event_type">Type of event</label>
            <input type="text" id="event_type" name="event_type" maxlength="100"
                   value="<?= e($old['event_type'] ?? '') ?>" placeholder="e.g. Wedding reception, 30th birthday">

            <div class="form-row">
                <div>
                    <label for="event_date">Date of the event</label>
                    <input type="date" id="event_date" name="event_date" value="<?= e($old['event_date'] ?? '') ?>">
                </div>
                <div>
                    <label for="guest_count">Number of guests</label>
                    <input type="text" id="guest_count" name="guest_count" inputmode="numeric"
                           value="<?= e($old['guest_count'] ?? '') ?>" placeholder="e.g. 80">
                </div>
            </div>

            <label for="event_location">Location</label>
            <input type="text" id="event_location" name="event_location" maxlength="200"
                   value="<?= e($old['event_location'] ?? '') ?>" placeholder="e.g. Labadi Beach Hotel, Accra">

            <label for="drink_preferences">Drink preferences (optional)</label>
            <textarea id="drink_preferences" name="drink_preferences" rows="3" maxlength="500"
                      placeholder="e.g. Mostly mocktails, something with hibiscus, a signature cocktail in our colours"><?= e($old['drink_preferences'] ?? '') ?></textarea>

            <label for="budget">Budget in GHS (optional)</label>
            <input type="text" id="budget" name="budget" inputmode="decimal"
                   value="<?= e($old['budget'] ?? '') ?>" placeholder="e.g. 3000">

            <label for="notes">Anything else we should know? (optional)</label>
            <textarea id="notes" name="notes" rows="3" maxlength="500"><?= e($old['notes'] ?? '') ?></textarea>

            <button type="submit" class="btn">Send request</button>
        </form>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
