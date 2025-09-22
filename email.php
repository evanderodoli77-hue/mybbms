<?php
require_once __DIR__ . '/../config.php';
include __DIR__ . '/partials/auth.php';
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/navbar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 m-0">Email Management</h1>
  <button 
    class="btn btn-primary" 
    data-bs-toggle="modal" 
    data-bs-target="#editModal" 
    onclick="openCreateEmail()">
    New Email
  </button>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-striped align-middle" id="table-email">
        <thead>
          <tr>
            <th>ID</th>
            <th>To</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Status</th>
            <th>Sent At</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <!-- Table rows will be rendered by JS -->
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle">Create Email</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="editForm" method="post">
          <input type="hidden" name="id" />
          <div class="row g-3">
            <div class="col-md-6">
              <label for="to_email" class="form-label">To Email</label>
              <input type="email" class="form-control" id="to_email" name="to_email" required>
            </div>
            <div class="col-md-6">
              <label for="subject" class="form-label">Subject</label>
              <input type="text" class="form-control" id="subject" name="subject" required>
            </div>
            <div class="col-md-12">
              <label for="message" class="form-label">Message</label>
              <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
            </div>
          </div>
          <div class="text-end mt-3">
            <button class="btn btn-primary">Send Email</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
function loadEmails() {
  fetch("api/email.php?action=list")
    .then(res => res.json())
    .then(data => {
      const tbody = document.querySelector("#table-email tbody");
      tbody.innerHTML = "";
      if (data.rows && data.rows.length) {
        data.rows.forEach(row => {
          // Truncate message for display
          const truncatedMsg = row.message.length > 50 ? 
            row.message.substring(0, 50) + '...' : row.message;
          
          tbody.innerHTML += `
            <tr>
              <td>${row.id}</td>
              <td>${row.to_email}</td>
              <td>${row.subject}</td>
              <td title="${row.message}">${truncatedMsg}</td>
              <td>${row.status}</td>
              <td>${row.created_at ?? ""}</td>
              <td>
                <button class="btn btn-sm btn-warning me-1" onclick="openEditEmail(${row.id})">Edit</button>
                <button class="btn btn-sm btn-danger" onclick="deleteEmail(${row.id})">Delete</button>
              </td>
            </tr>
          `;
        });
      } else {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center">No emails found.</td></tr>';
      }
    })
    .catch(() => {
      const tbody = document.querySelector("#table-email tbody");
      tbody.innerHTML = '<tr><td colspan="7" class="text-center text-danger">Failed to load data.</td></tr>';
    });
}

function openCreateEmail() {
  const form = document.getElementById("editForm");
  form.reset();
  form.id.value = "";
  document.getElementById("modalTitle").innerText = "Compose Email";
  new bootstrap.Modal(document.getElementById("editModal")).show();
}

function openEditEmail(id) {
  fetch("api/email.php?action=list")
    .then(res => res.json())
    .then(data => {
      const row = data.rows.find(r => r.id == id);
      if (!row) return;
      const form = document.getElementById("editForm");
      form.id.value = row.id;
      form.to_email.value = row.to_email;
      form.subject.value = row.subject;
      form.message.value = row.message;
      document.getElementById("modalTitle").innerText = "Edit Email";
      new bootstrap.Modal(document.getElementById("editModal")).show();
    });
}

document.getElementById("editForm").addEventListener("submit", function(e) {
  e.preventDefault();
  const formData = new FormData(this);
  const action = formData.get("id") ? "update" : "create";
  fetch("api/email.php?action=" + action, {
    method: "POST",
    body: new URLSearchParams(formData)
  })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        loadEmails();
        bootstrap.Modal.getInstance(document.getElementById("editModal")).hide();
      } else {
        alert("Error: " + (data.message || "Failed to send email"));
      }
    })
    .catch(error => {
      console.error("Error:", error);
      alert("An error occurred while sending the email");
    });
});

function deleteEmail(id) {
  if (!confirm("Are you sure you want to delete this email record?")) return;
  fetch("api/email.php?action=delete", {
    method: "POST",
    body: new URLSearchParams({ id })
  })
    .then(res => res.json())
    .then(() => loadEmails());
}

document.addEventListener("DOMContentLoaded", loadEmails);

window.openCreateEmail = openCreateEmail;
window.openEditEmail = openEditEmail;
window.deleteEmail = deleteEmail;
</script>
<?php include __DIR__ . '/partials/footer.php'; ?>