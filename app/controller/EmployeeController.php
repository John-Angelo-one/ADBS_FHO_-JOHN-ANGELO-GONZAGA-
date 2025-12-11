<?php
require_once __DIR__ . '/../models/EmployeeModel.php';
require_once __DIR__ . '/../core/Helpers.php';
require_once __DIR__ . '/../core/Auth.php';

class EmployeeController {
    private $model;

    public function __construct() {
        $this->model = new EmployeeModel();
    }

    public function index() {
        $employees = $this->model->listAll(0, 100);
        require __DIR__ . '/../views/layout.php';
        require __DIR__ . '/../views/employees/list.php';
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $required = ['surname','given_name'];
            $errors = [];
            foreach ($required as $r) {
                if (empty(trim($_POST[$r] ?? ''))) $errors[] = $r . ' is required';
            }
            if (!empty($errors)) {
                flash('error', implode(', ', $errors));
                require __DIR__ . '/../views/layout.php';
                require __DIR__ . '/../views/employees/add.php';
                return;
            }
            try {
                $newId = $this->model->create($_POST);
                flash('success', "Employee added (ID: $newId)");
                redirect('/?route=employees');
            } catch (Exception $e) {
                flash('error', 'Error adding employee: ' . $e->getMessage());
                require __DIR__ . '/../views/layout.php';
                require __DIR__ . '/../views/employees/add.php';
            }
        } else {
            require __DIR__ . '/../views/layout.php';
            require __DIR__ . '/../views/employees/add.php';
        }
    }

    public function edit() {
        $id = $_GET['id'] ?? null;
        if (!$id) { redirect('/?route=employees'); }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->model->update($id, $_POST);
                flash('success', 'Employee updated');
                redirect('/?route=employees');
            } catch (Exception $e) {
                flash('error', 'Error updating: ' . $e->getMessage());
                $employee = $this->model->find($id);
                require __DIR__ . '/../views/layout.php';
                require __DIR__ . '/../views/employees/edit.php';
            }
        } else {
            $employee = $this->model->find($id);
            require __DIR__ . '/../views/layout.php';
            require __DIR__ . '/../views/employees/edit.php';
        }
    }

    public function view() {
        $id = $_GET['id'] ?? null;
        if (!$id) { redirect('/?route=employees'); }
        $employee = $this->model->find($id);
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("SELECT * FROM activity_log WHERE table_name = 'employees' AND record_id = :rid ORDER BY id DESC LIMIT 100");
        $stmt->execute([':rid' => $id]);
        $logs = $stmt->fetchAll();
        require __DIR__ . '/../views/layout.php';
        require __DIR__ . '/../views/employees/view.php';
    }

    public function delete() {
        if (!Auth::hasRole(['hr_staff','hr_head'])) {
            flash('error', 'Not authorized to delete');
            redirect('/?route=employees');
        }
        $id = $_GET['id'] ?? null;
        if (!$id) redirect('/?route=employees');
        try {
            $this->model->delete($id);
            flash('success', 'Employee deleted');
        } catch (Exception $e) {
            flash('error', 'Delete failed: ' . $e->getMessage());
        }
        redirect('/?route=employees');
    }
}
