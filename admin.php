<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_role('admin');

// Mutations
$do = $_POST['do'] ?? '';
if ($do === 'toggle_user') {
    $id = (int)$_POST['id'];
    db()->prepare('UPDATE users SET status = IF(status="active","suspended","active") WHERE id=?')->execute([$id]);
    header('Location: admin.php?tab=users'); exit;
}
if ($do === 'delete_product') { db()->prepare('DELETE FROM products WHERE id=?')->execute([(int)$_POST['id']]); header('Location: admin.php?tab=products'); exit; }
if ($do === 'delete_design')  { db()->prepare('DELETE FROM designs WHERE id=?')->execute([(int)$_POST['id']]); header('Location: admin.php?tab=designs'); exit; }
if ($do === 'approve_booking'){ db()->prepare('UPDATE bookings SET status="confirmed" WHERE id=?')->execute([(int)$_POST['id']]); header('Location: admin.php?tab=bookings'); exit; }
if ($do === 'add_product') {
    $stmt = db()->prepare('INSERT INTO products(name,category,image_url,price_pkr,is_featured) VALUES (?,?,?,?,?)');
    $stmt->execute([
        trim($_POST['name'] ?? ''), $_POST['category'] ?? 'Furniture',
        trim($_POST['image_url'] ?? '') ?: 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=400',
        (int)($_POST['price'] ?? 0),
        ($_POST['featured'] ?? '0') === '1' ? 1 : 0,
    ]);
    header('Location: admin.php?tab=products'); exit;
}

