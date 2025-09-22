<?php
// public/donations.php
require_once __DIR__ . '/../config.php';
include __DIR__ . '/partials/auth.php';
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/navbar.php';

$message = "";
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 m-0">Donations</h1>
  <button 
    class="btn btn-primary" 
    data-bs-toggle="modal" 
    data-bs-target="#editModal" 
    onclick="BBMS.openCreate('donations')">
    New
  </button>
</div>

<?= $message ?>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-striped align-middle" id="table-donations">
        <thead>
          <tr>
            <th>ID</th>
            <th>Donor ID</th>
            <th>Blood Group</th>
            <th>Volume (ml)</th>
            <th>Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="donations-body"></tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal: Add/Edit Donation -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle">Add Donation</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <form id="editForm">
          <input type="hidden" name="id" />

          <div class="row g-3">
            <div class="col-md-4">
              <label for="donor_id" class="form-label">Donor ID</label>
              <input type="number" class="form-control" id="donor_id" name="donor_id" required>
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
              <label for="donation_date" class="form-label">Donation Date</label>
              <input type="date" class="form-control" id="donation_date" name="donation_date" required>
            </div>
          </div>

          <div class="text-end mt-3">
            <button class="btn btn-primary" type="submit">Save</button>
          </div>
        </form>
      </div>

    </div>
  </div>
</div>

<script>
const tableBody = document.getElementById("donations-body");

function loadDonations() {
  fetch("api/donations.php?action=list")
    .then(res => res.json())
    .then(data => {
      tableBody.innerHTML = "";
      data.rows.forEach(row => {
        tableBody.innerHTML += `
          <tr>
            <td>${row.id}</td>
            <td>${row.donor_id}</td>
            <td>${row.blood_group}</td>
            <td>${row.volume_ml}</td>
            <td>${row.donation_date}</td>
            <td>
              <button class="btn btn-sm btn-warning me-1" onclick="openEdit(${row.id})">Edit</button>
              <button class="btn btn-sm btn-danger" onclick="deleteDonation(${row.id})">Delete</button>
            </td>
          </tr>`;
      });
    });
}

function openCreate() {
  const form = document.getElementById("editForm");
  form.reset();
  form.id.value = "";
  document.getElementById("modalTitle").innerText = "Add Donation";
  new bootstrap.Modal(document.getElementById("editModal")).show();
}

function openEdit(id) {
  fetch("api/donations.php?action=list")
    .then(res => res.json())
    .then(data => {
      const row = data.rows.find(r => r.id == id);
      if (!row) return;
      const form = document.getElementById("editForm");
      form.id.value = row.id;
      form.donor_id.value = row.donor_id;
      form.blood_group.value = row.blood_group;
      form.volume_ml.value = row.volume_ml;
      form.donation_date.value = row.donation_date;
      document.getElementById("modalTitle").innerText = "Edit Donation";
      new bootstrap.Modal(document.getElementById("editModal")).show();
    });
}

document.getElementById("editForm").addEventListener("submit", function(e) {
  e.preventDefault();
  const formData = new FormData(this);
  const action = formData.get("id") ? "update" : "create";
  fetch("api/donations.php?action=" + action, {
    method: "POST",
    body: new URLSearchParams(formData)
  })
    .then(res => res.json())
    .then(() => loadDonations());
  bootstrap.Modal.getInstance(document.getElementById("editModal")).hide();
});

function deleteDonation(id) {
  if (!confirm("Are you sure you want to delete this donation?")) return;
  fetch("api/donations.php?action=delete", {
    method: "POST",
    body: new URLSearchParams({ id })
  })
    .then(res => res.json())
    .then(() => loadDonations());
}

// Load on page start
document.addEventListener("DOMContentLoaded", loadDonations);
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>
