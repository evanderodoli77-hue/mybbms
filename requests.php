<?php
require_once __DIR__ . '/../config.php';
include __DIR__ . '/partials/auth.php';
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/navbar.php';

$message = "";

// Handle POST (form submission fallback)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['patient_name'])) {
    $patient_name = trim($_POST['patient_name']);
    $hospital     = trim($_POST['hospital']);
    $blood_group  = $_POST['blood_group'] ?? '';
    $volume_ml    = (int)($_POST['volume_ml'] ?? 0);
    $request_date = $_POST['request_date'] ?? null;
    $status       = $_POST['status'] ?? 'pending';

    if ($patient_name && $hospital && $blood_group && $volume_ml > 0 && $request_date && $status) {
        try {
            $stmt = db()->prepare("
                INSERT INTO requests (patient_name, hospital, blood_group, volume_ml, request_date, status)
                VALUES (:patient_name, :hospital, :blood_group, :volume_ml, :request_date, :status)
            ");
            $stmt->execute([
                ':patient_name' => $patient_name,
                ':hospital'     => $hospital,
                ':blood_group'  => $blood_group,
                ':volume_ml'    => $volume_ml,
                ':request_date' => $request_date,
                ':status'       => $status,
            ]);

            $message = "<div class='alert alert-success'>Request added successfully.</div>";
        } catch (PDOException $e) {
            $message = "<div class='alert alert-danger'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>Please fill in all required fields correctly.</div>";
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 m-0">Blood Requests</h1>
  <button 
    class="btn btn-primary" 
    data-bs-toggle="modal" 
    data-bs-target="#editModal" 
    onclick="BBMS.openCreate('requests')">
    New
  </button>
</div>

<?= $message ?>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-striped align-middle" id="table-requests">
        <thead>
          <tr>
            <th>ID</th>
            <th>Patient</th>
            <th>Hospital</th>
            <th>Blood Group</th>
            <th>Volume (ml)</th>
            <th>Date</th>
            <th>Status</th>
            <th>Actions</th> <!-- Add this column -->
          </tr>
        </thead>
        <tbody>
          <?php
          $rows = db()->query("SELECT * FROM requests ORDER BY id DESC")->fetchAll();
          foreach ($rows as $row): ?>
            <tr>
              <td><?= (int)$row['id'] ?></td>
              <td><?= htmlspecialchars($row['patient_name']) ?></td>
              <td><?= htmlspecialchars($row['hospital']) ?></td>
              <td><?= htmlspecialchars($row['blood_group']) ?></td>
              <td><?= htmlspecialchars($row['volume_ml']) ?></td>
              <td><?= htmlspecialchars($row['request_date']) ?></td>
              <td><?= htmlspecialchars($row['status']) ?></td>
              <td>
                <button class="btn btn-sm btn-warning me-1" onclick="BBMS.openEdit('requests', <?= (int)$row['id'] ?>)">Edit</button>
                <button class="btn btn-sm btn-danger" onclick="BBMS.deleteRow('requests', <?= (int)$row['id'] ?>)">Delete</button>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal: Add/Edit Request -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle">Create</h5>
        <button 
          type="button" 
          class="btn-close" 
          data-bs-dismiss="modal" 
          aria-label="Close">
        </button>
      </div>

      <div class="modal-body">
        <!-- Added method="post" so form can POST to DB -->
        <form id="editForm" method="post" onsubmit="return BBMS.submitForm(event, 'requests')">
          <input type="hidden" name="id">

          <div class="row g-3">
            <div class="col-md-6">
              <label for="patient_name" class="form-label">Patient Name</label>
              <input type="text" class="form-control" id="patient_name" name="patient_name" required>
            </div>

            <div class="col-md-6">
              <label for="hospital" class="form-label">Hospital</label>
              <input type="text" class="form-control" id="hospital" name="hospital" required>
            </div>

            <div class="col-md-4">
              <label for="blood_group" class="form-label">Blood Group</label>
              <select class="form-select" id="blood_group" name="blood_group" required>
                <option value="">-- Select --</option>
                <option value="A+">A+</option>
                <option value="A-">A-</option>
                <option value="B+">B+</option>
                <option value="B-">B-</option>
                <option value="AB+">AB+</option>
                <option value="AB-">AB-</option>
                <option value="O+">O+</option>
                <option value="O-">O-</option>
              </select>
            </div>

            <div class="col-md-4">
              <label for="volume_ml" class="form-label">Volume (ml)</label>
              <input type="number" class="form-control" id="volume_ml" name="volume_ml" min="1" required>
            </div>

            <div class="col-md-4">
              <label for="request_date" class="form-label">Request Date</label>
              <input type="date" class="form-control" id="request_date" name="request_date" required>
            </div>

            <div class="col-md-4">
              <label for="status" class="form-label">Status</label>
              <select class="form-select" id="status" name="status" required>
                <option value="">-- Select --</option>
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
                <option value="rejected">Rejected</option>
              </select>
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

<script src="/assets/js/bbms.js"></script>
<script>
function loadRequests() {
  fetch("api/requests.php?action=list")
    .then(res => res.json())
    .then(data => {
      const tbody = document.querySelector("#table-requests tbody");
      tbody.innerHTML = "";
      if (data.rows && data.rows.length) {
        data.rows.forEach(row => {
          tbody.innerHTML += `
            <tr>
              <td>${row.id}</td>
              <td>${row.patient_name}</td>
              <td>${row.hospital}</td>
              <td>${row.blood_group}</td>
              <td>${row.volume_ml}</td>
              <td>${row.request_date}</td>
              <td>${row.status}</td>
              <td>
                <button class="btn btn-sm btn-warning me-1" onclick="openEditRequest(${row.id})">Edit</button>
                <button class="btn btn-sm btn-danger" onclick="deleteRequest(${row.id})">Delete</button>
              </td>
            </tr>
          `;
        });
      } else {
        tbody.innerHTML = '<tr><td colspan="8" class="text-center">No data found.</td></tr>';
      }
    });
}

function openCreateRequest() {
  const form = document.getElementById("editForm");
  form.reset();
  form.id.value = "";
  document.getElementById("modalTitle").innerText = "Create";
  new bootstrap.Modal(document.getElementById("editModal")).show();
}

function openEditRequest(id) {
  fetch("api/requests.php?action=list")
    .then(res => res.json())
    .then(data => {
      const row = data.rows.find(r => r.id == id);
      if (!row) return;
      const form = document.getElementById("editForm");
      form.id.value = row.id;
      form.patient_name.value = row.patient_name;
      form.hospital.value = row.hospital;
      form.blood_group.value = row.blood_group;
      form.volume_ml.value = row.volume_ml;
      form.request_date.value = row.request_date;
      form.status.value = row.status;
      document.getElementById("modalTitle").innerText = "Edit";
      new bootstrap.Modal(document.getElementById("editModal")).show();
    });
}

document.getElementById("editForm").addEventListener("submit", function(e) {
  e.preventDefault();
  const formData = new FormData(this);
  const action = formData.get("id") ? "update" : "create";
  fetch("api/requests.php?action=" + action, {
    method: "POST",
    body: new URLSearchParams(formData)
  })
    .then(res => res.json())
    .then(() => loadRequests());
  bootstrap.Modal.getInstance(document.getElementById("editModal")).hide();
});

function deleteRequest(id) {
  if (!confirm("Are you sure you want to delete this request?")) return;
  fetch("api/requests.php?action=delete", {
    method: "POST",
    body: new URLSearchParams({ id })
  })
    .then(res => res.json())
    .then(() => loadRequests());
}

document.addEventListener("DOMContentLoaded", loadRequests);

window.openCreateRequest = openCreateRequest;
window.openEditRequest = openEditRequest;
window.deleteRequest = deleteRequest;
</script>


<?php include __DIR__ . '/partials/footer.php'; ?>
