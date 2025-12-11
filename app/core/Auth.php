<?php
session_start();

class Auth {
    public static function login($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role_id'] = $user['role_id'];
        $_SESSION['username'] = $user['username'];
        session_regenerate_id(true);
    }

    public static function logout() {
        session_unset();
        session_destroy();
    }

    public static function check() {
        return isset($_SESSION['user_id']);
    }

    public static function userId() {
        return $_SESSION['user_id'] ?? null;
    }

    public static function roleId() {
        return $_SESSION['role_id'] ?? null;
    }

    public static function hasRole($roles = []) {
        if (!self::check()) return false;
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("SELECT name FROM roles WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => self::roleId()]);
        $row = $stmt->fetch();
        $currentRole = $row ? $row['name'] : null;
        return in_array($currentRole, $roles);
    }
}
