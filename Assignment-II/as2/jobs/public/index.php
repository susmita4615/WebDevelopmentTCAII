<?php

require 'templates/bootstrap.php';

$title = 'Home';

$jobs = $jobsTable->query(
    'SELECT *
     FROM job
     WHERE archived = 0
     AND closingDate >= CURDATE()
     ORDER BY closingDate ASC
     LIMIT 5'
);

ob_start();
require 'templates/index.html.php';
$output = ob_get_clean();

require 'templates/layout.html.php';