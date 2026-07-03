<?php require 'adminmenu.html.php'; ?>

<section class="right">

<h2>Archived Jobs</h2>

<table>
    <thead>
        <tr>
            <th>Title</th>
            <th>Category</th>
            <th>Closing Date</th>
            <th>Restore</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($jobs as $job): ?>
            <tr>
                <td><?= htmlspecialchars($job['title']) ?></td>
                <td><?= htmlspecialchars($job['category']) ?></td>
                <td><?= htmlspecialchars($job['closingDate']) ?></td>
                <td>
                    <form method="post" action="restorejob.php">
                        <input type="hidden" name="id" value="<?= $job['id'] ?>">
                        <input type="submit" value="Restore">
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</section>