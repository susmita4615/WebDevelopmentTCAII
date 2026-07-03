<?php

namespace Jobs;

class EnquiryController {

    private $enquiriesTable;

    public function __construct($enquiriesTable) {
        $this->enquiriesTable = $enquiriesTable;
    }

    public function list() {
        $enquiries = $this->enquiriesTable->query(
            'SELECT enquiries.*, staff.name AS staffName
             FROM enquiries
             LEFT JOIN staff ON enquiries.staffId = staff.id
             ORDER BY enquiries.id DESC'
        );
        return ['enquiries' => $enquiries];
    }

    public function save() {
        if (isset($_POST['submit'])) {
            $this->enquiriesTable->save([
                'name' => $_POST['name'],
                'email' => $_POST['email'],
                'telephone' => $_POST['telephone'],
                'enquiry' => $_POST['enquiry']
            ]);
        }
    }

    public function complete() {
        if (isset($_POST['complete'])) {
            $this->enquiriesTable->save([
                'id' => $_POST['id'],
                'status' => 'Complete',
                'staffId' => $_SESSION['staffId']
            ]);

            if (!defined('PHPUNIT_RUNNING')) {
                // @codeCoverageIgnoreStart
                header('location: enquiries.php');
                exit;
                // @codeCoverageIgnoreEnd
            }
            return [];
        }

        $result = $this->enquiriesTable->find('id', $_GET['id']);
        $enquiry = $result[0] ?? [];

        return ['enquiry' => $enquiry];
    }
}