<?php
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/core/Helpers.php';
require_once __DIR__ . '/../app/controllers/EmployeeController.php';

$route = $_GET['route'] ?? 'employees';
$controller = new EmployeeController();

switch ($route) {
    case 'employees':
        $controller->index();
        break;
    case 'employees_add':
        $controller->add();
        break;
    case 'employees_edit':
        $controller->edit();
        break;
    case 'employees_view':
        $controller->view();
        break;
    case 'employees_delete':
        $controller->delete();
        break;
    default:
        $controller->index();
        break;
}