$tab = $_GET['tab'] ?? 'dashboard';
$page = 'admin'; $pageTitle = 'Admin — Crystal Heaven';
require_once __DIR__ . '/includes/header.php';
?>
<div class="page" id="page-admin">
  <div class="admin-layout">
    <div class="admin-sidebar">
      <div class="admin-sidebar-title">Admin Panel</div>
      <a class="admin-nav-link <?= $tab==='dashboard'?'active':'' ?>" href="?tab=dashboard"><i class="fa-solid fa-gauge"></i>Dashboard</a>
      <a class="admin-nav-link <?= $tab==='users'?'active':'' ?>"     href="?tab=users"><i class="fa-solid fa-users"></i>Users</a>
      <a class="admin-nav-link <?= $tab==='products'?'active':'' ?>"  href="?tab=products"><i class="fa-solid fa-box"></i>Products</a>
      <a class="admin-nav-link <?= $tab==='designs'?'active':'' ?>"   href="?tab=designs"><i class="fa-solid fa-image"></i>Designs</a>
      <a class="admin-nav-link <?= $tab==='bookings'?'active':'' ?>"  href="?tab=bookings"><i class="fa-solid fa-calendar"></i>Bookings</a>
      <div style="padding:1.5rem;margin-top:auto">
        <a class="btn btn-outline-gold btn-sm" style="width:100%;justify-content:center" href="index.php"><i class="fa-solid fa-arrow-left"></i> Back to Site</a>
      </div>
    </div>
    <div class="admin-content">
      <?php if ($tab === 'dashboard'):
        $u = (int)db()->query('SELECT COUNT(*) FROM users')->fetchColumn();
        $ds= (int)db()->query('SELECT COUNT(*) FROM designs')->fetchColumn();
        $pr= (int)db()->query('SELECT COUNT(*) FROM products')->fetchColumn();
        $bk= (int)db()->query('SELECT COUNT(*) FROM bookings')->fetchColumn();
        $de= (int)db()->query('SELECT COUNT(*) FROM designers')->fetchColumn();
        $rec = db()->query('SELECT b.*, d.name AS designer_name FROM bookings b LEFT JOIN designers d ON d.id=b.designer_id ORDER BY b.id DESC LIMIT 5')->fetchAll();
      ?>
        <h2 style="font-family:var(--fd);margin-bottom:1.5rem">Dashboard</h2>
        <div class="admin-stat-grid">
          <div class="admin-stat-card"><div class="admin-stat-val"><?= $u ?></div><div class="admin-stat-label">Total Users</div></div>
          <div class="admin-stat-card"><div class="admin-stat-val"><?= $ds ?></div><div class="admin-stat-label">Designs</div></div>
          <div class="admin-stat-card"><div class="admin-stat-val"><?= $pr ?></div><div class="admin-stat-label">Products</div></div>
          <div class="admin-stat-card"><div class="admin-stat-val"><?= $bk ?></div><div class="admin-stat-label">Bookings</div></div>
          <div class="admin-stat-card"><div class="admin-stat-val"><?= $de ?></div><div class="admin-stat-label">Designers</div></div>
        </div>
        <div style="background:#fff;border-radius:var(--r-lg);padding:1.5rem;box-shadow:var(--sh-sm)">
          <h3 style="font-family:var(--fd);font-size:1.1rem;margin-bottom:1rem">Recent Bookings</h3>
          <table class="data-table"><thead><tr><th>User</th><th>Designer</th><th>Date</th><th>Status</th><th>Amount</th></tr></thead>
            <tbody><?php foreach ($rec as $b): ?>
              <tr><td><?= e($b['user_name']) ?></td><td><?= e($b['designer_name']) ?></td><td><?= e($b['booking_date']) ?></td>
                <td><span class="status-<?= e($b['status']) ?>"><?= e($b['status']) ?></span></td><td><?= pkr($b['amount']) ?></td></tr>
            <?php endforeach; ?></tbody>
          </table>
        </div>
      <?php elseif ($tab === 'users'):
        $users = db()->query('SELECT * FROM users ORDER BY id')->fetchAll();
      ?>
        <h2 style="font-family:var(--fd);margin-bottom:1.5rem">Manage Users</h2>
        <table class="data-table"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead>
          <tbody><?php foreach ($users as $u): ?>
            <tr><td><?= e($u['name']) ?></td><td><?= e($u['email']) ?></td>
              <td><span class="role-badge role-<?= e($u['role']) ?>"><?= e($u['role']) ?></span></td>
              <td><span class="status-<?= e($u['status']) ?>"><?= e($u['status']) ?></span></td>
              <td><form method="post" style="display:inline"><input type="hidden" name="do" value="toggle_user"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>"><button class="btn btn-sm btn-outline">Toggle Status</button></form></td>
            </tr>
          <?php endforeach; ?></tbody>
        </table>
      <?php elseif ($tab === 'products'):
        $products = db()->query('SELECT * FROM products ORDER BY id')->fetchAll();
      ?>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem">
          <h2 style="font-family:var(--fd)">Products</h2>
        </div>
        <details style="margin-bottom:1.5rem;background:#fff;padding:1rem;border-radius:var(--r-lg);box-shadow:var(--sh-sm)">
          <summary style="cursor:pointer;font-weight:500"><i class="fa-solid fa-plus"></i> Add Product</summary>
          <form method="post" style="margin-top:1rem">
            <input type="hidden" name="do" value="add_product">
            <div class="form-group"><label>Product Name</label><input name="name" required></div>
            <div class="form-row">
              <div class="form-group"><label>Category</label><select name="category"><option>Furniture</option><option>Lighting</option><option>Decor</option><option>Flooring</option><option>Textiles</option></select></div>
              <div class="form-group"><label>Featured?</label><select name="featured"><option value="0">No</option><option value="1">Yes</option></select></div>
            </div>
            <div class="form-group"><label>Image URL</label><input name="image_url"></div>
            <div class="form-group"><label>Price (PKR)</label><input type="number" name="price" required></div>
            <button class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add Product</button>
          </form>
        </details>
        <table class="data-table"><thead><tr><th>Name</th><th>Category</th><th>Price</th><th>Featured</th><th>Actions</th></tr></thead>
          <tbody><?php foreach ($products as $p): ?>
            <tr><td><?= e($p['name']) ?></td><td><?= e($p['category']) ?></td><td><?= pkr($p['price_pkr']) ?></td>
              <td><?= $p['is_featured']?'<span style="color:var(--ok)">Yes</span>':'No' ?></td>
              <td><form method="post" style="display:inline" onsubmit="return confirm('Delete?')"><input type="hidden" name="do" value="delete_product"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn btn-sm btn-outline"><i class="fa-solid fa-trash"></i></button></form></td>
            </tr>
          <?php endforeach; ?></tbody>
        </table>
      <?php elseif ($tab === 'designs'):
        $designs = db()->query('SELECT d.*, des.name AS designer_name FROM designs d LEFT JOIN designers des ON des.id=d.designer_id ORDER BY d.id DESC')->fetchAll();
      ?>
        <h2 style="font-family:var(--fd);margin-bottom:1.5rem">Designs</h2>
        <table class="data-table"><thead><tr><th>Title</th><th>Category</th><th>Designer</th><th>Price</th><th>Actions</th></tr></thead>
          <tbody><?php foreach ($designs as $d): ?>
            <tr><td><?= e($d['title']) ?></td><td><?= e($d['category']) ?></td><td><?= e($d['designer_name'] ?? '—') ?></td><td><?= pkr($d['price_pkr']) ?></td>
              <td><form method="post" style="display:inline" onsubmit="return confirm('Delete?')"><input type="hidden" name="do" value="delete_design"><input type="hidden" name="id" value="<?= (int)$d['id'] ?>"><button class="btn btn-sm btn-outline"><i class="fa-solid fa-trash"></i></button></form></td>
            </tr>
          <?php endforeach; ?></tbody>
        </table>
      <?php elseif ($tab === 'bookings'):
        $bs = db()->query('SELECT b.*, d.name AS designer_name FROM bookings b LEFT JOIN designers d ON d.id=b.designer_id ORDER BY b.id DESC')->fetchAll();
      ?>
        <h2 style="font-family:var(--fd);margin-bottom:1.5rem">All Bookings</h2>
        <table class="data-table"><thead><tr><th>Customer</th><th>Designer</th><th>Date</th><th>Slot</th><th>Service</th><th>Status</th><th>Amount</th><th>Action</th></tr></thead>
          <tbody><?php foreach ($bs as $b): ?>
            <tr><td><?= e($b['user_name']) ?></td><td><?= e($b['designer_name']) ?></td><td><?= e($b['booking_date']) ?></td><td><?= e($b['slot']) ?></td><td><?= e($b['service']) ?></td>
              <td><span class="status-<?= e($b['status']) ?>"><?= e($b['status']) ?></span></td><td><?= pkr($b['amount']) ?></td>
              <td><?php if ($b['status']==='pending'): ?><form method="post" style="display:inline"><input type="hidden" name="do" value="approve_booking"><input type="hidden" name="id" value="<?= (int)$b['id'] ?>"><button class="btn btn-sm btn-gold">Approve</button></form><?php endif; ?></td>
            </tr>
          <?php endforeach; ?></tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
