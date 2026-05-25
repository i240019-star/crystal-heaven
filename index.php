<?php
$page = 'home';
$pageTitle = 'Crystal Heaven — Atelier of Interiors';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/cards.php';

$cat = $_GET['cat'] ?? '';
$tok = visitor_token();

$sql = 'SELECT * FROM designs WHERE is_featured=1';
$params = [];
if ($cat) { $sql .= ' AND category_slug=?'; $params[] = $cat; }
$sql .= ' ORDER BY id LIMIT 6';
$stmt = db()->prepare($sql); $stmt->execute($params);
$featuredDesigns = $stmt->fetchAll();

$featuredProducts = db()->query('SELECT * FROM products WHERE is_featured=1 ORDER BY id LIMIT 4')->fetchAll();
$topDesigners = db()->query('SELECT * FROM designers ORDER BY rating DESC LIMIT 3')->fetchAll();

$cats = [
  ['',           'border-all',  'All Styles'],
  ['luxury',     'gem',         'Luxury'],
  ['modern',     'city',        'Modern'],
  ['minimalist', 'minus',       'Minimalist'],
  ['classic',    'crown',       'Classic'],
  ['scandinavian','snowflake',  'Scandinavian'],
  ['industrial', 'industry',    'Industrial'],
];
?>
<div class="page" id="page-home">
  <div class="hero">
    <div class="hero-text">
      <div class="hero-eyebrow">Bespoke Interior Atelier</div>
      <h1 class="hero-title">Design Your <em>Perfect</em> Space</h1>
      <p class="hero-desc">Curated interior designs, premium furniture, and expert designers — all in one place. Transform every room into a masterpiece.</p>
      <div class="hero-ctas">
        <a class="btn btn-primary" href="explore.php"><i class="fa-solid fa-compass"></i> Explore Designs</a>
        <a class="btn btn-outline" href="designers.php"><i class="fa-solid fa-user-tie"></i> Book a Designer</a>
      </div>
      <div class="hero-stats">
        <div><div class="hero-stat-num">500+</div><div class="hero-stat-label">Curated Designs</div></div>
        <div><div class="hero-stat-num">80+</div><div class="hero-stat-label">Expert Designers</div></div>
        <div><div class="hero-stat-num">12k+</div><div class="hero-stat-label">Happy Clients</div></div>
      </div>
    </div>
    <div class="hero-visual">
      <div class="hero-main-img"><img src="https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800" alt="Luxury interior"></div>
      <div class="hero-float hero-float-1">
        <div class="float-icon"><i class="fa-solid fa-star"></i></div>
        <div><div class="float-label">Top Rated Design</div><div class="float-val">Golden Serenity Suite</div></div>
      </div>
      <div class="hero-float hero-float-2">
        <div class="float-icon"><i class="fa-solid fa-palette"></i></div>
        <div><div class="float-label">Styles Available</div><div class="float-val">Modern, Luxury, Minimal…</div></div>
      </div>
    </div>
  </div>

  <div class="categories-strip">
    <div class="cat-scroll">
      <?php foreach ($cats as [$slug,$icon,$label]): ?>
        <a class="cat-chip <?= $cat===$slug?'active':'' ?>" href="?<?= $slug?'cat='.urlencode($slug):'' ?>">
          <i class="fa-solid fa-<?= e($icon) ?>"></i><span><?= e($label) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="container section">
    <div class="section-label">Featured Designs</div>
    <div style="display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:2rem;flex-wrap:wrap;gap:1rem">
      <h2 class="section-title" style="margin-bottom:0">Spaces That Inspire</h2>
      <a class="btn btn-outline btn-sm" href="explore.php">View All <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <div class="card-grid card-grid-3">
      <?php if (!$featuredDesigns): ?><p style="color:var(--text-lt);grid-column:1/-1">No designs in this category yet.</p><?php endif; ?>
      <?php foreach ($featuredDesigns as $d) echo design_card($d, $tok); ?>
    </div>
  </div>

  <div style="background:var(--navy);padding:5rem 0;margin:3rem 0">
    <div class="container" style="text-align:center">
      <div class="section-label" style="color:var(--gold-lt)">Shop Premium</div>
      <h2 style="color:#fff;margin-bottom:1rem">Furniture &amp; D&eacute;cor</h2>
      <p style="color:rgba(255,255,255,.6);max-width:500px;margin:0 auto 2.5rem">Hand-picked pieces from the finest craftsmen in Pakistan and beyond.</p>
      <div class="card-grid card-grid-4">
        <?php foreach ($featuredProducts as $p) echo product_card($p, $tok, 'dark'); ?>
      </div>
      <a class="btn btn-gold" style="margin-top:2rem" href="shop.php">Shop All Products</a>
    </div>
  </div>

  <div class="container section">
    <div class="section-label">Meet Our Experts</div>
    <div style="display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:2rem;flex-wrap:wrap;gap:1rem">
      <h2 style="margin-bottom:0">Top Designers</h2>
      <a class="btn btn-outline btn-sm" href="designers.php">All Designers <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <div class="card-grid card-grid-3">
      <?php foreach ($topDesigners as $d) echo designer_card($d); ?>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
