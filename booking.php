<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

$designerId = (int)($_GET['designer_id'] ?? $_POST['designer_id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM designers WHERE id=?'); $stmt->execute([$designerId]);
$d = $stmt->fetch();
if (!$d) { header('Location: designers.php'); exit; }

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!current_user()) { header('Location: login.php'); exit; }
    $u = current_user();
    $date = $_POST['date'] ?? '';
    $slot = $_POST['slot'] ?? '';
    $svc  = $_POST['service'] ?? 'Consultation';
    $room = $_POST['room'] ?? '';
    $notes= $_POST['notes'] ?? '';
    if (!$date || !$slot) { $err = 'Please select a date and time slot'; }
    else {
        $stmt = db()->prepare('INSERT INTO bookings(visitor_token,user_id,user_name,designer_id,booking_date,slot,service,room_type,notes,status,amount) VALUES (?,?,?,?,?,?,?,?,?,"pending",?)');
        $stmt->execute([visitor_token(),$u['id'],$u['name'],$designerId,$date,$slot,$svc,$room,$notes,(int)$d['rate']]);
        header('Location: profile.php'); exit;
    }
}

$slots = db()->prepare('SELECT slot FROM designer_slots WHERE designer_id=?');
$slots->execute([$designerId]);
$slots = array_column($slots->fetchAll(), 'slot');

$page='booking'; $pageTitle = 'Book ' . $d['name'] . ' — Crystal Heaven';
require_once __DIR__ . '/includes/header.php';
?>
<div class="page" id="page-booking">
  <div class="container section">
    <a class="btn btn-outline btn-sm" style="margin-bottom:1.5rem" href="designers.php"><i class="fa-solid fa-arrow-left"></i> Back</a>
    <h2 style="margin-bottom:2rem">Book a Designer</h2>
    <?php if (!current_user()): ?>
      <div class="alert alert-err show">Please <a href="login.php" style="color:inherit;text-decoration:underline">sign in</a> to book this designer.</div>
    <?php endif; ?>
    <?php if ($err): ?><div class="alert alert-err show"><?= e($err) ?></div><?php endif; ?>
    <form method="post" class="booking-layout">
      <input type="hidden" name="designer_id" value="<?= (int)$designerId ?>">
      <div class="booking-form-card">
        <h3 style="font-family:var(--fd);font-size:1.3rem;margin-bottom:1.5rem">Booking Details</h3>
        <div class="form-group"><label>Service Type</label>
          <select name="service">
            <option>Full Room Design (<?= pkr($d['rate']) ?>)</option>
            <option>Consultation (<?= pkr((int)round($d['rate']*0.4)) ?>)</option>
            <option>3D Visualization (<?= pkr((int)round($d['rate']*0.6)) ?>)</option>
          </select>
        </div>
        <div class="form-group"><label>Preferred Date</label>
          <input type="date" name="date" min="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="form-group">
          <label>Available Time Slots</label>
          <div class="slot-grid">
            <?php foreach ($slots as $i=>$s): ?>
              <label class="slot" style="cursor:pointer">
                <input type="radio" name="slot" value="<?= e($s) ?>" style="display:none" onchange="this.parentElement.parentElement.querySelectorAll('.slot').forEach(x=>x.classList.remove('selected'));this.parentElement.classList.add('selected')">
                <?= e($s) ?>
              </label>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="form-group"><label>Room Type</label>
          <select name="room"><option>Bedroom</option><option>Living Room</option><option>Kitchen</option><option>Bathroom</option><option>Full Home</option></select>
        </div>
        <div class="form-group"><label>Special Requirements</label>
          <textarea name="notes" placeholder="Any specific preferences, style references, or requirements…"></textarea>
        </div>
        <button class="btn btn-primary" style="width:100%;justify-content:center" type="submit"><i class="fa-solid fa-calendar-check"></i> Confirm Booking</button>
      </div>
      <div class="booking-summary">
        <div class="designer-profile-mini">
          <div class="dpm-avatar"><?= e($d['avatar']) ?></div>
          <div>
            <div class="dpm-name"><?= e($d['name']) ?></div>
            <div class="dpm-spec"><?= e($d['specialization']) ?></div>
            <div style="font-size:.78rem;margin-top:.2rem">&starf; <?= e($d['rating']) ?> &middot; <?= (int)$d['projects'] ?> projects</div>
          </div>
        </div>
        <h3 style="font-family:var(--fd);font-size:1rem;margin-bottom:1rem">Booking Summary</h3>
        <div class="summary-line"><span>Designer</span><span><?= e($d['name']) ?></span></div>
        <div class="summary-line"><span>Consultation Fee</span><span><?= pkr($d['rate']) ?></span></div>
        <div class="summary-line"><span>Platform Fee</span><span>Free</span></div>
        <div class="summary-line"><span style="font-family:var(--fd)">Total</span><span style="font-family:var(--fd);color:var(--gold)"><?= pkr($d['rate']) ?></span></div>
        <div style="margin-top:1.5rem;padding:1rem;background:var(--cream);border-radius:var(--r);font-size:.82rem;color:var(--text-lt)">
          <i class="fa-solid fa-shield-halved" style="color:var(--gold)"></i> Secure booking. Cancel up to 24 hours before the session.
        </div>
      </div>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
