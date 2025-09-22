<?php
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $stmt = db()->prepare('SELECT id, name, email, password_hash FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user'] = ['id'=>$user['id'], 'name'=>$user['name'], 'email'=>$user['email']];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "Invalid credentials.";
    }
}
?>
<?php include __DIR__ . '/partials/header.php'; ?>

<style>
  body, html {
    height: 100%;
    margin: 0;
  }
  .split-left {
    background: url('blood-cells.jpg') no-repeat center center;
    background-size: cover;
    height: 100vh;
  }
  .split-right {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    background: #f8f9fa;
  }
  .login-card {
    width: 100%;
    max-width: 420px;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    background: #fff;
  }
</style>

<div class="container-fluid h-100">
  <div class="row h-100">
    <!-- Left side with blood cell image -->
    <div class="col-md-6 split-left d-none d-md-block"></div>

    <!-- Right side with login form -->
    <div class="col-md-6 split-right">
      <div class="login-card">
        <h1 class="h4 mb-3 text-center">Blood Bank Login</h1>
        <?php if (!empty($error)): ?>
          <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="post" novalidate>
          <input type="hidden" name="login" value="1">
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password" required>
          </div>
          <button class="btn btn-primary w-100">Login</button>
        </form>
        <div class="text-center mt-3">
          <a href="#" data-bs-toggle="modal" data-bs-target="#signupModal">New user? Sign up</a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Signup Modal -->
<div class="modal fade" id="signupModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Create an account</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <form id="signupForm" onsubmit="return submitSignup(event)">
          <div class="mb-2"><label class="form-label">Name</label><input class="form-control" name="name" required></div>
          <div class="mb-2"><label class="form-label">Email</label><input type="email" class="form-control" name="email" required></div>
          <div class="mb-2"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required></div>
          <div class="text-end"><button class="btn btn-primary">Sign up</button></div>
        </form>
        <div id="signupMsg" class="mt-2"></div>
      </div>
    </div>
  </div>
</div>

<script>
async function submitSignup(e) {
  e.preventDefault();
  const form = e.target;
  const data = new FormData(form);
  const resp = await fetch('api/users.php?action=create', { method: 'POST', body: data });
  const j = await resp.json();
  const msg = document.getElementById('signupMsg');
  if (j.ok) {
    msg.innerHTML = '<div class="alert alert-success">Account created. Please login.</div>';
    form.reset();
    setTimeout(() => { bootstrap.Modal.getInstance(document.getElementById('signupModal')).hide(); }, 800);
  } else {
    msg.innerHTML = '<div class="alert alert-danger">' + (j.error || 'Failed to create account') + '</div>';
  }
  return false;
}
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>
