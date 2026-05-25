<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_role('designer');
require_once __DIR__ . '/includes/cards.php';

$u = current_user();
$did = (int)$u['designer_id'];
$stmt = db()->prepare('SELECT * FROM designers WHERE id=?'); $stmt->execute([$did]);
$d = $stmt->fetch();
if (!$d) { $d = db()->query('SELECT * FROM designers ORDER BY id LIMIT 1')->fetch(); $did = (int)$d['id']; }

$do = $_POST['do'] ?? '';
if ($do === 'add_design') {
    $cat  = $_POST['cat'] ?? 'modern';
    $room = $_POST['room'] ?? 'bedroom';
    $stmt = db()->prepare('INSERT INTO designs(title,category,category_slug,room_type,room_type_slug,color_theme,image_url,price_pkr,is_featured,is_trending,budget_range,description,designer_id) VALUES (?,?,?,?,?,?,?,?,0,0,?,?,?)');
    $stmt->execute([
        trim($_POST['title'] ?? ''),
        ucfirst($cat), $cat,
        ucwords(str_replace('_',' ',$room)), $room,
        $_POST['color'] ?? 'Neutral',
        trim($_POST['image_url'] ?? '') ?: 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=600',
        (int)($_POST['price'] ?? 0),
        '50k_100k',
        trim($_POST['desc'] ?? ''),
        $did,
    ]);
    header('Location: designer_dash.php?tab=mydesigns'); exit;
}
if ($do === 'add_slot') {
    $t = trim($_POST['slot'] ?? '');
    if ($t) db()->prepare('INSERT INTO designer_slots(designer_id,slot) VALUES (?,?)')->execute([$did, $t]);
    header('Location: designer_dash.php?tab=slots'); exit;
}
if ($do === 'remove_slot') {
    db()->prepare('DELETE FROM designer_slots WHERE designer_id=? AND slot=? LIMIT 1')->execute([$did, $_POST['slot'] ?? '']);
    header('Location: designer_dash.php?tab=slots'); exit;
}

$tab = $_GET['tab'] ?? 'overview';
$myDesigns  = db()->prepare('SELECT * FROM designs WHERE designer_id=? ORDER BY id DESC');
$myDesigns->execute([$did]); $myDesigns = $myDesigns->fetchAll();
$myBookings = db()->prepare('SELECT * FROM bookings WHERE designer_id=? ORDER BY id DESC');
$myBookings->execute([$did]); $myBookings = $myBookings->fetchAll();
$slots = db()->prepare('SELECT slot FROM designer_slots WHERE designer_id=?');
$slots->execute([$did]); $slots = array_column($slots->fetchAll(), 'slot');

