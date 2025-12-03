<?php
require_once __DIR__ . '/../includes/header.php';
if (is_logged_in()) { redirect('user/dashboard.php'); }

$name = $email = '';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if ($name === '') $errors[] = 'Name is required';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters';
    if ($password !== $confirm) $errors[] = 'Passwords do not match';

    if (!$errors) {
        // Check email exists
        $stmt = $mysqli->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'An account with this email already exists';
        }
        $stmt->close();
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $mysqli->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $name, $email, $hash);
        if ($stmt->execute()) {
            $stmt->close();
            set_flash('success', 'Account created successfully. Please login.');
            redirect('auth/login.php');
        } else {
            $errors[] = 'Failed to create account. Please try again.';
            $stmt->close();
        }
    }
}
?>
<div class="row justify-content-center my-4 reveal">
  <div class="col-md-8 col-lg-7">
    <div class="card auth-card auth-split shadow-sm overflow-hidden">
      <div class="row g-0 align-items-stretch">
        <div class="col-md-5 d-none d-md-block">
          <div class="auth-media w-100 h-100" style="background-image:url('zz.jpg'); background-size: cover; background-repeat: no-repeat; background-position: center center;"></div>
        </div>
        <div class="col-md-7">
          <div class="card-body p-4">
            <div class="d-flex align-items-center mb-2">
              <i class="fa-regular fa-user text-primary me-2"></i>
              <h2 class="h4 mb-0">Create an Account</h2>
            </div>
            <?php if ($errors): ?>
              <div class="alert alert-danger">
                <ul class="mb-0">
                  <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
                </ul>
              </div>
            <?php endif; ?>
            <form method="post" novalidate>
              <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" value="<?= e($name) ?>" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= e($email) ?>" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="confirm" class="form-control" required>
              </div>
              <div class="d-grid">
                <button class="btn btn-brand" type="submit"><i class="fa-regular fa-user me-1"></i> Sign Up</button>
              </div>
            </form>
            <p class="mt-3 mb-0 small">Already have an account? <a  href="<?= e(path_depth_prefix()) ?>auth/login.php">Login</a></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

   