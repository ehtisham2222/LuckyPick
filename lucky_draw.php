<?php
require_once __DIR__ . '/includes/header.php';

// Fetch lotteries for selection (including hidden per-series lucky number)
$lots = [];
$result = $mysqli->query('SELECT id, code, name, description, numbers_required, number_min, number_max, lucky_number FROM lotteries ORDER BY id ASC');
if ($result) { while ($row = $result->fetch_assoc()) $lots[] = $row; $result->free(); }

$selected = null;
$code = strtoupper(trim($_GET['lottery'] ?? ''));
if ($code !== '') {
  foreach ($lots as $l) { if ($l['code'] === $code) { $selected = $l; break; } }
}

// Convenience: current user id (0 when not logged in)
$uid = !empty($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;

// Load user's unused tickets for the selected lottery
$user_tickets = [];
if ($selected && $uid) {
  // Only tickets that have not yet been used in Lucky Draw (used_for_draw = 0)
  $stmt = $mysqli->prepare('SELECT id, numbers, created_at FROM tickets WHERE user_id = ? AND lottery_id = ? AND used_for_draw = 0 ORDER BY created_at DESC');
  $lid = (int)$selected['id'];
  $stmt->bind_param('ii', $uid, $lid);
  $stmt->execute();
  $res = $stmt->get_result();
  while ($row = $res->fetch_assoc()) { $user_tickets[] = $row; }
  $stmt->close();
}

$errors = [];
$drawn = [];
$matches = [];
$user_nums = [];

if ($selected && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $count = (int)$selected['numbers_required'];
  $min = (int)$selected['number_min'];
  $max = (int)$selected['number_max'];

  // Require login and a ticket selection; user can ONLY draw using numbers from their ticket
  if (!$uid) {
    $errors[] = 'Please login to use Lucky Draw.';
  }

  $ticket_id = (int)($_POST['ticket_id'] ?? 0);
  $found = null;
  foreach ($user_tickets as $t) { if ((int)$t['id'] === $ticket_id) { $found = $t; break; } }
  if (!$found) {
    $errors[] = 'Please select a valid ticket for this lottery.';
  }

  if (!$errors) {
    // Parse numbers from the selected ticket (format: a-b-c-...)
    $parts = array_map('trim', explode('-', $found['numbers']));
    foreach ($parts as $p) {
      $v = (int)$p; if ($v < $min || $v > $max) { $errors[] = 'Ticket numbers are out of range.'; break; }
      $user_nums[] = $v;
    }
  }

  if (!$errors) {
    // Generate winning numbers (unique)
    $pool = range($min, $max);
    shuffle($pool);
    $drawn = array_slice($pool, 0, $count);
    sort($drawn, SORT_NUMERIC);

    $u = $user_nums; sort($u, SORT_NUMERIC);
    $matches = array_values(array_intersect($u, $drawn));

    // Mark this ticket as used so it cannot be drawn again
    $stmt = $mysqli->prepare('UPDATE tickets SET used_for_draw = 1 WHERE id = ? AND user_id = ?');
    $stmt->bind_param('ii', $ticket_id, $uid);
    $stmt->execute();
    $stmt->close();
  }
}
?>
<div class="row g-4">
  <div class="col-12">
    <div class="lucky-card lucky-banner reveal">
      <div class="lucky-marquee">
        <div class="lucky-marquee__star">
          <i class="fa-solid fa-star"></i>
        </div>
        <div class="lucky-marquee__frame">
          <div class="lucky-marquee__lights" aria-hidden="true"></div>
          <div class="lucky-banner__text">
            <span class="lucky-banner__word lucky-banner__word--top">Lucky</span>
            <span class="lucky-banner__word lucky-banner__word--bottom">Draw</span>
          </div>
        </div>
        <div class="lucky-marquee__runway" aria-hidden="true"></div>
      </div>
    </div>
  </div>

  <div class="col-12 reveal">
    <div class="lucky-steps">
      <div class="lucky-select-card">
        <div class="lucky-select-card__head">
          <i class="fa-solid fa-ticket lucky-select-card__icon"></i>
          <div>
            <p class="lucky-select-card__eyebrow mb-1">Step 1</p>
            <h2 class="h5 mb-0">Select Lottery</h2>
          </div>
        </div>
        <form method="get" class="lucky-select-form">
          <label class="form-label text-uppercase small fw-semibold text-white-50">Choose Lottery</label>
          <select class="form-select form-select-lg" name="lottery" onchange="this.form.submit()">
            <option value="">-- choose --</option>
            <?php foreach ($lots as $l): ?>
              <option value="<?= e($l['code']) ?>" <?= $selected && $selected['code']===$l['code'] ? 'selected' : '' ?>><?= e($l['name']) ?> (<?= e($l['code']) ?>)</option>
            <?php endforeach; ?>
          </select>
          <noscript><button class="btn btn-light w-100 mt-3"><i class="fa-solid fa-arrow-right-long me-1"></i>Load</button></noscript>
        </form>
      </div>

      <!-- Spacer to keep layout balanced after removing gift animation -->
      <div class="lucky-steps__spacer" aria-hidden="true"></div>

      <div class="lucky-panel-card lucky-panel-card--compact">
      <div class="lucky-panel-card__header">
        <div class="lucky-panel-card__icon">
          <i class="fa-solid fa-bullseye"></i>
        </div>
        <div>
          <p class="lucky-panel-card__eyebrow mb-1">Step 2</p>
          <h2 class="h5 mb-0">Pick Tickets & Draw</h2>
        </div>
      </div>
      <div class="lucky-panel-card__body">
        <?php if (!$selected): ?>
          <p class="text-muted mb-0">Choose a lottery to start a lucky draw.</p>
        <?php else: ?>
          <div class="mb-3">
            <div class="d-flex align-items-center gap-2">
              <i class="fa-solid fa-clover text-primary"></i>
              <strong><?= e($selected['name']) ?> (<?= e($selected['code']) ?>)</strong>
            </div>
            <div class="small text-muted">Pick <?= e($selected['numbers_required']) ?> numbers between <?= e($selected['number_min']) ?> and <?= e($selected['number_max']) ?>.</div>
          </div>

          <?php if ($errors): ?>
            <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
          <?php endif; ?>

          <?php if (!$uid): ?>
            <div class="alert alert-warning">Please <a href="<?= e(path_depth_prefix()) ?>auth/login.php">login</a> to use Lucky Draw.</div>
          <?php elseif (!$user_tickets): ?>
            <div class="alert alert-info">You don’t have any unused tickets for this lottery. <a href="<?= e(path_depth_prefix()) ?>play.php?lottery=<?= urlencode($selected['code']) ?>">Buy a ticket</a> to play.</div>
          <?php else: ?>
            <form method="post" class="row g-3" id="draw-form">
              <div class="col-12 col-md-8">
                <label class="form-label text-center w-100">Choose one of your tickets</label>
                <select class="form-select" name="ticket_id" required>
                  <option value="">-- select ticket --</option>
                  <?php foreach ($user_tickets as $t): ?>
                    <option value="<?= e($t['id']) ?>">#<?= e($t['id']) ?> • <?= e($t['numbers']) ?> • <?= e(date('M j, Y H:i', strtotime($t['created_at']))) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-12 text-center">
                <button class="btn btn-draw" type="submit"><i class="fa-solid fa-wand-magic-sparkles me-1"></i> Draw Now</button>
                <a class="btn btn-buy-more ms-2 mt-2" href="<?= e(path_depth_prefix()) ?>play.php?lottery=<?= urlencode($selected['code']) ?>">Buy another ticket</a>
              </div>
            </form>
          <?php endif; ?>

          <?php if ($drawn): ?>
            <hr>
            <div class="row g-3" id="draw-result">
              <div class="col-12">
                <div class="card card-stat p-3 h-100">
                  <div class="fw-semibold mb-2">Your Numbers</div>
                  <div><?php foreach ($user_nums as $n): $hit=in_array($n,$matches,true); ?><span class="badge <?= $hit?'text-bg-success':'text-bg-secondary' ?> me-1 mb-1"><?= e($n) ?></span><?php endforeach; ?></div>
                </div>
              </div>
              <div class="col-12">
                <div class="alert <?= count($matches) ? 'alert-success':'alert-warning' ?> mb-0">
                  You matched <strong><?= count($matches) ?></strong> <?= count($matches)===1?'number':'numbers' ?>.
                  <?php if (isset($selected['lucky_number'])): ?>
                    <br>Series lucky number for <strong><?= e($selected['code']) ?></strong> is <strong><?= e($selected['lucky_number']) ?></strong>.
                  <?php endif; ?>
                </div>
              </div>
            </div>
          <?php endif; ?>
        <?php endif; ?>
      </div>
      </div>
    </div>
  </div>
</div>

<?php if (!$selected && $_SERVER['REQUEST_METHOD'] === 'GET'): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const overlay = document.createElement('div');
  overlay.id = 'confettiOverlay';
  overlay.className = 'confetti-overlay';
  overlay.setAttribute('aria-hidden', 'true');
  document.body.appendChild(overlay);

  function launchConfetti() {
    const totalPieces = 150;
    for (let i = 0; i < totalPieces; i++) {
      const piece = document.createElement('span');
      piece.className = 'confetti-piece';
      piece.style.setProperty('--left', `${Math.random() * 100}%`);
      piece.style.setProperty('--delay', `${Math.random() * 2}s`);
      piece.style.setProperty('--duration', `${4 + Math.random() * 3}s`);
      piece.style.setProperty('--hue', Math.floor(Math.random() * 360));
      piece.style.setProperty('--distance', `${90 + Math.random() * 60}vh`);
      piece.style.setProperty('--drift', `${Math.random() * 40 - 20}px`);
      piece.style.setProperty('--startY', `${Math.random() * 120 - 20}vh`);
      overlay.appendChild(piece);
    }

    requestAnimationFrame(() => overlay.classList.add('is-active'));

    setTimeout(() => {
      overlay.classList.add('is-fading');
      setTimeout(() => overlay.remove(), 1000);
    }, 10000);
  }

  setTimeout(launchConfetti, 800);
});
</script>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
