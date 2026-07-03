<main class="home">

<p>
    Welcome to Jo's Jobs, we're a recruitment agency based in Northampton.
    We offer a range of different office jobs.
</p>

<h2>Jobs Closing Soon</h2>

<ul>

<?php foreach ($jobs as $job): ?>

    <li>
        <?= htmlspecialchars($job['title']) ?>
        - closes on
        <?= htmlspecialchars($job['closingDate']) ?>
    </li>

<?php endforeach; ?>

</ul>

<h2>Select the type of job you are looking for:</h2>

<ul>

<?php foreach ($categories as $category): ?>

    <li>
        <a href="jobs.php?categoryId=<?= $category['id'] ?>">
            <?= htmlspecialchars($category['name']) ?>
        </a>
    </li>

<?php endforeach; ?>

</ul>

</main>