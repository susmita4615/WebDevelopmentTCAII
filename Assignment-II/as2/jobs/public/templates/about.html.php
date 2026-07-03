<section class="right">

<h2>About Us</h2>

<p>
    Welcome to Jo's Jobs, we're a recruitment agency based in Northampton.
    We offer a range of different office jobs. Get in touch if you'd like
    to list a job with us.
</p>

<h2>Select the type of job you are looking for:</h2>

<ul>
    <?php foreach ($categories as $category): ?>
        <li>
            <a href="/jobs.php?categoryId=<?= $category['id'] ?>">
                <?= htmlspecialchars($category['name']) ?>
            </a>
        </li>
    <?php endforeach; ?>
</ul>

</section>