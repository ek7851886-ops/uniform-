<?php
require_once __DIR__ . '/includes/admin-auth.php';

$statusFilter = $_GET['status'] ?? '';

$sql = 'SELECT o.*, u.name AS customer_name FROM orders o JOIN users u ON u.id = o.user_id';
$params = [];
if ($statusFilter !== '') {
    $sql .= ' WHERE o.status = ?';
    $params[] = $statusFilter;
}
$sql .= ' ORDER BY o.created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

$statuses = ['pending','confirmed','stitching','out_for_delivery','delivered','cancelled'];

$pageTitle = 'Orders';
require __DIR__ . '/includes/admin-header.php';
?>

<h3 class="mb-4">Orders</h3>

<div class="mb-3">
  <a href="orders.php" class="btn btn-sm <?= $statusFilter==='' ? 'btn-primary':'btn-outline-primary' ?> me-2 mb-2">All</a>
  <?php foreach ($statuses as $s): ?>
    <a href="orders.php?status=<?= $s ?>" class="btn btn-sm <?= $statusFilter===$s ? 'btn-primary':'btn-outline-primary' ?> me-2 mb-2"><?= orderStatusLabel($s) ?></a>
  <?php endforeach; ?>
</div>

<div class="card bg-white shadow-sm p-3">
  <table class="table align-middle">
    <thead><tr><th>#</th><th>Customer</th><th>Phone</th><th>Total</th><th>Status</th><th>Date</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($orders as $o): ?>
        <tr>
          <td>#<?= (int)$o['id'] ?></td>
          <td><?= e($o['customer_name']) ?></td>
          <td><?= e($o['delivery_phone']) ?></td>
          <td><?= formatPrice($o['total_amount']) ?></td>
          <td><span class="badge bg-<?= orderStatusBadgeClass($o['status']) ?>"><?= orderStatusLabel($o['status']) ?></span></td>
          <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
          <td><a href="order-detail.php?id=<?= (int)$o['id'] ?>" class="btn btn-sm btn-outline-primary">Manage</a></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($orders)): ?>
        <tr><td colspan="7" class="text-center text-muted py-3">No orders found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
