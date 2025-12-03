
<?php
require_once __DIR__ . '/../includes/header.php';
require_login();
$user = current_user($mysqli);

// Fetch recent tickets
$tickets = [];
$stmt = $mysqli->prepare('SELECT t.id, t.numbers, t.created_at, l.name AS lottery_name, l.code AS lottery_code
                          FROM tickets t JOIN lotteries l ON t.lottery_id = l.id
                          WHERE t.user_id = ? ORDER BY t.created_at DESC LIMIT 20');
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) { $tickets[] = $row; }
$stmt->close();

// Fetch lotteries for quick actions
$lots = [];
$result = $mysqli->query('SELECT code, name, numbers_required, number_min, number_max FROM lotteries ORDER BY id ASC');
if ($result) { while ($r = $result->fetch_assoc()) $lots[] = $r; $result->free(); }
?>
<!-- Casino marquee section -->
<div class="row justify-content-center mt-4 mb-4 reveal">
  <div class="col-12 col-lg-10">
    <div class="casino-marquee">
      <div class="casino-player">Welcome to <span class="casino-player-name"><?= e($user['name'] ?: $user['email']) ?>'s</span></div>
      <div class="casino-circle">
        <span class="casino-circle-label">ONLINE</span>
      </div>
      <div class="casino-word">LUCKY PICK</div>
      <div class="casino-base">
        <div class="casino-slot">
          <span>7</span><span>7</span><span>7</span>
        </div>
        <div class="casino-roulette"></div>
        <span class="casino-chip chip-left"></span>
        <span class="casino-chip chip-right"></span>
        <span class="casino-card card-a"></span>
        <span class="casino-card card-k"></span>
      </div>
    </div>
  </div>
</div>
<div class="row g-4 dashboard-columns">
  <div class="col-12 col-xl-5 reveal">
    <div class="dash-hero d-flex flex-column flex-lg-row align-items-center justify-content-between">
      <div>
        <h2 class="h4 mb-1 glow-title" data-animate="words">Welcome, <?= e($user['name'] ?: $user['email']) ?>!</h2>
        <p class="mb-0">Play a lottery now or review your recent tickets.</p>
        <div class="mt-3 d-flex gap-2 flex-wrap">
          <?php if (!empty($lots)): $first = $lots[0]; ?>
            <a class="btn btn-light text-dark" href="<?= e(path_depth_prefix()) ?>play.php?lottery=<?= urlencode($first['code']) ?>"><i class="fa-solid fa-circle-play me-1"></i> Play Now</a>
          <?php endif; ?>
          <a class="btn btn-outline-light" href="<?= e(path_depth_prefix()) ?>blog.php#lotteries">Browse Lotteries</a>
        </div>
      </div>
      <div class="dash-scene">
        <span class="hb-ball ball-6" data-n="6"></span>
        <span class="hb-ball ball-3" data-n="3"></span>
        <span class="hb-ball ball-2" data-n="2"></span>
        <span class="hb-coin"></span>
        <span class="hb-gem"></span>
        <span class="hb-dice"></span>
        <!-- animated red dice rolling across -->
        <div class="dice-track">
          <div class="dice-anim">
            <span class="face f1"><span class="pip"></span></span>
            <span class="face f2"><span class="pip"></span><span class="pip"></span></span>
            <span class="face f3"><span class="pip"></span><span class="pip"></span><span class="pip"></span></span>
            <span class="face f4"><span class="pip"></span><span class="pip"></span><span class="pip"></span><span class="pip"></span></span>
            <span class="face f5"><span class="pip"></span><span class="pip"></span><span class="pip"></span><span class="pip"></span><span class="pip"></span></span>
            <span class="face f6"><span class="pip"></span><span class="pip"></span><span class="pip"></span><span class="pip"></span><span class="pip"></span><span class="pip"></span></span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-md-6 col-xl-3 reveal">
    <div class="card shadow-sm neon-card neon-panel column-card" data-press>
      <span class="card-core"></span>
      <div class="card-body neon-panel-body">
        <span class="orbit-ring ring-one"></span>
        <span class="orbit-ring ring-two"></span>
        <div class="lotto-orbit orbit-overlay" aria-hidden="true">
          <span class="orbit-card card-one"></span>
          <span class="orbit-card card-two"></span>
          <span class="orbit-ball" data-n="7"></span>
        </div>
        <h3 class="h6 mb-3 glow-title" data-animate="words">Quick Play</h3>
        <div class="d-flex flex-wrap gap-2">
          <?php foreach ($lots as $l): ?>
            <a class="btn btn-chip chip-animate" href="<?= e(path_depth_prefix()) ?>play.php?lottery=<?= urlencode($l['code']) ?>">
              <?= e($l['name']) ?>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-md-6 col-xl-4 reveal">
    <div class="card shadow-sm neon-card column-card" data-press>
      <span class="card-core"></span>
      <div class="card-body neon-panel-body">
        <span class="orbit-ring ring-three"></span>
        <div class="lotto-orbit orbit-overlay" aria-hidden="true">
          <span class="orbit-card card-one"></span>
          <span class="orbit-card card-two"></span>
          <span class="orbit-ball" data-n="3"></span>
        </div>
        <h3 class="h6 mb-3 glow-title" data-animate="words">Your Recent Tickets</h3>
        <?php if (!$tickets): ?>
          <p class="text-muted mb-0">No tickets yet. Start by playing a lottery.</p>
        <?php else: ?>
          <div class="tickets-scroll ticket-feed">
            <?php foreach ($tickets as $t): ?>
              <article class="ticket-card">
                <div>
                  <div class="ticket-title"><?= e($t['lottery_name']) ?> <span>(<?= e($t['lottery_code']) ?>)</span></div>
                  <div class="ticket-numbers">Numbers: <?= e($t['numbers']) ?></div>
                </div>
                <span class="ticket-date"><?= e(date('M j, Y H:i', strtotime($t['created_at']))) ?></span>
                <span class="ticket-spark"></span>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Stat pillars -->
