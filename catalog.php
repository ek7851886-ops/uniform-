<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$category = $_GET['category'] ?? '';

$catStmt = $pdo->query('SELECT DISTINCT category FROM products WHERE is_active = 1 ORDER BY category');
$categories = $catStmt->fetchAll(PDO::FETCH_COLUMN);

if ($category !== '') {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE is_active = 1 AND category = ? ORDER BY created_at DESC');
    $stmt->execute([$category]);
} else {
    $stmt = $pdo->query('SELECT * FROM products WHERE is_active = 1 ORDER BY created_at DESC');
}
$products = $stmt->fetchAll();

$pageTitle = 'Catalog';
require __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
  <h2 class="mb-4">Uniform Catalog</h2>

  <div class="mb-4">
    <a href="catalog.php" class="btn btn-sm <?= $category === '' ? 'btn-primary' : 'btn-outline-primary' ?> category-pill me-2 mb-2">All</a>
    <?php foreach ($categories as $cat): ?>
      <a href="catalog.php?category=<?= urlencode($cat) ?>"
         class="btn btn-sm <?= $category === $cat ? 'btn-primary' : 'btn-outline-primary' ?> category-pill me-2 mb-2">
        <?= e($cat) ?>
      </a>
    <?php endforeach; ?>
  </div>

  <?php if (empty($products)): ?>
    <p class="text-muted">No uniforms found in this category yet.</p>
  <?php endif; ?>

  <div class="row">
    <?php foreach ($products as $p): ?>
      <div class="col-md-3 col-sm-6 mb-4">
        <div class="card product-card h-100">
          <img src="assets/images/<?= e($p['image']) ?>" class="card-img-top" alt="<?= e($p['name']) ?>"
               onerror="this.src='https://placehold.co/400x300?text=Uniform'">
          <div class="card-body d-flex flex-column">
            <span class="badge bg-secondary category-pill align-self-start mb-2"><?= e($p['category']) ?></span>
            <h6 class="card-title"><?= e($p['name']) ?></h6>
            <p class="small text-muted mb-2"><?= e(mb_strimwidth($p['description'], 0, 70, '...')) ?></p>
            <p class="fw-bold mt-auto mb-2"><?= formatPrice($p['price']) ?></p>
            <a href="product.php?id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-primary">View Details</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
