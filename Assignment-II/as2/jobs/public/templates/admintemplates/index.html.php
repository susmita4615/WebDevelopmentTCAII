<?php require 'adminmenu.html.php'; ?>

<section class="right">

<?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>

    <h2>Welcome, <?= htmlspecialchars($_SESSION['staffName']) ?></h2>

<?php else: ?>

    <h2>Log in</h2>

    <?php if (isset($error)): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" action="index.php">

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <input type="submit" name="submit" value="Log In">

    </form>

<?php endif; ?>

</section>