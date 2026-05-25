<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_login();

$page = 'profile'; $pageTitle = 'Profile — Crystal Heaven';
$u = current_user();
$tok = visitor_token();

$stmt = db()->prepare('SELECT COUNT(*) FROM favorites WHERE user_id=? OR visitor_token=?');
$stmt->execute([$u['id'], $tok]); $favCount = (int)$stmt->fetchColumn();
$stmt = db()->prepare('SELECT COALESCE(SUM(qty),0) FROM cart_items WHERE user_id=? OR visitor_token=?');
$stmt->execute([$u['id'], $tok]); $cartItems = (int)$stmt->fetchColumn();

if ($u['role'] === 'admin') {
    $bookings = db()->query('SELECT b.*, d.name AS designer_name FROM bookings b LEFT JOIN designers d ON d.id=b.designer_id ORDER BY b.id DESC')->fetchAll();
} else {
    $stmt = db()->prepare('SELECT b.*, d.name AS designer_name FROM bookings b LEFT JOIN designers d ON d.id=b.designer_id WHERE b.user_id=? OR b.user_name=? ORDER BY b.id DESC');
    $stmt->execute([$u['id'], $u['name']]);
    $bookings = $stmt->fetchAll();
}

require_once __DIR__ . '/includes/header.php';
?>
<div class="page" id="page-profile">
  <div class="profile-header">
    <div style="max-width:1000px;margin:0 auto;padding:0 2rem">
      <div class="profile-avatar"><?= e(strtoupper(substr($u['name'],0,2))) ?></div>
      <div class="profile-name"><?= e($u['name']) ?></div>
      <div class="profile-role"><?= e($u['role']) ?></div>
      <div class="profile-stats">
        <div><div class="p-stat-num"><?= $favCount ?></div><div class="p-stat-label">Favorites</div></div>
        <div><div class="p-stat-num"><?= $cartItems ?></div><div class="p-stat-label">Cart Items</div></div>
        <div><div class="p-stat-num"><?= count($bookings) ?></div><div class="p-stat-label">Bookings</div></div>
      </div>
    </div>
  </div>
  <div class="profile-body">
    <?php if (!empty($_GET['ordered'])): ?>
      <div class="alert alert-ok show" style="margin-bottom:1rem">Order placed successfully! 🎉</div>
    <?php endif; ?>
    <?php if ($u['role']==='admin'): ?><div style="margin-bottom:1.5rem"><a class="btn btn-gold" href="admin.php"><i class="fa-solid fa-gauge"></i> Admin Dashboard</a></div><?php endif; ?>
    <?php if ($u['role']==='designer'): ?><div style="margin-bottom:1.5rem"><a class="btn btn-gold" href="designer_dash.php"><i class="fa-solid fa-palette"></i> Designer Dashboard</a></div><?php endif; ?>

    <div class="profile-card">
      <h3 style="font-family:var(--fd);font-size:1.1rem;margin-bottom:1.2rem">Account Details</h3>
      <div class="form-row">
        <div class="form-group"><label>Name</label><input value="<?= e($u['name']) ?>" readonly></div>
        <div class="form-group"><label>Email</label><input value="<?= e($u['email']) ?>" readonly></div>
      </div>
      <div class="form-group"><label>Role</label><input value="<?= e($u['role']) ?>" readonly></div>
      <a class="btn btn-outline-gold btn-sm" href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Sign Out</a>
    </div>

    <div class="profile-card">
      <h3 style="font-family:var(--fd);font-size:1.1rem;margin-bottom:1.2rem">My Bookings</h3>
      <?php if ($bookings): ?>
        <table class="data-table">
          <thead><tr><th>Designer</th><th>Date</th><th>Slot</th><th>Service</th><th>Status</th><th>Amount</th></tr></thead>
          <tbody>
            <?php foreach ($bookings as $b): ?>
              <tr>
                <td><?= e($b['designer_name'] ?? '—') ?></td>
                <td><?= e($b['booking_date']) ?></td>
                <td><?= e($b['slot']) ?></td>
                <td><?= e($b['service']) ?></td>
                <td><span class="status-<?= e($b['status']) ?>"><?= e($b['status']) ?></span></td>
                <td><?= pkr($b['amount']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else: ?>
        <div class="empty-state"><i class="fa-regular fa-calendar"></i><h3>No bookings yet</h3><a class="btn btn-primary btn-sm" style="margin-top:1rem" href="designers.php">Book a Designer</a></div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
