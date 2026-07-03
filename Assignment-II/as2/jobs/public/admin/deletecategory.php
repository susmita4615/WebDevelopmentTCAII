<?php
require '../templates/bootstrap.php';

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
	$controller = new Jobs\CategoryController($categoriesTable);
	$controller->delete();
}


