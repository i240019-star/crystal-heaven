<?php
$page = 'shop'; $pageTitle = 'Shop — Crystal Heaven';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/cards.php';
$tok = visitor_token();
$cat = $_GET['cat'] ?? '';
if ($cat) {
    $stmt = db()->prepare('SELECT * FROM products WHERE category=? ORDER BY id');
    $stmt->execute([$cat]);
} else {
    $stmt = db()->query('SELECT * FROM products ORDER BY id');
}
$products = $stmt->fetchAll();
$cats = ['All','Furniture','Lighting','Decor','Flooring','Textiles'];
?>
<div class="page" id="page-shop">
  <div class="container section">
    <div class="section-label">Premium Collection</div>
    <div style="display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:2rem;flex-wrap:wrap;gap:1rem">
      <h2 style="margin-bottom:0">Shop Furniture &amp; D&eacute;cor</h2>
      <div style="display:flex;gap:.5rem;flex-wrap:wrap">
        <?php foreach ($cats as $c):
            $active = ($c==='All' && !$cat) || $c===$cat;
            $url    = $c==='All' ? 'shop.php' : 'shop.php?cat='.urlencode($c);
        ?>
          <a class="btn btn-sm <?= $active?'btn-primary':'btn-outline' ?>" href="<?= e($url) ?>"><?= e($c) ?></a>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="card-grid card-grid-4">
      <?php foreach ($products as $p) echo product_card($p, $tok); ?>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
