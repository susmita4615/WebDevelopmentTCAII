<?php
require '../templates/bootstrap.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('location: index.php');
    exit;
}

$title = "Jo's Jobs - Applicants";

$result = $jobsTable->find('id', $_GET['id']);
$job = $result[0] ?? [];

$applicants = $applicantsTable->find('jobId', $_GET['id']);

ob_start();
require '../templates/admintemplates/applicants.html.php';
$output = ob_get_clean();
require '../templates/layout.html.php';