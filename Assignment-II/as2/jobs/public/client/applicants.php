<?php
require '../templates/bootstrap.php';

if (!isset($_SESSION['clientLoggedIn'])) {
    header('location: index.php');
    exit;
}

$title = "Jo's Jobs - Applicants";

$result = $jobsTable->query(
    'SELECT *
     FROM job
     WHERE id = :id
     AND clientId = :clientId',
    [
        'id' => $_GET['id'],
        'clientId' => $_SESSION['clientId']
    ]
);
$job = $result[0] ?? null;

if (!$job) {
    header('location: jobs.php');
    exit;
}

$applicants = $applicantsTable->find('jobId', $_GET['id']);

ob_start();
require '../templates/clienttemplates/applicants.html.php';
$output = ob_get_clean();
require '../templates/layout.html.php';