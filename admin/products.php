<?php
require_once __DIR__ . '/includes/admin-auth.php';

if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $pdo->prepare('UPDATE products SET is_active = NOT is_active WHERE id = ?')->execute([$id]);
    setFlash('success', 'Product status updated.');
    redirect('admin/products.php');
}

$products = $pdo->query('SELECT * FROM products ORDER BY created_at DESC')->fetchAll();

$pageTitle = 'Products';
require __DIR__ . '/includes/admin-header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h3 class="mb-0">Products</h3>
  <a href="product-form.php" class="btn btn-warning">+ Add New Uniform</a>
</div>

<div class="card bg-white shadow-sm p-3">
  <table class="table align-middle">
    <thead><tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Status</th><th>Active</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($products as $p): ?>
        <tr>
          <td><img src="<?= SITE_URL ?>/assets/images/<?= e($p['image']) ?>" style="width:50px;height:50px;object-fit:cover;border-radius:6px" onerror="this.src='https://placehold.co/50x50'"></td>
          <td><?= e($p['name']) ?></td>
          <td><?= e($p['category']) ?></td>
          <td><?= formatPrice($p['price']) ?></td>
          <td><span class="badge bg-secondary"><?= str_replace('_',' ',$p['stock_status']) ?></span></td>
          <td>
            <a href="products.php?toggle=<?= (int)$p['id'] ?>" class="badge <?= $p['is_active'] ? 'bg-success' : 'bg-danger' ?> text-decoration-none">
              <?= $p['is_active'] ? 'Active' : 'Hidden' ?>
            </a>
          </td>
          <td><a href="product-form.php?id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
