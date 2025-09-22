<?php
require_once __DIR__ . '/../../config.php';
$action = $_GET['action'] ?? 'list';

if ($action === 'create') {
    // Signup - anyone can create account (no session required)
    require_post();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!$name || !$email || !$password) json_response(['error'=>'Missing fields'], 400);
    try {
        $stmt = db()->prepare("INSERT INTO users (name,email,password_hash) VALUES (?,?,?)");
        $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
        json_response(['ok'=>true]);
    } catch (Exception $e) {
        json_response(['error'=>'Email already exists or invalid data'], 400);
    }
}

// The following actions require an active session (admin/user)
if (!isset($_SESSION['user'])) json_response(['error'=>'Unauthorized'], 401);

if ($action === 'list') {
    $rows = db()->query("SELECT id, name, email, created_at FROM users ORDER BY id DESC")->fetchAll();
    json_response(['rows'=>$rows]);
} elseif ($action === 'update') {
    require_post();
    $id = (int)$_POST['id'];
    $name = $_POST['name']; $email = $_POST['email'];
    if (!empty($_POST['password'])) {
        $stmt = db()->prepare("UPDATE users SET name=?, email=?, password_hash=? WHERE id=?");
        $stmt->execute([$name, $email, password_hash($_POST['password'], PASSWORD_DEFAULT), $id]);
    } else {
        $stmt = db()->prepare("UPDATE users SET name=?, email=? WHERE id=?");
        $stmt->execute([$name, $email, $id]);
    }
    json_response(['ok'=>true]);
} elseif ($action === 'delete') {
    require_post();
    $id = (int)$_POST['id'];
    if ($id === $_SESSION['user']['id']) {
        json_response(['error'=>'Cannot delete current user'], 400);
    }
    $stmt = db()->prepare("DELETE FROM users WHERE id=?");
    $stmt->execute([$id]);
    json_response(['ok'=>true]);
}

json_response(['error'=>'Unknown action'], 400);
?>