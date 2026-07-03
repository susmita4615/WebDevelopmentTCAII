<?php require 'adminmenu.html.php'; ?>

<section class="right">

<h2><?= empty($job) ? 'Add Job' : 'Edit Job' ?></h2>

<?php if ($saved): ?>
    <p><?= !empty($_POST['id']) ? 'Job saved.' : 'Job added.' ?></p>
<?php endif; ?>

<form method="post">

    <input type="hidden" name="id" value="<?= $job['id'] ?? '' ?>">

    <label>Title</label>
    <input type="text" name="title" value="<?= htmlspecialchars($job['title'] ?? '') ?>">

    <label>Description</label>
    <textarea name="description"><?= htmlspecialchars($job['description'] ?? '') ?></textarea>

    <label>Salary</label>
    <input type="text" name="salary" value="<?= htmlspecialchars($job['salary'] ?? '') ?>">

    <label>Location</label>
    <input type="text" name="location" value="<?= htmlspecialchars($job['location'] ?? '') ?>">

    <label>Category</label>
    <select name="categoryId">
        <?php foreach ($categoriesStmt as $row): ?>
            <option value="<?= $row['id'] ?>"
                <?= isset($job['categoryId']) && $job['categoryId'] == $row['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($row['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Closing Date</label>
    <input type="date" name="closingDate" value="<?= htmlspecialchars($job['closingDate'] ?? '') ?>">

    <input type="submit" name="submit" value="<?= empty($job) ? 'Add Job' : 'Save Job' ?>">

</form>

</section>