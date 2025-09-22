<?php
require_once __DIR__ . '/../../config.php';
if (!isset($_SESSION['user'])) json_response(['error'=>'Unauthorized'], 401);

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? 'list';

$table = 'donors';
$allowed = ['name','gender','blood_group','phone','address','last_donation_date'];
if ($action === 'list') {
    $rows = db()->query("SELECT id,name,gender,blood_group,phone,address,last_donation_date FROM donors ORDER BY id DESC")->fetchAll();
    json_response(['rows'=>$rows]);
} elseif ($action === 'create') {
    require_post();
    $stmt = db()->prepare("INSERT INTO donors (name,gender,blood_group,phone,address,last_donation_date) VALUES (?,?,?,?,?,?)");
    $stmt->execute([$_POST['name'], $_POST['gender'], $_POST['blood_group'], $_POST['phone'], $_POST['address'], $_POST['last_donation_date']?:NULL]);
    json_response(['ok'=>true]);
} elseif ($action === 'update') {
    require_post();
    $id = (int)$_POST['id'];
    $stmt = db()->prepare("UPDATE donors SET name=?,gender=?,blood_group=?,phone=?,address=?,last_donation_date=? WHERE id=?");
    $stmt->execute([$_POST['name'], $_POST['gender'], $_POST['blood_group'], $_POST['phone'], $_POST['address'], $_POST['last_donation_date']?:NULL, $id]);
    json_response(['ok'=>true]);
} elseif ($action === 'delete') {
    require_post();
    $id = (int)$_POST['id'];
    $stmt = db()->prepare("DELETE FROM donors WHERE id=?");
    $stmt->execute([$id]);
    json_response(['ok'=>true]);
}
json_response(['error'=>'Unknown action'], 400);
?>
<script>
document.addEventListener('DOMContentLoaded', () => {
  BBMS.loadTable('donors', [
    "id",
    "name",
    "gender",
    "blood_group",
    "phone",
    "address",
    "last_donation_date",
    {
      key: "actions",
      render: (row) => {
        return `
          <button class="btn btn-sm btn-warning me-1" onclick="BBMS.openEdit('donors', ${row.id})">Edit</button>
          <button class="btn btn-sm btn-danger" onclick="BBMS.deleteRow('donors', ${row.id})">Delete</button>
        `;
      }
    }
  ]);
});

// Open modal and populate form for editing
BBMS.openEdit = function(table, id) {
  fetch(`api/${table}.php?action=list`)
    .then(res => res.json())
    .then(data => {
      const row = data.rows.find(r => r.id == id);
      if (!row) return;
      const form = document.getElementById("editForm");
      for (let key in row) {
        if (form.elements[key]) {
          form.elements[key].value = row[key] || "";
        }
      }
      form.elements["id"].value = id;
      document.getElementById("modalTitle").innerText = "Edit Donor";
      new bootstrap.Modal(document.getElementById("editModal")).show();
    });
};

// Submit form for create or update
BBMS.submitForm = function(event, table) {
  event.preventDefault();
  const form = event.target;
  const formData = new FormData(form);
  const id = formData.get("id");
  const action = id ? "update" : "create";
  fetch(`api/${table}.php?action=${action}`, {
    method: "POST",
    body: new URLSearchParams(formData)
  })
    .then(res => res.json())
    .then(() => {
      new bootstrap.Modal(document.getElementById("editModal")).hide();
      BBMS.loadTable(table, [
        "id","name","gender","blood_group","phone","address","last_donation_date","actions"
      ]);
    });
  return false;
};

// Delete row
BBMS.deleteRow = function(table, id) {
  if (!confirm("Are you sure you want to delete this entry?")) return;
  fetch(`api/${table}.php?action=delete`, {
    method: "POST",
    body: new URLSearchParams({ id })
  })
    .then(res => res.json())
    .then(() => BBMS.loadTable(table, [
      "id","name","gender","blood_group","phone","address","last_donation_date","actions"
    ]));
};
</script>

