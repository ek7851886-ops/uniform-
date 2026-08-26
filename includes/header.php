<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/functions.php';
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($pageTitle) ? e($pageTitle) . ' - ' : '' ?><?= e(SITE_NAME) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= SITE_URL ?>/index.php">✂ Anisha Uniform Center</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/catalog.php">Catalog</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/ai-design.php">✨ AI Design Ideas</a></li>
        <?php if (isLoggedIn()): ?>
          <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/my-orders.php">My Orders</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/logout.php">Logout (<?= e($_SESSION['user_name']) ?>)</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/login.php">Login</a></li>
        <?php endif; ?>
        <li class="nav-item">
          <a class="btn btn-sm btn-warning fw-semibold ms-lg-2" href="<?= SITE_URL ?>/cart.php">
            🛒 Cart <span class="badge bg-dark"><?= cartCount() ?></span>
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<?php if ($flash): ?>
  <div class="container mt-3">
    <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
      <?= e($flash['message']) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  </div>
<?php endif; ?>

<main>
