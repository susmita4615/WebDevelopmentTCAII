<?php require 'clientmenu.html.php'; ?>

<section class="right">

<h2>Welcome, <?= htmlspecialchars($_SESSION['clientName']) ?></h2>

<h2>My Jobs</h2>

<table>
    <thead>
        <tr>
            <th>Title</th>
            <th>Category</th>
            <th>Closing Date</th>
            <th>Applicants</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($jobs as $job): ?>
            <tr>
                <td><?= htmlspecialchars($job['title']) ?></td>
                <td><?= htmlspecialchars($job['category']) ?></td>
                <td><?= htmlspecialchars($job['closingDate']) ?></td>
                <td><a href="applicants.php?id=<?= $job['id'] ?>">View Applicants</a></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</section>