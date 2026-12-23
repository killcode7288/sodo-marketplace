<?php
// customer/index.php - Server-side gate for customer dashboard
require_once __DIR__ . '/../includes/auth.php';

if (!isLoggedIn()) {
    header("Location: ../index.php?view=login&next=customer-wrapper");
    exit;
}

$user = getCurrentUser();
if ($user['role'] !== 'customer') {
    header("Location: ../index.php?view=" . $user['role'] . "-wrapper");
    exit;
}

header("Location: ../index.php?view=customer-wrapper");
exit;
