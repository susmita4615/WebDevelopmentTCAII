<?php
require 'templates/bootstrap.php';

$title = 'Apply for Job';

$success = false;
$error = false;
$job = [];

if (isset($_POST['submit'])) {

    if ($_FILES['cv']['error'] == 0) {

        $parts = explode('.', $_FILES['cv']['name']);
        $extension = end($parts);
        $fileName = uniqid() . '.' . $extension;

        move_uploaded_file($_FILES['cv']['tmp_name'], 'cvs/' . $fileName);

        $applicantsTable->save([
            'name' => $_POST['name'],
            'email' => $_POST['email'],
            'details' => $_POST['details'],
            'jobId' => $_POST['jobId'],
            'cv' => $fileName
        ]);

        $success = true;

    } else {
        $error = true;
    }

} else {

    $result = $jobsTable->find('id', $_GET['id']);
    $job = $result[0] ?? null;
}

ob_start();
require 'templates/apply.html.php';
$output = ob_get_clean();
require 'templates/layout.html.php';