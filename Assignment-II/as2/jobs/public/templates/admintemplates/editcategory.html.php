<?php require 'adminmenu.html.php'; ?>

<section class="right">

<h2><?= empty($category) ? 'Add Category' : 'Edit Category' ?></h2>

<?php if ($saved): ?>
    <p><?= !empty($category) ? 'Category saved.' : 'Category added.' ?></p>
<?php endif; ?>

<form method="post">

    <input type="hidden" name="id" value="<?= $category['id'] ?? '' ?>">

    <label>Name</label>
    <input type="text" name="name" value="<?= htmlspecialchars($category['name'] ?? '') ?>">

    <input type="submit" name="submit" value="<?= empty($category) ? 'Add Category' : 'Save Category' ?>">

</form>

</section>