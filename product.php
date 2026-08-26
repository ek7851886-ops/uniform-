<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM products WHERE id = ? AND is_active = 1');
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    setFlash('danger', 'Uniform not found.');
    redirect('catalog.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $size = $_POST['size'] ?? '';
    $qty = max(1, (int)($_POST['quantity'] ?? 1));
    $notes = trim($_POST['notes'] ?? '');
    addToCart($product, $size, $qty, $notes);
    setFlash('success', 'Added to cart: ' . $product['name'] . ' (' . $size . ' x' . $qty . ')');
    redirect('product.php?id=' . $id);
}

$sizes = array_map('trim', explode(',', $product['sizes']));

$pageTitle = $product['name'];
require __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
  <div class="row g-5">
    <div class="col-md-6">
      <img src="assets/images/<?= e($product['image']) ?>" class="img-fluid rounded shadow-sm"
           alt="<?= e($product['name']) ?>" onerror="this.src='https://placehold.co/600x500?text=Uniform'">
    </div>
    <div class="col-md-6">
      <span class="badge bg-secondary category-pill mb-2"><?= e($product['category']) ?></span>
      <h2><?= e($product['name']) ?></h2>
      <p class="text-muted"><?= e($product['fabric']) ?> fabric</p>
      <h4 class="text-primary fw-bold"><?= formatPrice($product['price']) ?></h4>
      <p class="mt-3"><?= nl2br(e($product['description'])) ?></p>

      <form method="POST" class="mt-4">
        <div class="mb-3">
          <label class="form-label fw-semibold">Select Size</label>
          <select name="size" class="form-select" required style="max-width:200px">
            <?php foreach ($sizes as $s): ?>
              <option value="<?= e($s) ?>"><?= e($s) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Quantity</label>
          <div class="input-group" style="max-width:160px">
            <button type="button" id="qtyMinus" class="btn btn-outline-secondary">-</button>
            <input type="number" name="quantity" id="qtyInput" value="1" min="1" class="form-control text-center">
            <button type="button" id="qtyPlus" class="btn btn-outline-secondary">+</button>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Customization Notes (optional)</label>
          <textarea name="notes" class="form-control" rows="2" placeholder="e.g. school logo, name embroidery, color tweak..."></textarea>
        </div>

        <button type="submit" class="btn btn-warning btn-lg">Add to Cart</button>
      </form>

      <p class="mt-3 small text-muted">
        Not sure this is exactly what you want?
        <a href="ai-design.php">Describe your idea to our AI Design Assistant →</a>
      </p>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
