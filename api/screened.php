<?php
require_once __DIR__ . '/../../config.php';
if (!isset($_SESSION['user'])) json_response(['error'=>'Unauthorized'], 401);

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? 'list';

if ($action === 'list') {
    $rows = db()->query("SELECT id, request_id, result, notes, screened_date FROM screened ORDER BY id DESC")->fetchAll();
    json_response(['rows'=>$rows]);
} elseif ($action === 'get') {
    $id = (int)($_GET['id'] ?? 0);
    $stmt = db()->prepare("SELECT * FROM screened WHERE id=?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    json_response($row ?: ['error'=>'Not found']);
} elseif ($action === 'create') {
    require_post();
    $stmt = db()->prepare("INSERT INTO screened (request_id, result, notes, screened_date) VALUES (?,?,?,?)");
    $stmt->execute([(int)$_POST['request_id'], $_POST['result'], $_POST['notes'], $_POST['screened_date']]);
    json_response(['ok'=>true]);
} elseif ($action === 'update') {
    require_post();
    $id = (int)$_POST['id'];
    $stmt = db()->prepare("UPDATE screened SET request_id=?, result=?, notes=?, screened_date=? WHERE id=?");
    $stmt->execute([(int)$_POST['request_id'], $_POST['result'], $_POST['notes'], $_POST['screened_date'], $id]);
    json_response(['ok'=>true]);
} elseif ($action === 'delete') {
    require_post();
    $id = (int)$_POST['id'];
    $stmt = db()->prepare("DELETE FROM screened WHERE id=?");
    $stmt->execute([$id]);
    json_response(['ok'=>true]);
}
json_response(['error'=>'Unknown action'], 400);
