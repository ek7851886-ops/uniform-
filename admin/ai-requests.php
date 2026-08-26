<?php
require_once __DIR__ . '/includes/admin-auth.php';

if (isset($_GET['mark_reviewed'])) {
    $id = (int)$_GET['mark_reviewed'];
    $pdo->prepare("UPDATE ai_design_requests SET status = 'reviewed' WHERE id = ?")->execute([$id]);
    redirect('admin/ai-requests.php');
}

$requests = $pdo->query('SELECT r.*, u.name AS customer_name, u.phone FROM ai_design_requests r LEFT JOIN users u ON u.id = r.user_id ORDER BY r.created_at DESC')->fetchAll();

$pageTitle = 'AI Design Requests';
require __DIR__ . '/includes/admin-header.php';
?>

<h3 class="mb-4">✨ AI Design Requests</h3>
<p class="text-muted">These are design ideas customers generated using the AI Design Assistant on the website — useful for spotting demand and following up with quotes.</p>

<?php foreach ($requests as $r): ?>
  <div class="card bg-white shadow-sm p-3 mb-3">
    <div class="d-flex justify-content-between align-items-start flex-wrap">
      <div>
        <h6 class="mb-1"><?= e($r['school_or_business_name']) ?> — <?= e($r['uniform_type']) ?></h6>
        <p class="small text-muted mb-1">
          By: <?= e($r['customer_name'] ?? 'Guest') ?> <?= $r['phone'] ? '(' . e($r['phone']) . ')' : '' ?>
          &middot; <?= date('d M Y, h:i A', strtotime($r['created_at'])) ?>
        </p>
        <p class="small mb-1"><strong>Colors:</strong> <?= e($r['preferred_colors'] ?: '-') ?></p>
        <p class="small mb-2"><strong>Notes:</strong> <?= e($r['style_notes'] ?: '-') ?></p>
        <div class="p-2 bg-light rounded small"><?= nl2br(e($r['ai_suggestion'])) ?></div>
      </div>
      <div class="text-end">
        <span class="badge bg-<?= $r['status']==='new' ? 'warning' : 'success' ?> mb-2"><?= ucfirst(str_replace('_',' ',$r['status'])) ?></span><br>
        <?php if ($r['status'] === 'new'): ?>
          <a href="ai-requests.php?mark_reviewed=<?= (int)$r['id'] ?>" class="btn btn-sm btn-outline-success">Mark Reviewed</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
<?php endforeach; ?>
<?php if (empty($requests)): ?>
  <p class="text-muted">No AI design requests yet.</p>
<?php endif; ?>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
