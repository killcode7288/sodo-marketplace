<?php
// api.php - Primary Endpoint for AJAX requests connecting to MySQL
require_once __DIR__ . '/includes/auth.php';

header('Content-Type: application/json');

if (!$pdo) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed. Check includes/db.php and import sodo_marketplace.sql.']);
    exit;
}

$action = isset($_GET['action']) ? sanitizeInput($_GET['action']) : '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = sanitizeInput($_POST['action']);
}

// Read raw JSON if sent
$jsonInput = json_decode(file_get_contents('php://input'), true);
if ($jsonInput && isset($jsonInput['action'])) {
    $action = sanitizeInput($jsonInput['action']);
    $_POST = array_merge($_POST, $jsonInput);
}

try {
    switch ($action) {
        // --- AUTHENTICATION ---
        case 'login':
            $email = sanitizeInput($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            // Production accounts use password_hash/password_verify.

            if ($user && password_verify($password, $user['password'])) {
                unset($user['password']); // don't store hash in session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user'] = $user;
                echo json_encode(['status' => 'success', 'user' => $user]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Invalid email or password']);
            }
            break;

        case 'logout':
            session_unset();
            session_destroy();
            echo json_encode(['status' => 'success', 'message' => 'Logged out']);
            break;

        case 'session':
            if (isLoggedIn()) {
                echo json_encode(['status' => 'success', 'user' => $_SESSION['user']]);
            } else {
                echo json_encode(['status' => 'guest', 'user' => null]);
            }
            break;

        case 'register_customer':
            $name = sanitizeInput($_POST['fullname'] ?? '');
            $email = sanitizeInput($_POST['email'] ?? '');
            $phone = sanitizeInput($_POST['phone'] ?? '');
            $password = password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT);

            // Check existing
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                echo json_encode(['status' => 'error', 'message' => 'Email already exists']);
                exit;
            }

            $stmt = $pdo->prepare("INSERT INTO users (fullname, email, phone, password, role) VALUES (?, ?, ?, ?, 'customer')");
            $stmt->execute([$name, $email, $phone, $password]);
            $userId = $pdo->lastInsertId();

            $newUser = ['id' => $userId, 'fullname' => $name, 'email' => $email, 'phone' => $phone, 'role' => 'customer'];
            $_SESSION['user_id'] = $userId;
            $_SESSION['user'] = $newUser;
            echo json_encode(['status' => 'success', 'user' => $newUser]);
            break;

        case 'register_worker':
            $name = sanitizeInput($_POST['fullname'] ?? '');
            $email = sanitizeInput($_POST['email'] ?? '');
            $phone = sanitizeInput($_POST['phone'] ?? '');
            $password = password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT);
            $skill = sanitizeInput($_POST['skills'] ?? '');
            $location = sanitizeInput($_POST['location'] ?? '');
            $bio = sanitizeInput($_POST['bio'] ?? '');
            $photo = sanitizeInput($_POST['profile_image'] ?? '');
            $doc = sanitizeInput($_POST['verification_document'] ?? '');

            // Check existing
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                echo json_encode(['status' => 'error', 'message' => 'Email already exists']);
                exit;
            }

            $pdo->beginTransaction();
            $stmt = $pdo->prepare("INSERT INTO users (fullname, email, phone, password, role) VALUES (?, ?, ?, ?, 'worker')");
            $stmt->execute([$name, $email, $phone, $password]);
            $userId = $pdo->lastInsertId();

            $stmt = $pdo->prepare("INSERT INTO workers (user_id, profile_image, skills, location, bio, verification_document, status) VALUES (?, ?, ?, ?, ?, ?, 'Pending')");
            $stmt->execute([$userId, $photo, $skill, $location, $bio, $doc]);
            $pdo->commit();

            $newUser = ['id' => $userId, 'fullname' => $name, 'email' => $email, 'phone' => $phone, 'role' => 'worker'];
            $_SESSION['user_id'] = $userId;
            $_SESSION['user'] = $newUser;
            echo json_encode(['status' => 'success', 'user' => $newUser]);
            break;

        // --- PUBLIC DATA ---
        case 'get_categories':
            $stmt = $pdo->query("SELECT * FROM categories ORDER BY category_name ASC");
            echo json_encode(['status' => 'success', 'categories' => $stmt->fetchAll()]);
            break;

        case 'get_featured_workers':
            $stmt = $pdo->query("SELECT w.*, u.fullname FROM workers w JOIN users u ON w.user_id = u.id WHERE w.status = 'Verified' ORDER BY w.rating DESC LIMIT 8");
            echo json_encode(['status' => 'success', 'workers' => $stmt->fetchAll()]);
            break;

        case 'get_reviews':
            $stmt = $pdo->query("SELECT r.*, u.fullname as customer_name, wu.fullname as worker_name FROM reviews r JOIN users u ON r.customer_id = u.id JOIN workers w ON r.worker_id = w.id JOIN users wu ON w.user_id = wu.id ORDER BY r.created_at DESC LIMIT 6");
            echo json_encode(['status' => 'success', 'reviews' => $stmt->fetchAll()]);
            break;

        // --- CUSTOMER ACTIONS ---
        case 'create_request':
            requireRole('customer');
            $customer_id = $_SESSION['user_id'];
            $category_id = (int)($_POST['category_id'] ?? 0);
            $title = sanitizeInput($_POST['title'] ?? '');
            $desc = sanitizeInput($_POST['description'] ?? '');
            $address = sanitizeInput($_POST['address'] ?? '');
            $image = sanitizeInput($_POST['image'] ?? '');

            $stmt = $pdo->prepare("INSERT INTO service_requests (customer_id, category_id, title, description, address, image, status) VALUES (?, ?, ?, ?, ?, ?, 'Pending')");
            $stmt->execute([$customer_id, $category_id, $title, $desc, $address, $image]);
            echo json_encode(['status' => 'success', 'message' => 'Service request submitted']);
            break;

        case 'get_customer_requests':
            requireRole('customer');
            $customer_id = $_SESSION['user_id'];
            $stmt = $pdo->prepare("SELECT r.*, c.category_name, w.profile_image, u.fullname as worker_name FROM service_requests r LEFT JOIN categories c ON r.category_id = c.id LEFT JOIN workers w ON r.assigned_worker = w.id LEFT JOIN users u ON w.user_id = u.id WHERE r.customer_id = ? ORDER BY r.created_at DESC");
            $stmt->execute([$customer_id]);
            echo json_encode(['status' => 'success', 'requests' => $stmt->fetchAll()]);
            break;

        case 'cancel_request':
            requireRole('customer');
            $req_id = (int)($_POST['request_id'] ?? 0);
            $stmt = $pdo->prepare("UPDATE service_requests SET status = 'Cancelled' WHERE id = ? AND customer_id = ? AND status = 'Pending'");
            $stmt->execute([$req_id, $_SESSION['user_id']]);
            echo json_encode(['status' => 'success']);
            break;

        case 'submit_review':
            requireRole('customer');
            $req_id = (int)($_POST['request_id'] ?? 0);
            $worker_id = (int)($_POST['worker_id'] ?? 0);
            $rating = (int)($_POST['rating'] ?? 5);
            $review = sanitizeInput($_POST['review'] ?? '');

            $stmt = $pdo->prepare("INSERT INTO reviews (request_id, customer_id, worker_id, rating, review) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$req_id, $_SESSION['user_id'], $worker_id, $rating, $review]);

            // update worker avg rating
            $stmtAvg = $pdo->prepare("SELECT AVG(rating) as avg_rating FROM reviews WHERE worker_id = ?");
            $stmtAvg->execute([$worker_id]);
            $res = $stmtAvg->fetch();
            if ($res) {
                $newAvg = round($res['avg_rating'], 1);
                $stmtUp = $pdo->prepare("UPDATE workers SET rating = ? WHERE id = ?");
                $stmtUp->execute([$newAvg, $worker_id]);
            }
            echo json_encode(['status' => 'success']);
            break;

        // --- WORKER ACTIONS ---
        case 'get_worker_dashboard':
            requireRole('worker');
            $stmtW = $pdo->prepare("SELECT * FROM workers WHERE user_id = ?");
            $stmtW->execute([$_SESSION['user_id']]);
            $worker = $stmtW->fetch();

            if (!$worker) {
                echo json_encode(['status' => 'error', 'message' => 'Worker profile missing']);
                exit;
            }

            // active jobs
            $stmtJobs = $pdo->prepare("SELECT r.*, u.fullname as customer_name, c.category_name FROM service_requests r JOIN users u ON r.customer_id = u.id JOIN categories c ON r.category_id = c.id WHERE r.assigned_worker = ? ORDER BY r.created_at DESC");
            $stmtJobs->execute([$worker['id']]);
            $allJobs = $stmtJobs->fetchAll();

            // available jobs
            $stmtAv = $pdo->prepare("SELECT r.*, u.fullname as customer_name, c.category_name FROM service_requests r JOIN users u ON r.customer_id = u.id JOIN categories c ON r.category_id = c.id WHERE r.status = 'Pending' AND c.category_name = ?");
            $stmtAv->execute([$worker['skills']]);
            $available = $stmtAv->fetchAll();

            // reviews
            $stmtRev = $pdo->prepare("SELECT r.*, u.fullname as customer_name, sr.title as service_title FROM reviews r JOIN users u ON r.customer_id = u.id JOIN service_requests sr ON r.request_id = sr.id WHERE r.worker_id = ? ORDER BY r.created_at DESC");
            $stmtRev->execute([$worker['id']]);
            $reviews = $stmtRev->fetchAll();

            echo json_encode([
                'status' => 'success',
                'worker' => $worker,
                'jobs' => $allJobs,
                'available' => $available,
                'reviews' => $reviews
            ]);
            break;

        case 'worker_accept_job':
            requireRole('worker');
            $req_id = (int)($_POST['request_id'] ?? 0);
            // find worker id
            $stmtW = $pdo->prepare("SELECT id FROM workers WHERE user_id = ?");
            $stmtW->execute([$_SESSION['user_id']]);
            $w = $stmtW->fetch();

            $stmt = $pdo->prepare("UPDATE service_requests SET status = 'Accepted', assigned_worker = ? WHERE id = ? AND status = 'Pending'");
            $stmt->execute([$w['id'], $req_id]);
            echo json_encode(['status' => 'success']);
            break;

        case 'worker_update_status':
            requireRole('worker');
            $req_id = (int)($_POST['request_id'] ?? 0);
            $new_status = sanitizeInput($_POST['status'] ?? '');
            
            // find worker id
            $stmtW = $pdo->prepare("SELECT id FROM workers WHERE user_id = ?");
            $stmtW->execute([$_SESSION['user_id']]);
            $w = $stmtW->fetch();

            $stmt = $pdo->prepare("UPDATE service_requests SET status = ? WHERE id = ? AND assigned_worker = ?");
            $stmt->execute([$new_status, $req_id, $w['id']]);
            echo json_encode(['status' => 'success']);
            break;

        // --- ADMIN ACTIONS ---
        case 'get_admin_dashboard':
            requireRole('admin');
            $stats = [
                'customers' => $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn(),
                'workers' => $pdo->query("SELECT COUNT(*) FROM workers")->fetchColumn(),
                'pending_req' => $pdo->query("SELECT COUNT(*) FROM service_requests WHERE status = 'Pending'")->fetchColumn(),
                'completed_req' => $pdo->query("SELECT COUNT(*) FROM service_requests WHERE status = 'Completed'")->fetchColumn(),
            ];

            $pendingWorkers = $pdo->query("SELECT w.*, u.fullname, u.email FROM workers w JOIN users u ON w.user_id = u.id WHERE w.status = 'Pending'")->fetchAll();
            $recentReqs = $pdo->query("SELECT r.*, u.fullname as customer_name, c.category_name, w.id as worker_id, wu.fullname as worker_name FROM service_requests r JOIN users u ON r.customer_id = u.id JOIN categories c ON r.category_id = c.id LEFT JOIN workers w ON r.assigned_worker = w.id LEFT JOIN users wu ON w.user_id = wu.id ORDER BY r.created_at DESC LIMIT 20")->fetchAll();
            $allWorkers = $pdo->query("SELECT w.*, u.fullname, u.email FROM workers w JOIN users u ON w.user_id = u.id ORDER BY u.fullname ASC")->fetchAll();
            $allUsers = $pdo->query("SELECT id, fullname, email, phone, role, created_at FROM users ORDER BY created_at DESC")->fetchAll();
            $categories = $pdo->query("SELECT * FROM categories ORDER BY id ASC")->fetchAll();

            echo json_encode([
                'status' => 'success',
                'stats' => $stats,
                'pending_workers' => $pendingWorkers,
                'requests' => $recentReqs,
                'workers' => $allWorkers,
                'users' => $allUsers,
                'categories' => $categories
            ]);
            break;

        case 'admin_approve_worker':
            requireRole('admin');
            $worker_id = (int)($_POST['worker_id'] ?? 0);
            $stmt = $pdo->prepare("UPDATE workers SET status = 'Verified' WHERE id = ?");
            $stmt->execute([$worker_id]);
            echo json_encode(['status' => 'success']);
            break;

        case 'admin_reject_worker':
            requireRole('admin');
            $worker_id = (int)($_POST['worker_id'] ?? 0);
            // delete worker & user
            $stmt = $pdo->prepare("SELECT user_id FROM workers WHERE id = ?");
            $stmt->execute([$worker_id]);
            $w = $stmt->fetch();
            if ($w) {
                $stmtDel = $pdo->prepare("DELETE FROM users WHERE id = ?");
                $stmtDel->execute([$w['user_id']]);
            }
            echo json_encode(['status' => 'success']);
            break;

        case 'admin_assign_worker':
            requireRole('admin');
            $req_id = (int)($_POST['request_id'] ?? 0);
            $worker_id = (int)($_POST['worker_id'] ?? 0);
            $stmt = $pdo->prepare("UPDATE service_requests SET assigned_worker = ?, status = 'Assigned' WHERE id = ?");
            $stmt->execute([$worker_id, $req_id]);
            echo json_encode(['status' => 'success']);
            break;

        case 'admin_add_category':
            requireRole('admin');
            $cat_name = sanitizeInput($_POST['category_name'] ?? '');
            $cat_icon = sanitizeInput($_POST['icon'] ?? 'fas fa-tools');
            $stmt = $pdo->prepare("INSERT INTO categories (category_name, icon) VALUES (?, ?)");
            $stmt->execute([$cat_name, $cat_icon]);
            echo json_encode(['status' => 'success', 'id' => $pdo->lastInsertId()]);
            break;

        case 'admin_delete_category':
            requireRole('admin');
            $cat_id = (int)($_POST['category_id'] ?? 0);
            $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
            $stmt->execute([$cat_id]);
            echo json_encode(['status' => 'success']);
            break;

        default:
            echo json_encode(['status' => 'error', 'message' => 'Unknown action: ' . $action]);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Server SQL Error: ' . $e->getMessage()]);
}
