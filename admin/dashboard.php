<?php
require_once __DIR__ . '/includes/admin-auth.php';

$totalOrders = $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$pendingOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
$totalRevenue = $pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE status != 'cancelled'")->fetchColumn();
$totalProducts = $pdo->query('SELECT COUNT(*) FROM products WHERE is_active = 1')->fetchColumn();
$aiRequests = $pdo->query('SELECT COUNT(*) FROM ai_design_requests')->fetchColumn();

$recentOrders = $pdo->query('SELECT o.*, u.name AS customer_name FROM orders o JOIN users u ON u.id = o.user_id ORDER BY o.created_at DESC LIMIT 8')->fetchAll();

$pageTitle = 'Dashboard';
require __DIR__ . '/includes/admin-header.php';
?>

<h3 class="mb-4">Dashboard</h3>

<div class="row mb-4">
  <div class="col-md-3 mb-3">
    <div class="card p-3 text-center bg-white shadow-sm">
      <h2><?= (int)$totalOrders ?></h2>
      <p class="text-muted mb-0">Total Orders</p>
    </div>
  </div>
  <div class="col-md-3 mb-3">
    <div class="card p-3 text-center bg-white shadow-sm">
      <h2 class="text-warning"><?= (int)$pendingOrders ?></h2>
      <p class="text-muted mb-0">Pending Orders</p>
    </div>
  </div>
  <div class="col-md-3 mb-3">
    <div class="card p-3 text-center bg-white shadow-sm">
      <h2 class="text-success"><?= formatPrice($totalRevenue) ?></h2>
      <p class="text-muted mb-0">Total Revenue</p>
    </div>
  </div>
  <div class="col-md-3 mb-3">
    <div class="card p-3 text-center bg-white shadow-sm">
      <h2><?= (int)$totalProducts ?></h2>
      <p class="text-muted mb-0">Active Products</p>
    </div>
  </div>
</div>

<div class="card p-3 bg-white shadow-sm mb-4">
  <div class="d-flex justify-content-between align-items-center mb-2">
    <h5 class="mb-0">Recent Orders</h5>
    <a href="orders.php" class="small">View all →</a>
  </div>
  <table class="table table-sm">
    <thead><tr><th>#</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
    <tbody>
      <?php foreach ($recentOrders as $o): ?>
        <tr>
          <td><a href="order-detail.php?id=<?= (int)$o['id'] ?>">#<?= (int)$o['id'] ?></a></td>
          <td><?= e($o['customer_name']) ?></td>
          <td><?= formatPrice($o['total_amount']) ?></td>
          <td><span class="badge bg-<?= orderStatusBadgeClass($o['status']) ?>"><?= orderStatusLabel($o['status']) ?></span></td>
          <td><?= date('d M', strtotime($o['created_at'])) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<div class="card p-3 bg-white shadow-sm">
  <p class="mb-0">✨ <strong><?= (int)$aiRequests ?></strong> customers have used the AI Design Assistant.
  <a href="ai-requests.php">Review requests →</a></p>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
