<?php require 'adminmenu.html.php'; ?>

<section class="right">

<h2>Enquiries</h2>

<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Telephone</th>
            <th>Status</th>
            <th>Handled By</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($enquiries as $enquiry): ?>
            <tr>
                <td><?= htmlspecialchars($enquiry['name']) ?></td>
                <td><?= htmlspecialchars($enquiry['email']) ?></td>
                <td><?= htmlspecialchars($enquiry['telephone']) ?></td>
                <td><?= htmlspecialchars($enquiry['status']) ?></td>
                <td><?= htmlspecialchars($enquiry['staffName'] ?? '') ?></td>
                <td><a href="editenquiry.php?id=<?= $enquiry['id'] ?>">View</a></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</section>