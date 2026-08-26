<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();

$itemsStmt = $pdo->prepare('SELECT oi.*, p.name FROM order_items oi JOIN products p ON p.id = oi.product_id WHERE order_id = ?');

$pageTitle = 'My Orders';
require __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
  <h2 class="mb-4">My Orders</h2>

  <?php if (empty($orders)): ?>
    <p class="text-muted">You haven't placed any orders yet. <a href="catalog.php">Start shopping →</a></p>
  <?php endif; ?>

  <?php foreach ($orders as $order): ?>
    <?php
      $itemsStmt->execute([$order['id']]);
      $items = $itemsStmt->fetchAll();
    ?>
    <div class="card mb-3 p-3 bg-white">
      <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
          <h6 class="mb-1">Order #<?= (int)$order['id'] ?> &middot; <?= date('d M Y', strtotime($order['created_at'])) ?></h6>
          <span class="badge bg-<?= orderStatusBadgeClass($order['status']) ?>"><?= orderStatusLabel($order['status']) ?></span>
        </div>
        <div class="fw-bold"><?= formatPrice($order['total_amount']) ?></div>
      </div>
      <hr>
      <ul class="small mb-2">
        <?php foreach ($items as $it): ?>
          <li><?= e($it['name']) ?> (<?= e($it['size']) ?>) x<?= (int)$it['quantity'] ?></li>
        <?php endforeach; ?>
      </ul>
      <?php if ($order['delivery_rider_name']): ?>
        <p class="small text-muted mb-0">Rider: <?= e($order['delivery_rider_name']) ?></p>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
