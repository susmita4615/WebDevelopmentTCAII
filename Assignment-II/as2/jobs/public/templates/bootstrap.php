<?php
require __DIR__ . '/../autoloader.php';
session_start();

$pdo = new PDO(
    'mysql:dbname=job;host=mysql',
    'student',
    'student'
);

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

require __DIR__ . '/../DatabaseTable.php';
$jobsTable = new DatabaseTable($pdo, 'job', 'id');
$categoriesTable = new DatabaseTable($pdo, 'category', 'id');
$applicantsTable = new DatabaseTable($pdo, 'applicants', 'id');
$enquiriesTable = new DatabaseTable($pdo, 'enquiries', 'id');
$staffTable = new DatabaseTable($pdo, 'staff', 'id');
$clientsTable = new DatabaseTable($pdo, 'client', 'id');

$categories = $categoriesTable->findAll();