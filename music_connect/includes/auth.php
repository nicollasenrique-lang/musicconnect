<?php
// Simple auth helpers
session_start();
function is_logged() {
    return isset($_SESSION['user_id']);
}
function require_login() {
    if (!is_logged()) {
        header('Location: /pages/login.php');
        exit;
    }
}
function current_user($pdo) {
    if (!is_logged()) return null;
    $stmt = $pdo->prepare('SELECT id, name, email, role FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}
