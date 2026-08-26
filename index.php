<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

// Featured products = latest 4 active products
$stmt = $pdo->query('SELECT * FROM products WHERE is_active = 1 ORDER BY created_at DESC LIMIT 4');
$featured = $stmt->fetchAll();

$pageTitle = 'Home';
require __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="container text-center">
    <h1 class="display-5">Uniforms Made With Care, Delivered To Your Door</h1>
    <p class="lead mt-3">School, college, office &amp; sports uniforms — browse designs, get an AI-powered
      style idea, and order online. Serving Karachi.</p>
    <div class="mt-4">
      <a href="catalog.php" class="btn btn-warning btn-lg me-2">Browse Catalog</a>
      <a href="ai-design.php" class="btn btn-outline-light btn-lg">✨ Try AI Design Ideas</a>
    </div>
  </div>
</section>

<div class="container py-5">
  <div class="row text-center mb-5">
    <div class="col-md-4 mb-3">
      <div class="p-3">
        <h3>🧵</h3>
        <h5>Custom Tailoring</h5>
        <p class="text-muted small">Every uniform made to your size and school/company requirements.</p>
      </div>
    </div>
    <div class="col-md-4 mb-3">
      <div class="p-3">
        <h3>✨</h3>
        <h5>AI Design Assistant</h5>
        <p class="text-muted small">Not sure what you want? Describe it, and get an instant design suggestion.</p>
      </div>
    </div>
    <div class="col-md-4 mb-3">
      <div class="p-3">
        <h3>🚚</h3>
        <h5>Doorstep Delivery</h5>
        <p class="text-muted small">Track your order from stitching to delivery, right from your account.</p>
      </div>
    </div>
  </div>

  <h3 class="mb-4">Featured Uniforms</h3>
  <div class="row">
    <?php foreach ($featured as $p): ?>
      <div class="col-md-3 col-sm-6 mb-4">
        <div class="card product-card h-100">
          <img src="assets/images/<?= e($p['image']) ?>" class="card-img-top" alt="<?= e($p['name']) ?>"
               onerror="this.src='https://placehold.co/400x300?text=Uniform'">
          <div class="card-body d-flex flex-column">
            <span class="badge bg-secondary category-pill align-self-start mb-2"><?= e($p['category']) ?></span>
            <h6 class="card-title"><?= e($p['name']) ?></h6>
            <p class="fw-bold mt-auto mb-2"><?= formatPrice($p['price']) ?></p>
            <a href="product.php?id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-primary">View Details</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
