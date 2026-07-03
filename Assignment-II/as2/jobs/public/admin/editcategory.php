<?php
require '../templates/bootstrap.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('location: index.php');
    exit;
}

$title = "Jo's Jobs - Add/Edit Category";

$controller = new Jobs\CategoryController($categoriesTable);
$data = $controller->save();
$category = $data['category'];

$saved = isset($_POST['submit']);

ob_start();
require '../templates/admintemplates/editcategory.html.php';
$output = ob_get_clean();
require '../templates/layout.html.php';