<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

if (isset($_GET['remove'])) {
    removeFromCart($_GET['remove']);
    setFlash('info', 'Item removed from cart.');
    redirect('cart.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    foreach ($_POST['qty'] as $key => $qty) {
        $qty = max(1, (int)$qty);
        if (isset($_SESSION['cart'][$key])) {
            $_SESSION['cart'][$key]['quantity'] = $qty;
        }
    }
    setFlash('success', 'Cart updated.');
    redirect('cart.php');
}

$cart = getCart();
$pageTitle = 'Your Cart';
require __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
  <h2 class="mb-4">Your Cart</h2>

  <?php if (empty($cart)): ?>
    <p class="text-muted">Your cart is empty. <a href="catalog.php">Browse uniforms →</a></p>
  <?php else: ?>
    <form method="POST">
      <div class="table-responsive">
        <table class="table align-middle bg-white">
          <thead>
            <tr>
              <th>Item</th>
              <th>Size</th>
              <th>Notes</th>
              <th>Unit Price</th>
              <th style="width:120px">Quantity</th>
              <th>Subtotal</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($cart as $key => $item): ?>
              <tr>
                <td><?= e($item['name']) ?></td>
                <td><?= e($item['size']) ?></td>
                <td class="small text-muted"><?= e($item['notes'] ?: '-') ?></td>
                <td><?= formatPrice($item['unit_price']) ?></td>
                <td>
                  <input type="number" name="qty[<?= e($key) ?>]" value="<?= (int)$item['quantity'] ?>" min="1" class="form-control form-control-sm">
                </td>
                <td><?= formatPrice($item['unit_price'] * $item['quantity']) ?></td>
                <td><a href="cart.php?remove=<?= e($key) ?>" class="text-danger small">Remove</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div class="d-flex justify-content-between align-items-center mt-4">
        <button type="submit" name="update" class="btn btn-outline-secondary">Update Cart</button>
        <h4>Total: <?= formatPrice(cartTotal()) ?></h4>
      </div>
    </form>

    <div class="text-end mt-3">
      <a href="checkout.php" class="btn btn-warning btn-lg">Proceed to Checkout →</a>
    </div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
