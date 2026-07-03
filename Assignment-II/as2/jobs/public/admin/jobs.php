<?php
require '../templates/bootstrap.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('location: index.php');
    exit;
}

$title = "Jo's Jobs - Job List";

$controller = new Jobs\JobController($jobsTable, $categoriesTable);
$data = $controller->list();
$jobs = $data['jobs'];
$categories = $data['categories'];

foreach ($jobs as $key => $job) {
    $applicantCount = $applicantsTable->query(
        'SELECT count(*) as count FROM applicants WHERE jobId = :jobId',
        ['jobId' => $job['id']]
    );
    $jobs[$key]['applicantCount'] = $applicantCount[0]['count'];
}

ob_start();
require '../templates/admintemplates/jobs.html.php';
$output = ob_get_clean();
require '../templates/layout.html.php';