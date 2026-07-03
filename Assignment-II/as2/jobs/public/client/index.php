<?php

require '../templates/bootstrap.php';

$title = 'Client Login';

if (isset($_POST['submit'])) {

    $result = $clientsTable->find('email', $_POST['email']);
    $client = $result[0] ?? null;

    if ($client &&
        password_verify(
            $_POST['password'],
            $client['password']
        )) {

        $_SESSION['clientLoggedIn'] = true;
        $_SESSION['clientId'] = $client['id'];
        $_SESSION['clientName'] = $client['name'];

        header('location: jobs.php');
        exit;
    }

    $error = 'Invalid login details';
}

ob_start();
require '../templates/clienttemplates/index.html.php';
$output = ob_get_clean();
require '../templates/layout.html.php';