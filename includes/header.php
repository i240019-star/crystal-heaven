<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';
visitor_token();
$u = current_user();
$tok = visitor_token();
$stmt = db()->prepare('SELECT COALESCE(SUM(qty),0) AS c FROM cart_items WHERE visitor_token=?');
$stmt->execute([$tok]);
$cartCount = (int)$stmt->fetchColumn();
$stmt = db()->prepare('SELECT COUNT(*) FROM favorites WHERE visitor_token=?');
$stmt->execute([$tok]);
$favCount = (int)$stmt->fetchColumn();
$page = $page ?? '';
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title><?= e($pageTitle ?? 'Crystal Heaven — Atelier of Interiors') ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div id="toast"><i class="fa-solid fa-circle-check"></i><span id="toast-msg"></span></div>

<nav id="navbar">
  <div class="nav-inner">
    <a href="index.php" style="text-decoration:none"><div class="nav-brand">Crystal <span>Heaven</span></div></a>
    <div class="nav-search">
      <i class="fa-solid fa-search"></i>
      <form action="explore.php" method="get" style="flex:1">
        <input type="text" name="q" id="search-input" placeholder="Search designs, rooms, styles…" value="<?= e($_GET['q'] ?? '') ?>">
      </form>
    </div>
    <div class="nav-links">
      <a href="index.php"   class="<?= $page==='home'?'active':'' ?>">Home</a>
      <a href="explore.php" class="<?= $page==='explore'?'active':'' ?>">Explore</a>
      <a href="shop.php"    class="<?= $page==='shop'?'active':'' ?>">Shop</a>
      <a href="designers.php" class="<?= $page==='designers'?'active':'' ?>">Designers</a>
    </div>
    <div class="nav-icons">
      <a href="favorites.php" class="nav-icon-btn" title="Favorites">
        <i class="fa-regular fa-heart"></i>
        <span class="badge" id="fav-badge" style="<?= $favCount>0?'':'display:none' ?>"><?= $favCount ?></span>
      </a>
      <a href="cart.php" class="nav-icon-btn" title="Cart">
        <i class="fa-solid fa-bag-shopping"></i>
        <span class="badge" id="cart-badge"><?= $cartCount ?></span>
      </a>
      <?php if ($u): ?>
        <div style="position:relative" id="user-menu-wrap">
          <div class="nav-user" onclick="toggleUserMenu()">
            <div class="nav-avatar"><?= e(strtoupper(substr($u['name'],0,2))) ?></div>
            <span style="font-size:.85rem;font-weight:500;color:var(--text-mid)"><?= e(explode(' ',$u['name'])[0]) ?></span>
            <i class="fa-solid fa-chevron-down" style="font-size:.7rem;color:var(--text-lt)"></i>
          </div>
          <div id="user-dropdown" style="display:none;position:absolute;right:0;top:calc(100% + 8px);background:#fff;border-radius:var(--r);box-shadow:var(--sh-md);min-width:170px;padding:.5rem 0;z-index:100;border:1px solid var(--parch)">
            <a href="profile.php" style="display:block;padding:.5rem 1rem;font-size:.88rem">Profile</a>
            <?php if ($u['role']==='admin'): ?><a href="admin.php" style="display:block;padding:.5rem 1rem;font-size:.88rem">Admin Panel</a><?php endif; ?>
            <?php if ($u['role']==='designer'): ?><a href="designer_dash.php" style="display:block;padding:.5rem 1rem;font-size:.88rem">Designer Panel</a><?php endif; ?>
            <a href="logout.php" style="display:block;padding:.5rem 1rem;font-size:.88rem;color:var(--err)">Sign Out</a>
          </div>
        </div>
      <?php else: ?>
        <a href="login.php" class="nav-auth-btn">Sign In</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
