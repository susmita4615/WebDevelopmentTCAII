<?php require 'adminmenu.html.php'; ?>

<section class="right">

<h2>Applicants for <?= htmlspecialchars($job['title']) ?></h2>

<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Details</th>
            <th>CV</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($applicants as $applicant): ?>
            <tr>
                <td><?= htmlspecialchars($applicant['name']) ?></td>
                <td><?= htmlspecialchars($applicant['email']) ?></td>
                <td><?= htmlspecialchars($applicant['details']) ?></td>
                <td><a href="/cvs/<?= $applicant['cv'] ?>">Download CV</a></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</section>