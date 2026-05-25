<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

$err = ''; $ok = ''; $tab = $_GET['tab'] ?? 'login';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'login') {
        $email = trim($_POST['email'] ?? '');
        $pwd   = $_POST['password'] ?? '';
        $stmt  = db()->prepare('SELECT * FROM users WHERE email=? LIMIT 1');
        $stmt->execute([$email]);
        $u = $stmt->fetch();
        if ($u && password_verify($pwd, $u['password_hash']) && $u['status']==='active') {
            $_SESSION['user'] = [
                'id'=>$u['id'], 'name'=>$u['name'], 'email'=>$u['email'],
                'role'=>$u['role'], 'designer_id'=>$u['designer_id'],
            ];
            // Attach visitor cart/favorites to this user.
            $tok = visitor_token();
            db()->prepare('UPDATE cart_items SET user_id=? WHERE visitor_token=?')->execute([$u['id'], $tok]);
            db()->prepare('UPDATE favorites  SET user_id=? WHERE visitor_token=?')->execute([$u['id'], $tok]);
            header('Location: index.php'); exit;
        }
        $err = 'Invalid credentials'; $tab='login';
    } elseif ($action === 'register') {
        $tab = 'register';
        $fname = trim($_POST['fname'] ?? '');
        $lname = trim($_POST['lname'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $pwd   = $_POST['password'] ?? '';
        $role  = ($_POST['role'] ?? 'customer') === 'designer' ? 'designer' : 'customer';
        if (!$fname || !$email || !$pwd) { $err = 'Please fill required fields'; }
        elseif (strlen($pwd) < 6) { $err = 'Password must be at least 6 characters'; }
        else {
            $stmt = db()->prepare('SELECT id FROM users WHERE email=?'); $stmt->execute([$email]);
            if ($stmt->fetch()) { $err = 'Email already registered'; }
            else {
                $designerId = null;
                if ($role === 'designer') {
                    $spec = $_POST['spec'] ?? 'Modern & Contemporary';
                    $exp  = (int)($_POST['exp'] ?? 0);
                    $avatar = strtoupper(substr($fname,0,1) . substr($lname,0,1));
                    $stmt = db()->prepare('INSERT INTO designers(name,specialization,avatar,rating,projects,experience,rate,tags) VALUES (?,?,?,5.0,0,?,10000,"")');
                    $stmt->execute([trim($fname.' '.$lname), $spec, $avatar, $exp]);
                    $designerId = (int)db()->lastInsertId();
                }
                $hash = password_hash($pwd, PASSWORD_BCRYPT);
                $stmt = db()->prepare('INSERT INTO users(name,email,phone,password_hash,role,designer_id) VALUES (?,?,?,?,?,?)');
                $stmt->execute([trim($fname.' '.$lname), $email, $phone, $hash, $role, $designerId]);
                $uid = (int)db()->lastInsertId();
                $_SESSION['user'] = [
                    'id'=>$uid,'name'=>trim($fname.' '.$lname),'email'=>$email,
                    'role'=>$role,'designer_id'=>$designerId,
                ];
                $tok = visitor_token();
                db()->prepare('UPDATE cart_items SET user_id=? WHERE visitor_token=?')->execute([$uid, $tok]);
                db()->prepare('UPDATE favorites  SET user_id=? WHERE visitor_token=?')->execute([$uid, $tok]);
                header('Location: index.php'); exit;
            }
        }
    }
}

$page = 'login'; $pageTitle = 'Sign In — Crystal Heaven';
require_once __DIR__ . '/includes/header.php';
?>
<div class="page" id="page-login">
  <div class="auth-wrap">
    <div class="auth-visual">
      <h2 class="auth-visual-title">Welcome to Crystal <em>Heaven</em></h2>
      <p class="auth-visual-sub">Pakistan's premier interior design platform. Create, explore, and transform living spaces.</p>
      <div class="auth-visual-badges">
        <div class="auth-badge"><i class="fa-solid fa-palette"></i> 500+ curated interior designs</div>
        <div class="auth-badge"><i class="fa-solid fa-user-tie"></i> 80+ verified expert designers</div>
        <div class="auth-badge"><i class="fa-solid fa-shield-halved"></i> Secure bookings &amp; payments</div>
      </div>
    </div>
    <div class="auth-form-side">
      <div class="auth-logo">Crystal <span>Heaven</span></div>
      <div class="tab-row">
        <a class="tab-pill <?= $tab==='login'?'active':'' ?>" href="?tab=login">Sign In</a>
        <a class="tab-pill <?= $tab==='register'?'active':'' ?>" href="?tab=register">Register</a>
      </div>
      <?php if ($tab==='login'): ?>
        <form method="post">
          <input type="hidden" name="action" value="login">
          <?php if ($err): ?><div class="alert alert-err show"><?= e($err) ?></div><?php endif; ?>
          <div class="form-group"><label>Email Address</label><input type="email" name="email" placeholder="you@example.com" required></div>
          <div class="form-group"><label>Password</label>
            <div class="input-wrap">
              <input type="password" id="login-pwd" name="password" placeholder="Your password" required>
              <button type="button" onclick="togglePwd('login-pwd',this)"><i class="fa-regular fa-eye"></i></button>
            </div>
          </div>
          <button class="btn btn-primary" style="width:100%;justify-content:center" type="submit">Sign In</button>
        </form>
      <?php else: ?>
        <form method="post" id="reg-form">
          <input type="hidden" name="action" value="register">
          <input type="hidden" name="role" id="reg-role" value="customer">
          <?php if ($err): ?><div class="alert alert-err show"><?= e($err) ?></div><?php endif; ?>
          <div class="tab-row" style="margin-bottom:1.2rem">
            <button type="button" class="tab-pill active" onclick="setRegRole(this,'customer')">Customer</button>
            <button type="button" class="tab-pill" onclick="setRegRole(this,'designer')">Designer</button>
          </div>
          <div class="form-row">
            <div class="form-group"><label>First Name</label><input type="text" name="fname" required></div>
            <div class="form-group"><label>Last Name</label><input type="text" name="lname"></div>
          </div>
          <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
          <div class="form-group"><label>Phone</label><input type="tel" name="phone"></div>
          <div id="reg-designer-fields" style="display:none">
            <div class="form-group"><label>Specialization</label>
              <select name="spec"><option>Modern &amp; Contemporary</option><option>Luxury &amp; Classic</option><option>Minimalist</option><option>Scandinavian</option><option>Industrial</option></select>
            </div>
            <div class="form-group"><label>Years of Experience</label><input type="number" name="exp" min="0"></div>
          </div>
          <div class="form-group"><label>Password</label>
            <div class="input-wrap">
              <input type="password" id="reg-pwd" name="password" placeholder="Min 6 characters" required>
              <button type="button" onclick="togglePwd('reg-pwd',this)"><i class="fa-regular fa-eye"></i></button>
            </div>
          </div>
          <button class="btn btn-primary" style="width:100%;justify-content:center" type="submit">Create Account</button>
        </form>
        <script>
        function setRegRole(btn, role){
          document.getElementById('reg-role').value = role;
          document.querySelectorAll('#reg-form .tab-row .tab-pill').forEach(b=>b.classList.remove('active'));
          btn.classList.add('active');
          document.getElementById('reg-designer-fields').style.display = role==='designer' ? 'block' : 'none';
        }
        </script>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
