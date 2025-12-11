<?php
require_once __DIR__ . '/../app/core/Database.php';
$pdo = Database::getInstance();
$sql = "SELECT e.id, e.surname, e.given_name,
        MIN(w.start_date) AS first_service,
        MAX(w.end_date) AS last_service,
        TIMESTAMPDIFF(YEAR, MIN(w.start_date), IFNULL(MAX(w.end_date), CURDATE())) AS total_years
        FROM employees e
        LEFT JOIN work_experience w ON w.employee_id = e.id
        GROUP BY e.id";
foreach ($pdo->query($sql) as $row) {
    echo "{$row['surname']}, {$row['given_name']}: {$row['total_years']} years<br>";
}
