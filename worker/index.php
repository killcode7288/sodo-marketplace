<?php
// worker/index.php - Server-side gate for worker dashboard
require_once __DIR__ . '/../includes/auth.php';

if (!isLoggedIn()) {
    header("Location: ../index.php?view=login&next=worker-wrapper");
    exit;
}

$user = getCurrentUser();
if ($user['role'] !== 'worker') {
    header("Location: ../index.php?view=" . $user['role'] . "-wrapper");
    exit;
}

header("Location: ../index.php?view=worker-wrapper");
exit;
