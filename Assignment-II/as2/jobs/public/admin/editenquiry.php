<?php
require '../templates/bootstrap.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('location: index.php');
    exit;
}

$title = "Jo's Jobs - View Enquiry";

$controller = new Jobs\EnquiryController($enquiriesTable);
$data = $controller->complete();
$enquiry = $data['enquiry'] ?? [];

ob_start();
require '../templates/admintemplates/editenquiry.html.php';
$output = ob_get_clean();
require '../templates/layout.html.php';