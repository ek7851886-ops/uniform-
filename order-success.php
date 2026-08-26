<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$orderId = (int)($_GET['order_id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ?');
$stmt->execute([$orderId, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    redirect('index.php');
}

$pageTitle = 'Order Confirmed';
require __DIR__ . '/includes/header.php';
?>

<div class="container py-5 text-center">
  <h1 class="display-6 text-success">✅ Order Placed Successfully!</h1>
  <p class="lead">Your order #<?= (int)$order['id'] ?> has been received and is now pending confirmation.</p>
  <p class="text-muted">Total: <?= formatPrice($order['total_amount']) ?> &middot; Payment: <?= e($order['payment_method'] === 'cod' ? 'Cash on Delivery' : 'Bank Transfer') ?></p>

  <div class="mt-4">
    <a href="my-orders.php" class="btn btn-warning me-2">Track My Orders</a>
    <a href="catalog.php" class="btn btn-outline-primary">Continue Shopping</a>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
