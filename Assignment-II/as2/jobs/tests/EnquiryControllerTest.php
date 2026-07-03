<?php

if (!defined('PHPUNIT_RUNNING')) {
    define('PHPUNIT_RUNNING', true);
}

require_once __DIR__ . '/../public/DatabaseTable.php';
require_once __DIR__ . '/../public/controllers/EnquiryController.php';

use PHPUnit\Framework\TestCase;

class EnquiryControllerTest extends TestCase {

    private $pdo;
    private $enquiriesTable;
    private $controller;

    protected function setUp(): void {
        $this->pdo = new PDO('mysql:dbname=job;host=mysql', 'student', 'student');
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->enquiriesTable = new DatabaseTable($this->pdo, 'enquiries', 'id');
        $this->controller = new Jobs\EnquiryController($this->enquiriesTable);
    }

    public function testListReturnsEnquiries() {
        $data = $this->controller->list();
        $this->assertIsArray($data['enquiries']);
    }

    public function testSaveEnquiry() {
        $email = 'john' . uniqid() . '@test.com';

        $this->enquiriesTable->save([
            'name' => 'John',
            'email' => $email,
            'telephone' => '01234567890',
            'enquiry' => 'Test enquiry from PHPUnit',
            'status' => 'New'
        ]);

        $results = $this->enquiriesTable->find('email', $email);
        $this->assertNotEmpty($results);
        $this->assertEquals('John', $results[0]['name']);

        $this->enquiriesTable->delete($results[0]['id']);
    }

    public function testCompleteReturnsEnquiry() {
    $this->enquiriesTable->save([
        'name' => 'Test',
        'email' => 'test@test.com',
        'telephone' => '123456',
        'enquiry' => 'Test enquiry'
    ]);

    $enquiry = $this->enquiriesTable->findAll();
    $id = end($enquiry)['id'];

    $_POST = [];
    $_GET['id'] = $id;

    $data = $this->controller->complete();

    $this->assertEquals($id, $data['enquiry']['id']);
}

    public function testCompleteMarksAsComplete() {
        $email = 'mark' . uniqid() . '@test.com';

        $this->enquiriesTable->save([
            'name' => 'Mark',
            'email' => $email,
            'telephone' => '01111111111',
            'enquiry' => 'Mark me complete',
            'status' => 'New'
        ]);

        $results = $this->enquiriesTable->find('email', $email);
        $id = $results[0]['id'];

        $_SESSION['staffId'] = 1;
        $_POST = ['complete' => true, 'id' => $id];
        $_GET = [];

        $this->controller->complete();

        $results = $this->enquiriesTable->find('id', $id);
        $this->assertEquals('Complete', $results[0]['status']);

        $this->enquiriesTable->delete($id);
    }

    public function testSaveFromContactForm() {
    $email = 'contact' . uniqid() . '@test.com';

    $_POST = [
        'submit' => true,
        'name' => 'Contact',
        'email' => $email,
        'telephone' => '01234567890',
        'enquiry' => 'I have a question about a job'
    ];

    $this->controller->save();

    $results = $this->enquiriesTable->find('email', $email);
    $this->assertNotEmpty($results);
    $this->assertEquals('Contact', $results[0]['name']);
    $this->assertEquals('I have a question about a job', $results[0]['enquiry']);

    $this->enquiriesTable->delete($results[0]['id']);
}

public function testCompleteEnquiry() {
    $_SESSION['staffId'] = 1;

    $this->enquiriesTable->save([
        'name' => 'Test',
        'email' => 'test@test.com',
        'telephone' => '123456',
        'enquiry' => 'Test enquiry'
    ]);

    $enquiry = $this->enquiriesTable->findAll();
    $id = end($enquiry)['id'];

    $_POST = [
        'complete' => true,
        'id' => $id
    ];

    $result = $this->controller->complete();

    $updated = $this->enquiriesTable->find('id', $id);

    $this->assertEquals('Complete', $updated[0]['status']);
}
}
