<?php
// admin/dashboard.php
// Admin home page.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as admin/category.php (admin pages)
// Independently developed: same as admin/category.php (admin pages)

require_once __DIR__ . '/../settings/core.php';
require_admin();

$page_title = 'Admin dashboard';
require_once __DIR__ . '/../views/header.php';
?>

<h1>Admin dashboard</h1>
<p>Welcome, <?= e($_SESSION['customer_name']) ?>. Manage the shop from here.</p>

<section class="features">
    <div class="card">
        <span class="num">01</span>
        <h3>Categories</h3>
        <p>Add and edit drink categories.</p>
        <a href="<?= BASE_URL ?>admin/category.php">Manage categories</a>
    </div>
    <div class="card">
        <span class="num">02</span>
        <h3>Drinks</h3>
        <p>Add, edit and hide drinks.</p>
        <a href="<?= BASE_URL ?>admin/product.php">Manage drinks</a>
    </div>
    <div class="card">
        <span class="num">03</span>
        <h3>Experience requests</h3>
        <p>Review requests and send quotes.</p>
        <a href="<?= BASE_URL ?>admin/requests.php">View requests</a>
    </div>
    <div class="card">
        <span class="num">04</span>
        <h3>Orders</h3>
        <p>See paid orders and where to deliver them.</p>
        <a href="<?= BASE_URL ?>admin/orders.php">View orders</a>
    </div>
</section>

<?php require_once __DIR__ . '/../views/footer.php'; ?>
