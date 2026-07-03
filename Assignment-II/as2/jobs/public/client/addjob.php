<?php
require '../templates/bootstrap.php';

if (!isset($_SESSION['clientLoggedIn'])) {
    header('location: index.php');
    exit;
}

$title = "Jo's Jobs - Add Job";

$saved = false;

if (isset($_POST['submit'])) {

    $jobsTable->save([
        'title' => $_POST['title'],
        'description' => $_POST['description'],
        'salary' => $_POST['salary'],
        'location' => $_POST['location'],
        'closingDate' => $_POST['closingDate'],
        'categoryId' => $_POST['categoryId'],
        'dateReceived' => date('Y-m-d'),
        'clientId' => $_SESSION['clientId'],
        'archived' => 0
    ]);

    $saved = true;
}

ob_start();
require '../templates/clienttemplates/addjob.html.php';
$output = ob_get_clean();
require '../templates/layout.html.php';