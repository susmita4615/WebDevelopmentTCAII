<?php
require '../templates/bootstrap.php';

$title = 'Admin Login';

if (isset($_POST['submit']) && isset($_POST['email']) && isset($_POST['password'])) {

    $result = $staffTable->find('email', $_POST['email']);
    $staff = $result[0] ?? null;

    if ($staff && password_verify($_POST['password'], $staff['password'])) {
        $_SESSION['loggedin'] = true;
        $_SESSION['staffId'] = $staff['id'];
        $_SESSION['staffName'] = $staff['name'];
        header('location: index.php');
        exit;
    }

    $error = 'Invalid login details';
}

ob_start();
require '../templates/admintemplates/index.html.php';
$output = ob_get_clean();
require '../templates/layout.html.php';