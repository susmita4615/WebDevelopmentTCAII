<?php

if (!defined('PHPUNIT_RUNNING')) {
    define('PHPUNIT_RUNNING', true);
}

require_once __DIR__ . '/../public/DatabaseTable.php';
require_once __DIR__ . '/../public/controllers/JobController.php';

use PHPUnit\Framework\TestCase;

class JobControllerTest extends TestCase {

    private $pdo;
    private $jobsTable;
    private $categoriesTable;
    private $controller;

    protected function setUp(): void {
        $_GET = [];
        $_POST = [];

        $this->pdo = new PDO('mysql:dbname=job;host=mysql', 'student', 'student');
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $this->jobsTable = new DatabaseTable($this->pdo, 'job', 'id');
        $this->categoriesTable = new DatabaseTable($this->pdo, 'category', 'id');

        $this->controller = new Jobs\JobController(
            $this->jobsTable,
            $this->categoriesTable
        );
    }

    public function testHomeReturnsFiveOrFewerJobs() {
        $data = $this->controller->home();

        $this->assertIsArray($data['jobs']);
        $this->assertLessThanOrEqual(5, count($data['jobs']));
    }

    public function testHomeReturnsJobs() {
        $data = $this->controller->home();

        $this->assertArrayHasKey('jobs', $data);
        $this->assertIsArray($data['jobs']);
    }

    public function testListReturnsJobsAndCategories() {
        $_GET = [];

        $data = $this->controller->list();

        $this->assertIsArray($data['jobs']);
        $this->assertIsArray($data['categories']);
    }

    public function testListFiltersByCategoryId() {
        $_GET = ['categoryId' => 1];

        $data = $this->controller->list();

        $this->assertIsArray($data['jobs']);

        foreach ($data['jobs'] as $job) {
            $this->assertEquals(1, $job['categoryId']);
        }
    }

    public function testSaveReturnsEmptyJobWhenNoId() {
        $_GET = [];
        $_POST = [];

        $data = $this->controller->save();

        $this->assertEmpty($data['job']);
        $this->assertIsArray($data['categories']);
    }

    public function testSaveInsertsJob() {
        $categories = $this->categoriesTable->findAll();
        $categoryId = $categories[0]['id'];

        $_POST = [
            'submit' => true,
            'id' => '',
            'title' => 'PHPUnit Test Job',
            'description' => 'Test description',
            'salary' => '20000',
            'location' => 'Test City',
            'closingDate' => '2027-01-01',
            'categoryId' => $categoryId
        ];

        $this->controller->save();

        $results = $this->jobsTable->find('title', 'PHPUnit Test Job');

        $this->assertNotEmpty($results);

        $this->jobsTable->delete($results[0]['id']);
    }

    public function testSaveReturnsExistingJob() {
        $categories = $this->categoriesTable->findAll();
        $categoryId = $categories[0]['id'];

        $this->jobsTable->save([
            'title' => 'Existing Job',
            'description' => 'Existing Description',
            'salary' => '15000',
            'location' => 'Kathmandu',
            'closingDate' => '2027-01-01',
            'categoryId' => $categoryId,
            'dateReceived' => date('Y-m-d'),
            'archived' => 0
        ]);

        $result = $this->jobsTable->find('title', 'Existing Job');
        $id = $result[0]['id'];

        $_POST = [];
        $_GET = ['id' => $id];

        $data = $this->controller->save();

        $this->assertEquals($id, $data['job']['id']);

        $this->jobsTable->delete($id);
    }

    public function testDeleteArchivesJob() {
        $categories = $this->categoriesTable->findAll();
        $categoryId = $categories[0]['id'];

        $this->jobsTable->save([
            'title' => 'Job To Archive',
            'description' => 'Test',
            'salary' => '10000',
            'location' => 'Test',
            'closingDate' => '2027-01-01',
            'categoryId' => $categoryId,
            'dateReceived' => date('Y-m-d'),
            'archived' => 0
        ]);

        $results = $this->jobsTable->find('title', 'Job To Archive');
        $id = $results[0]['id'];

        $_POST = ['id' => $id];

        $this->controller->delete();

        $results = $this->jobsTable->find('id', $id);

        $this->assertEquals(1, $results[0]['archived']);

        $this->jobsTable->delete($id);
    }
}