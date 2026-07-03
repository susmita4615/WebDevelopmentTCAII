<?php

require_once __DIR__ . '/../public/DatabaseTable.php';

use PHPUnit\Framework\TestCase;

class DatabaseTableTest extends TestCase {

    private $pdo;
    private $table;

    protected function setUp(): void {
        $this->pdo = new PDO('mysql:dbname=job;host=mysql', 'student', 'student');
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->table = new DatabaseTable($this->pdo, 'category', 'id');
    }

    public function testFindAll() {
        $results = $this->table->findAll();
        $this->assertIsArray($results);
    }

    public function testInsertAndFind() {
        $this->table->save([
            'name' => 'Test Category'
        ]);

        $results = $this->table->find('name', 'Test Category');
        $this->assertNotEmpty($results);
        $this->assertEquals('Test Category', $results[0]['name']);

        // Clean up
        $this->table->delete($results[0]['id']);
    }

    public function testDelete() {
        $this->table->save([
            'name' => 'Delete Me'
        ]);

        $results = $this->table->find('name', 'Delete Me');
        $id = $results[0]['id'];

        $this->table->delete($id);

        $results = $this->table->find('name', 'Delete Me');
        $this->assertEmpty($results);
    }

    public function testUpdate() {
        $this->table->save([
            'name' => 'Original Name'
        ]);

        $results = $this->table->find('name', 'Original Name');
        $id = $results[0]['id'];

        $this->table->save([
            'id' => $id,
            'name' => 'Updated Name'
        ]);

        $results = $this->table->find('name', 'Updated Name');
        $this->assertNotEmpty($results);
        $this->assertEquals('Updated Name', $results[0]['name']);

        // Clean up
        $this->table->delete($id);
    }

    public function testQuery() {
        $results = $this->table->query(
            'SELECT * FROM category WHERE name LIKE :name',
            ['name' => '%']
        );
        $this->assertIsArray($results);
    }
}
