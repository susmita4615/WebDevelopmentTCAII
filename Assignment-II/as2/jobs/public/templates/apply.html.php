<section class="right">

<?php if ($success): ?>

    <p>Your application is complete. We will contact you after the closing date.</p>

<?php elseif ($error): ?>

    <p>There was an error uploading your CV.</p>

<?php else: ?>

    <h2>Apply for <?= htmlspecialchars($job['title']) ?></h2>

    <form action="apply.php" method="post" enctype="multipart/form-data">

        <label>Your name</label>
        <input type="text" name="name" required>

        <label>E-mail address</label>
        <input type="email" name="email" required>

        <label>Cover letter</label>
        <textarea name="details"></textarea>

        <label>CV</label>
        <input type="file" name="cv" required>

        <input type="hidden" name="jobId" value="<?= $job['id'] ?>">

        <input type="submit" name="submit" value="Apply">

    </form>

<?php endif; ?>

</section>