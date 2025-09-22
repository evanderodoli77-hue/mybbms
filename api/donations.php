<?php
// public/api/donations.php
require_once __DIR__ . '/../../config.php';
if (!isset($_SESSION['user'])) {
    json_response(['error' => 'Unauthorized'], 401);
}

$action = $_GET['action'] ?? 'list';

if ($action === 'list') {
    $rows = db()->query("SELECT id, donor_id, blood_group, volume_ml, donation_date FROM donations ORDER BY id DESC")->fetchAll();
    json_response(['rows' => $rows]);
}

if ($action === 'create') {
    require_post();
    $stmt = db()->prepare("INSERT INTO donations (donor_id, blood_group, volume_ml, donation_date) VALUES (?, ?, ?, ?)");
    $stmt->execute([(int)$_POST['donor_id'], $_POST['blood_group'], (int)$_POST['volume_ml'], $_POST['donation_date']]);
    json_response(['ok' => true]);
}

if ($action === 'update') {
    require_post();
    $id = (int)$_POST['id'];
    $stmt = db()->prepare("UPDATE donations SET donor_id=?, blood_group=?, volume_ml=?, donation_date=? WHERE id=?");
    $stmt->execute([(int)$_POST['donor_id'], $_POST['blood_group'], (int)$_POST['volume_ml'], $_POST['donation_date'], $id]);
    json_response(['ok' => true]);
}

if ($action === 'delete') {
    require_post();
    $id = (int)$_POST['id'];
    $stmt = db()->prepare("DELETE FROM donations WHERE id=?");
    $stmt->execute([$id]);
    json_response(['ok' => true]);
}

json_response(['error' => 'Unknown action'], 400);
