<?php

require 'templates/bootstrap.php';
if (empty($_GET['categoryId'])) {
    header('location: index.php');
    exit;
}

$result = $categoriesTable->find('id', $_GET['categoryId']);
$category = $result[0] ?? null;

$date = new DateTime();

if (!empty($_GET['search']) || !empty($_GET['location'])) {

    $jobs = $jobsTable->query(
        'SELECT *
         FROM job
         WHERE categoryId = :categoryId
         AND archived = 0
         AND closingDate > :date
         AND title LIKE :search
         AND location LIKE :location',
        [
            'categoryId' => $_GET['categoryId'],
            'date' => $date->format('Y-m-d'),
            'search' => '%' . ($_GET['search'] ?? '') . '%',
            'location' => '%' . ($_GET['location'] ?? '') . '%'
        ]
    );
}
else {

    $jobs = $jobsTable->query(
        'SELECT *
         FROM job
         WHERE categoryId = :categoryId
         AND archived = 0
         AND closingDate > :date',
        [
            'categoryId' => $_GET['categoryId'],
            'date' => $date->format('Y-m-d')
        ]
    );
}

$title = $category['name'] . ' Jobs';

ob_start();
require 'templates/jobs.html.php';

$output = ob_get_clean();

require 'templates/layout.html.php';

  