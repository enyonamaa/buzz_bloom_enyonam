<?php
// admin/category.php
// Admin page for categories.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: edit mode through ?edit=ID, status filters, admin-only access checks
// Independently developed: page layouts and content, what the admin can see and manage, table columns

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../controllers/category_controller.php';

require_admin();

// Messages from the action files
$error   = $_SESSION['cat_error'] ?? '';
$success = $_SESSION['cat_success'] ?? '';
$old     = $_SESSION['cat_old'] ?? null;
unset($_SESSION['cat_error'], $_SESSION['cat_success'], $_SESSION['cat_old']);

// Editing? Load the category being edited
$editing = null;
if (isset($_GET['edit'])) {
    $edit_id = filter_var($_GET['edit'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $editing = $edit_id ? get_category_ctr($edit_id) : false;
    if (!$editing) {
        $error = 'That category could not be found.';
        $editing = null;
    }
}

$categories = get_all_categories_ctr();

$page_title = 'Categories';
require_once __DIR__ . '/../views/header.php';
?>

<p><a href="<?= BASE_URL ?>admin/dashboard.php">&larr; Back to dashboard</a></p>

<div class="form-card">
    <?php if ($editing): ?>
        <h2>Edit category</h2>
    <?php else: ?>
        <h2>Add a category</h2>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= e($success) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <?php if ($editing): ?>
        <form action="<?= BASE_URL ?>actions/update_category_action.php" method="post">
            <input type="hidden" name="cat_id" value="<?= e($editing['cat_id']) ?>">

            <label for="cat_name">Category name</label>
            <input type="text" id="cat_name" name="cat_name" maxlength="100"
                   value="<?= e($old ?? $editing['cat_name']) ?>">

            <button type="submit" class="btn">Save changes</button>
        </form>
        <p style="text-align:center; margin: 20px 0 0;">
            <a href="<?= BASE_URL ?>admin/category.php">Cancel</a>
        </p>
    <?php else: ?>
        <form action="<?= BASE_URL ?>actions/add_category_action.php" method="post">
            <label for="cat_name">Category name</label>
            <input type="text" id="cat_name" name="cat_name" maxlength="100"
                   value="<?= e($old ?? '') ?>" placeholder="e.g. Cocktails">

            <button type="submit" class="btn">Add category</button>
        </form>
    <?php endif; ?>
</div>

<h2 style="margin-top: 56px;">All categories</h2>

<?php if (!$categories): ?>
    <p>No categories yet. Add your first one above.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th style="width: 100px;">ID</th>
                <th>Name</th>
                <th style="width: 120px;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $category): ?>
                <tr>
                    <td><?= e($category['cat_id']) ?></td>
                    <td><?= e($category['cat_name']) ?></td>
                    <td><a href="<?= BASE_URL ?>admin/category.php?edit=<?= e($category['cat_id']) ?>">Edit</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require_once __DIR__ . '/../views/footer.php'; ?>
