<?php
require_once __DIR__ . '/includes/header.php';
require_login();

$code = strtoupper(trim($_GET['lottery'] ?? ''));
$lottery = null;
if ($code !== '') {
    $stmt = $mysqli->prepare('SELECT id, code, name, description, price, numbers_required, number_min, number_max FROM lotteries WHERE code = ?');
    $stmt->bind_param('s', $code);
    $stmt->execute();
    $res = $stmt->get_result();
    $lottery = $res->fetch_assoc();
    $stmt->close();
}

// Special styling flag for X, Y, Z series lotteries
$is_series_xyz = $lottery && in_array($lottery['code'], ['X5','Y6','Z3'], true);

if (!$lottery) {
    set_flash('warning', 'Select a lottery to play.');
    redirect('index.php');
}

$paymentToken = trim($_POST['payment_token'] ?? $_GET['payment'] ?? '');
$payment = null;
if ($paymentToken !== '') {
    $stmt = $mysqli->prepare('SELECT id, user_id, lottery_id, status, consumed_at FROM card_payments WHERE payment_token = ? LIMIT 1');
    $stmt->bind_param('s', $paymentToken);
    $stmt->execute();
    $res = $stmt->get_result();
    $payment = $res->fetch_assoc() ?: null;
    $stmt->close();
}

