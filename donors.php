<?php
// public/donors.php
require_once __DIR__ . '/../config.php';
include __DIR__ . '/partials/auth.php';
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/navbar.php';

$message = "";

// Handle direct POST (when form is submitted without AJAX)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {
    $name               = trim($_POST['name']);
    $gender             = $_POST['gender'] ?? '';
    $blood_group        = $_POST['blood_group'] ?? '';
    $phone              = trim($_POST['phone'] ?? '');
    $address            = trim($_POST['address'] ?? '');
    $last_donation_date = $_POST['last_donation_date'] ?? null;

    if ($name && $gender && $blood_group && $phone && $address) {
        try {
            $stmt = db()->prepare("
                INSERT INTO donors (name, gender, blood_group, phone, address, last_donation_date)
                VALUES (:name, :gender, :blood_group, :phone, :address, :last_donation_date)
            ");
            $stmt->execute([
                ':name' => $name,
                ':gender' => $gender,
                ':blood_group' => $blood_group,
                ':phone' => $phone,
                ':address' => $address,
                ':last_donation_date' => $last_donation_date ?: null,
            ]);
            $message = "<div class='alert alert-success'>Donor added successfully.</div>";
        } catch (PDOException $e) {
            $message = "<div class='alert alert-danger'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>Please fill in all required fields.</div>";
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 m-0">Donors</h1>
  <button 
    class="btn btn-primary" 
    data-bs-toggle="modal" 
    data-bs-target="#editModal" 
    onclick="BBMS.openCreate('donors')">
    New
  </button>
</div>

<?= $message ?>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-striped align-middle" id="table-donors">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Gender</th>
            <th>Blood Group</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Last Donation</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $rows = db()->query("SELECT * FROM donors ORDER BY id DESC")->fetchAll();
          foreach ($rows as $row): ?>
            <tr>
              <td><?= (int)$row['id'] ?></td>
              <td><?= htmlspecialchars($row['name']) ?></td>
              <td><?= htmlspecialchars($row['gender']) ?></td>
              <td><?= htmlspecialchars($row['blood_group']) ?></td>
              <td><?= htmlspecialchars($row['phone']) ?></td>
              <td><?= htmlspecialchars($row['address']) ?></td>
              <td><?= htmlspecialchars($row['last_donation_date']) ?></td>
              <td>
                <button class="btn btn-sm btn-warning me-1" onclick="BBMS.openEdit('donors', <?= (int)$row['id'] ?>)">Edit</button>
                <button class="btn btn-sm btn-danger" onclick="BBMS.deleteRow('donors', <?= (int)$row['id'] ?>)">Delete</button>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal: Add/Edit Donor -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle">Add Donor</h5>
        <button 
          type="button" 
          class="btn-close" 
          data-bs-dismiss="modal" 
          aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <form id="editForm" method="post" onsubmit="return BBMS.submitForm(event, 'donors')">
          <input type="hidden" name="id">

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Name</label>
              <input class="form-control" name="name" required>
            </div>

            <div class="col-md-3">
              <label class="form-label">Gender</label>
              <select class="form-select" name="gender" required>
                <option value="">-- Select --</option>
                <option>Male</option>
                <option>Female</option>
                <option>Other</option>
              </select>
            </div>

            <div class="col-md-3">
              <label class="form-label">Blood Group</label>
              <select class="form-select" name="blood_group" required>
                <option value="">-- Select --</option>
                <option>A+</option>
                <option>A-</option>
                <option>B+</option>
                <option>B-</option>
                <option>AB+</option>
                <option>AB-</option>
                <option>O+</option>
                <option>O-</option>
              </select>
            </div>

            <div class="col-md-4">
              <label class="form-label">Phone</label>
              <input class="form-control" name="phone" required>
            </div>

            <div class="col-md-8">
              <label class="form-label">Address</label>
              <input class="form-control" name="address" required>
            </div>

            <div class="col-md-4">
              <label class="form-label">Last Donation Date</label>
              <input type="date" class="form-control" name="last_donation_date">
            </div>
          </div>

          <div class="text-end mt-3">
            <button class="btn btn-primary">Save</button>
          </div>
        </form>
      </div>

    </div>
  </div>
</div>

<script>
/**
 * Simple Edit/Delete functionality with page reloads
 */
BBMS = {};

// Open create (empty form)
BBMS.openCreate = function(table) {
  const form = document.getElementById("editForm");
  form.reset();
  form.elements["id"].value = "";
  document.getElementById("modalTitle").innerText = "Add Donor";
  new bootstrap.Modal(document.getElementById("editModal")).show();
};

// Open edit modal with existing data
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

// Submit form (create/update donor)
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
      location.reload(); // refresh table
    });
  return false;
};

// Delete donor
BBMS.deleteRow = function(table, id) {
  if (!confirm("Are you sure you want to delete this donor?")) return;
  fetch(`api/${table}.php?action=delete`, {
    method: "POST",
    body: new URLSearchParams({ id })
  })
    .then(res => res.json())
    .then(() => {
      location.reload(); // refresh table
    });
};
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>
