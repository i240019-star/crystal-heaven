<?php
$page = 'detail';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/cards.php';
$tok = visitor_token();
$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM designs WHERE id=?'); $stmt->execute([$id]);
$d = $stmt->fetch();
if (!$d) { echo '<div class="container section"><h2>Design not found</h2></div>'; require __DIR__.'/includes/footer.php'; exit; }
$pageTitle = $d['title'] . ' — Crystal Heaven';
$stmt = db()->prepare('SELECT * FROM designers WHERE id=?'); $stmt->execute([$d['designer_id']]);
$designer = $stmt->fetch();
$stmt = db()->prepare('SELECT * FROM designs WHERE category_slug=? AND id<>? LIMIT 3');
$stmt->execute([$d['category_slug'], $id]);
$related = $stmt->fetchAll();
$isFav = is_fav('design', $d['id'], $tok);
?>
<div class="page" id="page-detail">
  <div class="container">
    <a class="btn btn-outline btn-sm" style="margin:1.5rem 0" href="explore.php"><i class="fa-solid fa-arrow-left"></i> Back</a>
    <div class="detail-layout">
      <div>
        <div class="detail-gallery"><img src="<?= e($d['image_url']) ?>" alt="<?= e($d['title']) ?>"></div>
        <div style="margin-top:1rem;display:flex;gap:.5rem;flex-wrap:wrap">
          <?php foreach ($related as $r): ?>
            <a href="design.php?id=<?= (int)$r['id'] ?>"><img src="<?= e($r['image_url']) ?>" alt="<?= e($r['title']) ?>" style="width:80px;height:60px;border-radius:8px;object-fit:cover;opacity:.7"></a>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="detail-info">
        <div class="card-cat"><?= e($d['category']) ?> &middot; <?= e($d['room_type']) ?></div>
        <h2 style="font-family:var(--fd);margin-bottom:.3rem"><?= e($d['title']) ?></h2>
        <div class="detail-price"><?= pkr($d['price_pkr']) ?></div>
        <p style="color:var(--text-lt);font-size:.92rem;line-height:1.8;margin-bottom:1rem"><?= e($d['description']) ?></p>
        <div class="detail-tags">
          <span class="d-tag"><?= e($d['color_theme']) ?> Theme</span>
          <span class="d-tag"><?= e(str_replace('_',' ',$d['budget_range'])) ?></span>
          <?php if ($d['is_trending']): ?><span class="d-tag" style="background:var(--navy);color:#fff">Trending</span><?php endif; ?>
        </div>
        <?php if ($designer): ?>
          <div style="margin:1.5rem 0;padding:1rem;background:var(--cream);border-radius:var(--r)">
            <div style="font-size:.78rem;color:var(--text-lt);margin-bottom:.5rem">DESIGNED BY</div>
            <div style="display:flex;align-items:center;gap:.75rem">
              <div style="width:42px;height:42px;border-radius:50%;background:var(--gold);display:flex;align-items:center;justify-content:center;color:#fff;font-family:var(--fd);font-size:1.1rem;flex-shrink:0"><?= e($designer['avatar']) ?></div>
              <div>
                <div style="font-weight:600"><?= e($designer['name']) ?></div>
                <div style="font-size:.78rem;color:var(--text-lt)"><?= e($designer['specialization']) ?></div>
              </div>
              <a class="btn btn-outline btn-sm" style="margin-left:auto" href="booking.php?designer_id=<?= (int)$designer['id'] ?>">Book</a>
            </div>
          </div>
        <?php endif; ?>
        <div style="display:flex;flex-direction:column;gap:.75rem">
          <button class="btn btn-primary" style="justify-content:center" onclick="addToCart('design',<?= (int)$d['id'] ?>)"><i class="fa-solid fa-bag-shopping"></i> Add to Cart</button>
          <button class="btn <?= $isFav?'btn-gold':'btn-outline' ?>" style="justify-content:center" onclick="toggleFav('design',<?= (int)$d['id'] ?>,this)">
            <i class="fa-<?= $isFav?'solid':'regular' ?> fa-heart"></i> <?= $isFav?'Saved':'Save Design' ?>
          </button>
          <?php if ($designer): ?>
            <a class="btn btn-outline" style="justify-content:center" href="booking.php?designer_id=<?= (int)$designer['id'] ?>"><i class="fa-solid fa-calendar-plus"></i> Book This Designer</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
