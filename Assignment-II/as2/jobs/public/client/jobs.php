<?php
require '../templates/bootstrap.php';

if (!isset($_SESSION['clientLoggedIn'])) {
    header('location: index.php');
    exit;
}

$title = "Jo's Jobs - My Jobs";

$jobs = $jobsTable->query(
    'SELECT job.*,
            category.name AS category
     FROM job
     LEFT JOIN category
     ON job.categoryId = category.id
     WHERE job.clientId = :clientId
     ORDER BY job.dateReceived DESC',
    ['clientId' => $_SESSION['clientId']]
);

ob_start();
require '../templates/clienttemplates/jobs.html.php';
$output = ob_get_clean();
require '../templates/layout.html.php';