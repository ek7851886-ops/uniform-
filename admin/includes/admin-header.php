<?php $flash = getFlash(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($pageTitle) ? e($pageTitle) . ' - ' : '' ?>Admin | <?= e(SITE_NAME) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body class="bg-light">

<div class="d-flex">
  <div class="admin-sidebar" style="width:230px">
    <div class="p-3 text-white fw-bold border-bottom border-light border-opacity-25">
      ✂ Anisha Admin
    </div>
    <a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>">📊 Dashboard</a>
    <a href="products.php" class="<?= basename($_SERVER['PHP_SELF']) === 'products.php' ? 'active' : '' ?>">👕 Products</a>
    <a href="orders.php" class="<?= in_array(basename($_SERVER['PHP_SELF']), ['orders.php','order-detail.php']) ? 'active' : '' ?>">📦 Orders</a>
    <a href="ai-requests.php" class="<?= basename($_SERVER['PHP_SELF']) === 'ai-requests.php' ? 'active' : '' ?>">✨ AI Design Requests</a>
    <a href="<?= SITE_URL ?>/index.php" target="_blank">🌐 View Site</a>
    <a href="logout.php">🚪 Logout</a>
  </div>

  <div class="flex-grow-1 p-4">
    <?php if ($flash): ?>
      <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show">
        <?= e($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>
