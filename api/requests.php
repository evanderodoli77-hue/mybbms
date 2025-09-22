<?php
require_once __DIR__ . '/../../config.php';
if (!isset($_SESSION['user'])) json_response(['error'=>'Unauthorized'], 401);

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? 'list';

if ($action === 'list') {
    $rows = db()->query("SELECT id, patient_name, hospital, blood_group, volume_ml, request_date, status FROM requests ORDER BY id DESC")->fetchAll();
    json_response(['rows'=>$rows]);
} elseif ($action === 'create') {
    require_post();
    $stmt = db()->prepare("INSERT INTO requests (patient_name,hospital,blood_group,volume_ml,request_date,status) VALUES (?,?,?,?,?,?)");
    $stmt->execute([$_POST['patient_name'], $_POST['hospital'], $_POST['blood_group'], (int)$_POST['volume_ml'], $_POST['request_date'], $_POST['status']]);
    json_response(['ok'=>true]);
} elseif ($action === 'update') {
    require_post();
    $id = (int)$_POST['id'];
    $stmt = db()->prepare("UPDATE requests SET patient_name=?, hospital=?, blood_group=?, volume_ml=?, request_date=?, status=? WHERE id=?");
    $stmt->execute([$_POST['patient_name'], $_POST['hospital'], $_POST['blood_group'], (int)$_POST['volume_ml'], $_POST['request_date'], $_POST['status'], $id]);
    json_response(['ok'=>true]);
} elseif ($action === 'delete') {
    require_post();
    $id = (int)$_POST['id'];
    $stmt = db()->prepare("DELETE FROM requests WHERE id=?");
    $stmt->execute([$id]);
    json_response(['ok'=>true]);
}
json_response(['error'=>'Unknown action'], 400);
