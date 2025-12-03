<?php
require_once __DIR__ . '/init.php';
$prefix = path_depth_prefix();
$user = current_user($mysqli);
$body_class = 'page-' . basename($_SERVER['SCRIPT_NAME'], '.php');
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>LuckyPick Lottery</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <!-- Flag icons CDN -->
  <link href="https://cdn.jsdelivr.net/npm/flag-icons@6.6.6/css/flag-icons.min.css" rel="stylesheet">
  <link href="<?= e($prefix) ?>assets/css/style.css?v=<?= urlencode(@filemtime(__DIR__ . '/../assets/css/style.css')) ?>" rel="stylesheet">
</head>
<body class="<?= e($body_class) ?>">
<nav class="navbar navbar-expand-lg navbar-dark navbar-lp shadow-sm ">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= e($prefix) ?>index.php"><i class="fa-solid fa-clover me-2"></i>LuckyPick</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbars" aria-controls="navbars" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbars">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="<?= e($prefix) ?>index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e($prefix) ?>lucky_draw.php">Lucky Draw</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e($prefix) ?>blog.php">Blog</a></li>
        <?php if ($user): ?>
          <li class="nav-item"><a class="nav-link" href="<?= e($prefix) ?>user/dashboard.php">Dashboard</a></li>
        <?php endif; ?>
      </ul>
      <ul class="navbar-nav ms-auto">
        <?php if (!$user): ?>
          <li class="nav-item"><a class="nav-link" href="<?= e($prefix) ?>auth/login.php">Login</a></li>
          <li class="nav-item"><a class="btn btn-signup ms-lg-2 mt-2 mt-lg-0" href="<?= e($prefix) ?>auth/signup.php">Sign Up</a></li>
        <?php else: ?>
          <li class="nav-item"><span class="navbar-text me-3 d-none d-lg-inline"><i class="fa-regular fa-circle-user me-1"></i><?= e($user['name'] ?: $user['email']) ?></span></li>
          <li class="nav-item"><a class="btn btn-brand-outline" href="<?= e($prefix) ?>auth/logout.php">Logout</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="container page-content pt-0 pb-0">
<?php if ($flash = get_flash()): ?>
  <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
    <?= e($flash['msg']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>
