<?php
$page = 'designers'; $pageTitle = 'Designers — Crystal Heaven';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/cards.php';
$designers = db()->query('SELECT * FROM designers ORDER BY rating DESC')->fetchAll();
?>
<div class="page" id="page-designers">
  <div class="container section">
    <div class="section-label">Our Talent</div>
    <h2 style="margin-bottom:2rem">Meet the Designers</h2>
    <div class="card-grid card-grid-3">
      <?php foreach ($designers as $d) echo designer_card($d); ?>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
