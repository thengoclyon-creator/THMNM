<?php
class SessionHelper {
    public static function init() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function login($user) {
        $_SESSION['user_id'] = $user->id;
        $_SESSION['username'] = $user->username;
        $_SESSION['role'] = $user->role; // Lưu quyền vào session
    }

    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    // Hàm quan trọng: Kiểm tra có phải Admin không
    public static function isAdmin() {
        return (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
    }

    public static function logout() {
        session_unset();
        session_destroy();
    }

    public static function getUserName() {
        return $_SESSION['username'] ?? null;
    }
}