if (
    !$payment ||
    (int)$payment['user_id'] !== (int)$_SESSION['user_id'] ||
    (int)$payment['lottery_id'] !== (int)$lottery['id'] ||
    $payment['status'] !== 'paid' ||
    !empty($payment['consumed_at'])
) {
    set_flash('danger', 'Please complete payment before selecting numbers.');
    redirect('checkout.php?lottery=' . urlencode($lottery['code']));
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nums = [];
    for ($i = 1; $i <= (int)$lottery['numbers_required']; $i++) {
        $val = isset($_POST['n'.$i]) ? (int)$_POST['n'.$i] : null;
        $nums[] = $val;
    }
    // Validate
    $min = (int)$lottery['number_min'];
    $max = (int)$lottery['number_max'];
    foreach ($nums as $idx => $n) {
        if ($n === null || $n < $min || $n > $max) {
            $errors[] = "Number ".($idx+1)." must be between $min and $max";
        }
    }
    // Ensure uniqueness
    if (count(array_unique($nums)) !== count($nums)) {
        $errors[] = 'Numbers must be unique';
    }

    if (!$errors) {
        sort($nums, SORT_NUMERIC);
        $csv = implode('-', $nums);
        $stmt = $mysqli->prepare('INSERT INTO tickets (user_id, lottery_id, card_payment_id, numbers) VALUES (?, ?, ?, ?)');
        $uid = (int)$_SESSION['user_id'];
        $lid = (int)$lottery['id'];
        $paymentId = (int)$payment['id'];
        $stmt->bind_param('iiis', $uid, $lid, $paymentId, $csv);
        if ($stmt->execute()) {
            $stmt->close();
            $update = $mysqli->prepare('UPDATE card_payments SET consumed_at = NOW() WHERE id = ?');
            $update->bind_param('i', $paymentId);
            $update->execute();
            $update->close();
            set_flash('success', 'Ticket purchased! Good luck.');
            redirect('user/dashboard.php');
        } else {
            $errors[] = 'Failed to save your ticket. Please try again.';
            $stmt->close();
        }
    }
}
?>
<div class="row justify-content-center my-4">
  <div class="col-12 d-flex justify-content-center">
    <div class="lucky-panel-card lucky-panel-card--wide">
      <div class="lucky-panel-card__header lucky-panel-card__header--center">
        <div class="lucky-play-heading text-center">
          <div class="lucky-play-heading__icon">
            <i class="fa-solid fa-dice-five"></i>
          </div>
          <p class="lucky-panel-card__eyebrow  mb-1 text-uppercase" data-text="PLAY">PLAY</p>
          <h2 class="h5 mb-0 lucky-panel-card__headline">
            <i class="fa-solid fa-circle-play me-2"></i>
            Play: <?= e($lottery['name']) ?> (<?= e($lottery['code']) ?>)
          </h2>
        </div>
      </div>
      <div class="lucky-panel-card__body">
        <p class="text-muted"><?= e($lottery['description']) ?></p>
        <?php if ($errors): ?>
          <div class="alert alert-danger">
            <ul class="mb-0"> <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?> </ul>
          </div>
        <?php endif; ?>
        <form method="post" class="row g-3" id="play-form" novalidate>
          <input type="hidden" name="payment_token" value="<?= e($paymentToken) ?>">
          <?php $req = (int)$lottery['numbers_required']; ?>
          <?php if ($req === 6): ?>
            <?php for ($i=1; $i <= 4; $i++): ?>
              <div class="col-6 col-sm-4 col-md-3">
                <label class="form-label small">Number <?= $i ?></label>
                <input type="number" class="form-control number-input" name="n<?= $i ?>" min="<?= e($lottery['number_min']) ?>" max="<?= e($lottery['number_max']) ?>" required>
              </div>
            <?php endfor; ?>
            <!-- Center Number 5 and 6 on the second row -->
            <div class="col-12 d-flex justify-content-center gap-3 flex-wrap">
              <?php for ($i=5; $i <= 6; $i++): ?>
                <div class="col-6 col-sm-4 col-md-3" style="max-width: 220px;">
                  <label class="form-label small">Number <?= $i ?></label>
                  <input type="number" class="form-control number-input" name="n<?= $i ?>" min="<?= e($lottery['number_min']) ?>" max="<?= e($lottery['number_max']) ?>" required>
                </div>
              <?php endfor; ?>
            </div>
          <?php elseif ($req === 5): ?>
            <?php for ($i=1; $i <= 4; $i++): ?>
              <div class="col-6 col-sm-4 col-md-3">
                <label class="form-label small">Number <?= $i ?></label>
                <input type="number" class="form-control number-input" name="n<?= $i ?>" min="<?= e($lottery['number_min']) ?>" max="<?= e($lottery['number_max']) ?>" required>
              </div>
            <?php endfor; ?>
            <!-- Center Number 5 on the second row for 5-pick lotteries -->
            <div class="col-12 d-flex justify-content-center mt-2">
              <div class="col-6 col-sm-4 col-md-3" style="max-width: 220px;">
                <label class="form-label small">Number 5</label>
                <input type="number" class="form-control number-input" name="n5" min="<?= e($lottery['number_min']) ?>" max="<?= e($lottery['number_max']) ?>" required>
              </div>
            </div>
          <?php elseif ($req === 3): ?>
            <!-- Center three inputs for 3-pick lotteries -->
            <div class="col-12 d-flex justify-content-center gap-3 flex-wrap">
              <?php for ($i=1; $i <= 3; $i++): ?>
                <div class="col-6 col-sm-4 col-md-3" style="max-width: 220px;">
                  <label class="form-label small">Number <?= $i ?></label>
                  <input type="number" class="form-control number-input" name="n<?= $i ?>" min="<?= e($lottery['number_min']) ?>" max="<?= e($lottery['number_max']) ?>" required>
                </div>
              <?php endfor; ?>
            </div>
          <?php else: ?>
            <?php for ($i=1; $i <= $req; $i++): ?>
              <div class="col-6 col-sm-4 col-md-3">
                <label class="form-label small">Number <?= $i ?></label>
                <input type="number" class="form-control number-input" name="n<?= $i ?>" min="<?= e($lottery['number_min']) ?>" max="<?= e($lottery['number_max']) ?>" required>
              </div>
            <?php endfor; ?>
          <?php endif; ?>
          <div class="col-12 text-center">
            <button class="btn btn-brand <?= $is_series_xyz ? 'lotto-cta-btn' : '' ?>" type="submit">
              <i class="fa-solid fa-circle-play me-1"></i> Play
            </button>
            <a class="btn <?= $is_series_xyz ? 'btn-lotto-ghost' : 'btn-outline-secondary' ?> ms-2" href="<?= e(path_depth_prefix()) ?>index.php">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>


<?php require_once __DIR__ . '/includes/footer.php'; ?>
