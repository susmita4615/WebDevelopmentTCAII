<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="/styles.css"/>
    <title><?= $title ?></title>
</head>

<body>
<header>
    <section>
        <aside>
            <h3>Office Hours:</h3>
            <p>Mon-Fri: 09:00-17:30</p>
            <p>Sat: 09:00-17:00</p>
            <p>Sun: Closed</p>
        </aside>

        <h1>Jo's Jobs</h1>
    </section>
</header>

<nav>
    <ul>
        <li><a href="/">Home</a></li>

        <li>Jobs
            <ul>
                <?php foreach ($categories as $cat): ?>
                    <li>
                        <a href="/jobs.php?categoryId=<?= $cat['id'] ?>">
                            <?= htmlspecialchars($cat['name']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </li>

        <li><a href="/about.php">About Us</a></li>
        <li><a href="/careersadvice.php">Careers Advice</a></li>
        <li><a href="/contact.php">Contact Us</a></li>

        <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
            <li><a href="/admin/jobs.php">Admin Panel</a></li>
            <li><a href="/admin/logout.php">Logout</a></li>
        <?php elseif (isset($_SESSION['clientLoggedIn']) && $_SESSION['clientLoggedIn'] === true): ?>
            <li><a href="/client/jobs.php">My Jobs</a></li>
            <li><a href="/client/logout.php">Logout</a></li>
        <?php else: ?>
            <li><a href="/admin/">Staff Login</a></li>
            <li><a href="/client/">Client Login</a></li>
        <?php endif; ?>
    </ul>
</nav>
<img src="/images/randombanner.php"/>

<main class="sidebar">
    <?= $output ?>
</main>

<footer>
    &copy; Jo's Jobs <?= date('Y') ?>
</footer>

</body>
</html>