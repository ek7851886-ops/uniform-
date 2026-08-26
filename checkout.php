<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$cart = getCart();
if (empty($cart)) {
    setFlash('info', 'Your cart is empty.');
    redirect('catalog.php');
}

$userStmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$userStmt->execute([$_SESSION['user_id']]);
$user = $userStmt->fetch();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['delivery_name'] ?? '');
    $phone = trim($_POST['delivery_phone'] ?? '');
    $address = trim($_POST['delivery_address'] ?? '');
    $city = trim($_POST['delivery_city'] ?? 'Karachi');
    $payment = $_POST['payment_method'] ?? 'cod';
    $orderNotes = trim($_POST['order_notes'] ?? '');

    if ($name === '' || $phone === '' || $address === '') {
        $errors[] = 'Please fill in all delivery details.';
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            $total = cartTotal();
            $stmt = $pdo->prepare('INSERT INTO orders
                (user_id, total_amount, payment_method, status, delivery_name, delivery_phone, delivery_address, delivery_city, order_notes)
                VALUES (?, ?, ?, "pending", ?, ?, ?, ?, ?)');
            $stmt->execute([$_SESSION['user_id'], $total, $payment, $name, $phone, $address, $city, $orderNotes]);
            $orderId = $pdo->lastInsertId();

            $itemStmt = $pdo->prepare('INSERT INTO order_items
                (order_id, product_id, size, quantity, unit_price, custom_notes) VALUES (?, ?, ?, ?, ?, ?)');
            foreach ($cart as $item) {
                $itemStmt->execute([
                    $orderId, $item['product_id'], $item['size'], $item['quantity'], $item['unit_price'], $item['notes']
                ]);
            }

            $pdo->commit();
            clearCart();
            redirect('order-success.php?order_id=' . $orderId);
        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = 'Something went wrong placing your order. Please try again.';
        }
    }
}

$pageTitle = 'Checkout';
require __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
  <h2 class="mb-4">Checkout</h2>

  <div class="row g-5">
    <div class="col-md-7">
      <?php foreach ($errors as $err): ?>
        <div class="alert alert-danger py-2"><?= e($err) ?></div>
      <?php endforeach; ?>

      <form method="POST">
        <h5 class="mb-3">Delivery Details</h5>
        <div class="mb-3">
          <label class="form-label">Full Name</label>
          <input type="text" name="delivery_name" class="form-control" value="<?= e($user['name']) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Phone</label>
          <input type="text" name="delivery_phone" class="form-control" value="<?= e($user['phone']) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Delivery Address</label>
          <textarea name="delivery_address" class="form-control" rows="2" required><?= e($user['address']) ?></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">City</label>
          <input type="text" name="delivery_city" class="form-control" value="Karachi">
        </div>
        <div class="mb-3">
          <label class="form-label">Payment Method</label>
          <select name="payment_method" class="form-select">
            <option value="cod">Cash on Delivery</option>
            <option value="bank_transfer">Bank Transfer</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Order Notes (optional)</label>
          <textarea name="order_notes" class="form-control" rows="2"></textarea>
        </div>
        <button type="submit" class="btn btn-warning btn-lg w-100">Place Order</button>
      </form>
    </div>

    <div class="col-md-5">
      <div class="card p-3 bg-white">
        <h5>Order Summary</h5>
        <ul class="list-group list-group-flush mb-3">
          <?php foreach (getCart() as $item): ?>
            <li class="list-group-item d-flex justify-content-between">
              <span><?= e($item['name']) ?> (<?= e($item['size']) ?>) x<?= (int)$item['quantity'] ?></span>
              <span><?= formatPrice($item['unit_price'] * $item['quantity']) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
        <div class="d-flex justify-content-between fw-bold">
          <span>Total</span>
          <span><?= formatPrice(cartTotal()) ?></span>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
