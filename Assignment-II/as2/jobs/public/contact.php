<?php
require 'templates/bootstrap.php';

$title = 'Contact Us';

$message = '';

if (isset($_POST['submit'])) {

    $enquiriesTable->save([
        'name' => $_POST['name'],
        'email' => $_POST['email'],
        'telephone' => $_POST['telephone'],
        'enquiry' => $_POST['enquiry']
    ]);

    $message = 'Your enquiry has been submitted.';
}

ob_start();
require 'templates/contact.html.php';
$output = ob_get_clean();
require 'templates/layout.html.php';