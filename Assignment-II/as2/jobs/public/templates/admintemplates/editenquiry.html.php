<?php require 'adminmenu.html.php'; ?>

<section class="right">

<h2>Enquiry Details</h2>

<p>
    <strong>Name:</strong>
    <?= htmlspecialchars($enquiry['name']) ?>
</p>

<p>
    <strong>Email:</strong>
    <?= htmlspecialchars($enquiry['email']) ?>
</p>

<p>
    <strong>Telephone:</strong>
    <?= htmlspecialchars($enquiry['telephone']) ?>
</p>

<p>
    <strong>Status:</strong>
    <?= htmlspecialchars($enquiry['status']) ?>
</p>

<p>
    <strong>Enquiry:</strong><br>
    <?= nl2br(htmlspecialchars($enquiry['enquiry'])) ?>
</p>

<?php if ($enquiry['status'] != 'Complete'): ?>

<form method="post">
    <input type="hidden" name="id" value="<?= $enquiry['id'] ?>">
    <input type="submit" name="complete" value="Mark Complete">
</form>

<?php endif; ?>

</section>