<?php
require_once __DIR__ . '/../config.php';
include __DIR__ . '/partials/auth.php';
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/navbar.php';

$message = "";

// Handle POST (form submission fallback)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_id'])) {
    $request_id    = (int)($_POST['request_id'] ?? 0);
    $result        = $_POST['result'] ?? '';
    $notes         = trim($_POST['notes'] ?? '');
    $screened_date = $_POST['screened_date'] ?? null;

    if ($request_id > 0 && $result && $screened_date) {
        try {
            $stmt = db()->prepare("
                INSERT INTO screened (request_id, result, notes, screened_date)
                VALUES (:request_id, :result, :notes, :screened_date)
            ");
            $stmt->execute([
                ':request_id'    => $request_id,
                ':result'        => $result,
                ':notes'         => $notes,
                ':screened_date' => $screened_date,
            ]);

            $message = "<div class='alert alert-success'>Screening result saved successfully.</div>";
        } catch (PDOException $e) {
            $message = "<div class='alert alert-danger'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>Please fill all required fields.</div>";
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 m-0">Screened Blood Results</h1>
  <button 
    class="btn btn-primary" 
    data-bs-toggle="modal" 
    data-bs-target="#editModal" 
    onclick="BBMS.openCreate('screened')">
    New
  </button>
</div>

<?= $message ?>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-striped align-middle" id="table-screened">
        <thead>
          <tr>
            <th>ID</th>
            <th>Request ID</th>
            <th>Result</th>
            <th>Notes</th>
            <th>Screened Date</th>
            <th>Actions</th> <!-- Add this column -->
          </tr>
        </thead>
        <tbody id="screened-body">
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal: Add/Edit Screened Blood -->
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
        <!-- Added method="post" -->
        <form id="editForm" method="post" onsubmit="return BBMS.submitForm(event, 'screened')">
          <input type="hidden" name="id">

          <div class="row g-3">
            <!-- Request ID -->
            <div class="col-md-4">
              <label for="request_id" class="form-label">Request ID</label>
              <input 
                type="number" 
                class="form-control" 
                id="request_id" 
                name="request_id" 
                required>
            </div>

            <!-- Result -->
            <div class="col-md-4">
              <label for="result" class="form-label">Result</label>
              <select 
                class="form-select" 
                id="result" 
                name="result" 
                required>
                <option value="">-- Select --</option>
                <option value="safe">Safe</option>
                <option value="unsafe">Unsafe</option>
              </select>
            </div>

            <!-- Notes -->
            <div class="col-md-12">
              <label for="notes" class="form-label">Notes</label>
              <textarea 
                class="form-control" 
                id="notes" 
                name="notes" 
                rows="3"
                placeholder="Add any additional details here..."></textarea>
            </div>

            <!-- Screened Date -->
            <div class="col-md-4">
              <label for="screened_date" class="form-label">Screened Date</label>
              <input 
                type="date" 
                class="form-control" 
                id="screened_date" 
                name="screened_date" 
                required>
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
  document.addEventListener('DOMContentLoaded', () => {
    loadScreenedTable();
  });

  function loadScreenedTable() {
    fetch('api/screened.php?action=list')
      .then(response => response.json())
      .then(data => {
        const tbody = document.getElementById('screened-body');
        tbody.innerHTML = '';
        if (data.rows && data.rows.length) {
          data.rows.forEach(row => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
              <td>${row.id}</td>
              <td>${row.request_id}</td>
              <td>${row.result}</td>
              <td>${row.notes}</td>
              <td>${row.screened_date}</td>
              <td>
                <button class="btn btn-sm btn-warning me-1" onclick="editScreened(${row.id})">Edit</button>
                <button class="btn btn-sm btn-danger" onclick="deleteScreened(${row.id})">Delete</button>
              </td>
            `;
            tbody.appendChild(tr);
          });
        } else {
          tbody.innerHTML = '<tr><td colspan="6" class="text-center">No data found.</td></tr>';
        }
      });
  }

  function editScreened(id) {
    fetch(`api/screened.php?action=get&id=${id}`)
      .then(response => response.json())
      .then(row => {
        if (row && !row.error) {
          document.getElementById('modalTitle').textContent = 'Edit';
          document.querySelector('#editForm [name="id"]').value = row.id;
          document.querySelector('#editForm [name="request_id"]').value = row.request_id;
          document.querySelector('#editForm [name="result"]').value = row.result;
          document.querySelector('#editForm [name="notes"]').value = row.notes;
          document.querySelector('#editForm [name="screened_date"]').value = row.screened_date;
          new bootstrap.Modal(document.getElementById('editModal')).show();
        } else {
          alert('Record not found!');
        }
      });
  }

  function deleteScreened(id) {
    if (!confirm('Are you sure you want to delete this record?')) return;
    fetch('api/screened.php?action=delete', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: `id=${id}`
    })
    .then(response => response.json())
    .then(res => {
      if (res.ok) {
        loadScreenedTable();
      } else {
        alert('Delete failed!');
      }
    });
  }

  // Optional: Refresh table after form submit
  document.getElementById('editForm').addEventListener('submit', function(e) {
    setTimeout(loadScreenedTable, 500);
  });
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>
