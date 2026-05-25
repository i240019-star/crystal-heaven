<?php
$page = 'explore'; $pageTitle = 'Explore Designs — Crystal Heaven';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/cards.php';
$tok = visitor_token();

$f = [
  'cat'    => $_GET['cat']    ?? '',
  'room'   => $_GET['room']   ?? '',
  'color'  => $_GET['color']  ?? '',
  'budget' => $_GET['budget'] ?? '',
  'q'      => trim($_GET['q'] ?? ''),
  'sort'   => $_GET['sort']   ?? '',
];
$sql = 'SELECT * FROM designs WHERE 1=1'; $params = [];
if ($f['cat'])    { $sql .= ' AND category_slug=?';  $params[] = $f['cat']; }
if ($f['room'])   { $sql .= ' AND room_type_slug=?'; $params[] = $f['room']; }
if ($f['color'])  { $sql .= ' AND color_theme=?';    $params[] = $f['color']; }
if ($f['budget']) { $sql .= ' AND budget_range=?';   $params[] = $f['budget']; }
if ($f['q'])      { $sql .= ' AND (title LIKE ? OR category LIKE ?)'; $params[] = '%'.$f['q'].'%'; $params[] = '%'.$f['q'].'%'; }
switch ($f['sort']) {
    case 'price-asc':  $sql .= ' ORDER BY price_pkr ASC'; break;
    case 'price-desc': $sql .= ' ORDER BY price_pkr DESC'; break;
    case 'trending':   $sql .= ' ORDER BY is_trending DESC, id DESC'; break;
    default:           $sql .= ' ORDER BY id DESC';
}
$stmt = db()->prepare($sql); $stmt->execute($params);
$designs = $stmt->fetchAll();

function chip_link($key, $val, $current, $extras): string {
    $params = $_GET;
    if (($current[$key] ?? '') === $val) unset($params[$key]); else $params[$key] = $val;
    return 'explore.php?' . http_build_query($params);
}
?>
<div class="page" id="page-explore">
  <div class="container section">
    <div class="section-label">Browse</div>
    <h2 style="margin-bottom:2rem">Explore Designs</h2>
    <div class="explore-layout">
      <aside class="filter-panel">
        <h3 style="font-size:1rem;margin-bottom:1.5rem">Filters</h3>
        <div class="filter-section">
          <div class="filter-title">Style</div>
          <div class="filter-chips">
            <?php foreach (['luxury'=>'Luxury','modern'=>'Modern','minimalist'=>'Minimalist','classic'=>'Classic','scandinavian'=>'Scandinavian','industrial'=>'Industrial'] as $v=>$l): ?>
              <a class="filter-chip <?= $f['cat']===$v?'active':'' ?>" href="<?= e(chip_link('cat',$v,$f,[])) ?>"><?= e($l) ?></a>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="filter-section">
          <div class="filter-title">Room Type</div>
          <div class="filter-chips">
            <?php foreach (['bedroom'=>'Bedroom','living_room'=>'Living Room','kitchen'=>'Kitchen','bathroom'=>'Bathroom'] as $v=>$l): ?>
              <a class="filter-chip <?= $f['room']===$v?'active':'' ?>" href="<?= e(chip_link('room',$v,$f,[])) ?>"><?= e($l) ?></a>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="filter-section">
          <div class="filter-title">Color Theme</div>
          <div class="swatch-row">
            <?php foreach ([['Neutral','#D4C5A9'],['Pastel','#F5C8D0'],['Dark','#2C2C2C']] as [$v,$s]): ?>
              <a class="swatch <?= $f['color']===$v?'active':'' ?>" title="<?= e($v) ?>" style="background:<?= $s ?>" href="<?= e(chip_link('color',$v,$f,[])) ?>"></a>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="filter-section">
          <div class="filter-title">Budget</div>
          <div class="filter-chips">
            <?php foreach (['under_50k'=>'Under 50k','50k_100k'=>'50k–100k','100k_200k'=>'100k–200k','above_200k'=>'200k+'] as $v=>$l): ?>
              <a class="filter-chip <?= $f['budget']===$v?'active':'' ?>" href="<?= e(chip_link('budget',$v,$f,[])) ?>"><?= e($l) ?></a>
            <?php endforeach; ?>
          </div>
        </div>
        <a class="btn btn-outline btn-sm" style="width:100%;margin-top:.5rem;justify-content:center" href="explore.php">Clear All</a>
      </aside>
      <div>
        <div class="explore-header">
          <div class="result-count">Showing <?= count($designs) ?> design<?= count($designs)!==1?'s':'' ?><?= $f['q']?' for "'.e($f['q']).'"':'' ?></div>
          <form method="get" style="display:inline">
            <?php foreach ($f as $k=>$v) if ($k!=='sort' && $v!=='') echo '<input type="hidden" name="'.e($k).'" value="'.e($v).'">'; ?>
            <select name="sort" onchange="this.form.submit()" style="padding:.5rem 1rem;border-radius:var(--r);border:1.5px solid var(--parch);font-size:.85rem;background:#fff">
              <option value="">Sort by</option>
              <option value="price-asc"  <?= $f['sort']==='price-asc'?'selected':'' ?>>Price: Low to High</option>
              <option value="price-desc" <?= $f['sort']==='price-desc'?'selected':'' ?>>Price: High to Low</option>
              <option value="trending"   <?= $f['sort']==='trending'?'selected':'' ?>>Trending</option>
            </select>
          </form>
        </div>
        <div class="card-grid card-grid-3">
          <?php if (!$designs): ?>
            <div class="empty-state" style="grid-column:1/-1"><i class="fa-solid fa-filter-circle-xmark"></i><h3>No designs match</h3><p>Try adjusting your filters</p></div>
          <?php endif; ?>
          <?php foreach ($designs as $d) echo design_card($d, $tok); ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
