<?php
require_once __DIR__ . '/includes/header.php';
require_login();

$code = strtoupper(trim($_GET['lottery'] ?? ''));
$lottery = null;
if ($code !== '') {
    $stmt = $mysqli->prepare('SELECT id, code, name, description, price FROM lotteries WHERE code = ?');
    $stmt->bind_param('s', $code);
    $stmt->execute();
    $res = $stmt->get_result();
    $lottery = $res->fetch_assoc();
    $stmt->close();
}

if (!$lottery) {
    set_flash('warning', 'Select a lottery to continue.');
    redirect('index.php');
}

if (empty($_SESSION['checkout_csrf'])) {
    $_SESSION['checkout_csrf'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['checkout_csrf'];

$errors = [];

$prefillName = $user['name'] ?? '';

function lp_detect_card_brand(string $digits): string {
    if (preg_match('/^4[0-9]{12}(?:[0-9]{3})?$/', $digits)) return 'Visa';
    if (preg_match('/^(5[1-5][0-9]{14})$/', $digits)) return 'Mastercard';
    if (preg_match('/^3[47][0-9]{13}$/', $digits)) return 'American Express';
    if (preg_match('/^6(?:011|5[0-9]{2})[0-9]{12}$/', $digits)) return 'Discover';
    return 'Card';
}

function lp_luhn_valid(string $digits): bool {
    $sum = 0;
    $alt = false;
    for ($i = strlen($digits) - 1; $i >= 0; $i--) {
        $n = (int)$digits[$i];
        if ($alt) {
            $n *= 2;
            if ($n > 9) $n -= 9;
        }
        $sum += $n;
        $alt = !$alt;
    }
    return $sum % 10 === 0;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cardholder = trim($_POST['cardholder'] ?? '');
    $cardNumber = preg_replace('/\D+/', '', $_POST['card_number'] ?? '');
    $expMonth = (int)($_POST['exp_month'] ?? 0);
    $expYear = (int)($_POST['exp_year'] ?? 0);
    $cvv = preg_replace('/\D+/', '', $_POST['cvv'] ?? '');
    $address = trim($_POST['billing_address'] ?? '');
    $csrf = $_POST['csrf_token'] ?? '';

    if (!hash_equals($csrf_token, $csrf)) {
        $errors[] = 'Invalid session token. Please refresh and try again.';
    }

    if ($cardholder === '') {
        $errors[] = 'Cardholder name is required.';
    }
    if ($cardNumber === '' || strlen($cardNumber) < 13 || strlen($cardNumber) > 19 || !lp_luhn_valid($cardNumber)) {
        $errors[] = 'Enter a valid card number.';
    }
    if ($expMonth < 1 || $expMonth > 12) {
        $errors[] = 'Expiration month is invalid.';
    }
    $currentYear = (int)date('Y');
    $currentMonth = (int)date('n');
    if ($expYear < $currentYear || ($expYear === $currentYear && $expMonth < $currentMonth)) {
        $errors[] = 'Card is expired.';
    }
    if ($cvv === '' || strlen($cvv) < 3 || strlen($cvv) > 4) {
        $errors[] = 'CVV must be 3 or 4 digits.';
    }
    if ($address === '') {
        $errors[] = 'Billing address is required.';
    }

    if (!$errors) {
        $brand = lp_detect_card_brand($cardNumber);
        $last4 = substr($cardNumber, -4);
        $fingerprint = hash('sha256', $cardNumber . '|' . (int)$user['id']);
        $amount = (float)$lottery['price'];
        $status = 'paid';
        $paymentToken = bin2hex(random_bytes(32));
        $ip = $_SERVER['REMOTE_ADDR'] ?? null;

        $stmt = $mysqli->prepare('INSERT INTO card_payments (user_id, lottery_id, cardholder_name, billing_address, card_brand, card_last4, card_fingerprint, amount, status, payment_token, ip_address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param(
            'iisssssdsss',
            $user['id'],
            $lottery['id'],
            $cardholder,
            $address,
            $brand,
            $last4,
            $fingerprint,
            $amount,
            $status,
            $paymentToken,
            $ip
        );

        if ($stmt->execute()) {
            $stmt->close();
            unset($_SESSION['checkout_csrf']);
            redirect('play.php?lottery=' . urlencode($lottery['code']) . '&payment=' . urlencode($paymentToken));
        } else {
            $errors[] = 'Unable to process payment right now.';
            $stmt->close();
        }
    }
}
?>

<div class="row justify-content-center my-4 checkout-stage">
  <div class="col-12 col-lg-10">
    <div class="checkout-card shadow-lg">
      <div class="row g-0">
        <div class="col-12 col-lg-6 p-4 checkout-summary">
          <div class="summary-pill mb-3">
            <i class="fa-solid fa-wand-magic-sparkles me-2"></i>
            Lottery Overview
          </div>
          <div class="d-flex align-items-center mb-3 summary-header">
            <div class="checkout-icon me-3">
              <i class="fa-solid fa-ticket-simple"></i>
            </div>
            <div>
              <p class="text-uppercase text-muted small mb-1">Lottery</p>
              <h4 class="mb-0"><?= e($lottery['name']) ?></h4>
              <small class="text-muted"><?= e($lottery['description']) ?></small>
            </div>
          </div>
          <div class="summary-price-box">
            <div class="summary-price-box__left">
              <span class="text-muted small d-block"><i class="fa-solid fa-wallet me-1"></i>Amount Due</span>
              <div class="summary-amount">$<?= e(number_format((float)$lottery['price'], 2)) ?></div>
            </div>
            <div class="summary-code">
              <span class="text-muted small d-block"><i class="fa-solid fa-hashtag me-1"></i>Code</span>
              <div class="fw-semibold"><?= e($lottery['code']) ?></div>
            </div>
          </div>
          <div class="mt-4">
            <p class="small text-muted mb-2"><i class="fa-solid fa-shield-halved me-2"></i>Secure SSL checkout. Card numbers are tokenized and never stored in plain text.</p>
            <ul class="list-unstyled small text-muted mb-0 summary-list">
              <li class="mb-1"><i class="fa-solid fa-lock me-2 icon-gold"></i>Payment required before selecting numbers.</li>
              <li><i class="fa-solid fa-rotate me-2 icon-mint"></i>After success you'll jump to the ticket screen.</li>
            </ul>
          </div>
        </div>
        <div class="col-12 col-lg-6 p-4 checkout-form-wrap checkout-form-slide">
          <h5 class="mb-3 d-flex align-items-center gap-2">
            <i class="fa-solid fa-credit-card-front text-warning"></i>
            Pay Securely
          </h5>
          <?php if ($errors): ?>
            <div class="alert alert-danger">
              <ul class="mb-0">
                <?php foreach ($errors as $err): ?>
                  <li><?= e($err) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>
          <form method="post" class="row g-3 checkout-form-animate" novalidate autocomplete="off">
            <input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">
            <div class="col-12">
              <label class="form-label small">Cardholder Name</label>
              <div class="input-group input-group-lg">
                <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                <input type="text" name="cardholder" class="form-control" required value="<?= e($_POST['cardholder'] ?? $prefillName) ?>">
              </div>
            </div>
            <div class="col-12">
              <label class="form-label small">Card Type</label>
              <div class="input-group input-group-lg card-brand-select">
                <span class="input-group-text"><i class="fa-solid fa-clone"></i></span>
                <select name="card_brand_choice" class="form-select" required>
                  <option value="" disabled <?= empty($_POST['card_brand_choice']) ? 'selected' : '' ?>>Select card brand</option>
                  <option value="Visa" <?= (($_POST['card_brand_choice'] ?? '') === 'Visa') ? 'selected' : '' ?>>Visa</option>
                  <option value="Mastercard" <?= (($_POST['card_brand_choice'] ?? '') === 'Mastercard') ? 'selected' : '' ?>>Mastercard</option>
                  <option value="American Express" <?= (($_POST['card_brand_choice'] ?? '') === 'American Express') ? 'selected' : '' ?>>American Express</option>
                  <option value="Discover" <?= (($_POST['card_brand_choice'] ?? '') === 'Discover') ? 'selected' : '' ?>>Discover</option>
                </select>
              </div>
            </div>
            <div class="col-12">
              <label class="form-label small">Card Number</label>
              <div class="input-group input-group-lg">
                <span class="input-group-text"><i class="fa-solid fa-credit-card"></i></span>
                <input type="text" name="card_number" pattern="[0-9 ]*" inputmode="numeric" class="form-control" placeholder="xxxx xxxx xxxx xxxx" required value="<?= e($_POST['card_number'] ?? '') ?>">
                <span class="input-group-text brand-icons">
                  <i class="fa-brands fa-cc-visa"></i>
                  <i class="fa-brands fa-cc-mastercard"></i>
                  <i class="fa-brands fa-cc-amex"></i>
                  <i class="fa-brands fa-cc-discover d-none d-md-inline"></i>
                </span>
              </div>
            </div>
            <div class="col-6">
              <label class="form-label small">Exp. Month</label>
              <div class="input-group input-group-lg">
                <span class="input-group-text"><i class="fa-regular fa-calendar"></i></span>
                <input type="number" name="exp_month" min="1" max="12" class="form-control" required value="<?= e($_POST['exp_month'] ?? '') ?>">
              </div>
            </div>
            <div class="col-6">
              <label class="form-label small">Exp. Year</label>
              <div class="input-group input-group-lg">
                <span class="input-group-text"><i class="fa-regular fa-calendar-days"></i></span>
                <input type="number" name="exp_year" min="<?= e(date('Y')) ?>" class="form-control" required value="<?= e($_POST['exp_year'] ?? '') ?>">
              </div>
            </div>
            <div class="col-6">
              <label class="form-label small">CVV</label>
              <div class="input-group input-group-lg">
                <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                <input type="password" name="cvv" pattern="\d{3,4}" class="form-control" maxlength="4" required>
              </div>
            </div>
            <div class="col-6">
              <label class="form-label small">Billing Address</label>
              <div class="input-group input-group-lg">
                <span class="input-group-text"><i class="fa-solid fa-location-dot"></i></span>
                <input type="text" name="billing_address" class="form-control" required value="<?= e($_POST['billing_address'] ?? '') ?>">
              </div>
            </div>
            <div class="col-12 pt-2 text-center">
              <button type="submit" class="btn checkout-pay-btn">
                <i class="fa-solid fa-lock"></i>
                <span>Pay $<?= e(number_format((float)$lottery['price'], 2)) ?></span>
              </button>
              <a href="<?= e(path_depth_prefix()) ?>index.php" class="btn checkout-back-btn mt-3">
                <i class="fa-solid fa-arrow-left-long me-1"></i>
                Back to lotteries
              </a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

