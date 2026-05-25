<?php
$page = 'cart'; $pageTitle = 'Cart — Crystal Heaven';
require_once __DIR__ . '/includes/header.php';
$tok = visitor_token();

if (($_POST['action'] ?? '') === 'checkout') {
    db()->prepare('DELETE FROM cart_items WHERE visitor_token=?')->execute([$tok]);
    if (!current_user()) { header('Location: login.php'); exit; }
    header('Location: profile.php?ordered=1'); exit;
}

$stmt = db()->prepare('SELECT * FROM cart_items WHERE visitor_token=? ORDER BY id');
$stmt->execute([$tok]);
$items = $stmt->fetchAll();
$total = 0; foreach ($items as $i) $total += $i['price'] * $i['qty'];
?>
<div class="page" id="page-cart">
  <div class="container section">
    <h2 style="margin-bottom:2rem">Shopping Cart</h2>
    <div class="cart-layout">
      <div>
        <?php if (!$items): ?>
          <div class="empty-state"><i class="fa-solid fa-bag-shopping"></i><h3>Your cart is empty</h3><p>Add designs or products to get started</p><a class="btn btn-primary" style="margin-top:1rem" href="shop.php">Start Shopping</a></div>
        <?php else: foreach ($items as $i): ?>
          <div class="cart-item">
            <div class="cart-item-img"><img src="<?= e($i['img']) ?>" alt="<?= e($i['name']) ?>"></div>
            <div class="cart-item-body">
              <div class="cart-item-name"><?= e($i['name']) ?></div>
              <div class="cart-item-type"><?= $i['item_type']==='design'?'Interior Design':'Product' ?></div>
              <div class="cart-item-footer">
                <div class="qty-ctrl">
                  <button class="qty-btn" onclick="changeQty('<?= e($i['item_key']) ?>',-1)">&minus;</button>
                  <span class="qty-val"><?= (int)$i['qty'] ?></span>
                  <button class="qty-btn" onclick="changeQty('<?= e($i['item_key']) ?>',1)">+</button>
                </div>
                <span style="font-family:var(--fd);color:var(--gold)"><?= pkr($i['price']*$i['qty']) ?></span>
                <button class="cart-remove" onclick="removeCartItem('<?= e($i['item_key']) ?>')"><i class="fa-solid fa-trash-can"></i></button>
              </div>
            </div>
          </div>
        <?php endforeach; endif; ?>
      </div>
      <div class="order-summary">
        <h3 style="font-family:var(--fd);font-size:1.2rem;margin-bottom:1.5rem">Order Summary</h3>
        <div class="summary-line"><span>Subtotal</span><span><?= pkr($total) ?></span></div>
        <div class="summary-line"><span>Delivery</span><span>Free</span></div>
        <div class="summary-line"><span style="font-family:var(--fd)">Total</span><span class="summary-total"><?= pkr($total) ?></span></div>
        <form method="post">
          <input type="hidden" name="action" value="checkout">
          <button class="btn btn-primary" style="width:100%;margin-top:1.5rem;justify-content:center" <?= !$items?'disabled':'' ?>><i class="fa-solid fa-credit-card"></i> Checkout</button>
        </form>
        <a class="btn btn-outline" style="width:100%;margin-top:.75rem;justify-content:center" href="shop.php">Continue Shopping</a>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
