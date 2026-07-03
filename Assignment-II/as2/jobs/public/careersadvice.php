<?php
require 'templates/bootstrap.php';

$title = 'Careers Advice';

ob_start();
require 'templates/careersadvice.html.php';
$output = ob_get_clean();
require 'templates/layout.html.php';