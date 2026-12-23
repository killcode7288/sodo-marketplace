<?php
// admin/index.php - Server-side gate for admin dashboard
require_once __DIR__ . '/../includes/auth.php';

if (!isLoggedIn()) {
    header("Location: ../index.php?view=login&next=admin-wrapper");
    exit;
}

$user = getCurrentUser();
if ($user['role'] !== 'admin') {
    header("Location: ../index.php?view=" . $user['role'] . "-wrapper");
    exit;
}

header("Location: ../index.php?view=admin-wrapper");
exit;