<div class="row g-4 mt-2 stat-grid">
  <div class="col-12 col-md-4">
    <div class="card card-stat p-3 neon-card pillar-card" data-press>
      <span class="card-core"></span>
      <div class="stat-column text-center">
        <span class="stat-label">Total Tickets</span>
        <div class="stat-orbit mini" aria-hidden="true">
          <span class="orbit-card card-one"></span>
          <span class="orbit-ball" data-n="6"></span>
        </div>
        <div class="stat-value font-aurora"><?= e(count($tickets)) ?></div>
      </div>
    </div>
  </div>
  <div class="col-12 col-md-4">
    <div class="card card-stat p-3 neon-card pillar-card" data-press>
      <span class="card-core"></span>
      <div class="stat-column text-center">
        <span class="stat-label">Last Played</span>
        <div class="stat-orbit mini" aria-hidden="true">
          <span class="orbit-card card-two"></span>
          <span class="orbit-ball" data-n="3"></span>
        </div>
        <div class="stat-value font-aurora"><?= e($tickets ? date('M j, Y', strtotime($tickets[0]['created_at'])) : '—') ?></div>
      </div>
    </div>
  </div>
  <div class="col-12 col-md-4">
    <div class="card card-stat p-3 neon-card pillar-card" data-press>
      <span class="card-core"></span>
      <div class="stat-column text-center">
        <span class="stat-label">Lotteries Available</span>
        <div class="stat-orbit mini" aria-hidden="true">
          <span class="orbit-card card-one"></span>
          <span class="orbit-ball" data-n="2"></span>
        </div>
        <div class="stat-value font-aurora"><?= e(count($lots)) ?></div>
      </div>
    </div>
  </div>
</div>
<br/>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
