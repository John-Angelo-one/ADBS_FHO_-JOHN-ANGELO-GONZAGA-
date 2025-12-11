<?php
require_once __DIR__ . '/../core/Database.php';

class EmployeeModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance();
    }

    public function create($data) {
        $fields = [
            'employee_code','surname','given_name','middle_name','name_extension',
            'birth_date','birth_place','sex','civil_status','citizenship',
            'gsis_id','philhealth_id','sss_id','hdmf_id','tin',
            'residential_address','permanent_address','telephone_no','mobile_no','email',
            'department','position_title','date_appointed'
        ];
        $cols = [];
        $placeholders = [];
        $values = [];
        foreach ($fields as $f) {
            $cols[] = $f;
            $placeholders[] = ":$f";
            $v = $data[$f] ?? null;
            if ($v === '' || $v === null) {
                if (strpos($f, 'date') !== false) $v = null;
                else $v = 'Not Applicable';
            }
            $values[":$f"] = $v;
        }

        try {
            $userId = $_SESSION['user_id'] ?? 0;
            $this->pdo->exec("SET @app_user_id = " . intval($userId));

            $this->pdo->beginTransaction();
            $sql = "INSERT INTO employees (" . implode(',', $cols) . ")
                    VALUES (" . implode(',', $placeholders) . ")";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($values);
            $newId = $this->pdo->lastInsertId();
            $this->pdo->commit();
            return $newId;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function update($id, $data) {
        $fields = [
            'surname','given_name','middle_name','name_extension',
            'birth_date','birth_place','sex','civil_status','citizenship',
            'gsis_id','philhealth_id','sss_id','hdmf_id','tin',
            'residential_address','permanent_address','telephone_no','mobile_no','email',
            'department','position_title','date_appointed'
        ];
        $sets = [];
        $values = [':id' => $id];
        foreach ($fields as $f) {
            $sets[] = "$f = :$f";
            $v = $data[$f] ?? null;
            if ($v === '' || $v === null) {
                if (strpos($f, 'date') !== false) $v = null;
                else $v = 'Not Applicable';
            }
            $values[":$f"] = $v;
        }

        try {
            $this->pdo->exec("SET @app_user_id = " . intval($_SESSION['user_id'] ?? 0));
            $this->pdo->beginTransaction();
            $sql = "UPDATE employees SET " . implode(',', $sets) . " WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($values);
            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function delete($id) {
        try {
            $this->pdo->exec("SET @app_user_id = " . intval($_SESSION['user_id'] ?? 0));
            $this->pdo->beginTransaction();
            $stmt = $this->pdo->prepare("DELETE FROM employees WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM employees WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function search($q, $offset=0, $limit=20) {
        $like = "%$q%";
        $stmt = $this->pdo->prepare("SELECT * FROM employees WHERE surname LIKE :q OR given_name LIKE :q OR employee_code LIKE :q LIMIT :offset, :limit");
        $stmt->bindValue(':q', $like, PDO::PARAM_STR);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function listAll($offset = 0, $limit = 50) {
        $stmt = $this->pdo->prepare("SELECT * FROM employees ORDER BY id DESC LIMIT :offset, :limit");
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