$page='designer-dash'; $pageTitle = 'Designer Dashboard — Crystal Heaven';
$tok = visitor_token();
require_once __DIR__ . '/includes/header.php';
?>
<div class="page" id="page-designer-dash">
  <div class="dd-layout">
    <div class="dd-sidebar">
      <div class="admin-sidebar-title" style="color:rgba(255,255,255,.4)">Designer Panel</div>
      <a class="admin-nav-link <?= $tab==='overview'?'active':'' ?>"  href="?tab=overview"><i class="fa-solid fa-gauge"></i>Overview</a>
      <a class="admin-nav-link <?= $tab==='mydesigns'?'active':'' ?>" href="?tab=mydesigns"><i class="fa-solid fa-image"></i>My Designs</a>
      <a class="admin-nav-link <?= $tab==='bookings'?'active':'' ?>"  href="?tab=bookings"><i class="fa-solid fa-calendar-check"></i>Bookings</a>
      <a class="admin-nav-link <?= $tab==='slots'?'active':'' ?>"     href="?tab=slots"><i class="fa-solid fa-clock"></i>Manage Slots</a>
      <div style="padding:1.5rem"><a class="btn btn-outline-gold btn-sm" style="width:100%;justify-content:center" href="index.php"><i class="fa-solid fa-arrow-left"></i> Back to Site</a></div>
    </div>
    <div class="admin-content">
      <?php if ($tab==='overview'): ?>
        <h2 style="font-family:var(--fd);margin-bottom:1.5rem">Welcome, <?= e($d['name']) ?></h2>
        <div class="admin-stat-grid">
          <div class="admin-stat-card"><div class="admin-stat-val"><?= count($myDesigns) ?></div><div class="admin-stat-label">My Designs</div></div>
          <div class="admin-stat-card"><div class="admin-stat-val"><?= count($myBookings) ?></div><div class="admin-stat-label">Total Bookings</div></div>
          <div class="admin-stat-card"><div class="admin-stat-val"><?= count(array_filter($myBookings, fn($b)=>$b['status']==='pending')) ?></div><div class="admin-stat-label">Pending</div></div>
          <div class="admin-stat-card"><div class="admin-stat-val">&starf; <?= e($d['rating']) ?></div><div class="admin-stat-label">Rating</div></div>
        </div>
      <?php elseif ($tab==='mydesigns'): ?>
        <h2 style="font-family:var(--fd);margin-bottom:1.5rem">My Designs</h2>
        <details style="margin-bottom:1.5rem;background:#fff;padding:1rem;border-radius:var(--r-lg);box-shadow:var(--sh-sm)">
          <summary style="cursor:pointer;font-weight:500"><i class="fa-solid fa-plus"></i> Add New Design</summary>
          <form method="post" style="margin-top:1rem">
            <input type="hidden" name="do" value="add_design">
            <div class="form-group"><label>Title</label><input name="title" required></div>
            <div class="form-row">
              <div class="form-group"><label>Style</label><select name="cat"><option value="luxury">Luxury</option><option value="modern">Modern</option><option value="minimalist">Minimalist</option><option value="classic">Classic</option><option value="scandinavian">Scandinavian</option><option value="industrial">Industrial</option></select></div>
              <div class="form-group"><label>Room Type</label><select name="room"><option value="bedroom">Bedroom</option><option value="living_room">Living Room</option><option value="kitchen">Kitchen</option><option value="bathroom">Bathroom</option></select></div>
            </div>
            <div class="form-group"><label>Image URL</label><input name="image_url"></div>
            <div class="form-row">
              <div class="form-group"><label>Price (PKR)</label><input type="number" name="price" required></div>
              <div class="form-group"><label>Color Theme</label><select name="color"><option>Neutral</option><option>Pastel</option><option>Dark</option></select></div>
            </div>
            <div class="form-group"><label>Description</label><textarea name="desc"></textarea></div>
            <button class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add Design</button>
          </form>
        </details>
        <?php if ($myDesigns): ?>
          <div class="card-grid card-grid-3"><?php foreach ($myDesigns as $x) echo design_card($x, $tok); ?></div>
        <?php else: ?>
          <div class="empty-state"><i class="fa-solid fa-image"></i><h3>No designs yet</h3></div>
        <?php endif; ?>
      <?php elseif ($tab==='bookings'): ?>
        <h2 style="font-family:var(--fd);margin-bottom:1.5rem">My Bookings</h2>
        <?php if ($myBookings): ?>
          <table class="data-table"><thead><tr><th>Customer</th><th>Date</th><th>Slot</th><th>Service</th><th>Status</th><th>Amount</th></tr></thead>
            <tbody><?php foreach ($myBookings as $b): ?>
              <tr><td><?= e($b['user_name']) ?></td><td><?= e($b['booking_date']) ?></td><td><?= e($b['slot']) ?></td><td><?= e($b['service']) ?></td><td><span class="status-<?= e($b['status']) ?>"><?= e($b['status']) ?></span></td><td><?= pkr($b['amount']) ?></td></tr>
            <?php endforeach; ?></tbody>
          </table>
        <?php else: ?><div class="empty-state"><i class="fa-regular fa-calendar"></i><h3>No bookings yet</h3></div><?php endif; ?>
      <?php elseif ($tab==='slots'): ?>
        <h2 style="font-family:var(--fd);margin-bottom:1.5rem">Manage Slots</h2>
        <div class="profile-card">
          <p style="color:var(--text-lt);margin-bottom:1rem">Your available booking slots:</p>
          <div class="slot-grid" style="max-width:500px">
            <?php foreach ($slots as $s): ?>
              <form method="post" class="slot selected" style="display:flex;justify-content:space-between;align-items:center;gap:.5rem">
                <span><?= e($s) ?></span>
                <input type="hidden" name="do" value="remove_slot"><input type="hidden" name="slot" value="<?= e($s) ?>">
                <button style="background:none;border:none;color:var(--err);cursor:pointer;font-size:.8rem">&times;</button>
              </form>
            <?php endforeach; ?>
          </div>
          <form method="post" style="margin-top:1.5rem;display:flex;gap:.5rem">
            <input type="hidden" name="do" value="add_slot">
            <input type="text" name="slot" placeholder="e.g. 10:00 AM" style="padding:.5rem;border:1.5px solid var(--parch);border-radius:var(--r);font-size:.88rem" required>
            <button class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Add Slot</button>
          </form>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
