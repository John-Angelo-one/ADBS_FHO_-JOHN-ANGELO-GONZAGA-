<?php
require_once __DIR__ . '/../app/core/Database.php';
$pdo = Database::getInstance();
$stmt = $pdo->query("SELECT department, COUNT(*) AS total FROM employees GROUP BY department ORDER BY total DESC");
$rows = $stmt->fetchAll();
foreach ($rows as $r) {
    echo "{$r['department']} : {$r['total']}<br>";
}
