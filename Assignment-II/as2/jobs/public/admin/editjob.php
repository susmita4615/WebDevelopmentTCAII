<?php
require '../templates/bootstrap.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('location: index.php');
    exit;
}

$title = "Jo's Jobs - Add/Edit Job";

$controller = new Jobs\JobController($jobsTable, $categoriesTable);
$data = $controller->save();
$job = $data['job'];
$categoriesStmt = $data['categories'];

$saved = isset($_POST['submit']);

ob_start();
require '../templates/admintemplates/editjob.html.php';
$output = ob_get_clean();
require '../templates/layout.html.php';