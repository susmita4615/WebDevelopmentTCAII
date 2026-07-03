<?php
require '../templates/bootstrap.php';

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
	$controller = new Jobs\JobController($jobsTable, $categoriesTable);
	$controller->delete();
}


