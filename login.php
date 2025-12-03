<?php
require_once __DIR__ . '/../includes/header.php';
if (is_logged_in()) { redirect('user/dashboard.php'); }

$email = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Invalid credentials';
    } else {
        $stmt = $mysqli->prepare('SELECT id, password_hash FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res->fetch_assoc();
        $stmt->close();
        if ($row && password_verify($password, $row['password_hash'])) {
            $_SESSION['user_id'] = (int)$row['id'];
            set_flash('success', 'Welcome back!');
            redirect('user/dashboard.php');
        } else {
            $error = 'Email or password is incorrect';
        }
    }
}
?>
<br/>
<div class="row justify-content-center my-4 reveal">
  <div class="col-md-8 col-lg-7">
    <div class="card auth-card auth-split shadow-sm overflow-hidden">
      <div class="row g-0 align-items-stretch">
        <div class="col-md-5 d-none d-md-block">
          <div class="auth-media w-100 h-100" style="background-image:url('yy.jpg'); background-size: cover; background-repeat: no-repeat; background-position: center center;"></div>
        </div>
        <div class="col-md-7">
          <div class="card-body p-4">
            <div class="d-flex align-items-center mb-2">
              <i class="fa-solid fa-right-to-bracket text-primary me-2"></i>
              <h2 class="h4 mb-0">Login</h2>
            </div>
            <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
            <form method="post" novalidate>
              <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= e($email) ?>" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
              </div>
              <div class="d-grid">
                <button class="btn btn-brand" type="submit"><i class="fa-solid fa-right-to-bracket me-1"></i> Login</button>
              </div>
            </form>
            <p class="mt-3 mb-0 small">Don't have an account? <a href="<?= e(path_depth_prefix()) ?>auth/signup.php">Sign up</a></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
