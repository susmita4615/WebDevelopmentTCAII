<main class="sidebar">

<section class="left">

<ul>

<?php foreach ($categories as $cat) { ?>

    <li>
        <a href="jobs.php?categoryId=<?= $cat['id'] ?>">
            <?= htmlspecialchars($cat['name']) ?>
        </a>
    </li>

<?php } ?>

</ul>

</section>


<h1><?= htmlspecialchars($category['name']) ?> Jobs</h1>

<form method="get">

    <input type="hidden" name="categoryId" value="<?= $_GET['categoryId'] ?>">

    <label>Search by Title</label>
    <input type="text" name="search" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">

    <label>Search by Location</label>
    <input type="text" name="location" value="<?= htmlspecialchars($_GET['location'] ?? '') ?>">

    <input type="submit" value="Search">

</form>

<ul class="listing">

<?php foreach ($jobs as $job) { ?>

<li>

    <div class="details">

        <h2>
            <?= htmlspecialchars($job['title']) ?>
        </h2>

        <h3>
            <?= htmlspecialchars($job['salary']) ?>
        </h3>

        <p>
            <?= nl2br(htmlspecialchars($job['description'])) ?>
        </p>

        <a
            class="more"
            href="/apply.php?id=<?= $job['id'] ?>">
            Apply for this job
        </a>

    </div>

</li>

<?php } ?>

</ul>


</main>