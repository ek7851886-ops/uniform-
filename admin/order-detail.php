<?php
require_once __DIR__ . '/includes/admin-auth.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT o.*, u.name AS customer_name, u.email FROM orders o JOIN users u ON u.id = o.user_id WHERE o.id = ?');
$stmt->execute([$id]);
$order = $stmt->fetch();

if (!$order) {
    setFlash('danger', 'Order not found.');
    redirect('admin/orders.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'];
    $riderName = trim($_POST['delivery_rider_name'] ?? '');
    $deliveryNotes = trim($_POST['delivery_notes'] ?? '');

    $stmt = $pdo->prepare('UPDATE orders SET status = ?, delivery_rider_name = ?, delivery_notes = ? WHERE id = ?');
    $stmt->execute([$status, $riderName, $deliveryNotes, $id]);

    setFlash('success', 'Order #' . $id . ' updated.');
    redirect('admin/order-detail.php?id=' . $id);
}

$itemsStmt = $pdo->prepare('SELECT oi.*, p.name FROM order_items oi JOIN products p ON p.id = oi.product_id WHERE order_id = ?');
$itemsStmt->execute([$id]);
$items = $itemsStmt->fetchAll();

$statuses = ['pending','confirmed','stitching','out_for_delivery','delivered','cancelled'];

$pageTitle = 'Order #' . $id;
require __DIR__ . '/includes/admin-header.php';
?>

<h3 class="mb-4">Order #<?= (int)$order['id'] ?></h3>

<div class="row g-4">
  <div class="col-md-7">
    <div class="card bg-white shadow-sm p-3 mb-3">
      <h5>Items</h5>
      <table class="table table-sm">
        <thead><tr><th>Item</th><th>Size</th><th>Qty</th><th>Price</th><th>Notes</th></tr></thead>
        <tbody>
          <?php foreach ($items as $it): ?>
            <tr>
              <td><?= e($it['name']) ?></td>
              <td><?= e($it['size']) ?></td>
              <td><?= (int)$it['quantity'] ?></td>
              <td><?= formatPrice($it['unit_price']) ?></td>
              <td class="small text-muted"><?= e($it['custom_notes'] ?: '-') ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <div class="text-end fw-bold">Total: <?= formatPrice($order['total_amount']) ?></div>
    </div>

    <div class="card bg-white shadow-sm p-3">
      <h5>Customer &amp; Delivery Info</h5>
      <p class="mb-1"><strong>Customer:</strong> <?= e($order['customer_name']) ?> (<?= e($order['email']) ?>)</p>
      <p class="mb-1"><strong>Phone:</strong> <?= e($order['delivery_phone']) ?></p>
      <p class="mb-1"><strong>Address:</strong> <?= e($order['delivery_address']) ?>, <?= e($order['delivery_city']) ?></p>
      <p class="mb-1"><strong>Payment:</strong> <?= e($order['payment_method'] === 'cod' ? 'Cash on Delivery' : 'Bank Transfer') ?></p>
      <?php if ($order['order_notes']): ?><p class="mb-0"><strong>Notes:</strong> <?= e($order['order_notes']) ?></p><?php endif; ?>
    </div>
  </div>

  <div class="col-md-5">
    <div class="card bg-white shadow-sm p-3">
      <h5>Update Status</h5>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Order Status</label>
          <select name="status" class="form-select">
            <?php foreach ($statuses as $s): ?>
              <option value="<?= $s ?>" <?= $order['status']===$s?'selected':'' ?>><?= orderStatusLabel($s) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Delivery Rider Name</label>
          <input type="text" name="delivery_rider_name" class="form-control" value="<?= e($order['delivery_rider_name']) ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Delivery Notes</label>
          <textarea name="delivery_notes" class="form-control" rows="2"><?= e($order['delivery_notes']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-warning w-100">Update Order</button>
      </form>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
