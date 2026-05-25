<?php
function is_fav($type, $id, $tok): bool {
    static $cache = null;
    if ($cache === null) {
        $cache = ['design'=>[], 'product'=>[]];
        $stmt = db()->prepare('SELECT item_type,item_id FROM favorites WHERE visitor_token=?');
        $stmt->execute([$tok]);
        foreach ($stmt as $r) $cache[$r['item_type']][(int)$r['item_id']] = true;
    }
    return !empty($cache[$type][(int)$id]);
}

function design_card(array $d, string $tok): string {
    $isFav = is_fav('design', $d['id'], $tok);
    ob_start(); ?>
    <div class="design-card">
      <div class="card-img">
        <a href="design.php?id=<?= (int)$d['id'] ?>"><img src="<?= e($d['image_url']) ?>" alt="<?= e($d['title']) ?>" loading="lazy" style="cursor:pointer"></a>
        <div class="card-badges">
          <?php if ($d['is_featured']): ?><span class="badge-pill badge-featured">Featured</span><?php endif; ?>
          <?php if ($d['is_trending']): ?><span class="badge-pill badge-trending">Trending</span><?php endif; ?>
        </div>
        <button class="card-fav <?= $isFav?'active':'' ?>" onclick="toggleFav('design',<?= (int)$d['id'] ?>,this)">
          <i class="fa-<?= $isFav?'solid':'regular' ?> fa-heart"></i>
        </button>
      </div>
      <div class="card-body">
        <div class="card-cat"><?= e($d['category']) ?> &middot; <?= e($d['room_type']) ?></div>
        <div class="card-title"><a href="design.php?id=<?= (int)$d['id'] ?>" style="color:inherit"><?= e($d['title']) ?></a></div>
        <div class="card-meta"><?= e($d['color_theme']) ?> Theme</div>
        <div class="card-footer">
          <span class="card-price"><?= pkr($d['price_pkr']) ?></span>
          <div class="card-actions">
            <a class="btn btn-sm btn-outline" href="design.php?id=<?= (int)$d['id'] ?>">View</a>
            <button class="btn btn-sm btn-gold" onclick="addToCart('design',<?= (int)$d['id'] ?>)"><i class="fa-solid fa-bag-shopping"></i></button>
          </div>
        </div>
      </div>
    </div>
    <?php
    return ob_get_clean();
}

function product_card(array $p, string $tok, string $dark = ''): string {
    $isFav = is_fav('product', $p['id'], $tok);
    ob_start(); ?>
    <div class="product-card">
      <div class="product-img">
        <img src="<?= e($p['image_url']) ?>" alt="<?= e($p['name']) ?>" loading="lazy">
        <button class="card-fav <?= $isFav?'active':'' ?>" onclick="toggleFav('product',<?= (int)$p['id'] ?>,this)" style="position:absolute;top:10px;right:10px;width:32px;height:32px;background:rgba(255,255,255,.9);border:none;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer">
          <i class="fa-<?= $isFav?'solid':'regular' ?> fa-heart" style="color:<?= $isFav?'#e74c3c':'#888' ?>;font-size:.85rem"></i>
        </button>
      </div>
      <div class="product-body">
        <div class="product-cat"><?= e($p['category']) ?></div>
        <div class="product-name"><?= e($p['name']) ?></div>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-top:.8rem">
          <span class="card-price"><?= pkr($p['price_pkr']) ?></span>
          <button class="btn btn-sm btn-gold" onclick="addToCart('product',<?= (int)$p['id'] ?>)"><i class="fa-solid fa-plus"></i> Add</button>
        </div>
      </div>
    </div>
    <?php
    return ob_get_clean();
}

function designer_card(array $d): string {
    $tags = array_filter(array_map('trim', explode(',', $d['tags'] ?? '')));
    ob_start(); ?>
    <div class="designer-card">
      <div class="designer-cover"><div class="designer-cover-pattern"></div></div>
      <div class="designer-avatar"><?= e($d['avatar']) ?></div>
      <div class="designer-body">
        <div class="designer-name"><?= e($d['name']) ?></div>
        <div class="designer-spec"><?= e($d['specialization']) ?></div>
        <div class="designer-stats">
          <div><div class="d-stat-num">&starf; <?= e($d['rating']) ?></div><div class="d-stat-label">Rating</div></div>
          <div><div class="d-stat-num"><?= (int)$d['projects'] ?></div><div class="d-stat-label">Projects</div></div>
          <div><div class="d-stat-num"><?= (int)$d['experience'] ?>y</div><div class="d-stat-label">Experience</div></div>
        </div>
        <div class="designer-tags"><?php foreach ($tags as $t): ?><span class="d-tag"><?= e($t) ?></span><?php endforeach; ?></div>
        <a class="btn btn-primary btn-sm" style="margin-top:1rem;width:100%;justify-content:center" href="booking.php?designer_id=<?= (int)$d['id'] ?>"><i class="fa-solid fa-calendar-plus"></i> Book Now</a>
      </div>
    </div>
    <?php
    return ob_get_clean();
}
