<?php require 'adminmenu.html.php'; ?>

<section class="right">

<h2>Categories</h2>

<a class="new" href="editcategory.php">Add new category</a>

<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>&nbsp;</th>
            <th>&nbsp;</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($categories as $category): ?>
            <tr>
                <td><?= htmlspecialchars($category['name']) ?></td>
                <td><a href="editcategory.php?id=<?= $category['id'] ?>">Edit</a></td>
                <td>
                    <form method="post" action="deletecategory.php">
                        <input type="hidden" name="id" value="<?= $category['id'] ?>">
                        <input type="submit" value="Delete">
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</section>