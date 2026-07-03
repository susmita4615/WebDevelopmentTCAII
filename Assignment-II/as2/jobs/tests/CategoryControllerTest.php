<?php

if (!defined('PHPUNIT_RUNNING')) {
    define('PHPUNIT_RUNNING', true);
}

require_once __DIR__ . '/../public/DatabaseTable.php';
require_once __DIR__ . '/../public/controllers/CategoryController.php';

use PHPUnit\Framework\TestCase;

class CategoryControllerTest extends TestCase {

    private $pdo;
    private $categoriesTable;
    private $controller;

    protected function setUp(): void {
        $this->pdo = new PDO('mysql:dbname=job;host=mysql', 'student', 'student');
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->categoriesTable = new DatabaseTable($this->pdo, 'category', 'id');
        $this->controller = new Jobs\CategoryController($this->categoriesTable);
    }

    public function testListReturnsCategories() {
        $data = $this->controller->list();
        $this->assertIsArray($data['categories']);
        $this->assertNotEmpty($data['categories']);
    }

    public function testSaveReturnsEmptyCategoryWhenNoId() {
        $_GET = [];
        $_POST = [];
        $data = $this->controller->save();
        $this->assertEmpty($data['category']);
    }

    public function testSaveInsertCategory() {
        $_GET = [];
        $_POST = [
            'submit' => true,
            'id' => '',
            'name' => 'Test Category PHPUnit'
        ];

        $this->controller->save();

        $results = $this->categoriesTable->find('name', 'Test Category PHPUnit');
        $this->assertNotEmpty($results);
        $this->assertEquals('Test Category PHPUnit', $results[0]['name']);

        $this->categoriesTable->delete($results[0]['id']);
    }

    public function testSaveUpdateCategory() {
        $this->categoriesTable->save(['name' => 'Before Update']);
        $results = $this->categoriesTable->find('name', 'Before Update');
        $id = $results[0]['id'];

        $_GET = [];
        $_POST = [
            'submit' => true,
            'id' => $id,
            'name' => 'After Update'
        ];

        $this->controller->save();

        $results = $this->categoriesTable->find('name', 'After Update');
        $this->assertNotEmpty($results);
        $this->assertEquals('After Update', $results[0]['name']);

        $this->categoriesTable->delete($id);
    }

    public function testDeleteCategory() {
        $this->categoriesTable->save(['name' => 'To Be Deleted']);
        $results = $this->categoriesTable->find('name', 'To Be Deleted');
        $id = $results[0]['id'];

        $_POST = ['id' => $id];

        $this->controller->delete();

        $results = $this->categoriesTable->find('name', 'To Be Deleted');
        $this->assertEmpty($results);
    }

    public function testSaveReturnsExistingCategory() {
        $this->categoriesTable->save([
            'name' => 'Existing Category'
        ]);
            
        $result = $this->categoriesTable->find('name', 'Existing Category');
        $id = $result[0]['id'];

        $_POST = [];
        $_GET = ['id' => $id];

        $data = $this->controller->save();

        $this->assertEquals($id, $data['category']['id']);
        $this->assertEquals('Existing Category', $data['category']['name']);

        $this->categoriesTable->delete($id);
    }

    public function testDeleteWithoutId() {
        $_POST = [];

        $this->controller->delete();

        $this->assertTrue(true);
    }
}
