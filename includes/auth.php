<?php
// includes/auth.php
session_start();
require_once __DIR__ . '/db.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user']);
}

function getCurrentUser() {
    return isset($_SESSION['user']) ? $_SESSION['user'] : null;
}

function requireRole($requiredRole) {
    if (!isLoggedIn() || $_SESSION['user']['role'] !== $requiredRole) {
        header("Content-Type: application/json");
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized entry. Required role: ' . $requiredRole]);
        exit;
    }
}

function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}
