<?php
require_once __DIR__ . '/../config.php';
include __DIR__ . '/partials/auth.php';
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/navbar.php';

$total_donors = db()->query('SELECT COUNT(*) c FROM donors')->fetch()['c'] ?? 0;
$total_donations = db()->query('SELECT COUNT(*) c FROM donations')->fetch()['c'] ?? 0;
$total_requests = db()->query('SELECT COUNT(*) c FROM requests')->fetch()['c'] ?? 0;
$total_approved = db()->query("SELECT COUNT(*) c FROM requests WHERE status='approved'")->fetch()['c'] ?? 0;

$inv_stmt = db()->query("
WITH d AS (
  SELECT blood_group, SUM(volume_ml) AS ml_in FROM donations GROUP BY blood_group
), r AS (
  SELECT blood_group, SUM(volume_ml) AS ml_out FROM requests WHERE status='approved' GROUP BY blood_group
)
SELECT bg.blood_group,
       COALESCE(d.ml_in,0) - COALESCE(r.ml_out,0) AS net_ml
FROM (SELECT 'A+' AS blood_group UNION ALL SELECT 'A-' UNION ALL SELECT 'B+' UNION ALL SELECT 'B-' UNION ALL SELECT 'AB+' UNION ALL SELECT 'AB-' UNION ALL SELECT 'O+' UNION ALL SELECT 'O-') bg
LEFT JOIN d ON d.blood_group=bg.blood_group
LEFT JOIN r ON r.blood_group=bg.blood_group
ORDER BY FIELD(bg.blood_group,'A+','A-','B+','B-','AB+','AB-','O+','O-')
");
$inventory = $inv_stmt->fetchAll();
?>
<!-- Load Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="row g-3">
  <!-- Total Donors -->
  <div class="col-md-3">
    <div class="card shadow-sm">
      <div class="card-body d-flex align-items-center">
        <i class="fa-solid fa-user-group fa-2x text-primary me-3"></i>
        <div>
          <div class="text-muted small">Total Donors</div>
          <div class="display-6"><?php echo (int)$total_donors; ?></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Total Donations -->
  <div class="col-md-3">
    <div class="card shadow-sm">
      <div class="card-body d-flex align-items-center">
        <i class="fa-solid fa-hand-holding-droplet fa-2x text-danger me-3"></i>
        <div>
          <div class="text-muted small">Total Donations</div>
          <div class="display-6"><?php echo (int)$total_donations; ?></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Total Requests -->
  <div class="col-md-3">
    <div class="card shadow-sm">
      <div class="card-body d-flex align-items-center">
        <i class="fa-solid fa-envelope-open-text fa-2x text-warning me-3"></i>
        <div>
          <div class="text-muted small">Total Requests</div>
          <div class="display-6"><?php echo (int)$total_requests; ?></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Approved Requests -->
  <div class="col-md-3">
    <div class="card shadow-sm">
      <div class="card-body d-flex align-items-center">
        <i class="fa-solid fa-circle-check fa-2x text-success me-3"></i>
        <div>
          <div class="text-muted small">Approved Requests</div>
          <div class="display-6"><?php echo (int)$total_approved; ?></div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Available Blood Inventory Cards -->
<h2 class="h5 mt-4 mb-3">Available Blood (Liters)</h2>
<div class="row g-3">
  <?php foreach ($inventory as $row): ?>
    <div class="col-md-3">
      <div class="card shadow-sm text-center">
        <div class="card-body">
          <i class="fa-solid fa-droplet fa-2x text-danger mb-2"></i>
          <div class="fw-bold"><?php echo htmlspecialchars($row['blood_group']); ?></div>
          <div class="display-6">
            <?php echo number_format(max(0, $row['net_ml'])/1000, 2); ?>
          </div>
          <div class="text-muted small">Liters</div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
