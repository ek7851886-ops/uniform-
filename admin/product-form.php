<?php
require_once __DIR__ . '/includes/admin-auth.php';

$id = (int)($_GET['id'] ?? 0);
$product = null;
if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([$id]);
    $product = $stmt->fetch();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $fabric = trim($_POST['fabric'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $sizes = trim($_POST['sizes'] ?? 'S,M,L,XL');
    $stockStatus = $_POST['stock_status'] ?? 'made_to_order';
    $imageName = $product['image'] ?? 'default-uniform.jpg';

    if ($name === '' || $category === '' || $price <= 0) {
        $errors[] = 'Please fill in name, category and a valid price.';
    }

    // Handle image upload (optional)
    if (!empty($_FILES['image']['name'])) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($ext, $allowed)) {
            $imageName = 'product_' . time() . '.' . $ext;
            $destDir = __DIR__ . '/../uploads/products/';
            if (!is_dir($destDir)) mkdir($destDir, 0755, true);
            move_uploaded_file($_FILES['image']['tmp_name'], $destDir . $imageName);
            // also copy into assets/images so front-end <img> paths work directly
            copy($destDir . $imageName, __DIR__ . '/../assets/images/' . $imageName);
        } else {
            $errors[] = 'Image must be jpg, jpeg, png or webp.';
        }
    }

    if (empty($errors)) {
        if ($product) {
            $stmt = $pdo->prepare('UPDATE products SET name=?, category=?, description=?, fabric=?, price=?, sizes=?, stock_status=?, image=? WHERE id=?');
            $stmt->execute([$name, $category, $description, $fabric, $price, $sizes, $stockStatus, $imageName, $id]);
            setFlash('success', 'Product updated.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO products (name, category, description, fabric, price, sizes, stock_status, image) VALUES (?,?,?,?,?,?,?,?)');
            $stmt->execute([$name, $category, $description, $fabric, $price, $sizes, $stockStatus, $imageName]);
            setFlash('success', 'New uniform added to catalog.');
        }
        redirect('admin/products.php');
    }
}

$pageTitle = $product ? 'Edit Product' : 'Add Product';
require __DIR__ . '/includes/admin-header.php';
?>

<h3 class="mb-4"><?= $product ? 'Edit Uniform' : 'Add New Uniform' ?></h3>

<?php foreach ($errors as $err): ?>
  <div class="alert alert-danger py-2"><?= e($err) ?></div>
<?php endforeach; ?>

<div class="card bg-white shadow-sm p-4" style="max-width:700px">
  <form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label class="form-label">Uniform Name</label>
      <input type="text" name="name" class="form-control" value="<?= e($product['name'] ?? $_POST['name'] ?? '') ?>" required>
    </div>
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label">Category</label>
        <input type="text" name="category" class="form-control" placeholder="School, College, Office, Sports..." value="<?= e($product['category'] ?? $_POST['category'] ?? '') ?>" required>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Fabric</label>
        <input type="text" name="fabric" class="form-control" value="<?= e($product['fabric'] ?? $_POST['fabric'] ?? '') ?>">
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label">Description</label>
      <textarea name="description" class="form-control" rows="3"><?= e($product['description'] ?? $_POST['description'] ?? '') ?></textarea>
    </div>
    <div class="row">
      <div class="col-md-4 mb-3">
        <label class="form-label">Price (Rs.)</label>
        <input type="number" step="0.01" name="price" class="form-control" value="<?= e($product['price'] ?? $_POST['price'] ?? '') ?>" required>
      </div>
      <div class="col-md-4 mb-3">
        <label class="form-label">Sizes (comma separated)</label>
        <input type="text" name="sizes" class="form-control" value="<?= e($product['sizes'] ?? 'S,M,L,XL') ?>">
      </div>
      <div class="col-md-4 mb-3">
        <label class="form-label">Stock Status</label>
        <select name="stock_status" class="form-select">
          <?php $ss = $product['stock_status'] ?? 'made_to_order'; ?>
          <option value="in_stock" <?= $ss==='in_stock'?'selected':'' ?>>In Stock</option>
          <option value="made_to_order" <?= $ss==='made_to_order'?'selected':'' ?>>Made to Order</option>
          <option value="out_of_stock" <?= $ss==='out_of_stock'?'selected':'' ?>>Out of Stock</option>
        </select>
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label">Product Image</label>
      <input type="file" name="image" class="form-control" accept="image/*">
      <?php if (!empty($product['image'])): ?>
        <img src="<?= SITE_URL ?>/assets/images/<?= e($product['image']) ?>" class="mt-2" style="height:80px;border-radius:6px" onerror="this.style.display='none'">
      <?php endif; ?>
    </div>
    <button type="submit" class="btn btn-warning"><?= $product ? 'Save Changes' : 'Add Uniform' ?></button>
    <a href="products.php" class="btn btn-outline-secondary">Cancel</a>
  </form>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
