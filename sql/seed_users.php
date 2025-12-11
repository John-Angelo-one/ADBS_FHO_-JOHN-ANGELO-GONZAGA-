    <?php
require_once __DIR__ . '/../app/core/Database.php';
$pdo = Database::getInstance();

function createUser($pdo, $username, $password, $roleName) {
    $stmt = $pdo->prepare("SELECT id FROM roles WHERE name = :name LIMIT 1");
    $stmt->execute([':name'=>$roleName]);
    $role = $stmt->fetch();
    if (!$role) throw new Exception("Role not found: $roleName");
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username,password_hash,role_id,user_email) VALUES (:u,:p,:r,:e)");
    $stmt->execute([':u'=>$username, ':p'=>$hash, ':r'=>$role['id'], ':e'=>"$username@gmail.com"]);
    echo "Created $username\n";
}

createUser($pdo, 'hrhead', 'HrHead@123', 'hr_head');
createUser($pdo, 'hrstaff', 'HrStaff@123', 'hr_staff');
createUser($pdo, 'employee1', 'Employee@123', 'employee');
