<?php
require '../templates/bootstrap.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('location: index.php');
    exit;
}

$title = "Jo's Jobs - Enquiries";

$controller = new Jobs\EnquiryController($enquiriesTable);
$data = $controller->list();
$enquiries = $data['enquiries'];

ob_start();
require '../templates/admintemplates/enquiries.html.php';
$output = ob_get_clean();
require '../templates/layout.html.php';