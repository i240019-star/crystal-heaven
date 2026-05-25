<?php
$page = 'favorites'; $pageTitle = 'Favorites — Crystal Heaven';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/cards.php';
$tok = visitor_token();
$tab = $_GET['tab'] ?? 'designs';

$stmt = db()->prepare('SELECT d.* FROM designs d JOIN favorites f ON f.item_type="design" AND f.item_id=d.id WHERE f.visitor_token=?');
$stmt->execute([$tok]); $favD = $stmt->fetchAll();
$stmt = db()->prepare('SELECT p.* FROM products p JOIN favorites f ON f.item_type="product" AND f.item_id=p.id WHERE f.visitor_token=?');
$stmt->execute([$tok]); $favP = $stmt->fetchAll();
?>
<div class="page" id="page-favorites">
  <div class="container section">
    <div class="section-label">Saved</div>
    <h2 style="margin-bottom:2rem">Your Favorites</h2>
    <div class="tab-row">
      <a class="tab-pill <?= $tab==='designs'?'active':'' ?>" href="?tab=designs">Designs</a>
      <a class="tab-pill <?= $tab==='products'?'active':'' ?>" href="?tab=products">Products</a>
    </div>
    <?php if ($tab==='designs'): ?>
      <div class="card-grid card-grid-3">
        <?php if (!$favD): ?><div class="empty-state" style="grid-column:1/-1"><i class="fa-regular fa-heart"></i><h3>No saved designs</h3><p>Explore and save designs you love</p><a class="btn btn-primary" style="margin-top:1rem" href="explore.php">Explore Designs</a></div><?php endif; ?>
        <?php foreach ($favD as $d) echo design_card($d, $tok); ?>
      </div>
    <?php else: ?>
      <div class="card-grid card-grid-4">
        <?php if (!$favP): ?><div class="empty-state" style="grid-column:1/-1"><i class="fa-regular fa-heart"></i><h3>No saved products</h3><a class="btn btn-primary" style="margin-top:1rem" href="shop.php">Browse Shop</a></div><?php endif; ?>
        <?php foreach ($favP as $p) echo product_card($p, $tok); ?>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
