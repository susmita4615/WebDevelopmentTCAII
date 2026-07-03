<section class="right">

<h1>Contact Us</h1>

<?php if ($message != ''): ?>
    <p><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="post">

    <label>Name</label>
    <input type="text" name="name" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Telephone</label>
    <input type="text" name="telephone">

    <label>Enquiry</label>
    <textarea name="enquiry" required></textarea>

    <input type="submit" name="submit" value="Send Enquiry">

</form>

</section>