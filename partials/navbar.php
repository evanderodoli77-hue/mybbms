<?php
// partials/navbar.php
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary border-bottom">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="dashboard.php">BBMS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="donors.php">Donors</a></li>
        <li class="nav-item"><a class="nav-link" href="donations.php">Donations</a></li>
        <li class="nav-item"><a class="nav-link" href="requests.php">Requests</a></li>
        <li class="nav-item"><a class="nav-link" href="screened.php">Screened</a></li>
        <li class="nav-item"><a class="nav-link" href="email.php">Email</a></li>
      </ul>
      
      <div class="d-flex align-items-center gap-2">
        <span class="text-light small">
          Signed in as <?php echo htmlspecialchars($user['name']); ?>
        </span>
        <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
      </div>
    </div>
  </div>
</nav>

<div class="container py-4"></div>

<style>
  /* Custom hover effects */
  .navbar .nav-link {
    color: #ffffff;
    transition: all 0.3s ease;
  }
  .navbar .nav-link:hover {
    background-color: #ffffff;
    color: #0d6efd !important; /* Bootstrap blue */
    border-radius: 5px;
    padding: 5px 10px;
  }
</style>
