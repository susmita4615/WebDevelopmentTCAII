<?php

require '../templates/bootstrap.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('location: index.php');
    exit;
}

if (!isset($_POST['id'])) {
    header('location: archivedjobs.php');
    exit;
}

$jobsTable->save([
    'id' => $_POST['id'],
    'archived' => 0
]);

header('location: archivedjobs.php');
exit;