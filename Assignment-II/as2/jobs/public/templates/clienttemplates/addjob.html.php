<?php require 'clientmenu.html.php'; ?>

<section class="right">

<h2>Add Job</h2>

<?php if ($saved): ?>
    <p>Job added successfully.</p>
<?php endif; ?>

<form method="post">

    <label>Title</label>
    <input type="text" name="title" required>

    <label>Description</label>
    <textarea name="description" required></textarea>

    <label>Salary</label>
    <input type="text" name="salary" required>

    <label>Location</label>
    <input type="text" name="location" required>

    <label>Category</label>
    <select name="categoryId">
        <?php foreach ($categories as $category): ?>
            <option value="<?= $category['id'] ?>">
                <?= htmlspecialchars($category['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Closing Date</label>
    <input type="date" name="closingDate" required>

    <input type="submit" name="submit" value="Add Job">

</form>

</section>