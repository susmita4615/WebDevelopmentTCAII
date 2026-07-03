<?php

namespace Jobs;

class JobController {

    private $jobsTable;
    private $categoriesTable;

    public function __construct($jobsTable, $categoriesTable) {
        $this->jobsTable = $jobsTable;
        $this->categoriesTable = $categoriesTable;
    }

    public function list() {
        if (!empty($_GET['categoryId'])) {
            $jobs = $this->jobsTable->query(
                'SELECT job.*, category.name AS category
                 FROM job
                 LEFT JOIN category ON job.categoryId = category.id
                 WHERE job.archived = 0
                 AND job.categoryId = :categoryId
                 ORDER BY job.dateReceived DESC',
                ['categoryId' => $_GET['categoryId']]
            );
        } else {
            $jobs = $this->jobsTable->query(
                'SELECT job.*, category.name AS category
                 FROM job
                 LEFT JOIN category ON job.categoryId = category.id
                 WHERE job.archived = 0
                 ORDER BY job.dateReceived DESC'
            );
        }

        $categories = $this->categoriesTable->findAll();

        return ['jobs' => $jobs, 'categories' => $categories];
    }

    public function home() {
        $jobs = $this->jobsTable->query(
            'SELECT *
             FROM job
             WHERE archived = 0
             AND closingDate >= CURDATE()
             ORDER BY closingDate ASC
             LIMIT 5'
        );

        return ['jobs' => $jobs];
    }

    public function save() {
        if (isset($_POST['submit'])) {
            $this->jobsTable->save([
    'id' => $_POST['id'] ?? null,
    'title' => $_POST['title'],
    'description' => $_POST['description'],
    'salary' => $_POST['salary'],
    'location' => $_POST['location'],
    'closingDate' => $_POST['closingDate'],
    'categoryId' => $_POST['categoryId'],
    'dateReceived' => date('Y-m-d'),
    'archived' => 0
]);
        }

        $job = [];
        if (!empty($_GET['id'])) {
            $result = $this->jobsTable->find('id', $_GET['id']);
            $job = $result[0] ?? [];
        }

        $categories = $this->categoriesTable->findAll();

        return ['job' => $job, 'categories' => $categories];
    }

    public function delete() {
    if (isset($_POST['id'])) {
        $this->jobsTable->save([
            'id' => $_POST['id'],
            'archived' => 1
        ]);
    }

    if (!defined('PHPUNIT_RUNNING')) {
        // @codeCoverageIgnoreStart
        header('location: jobs.php');
        exit;
        // @codeCoverageIgnoreEnd
    }
}
}