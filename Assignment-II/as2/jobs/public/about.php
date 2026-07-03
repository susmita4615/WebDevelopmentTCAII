<?php
require 'templates/bootstrap.php';

$title = "Jo's Jobs - About Us";

ob_start();
require 'templates/about.html.php';
$output = ob_get_clean();
require 'templates/layout.html.php';