<?php require 'adminmenu.html.php'; ?>

<section class="right">

<h2>Jobs</h2>

<form method="get">
    <label>Filter by Category</label>
    <select name="categoryId">
        <option value="">All Categories</option>
        <?php foreach ($categories as $category): ?>
            <option value="<?= $category['id'] ?>"
                <?= isset($_GET['categoryId']) && $_GET['categoryId'] == $category['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($category['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <input type="submit" value="Filter">
</form>

<a class="new" href="editjob.php">Add new job</a>

<table>
    <thead>
        <tr>
            <th>Title</th>
            <th>Category</th>
            <th>Date Received</th>
            <th>Closing Date</th>
            <th>Salary</th>
            <th>&nbsp;</th>
            <th>&nbsp;</th>
            <th>&nbsp;</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($jobs as $job): ?>
            <tr>
                <td><?= htmlspecialchars($job['title']) ?></td>
                <td><?= htmlspecialchars($job['category']) ?></td>
                <td><?= htmlspecialchars($job['dateReceived']) ?></td>
                <td><?= htmlspecialchars($job['closingDate']) ?></td>
                <td><?= htmlspecialchars($job['salary']) ?></td>
                <td><a href="editjob.php?id=<?= $job['id'] ?>">Edit</a></td>
                <td><a href="applicants.php?id=<?= $job['id'] ?>">View applicants (<?= $job['applicantCount'] ?>)</a></td>
                <td>
                    <form method="post" action="deletejob.php">
                        <input type="hidden" name="id" value="<?= $job['id'] ?>">
                        <input type="submit" value="Archive">
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</section>