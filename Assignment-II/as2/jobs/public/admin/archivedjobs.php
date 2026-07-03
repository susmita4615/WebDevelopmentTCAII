<?php
require '../templates/bootstrap.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('location: index.php');
    exit;
}

$title = "Jo's Jobs - Archived Jobs";

$jobs = $jobsTable->query(
    'SELECT job.*, category.name AS category
     FROM job
     LEFT JOIN category
     ON job.categoryId = category.id
     WHERE job.archived = 1
     ORDER BY job.closingDate DESC'
);

ob_start();
require '../templates/admintemplates/archivedjobs.html.php';
$output = ob_get_clean();
require '../templates/layout.html.php';