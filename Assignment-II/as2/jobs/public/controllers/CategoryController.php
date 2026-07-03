<?php

namespace Jobs;

class CategoryController {

    private $categoriesTable;

    public function __construct($categoriesTable) {
        $this->categoriesTable = $categoriesTable;
    }

    public function list() {
        $categories = $this->categoriesTable->findAll();
        return ['categories' => $categories];
    }

    public function save() {
        if (isset($_POST['submit'])) {
            $this->categoriesTable->save([
                'id' => $_POST['id'] ?? null,
                'name' => $_POST['name']
            ]);
        }

        $category = [];
        if (!empty($_GET['id'])) {
            $result = $this->categoriesTable->find('id', $_GET['id']);
            $category = $result[0] ?? [];
        }

        return ['category' => $category];
    }

    public function delete() {
    if (isset($_POST['id'])) {
        $this->categoriesTable->delete($_POST['id']);
    }

    if (!defined('PHPUNIT_RUNNING')) {
        // @codeCoverageIgnoreStart
        header('location: categories.php');
        exit;
        // @codeCoverageIgnoreEnd
    }
}
}