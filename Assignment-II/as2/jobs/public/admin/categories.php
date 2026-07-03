<?php
require '../templates/bootstrap.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('location: index.php');
    exit;
}

$title = "Jo's Jobs - Categories";

$controller = new Jobs\CategoryController($categoriesTable);
$data = $controller->list();
$categories = $data['categories'];

ob_start();
require '../templates/admintemplates/categories.html.php';
$output = ob_get_clean();
require '../templates/layout.html.php';