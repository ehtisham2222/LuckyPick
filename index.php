<?php
require_once __DIR__ . '/includes/header.php';
?>
<style>
  /* Flip animation for lottery cards on scroll */
  .flip-on-scroll {
    transform-style: preserve-3d;
    backface-visibility: hidden;
    transform-origin: center center;
  }

  .flip-on-scroll.flip-animate {
    animation: flipCardOnScroll 0.8s ease-in-out;
    animation-iteration-count: 4; /* ~3.2 seconds total */
  }

  @keyframes flipCardOnScroll {
    0%   { transform: perspective(900px) rotateY(0deg); }
    20%  { transform: perspective(900px) rotateY(35deg); }
    50%  { transform: perspective(900px) rotateY(-35deg); }
    80%  { transform: perspective(900px) rotateY(15deg); }
    100% { transform: perspective(900px) rotateY(0deg); }
  }

  /* Lucky Draw style hover border for lottery cards */
  .lottery-card.media-card {
    border-radius: 1.5rem;
  }

  .lottery-card.media-card:hover {
    border-color: rgba(255,215,0,.9) !important;
    box-shadow: 0 24px 52px rgba(0,0,0,.85), 0 0 0 1px rgba(255,215,0,.45) !important;
  }

  /* Apply same bright gold hover border to "How It Works" cards */
  body.page-index .feature-card:hover {
    border-color: rgba(255,215,0,.9) !important;
    box-shadow: 0 24px 52px rgba(0,0,0,.85), 0 0 0 1px rgba(255,215,0,.45) !important;
  }

</style>
<?php
// Fetch lotteries
$lots = [];
$result = $mysqli->query('SELECT id, code, name, description, price, numbers_required, number_min, number_max FROM lotteries ORDER BY id ASC');
if ($result) {
    while ($row = $result->fetch_assoc()) { $lots[] = $row; }
    $result->free();
}
?>
<!-- Hero (full-bleed) -->
<div class="section-bleed">
  <section class="hero-modern my-0 reveal">
    <div class="container">
      <div class="row align-items-center gy-4 hero-grid">
        <div class="col-12 col-lg-6 text-lg-start text-center">
          <h1 class="hero-title mb-2 type-line" data-type-text="Play the Lottery Online with Official Tickets">Play the Lottery Online with Official Tickets</h1>
          <div class="type-wait">
            <a href="#lotteries" class="btn btn-hero">Play from $3</a>
          </div>
        </div>
        <div class="col-12 col-lg-6">
          <div class="hero-scene">
            <div class="hero-glow"></div>
            <div class="gift-box">
              <div class="gift-base"></div>
              <div class="gift-lid"></div>
              <div class="gift-ribbon"></div>
            </div>
            <span class="ball b-main" data-n="6"></span>
            <span class="ball b-left" data-n="3"></span>
            <span class="ball b-right" data-n="2"></span>
            <span class="coin-anim coin-float c1"></span>
            <span class="coin-anim coin-float c2"></span>
            <span class="dice-small d1"></span>
          </div>
        </div>
      </div>
    </div>
</section>
</div>

<!-- Lotteries -->
<section id="lotteries" class="py-4 reveal">
  <div class="text-center mb-4">
<h2 class="display-6 fw-bold text-white type-line" data-type-text="Choose Your Lottery" data-animate="words">Choose Your Lottery</h2>
  </div>
  <div class="row g-4">
    <?php if (empty($lots)): ?>
      <div class="col-12">
        <div class="alert alert-info">No lotteries available yet. Please import the database seed.</div>
      </div>
    <?php else: foreach ($lots as $i => $l): ?>
      <?php $demoImgs = ['L1.jpg','L2.jpg','L3.jpg']; $imgPath = e(path_depth_prefix()) . $demoImgs[$i % count($demoImgs)]; ?>
      <div class="col-12 col-sm-6 col-lg-4">
        <div class="card lottery-card media-card h-100 shadow-sm flip-on-scroll" data-press>
<div class="card-illustration">
            <img src="<?= $imgPath ?>" alt="<?= e($l['name']) ?>">
            <span class="badge-icon"><i class="fa-solid fa-clover"></i></span>
          </div>
          <div class="card-body d-flex flex-column">
<span class="price-badge price-gold top-right"><i class="fa-solid fa-dollar-sign me-1 gold-icon"></i><?= e(number_format((float)$l['price'], 2)) ?></span>
            <div class="d-flex align-items-center mb-2">
              <h5 class="card-title mb-0"><i class="fa-solid fa-clover me-2 gold-icon-sm"></i><?= e($l['name']) ?></h5>
            </div>
            <p class="card-text flex-grow-1"><?= e($l['description']) ?></p>
            <ul class="list-unstyled small mb-3">
              <li><strong>Code:</strong> <?= e($l['code']) ?></li>
              <li><strong>Pick:</strong> <?= e($l['numbers_required']) ?> numbers (<?= e($l['number_min']) ?>–<?= e($l['number_max']) ?>)</li>
            </ul>
            <a class="btn btn-glow fw-semibold mt-auto" href="<?= e(path_depth_prefix()) ?>checkout.php?lottery=<?= urlencode($l['code']) ?>"><i class="fa-solid fa-wand-magic-sparkles me-1"></i> Play Now</a>
          </div>
        </div>
      </div>
    <?php endforeach; endif; ?>
  </div>
</section>
<!-- Features -->
<section class="py-4 reveal">
  <div class="row g-3">
    <div class="col-12 col-md-4 reveal">
      <div class="feature-card h-100" data-press>
        <div class="d-flex align-items-center mb-2"><i class="fa-solid fa-magnifying-glass me-2"></i><strong>Easy Search</strong></div>
        <p class="text-muted mb-0">Browse lotteries by category, price, or odds and find your best fit.</p>
      </div>
    </div>
    <div class="col-12 col-md-4 reveal">
      <div class="feature-card h-100" data-press>
        <div class="d-flex align-items-center mb-2"><i class="fa-regular fa-clock me-2"></i><strong>Real‑Time Booking</strong></div>
        <p class="text-muted mb-0">Play instantly with live validation and smooth checkout.</p>
      </div>
    </div>
    <div class="col-12 col-md-4 reveal">
      <div class="feature-card h-100" data-press>
        <div class="d-flex align-items-center mb-2"><i class="fa-solid fa-shield-halved me-2"></i><strong>Secure & Safe</strong></div>
        <p class="text-muted mb-0">Your data is protected with modern security practices.</p>
      </div>
    </div>
  </div>
</section>
<!-- How it works -->
<section id="how-it-works" class="py-4 text-center reveal">
  <h2 class="display-6 fw-bold text-white mb-2" data-animate="words">How It Works</h2>
  <div class="row g-3 justify-content-center mt-2">
    <div class="col-12 col-sm-6 col-lg-3">
      <div class="how-card feature-card h-100 text-center" data-press>
        <div class="how-icon mb-2"><i class="fa-solid fa-ticket-simple"></i></div>
        <div class="fw-semibold">Choose a Lottery</div>
        <div class="small text-muted">Select a lottery series from the available options.</div>
      </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
      <div class="how-card feature-card h-100 text-center" data-press>
        <div class="how-icon mb-2"><i class="fa-solid fa-hashtag"></i></div>
        <div class="fw-semibold">Pick Your Numbers</div>
        <div class="small text-muted">Choose your numbers according to the game rules.</div>
      </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
      <div class="how-card feature-card h-100 text-center" data-press>
        <div class="how-icon mb-2"><i class="fa-solid fa-circle-check"></i></div>
        <div class="fw-semibold">Confirm & Play</div>
        <div class="small text-muted">Submit your entry and wait for the draw.</div>
      </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
      <div class="how-card feature-card h-100 text-center" data-press>
        <div class="how-icon mb-2"><i class="fa-solid fa-trophy"></i></div>
        <div class="fw-semibold">Check Results</div>
        <div class="small text-muted">View winners and claim your prize if you win!</div>
      </div>
    </div>
  </div>
</section>
<!-- About Us -->
<section id="about" class="about-modern reveal">
  <div class="container about-wrap">
    <div class="row align-items-center gy-4">
      <div class="col-12 col-lg-6">
        <h2 data-animate="words">About LuckyPick</h2>
        <p class="type-line" data-type-text="LuckyPick is a smart and secure lottery platform that lets you choose your numbers with ease and transparency.Our goal is to make online lottery participation fun, fair, and simple for everyone. With multiple series to choose from, players can pick combinations, track results, and enjoy exciting draws every week.">LuckyPick is a smart and secure lottery platform that lets you choose your numbers with ease and transparency.Our goal is to make online lottery participation fun, fair, and simple for everyone. With multiple series to choose from, players can pick combinations, track results, and enjoy exciting draws every week.</p>
      </div>
      <div class="col-12 col-lg-6">
<div class="about-media">
          <div class="lotto-logo" role="img" aria-label="Animated lottery logo">
            <div class="logo-glow"></div>
            <div class="logo-balls">
                           <span class="logo-ball b2" data-n="36"></span>
              <span class="logo-ball b3" data-n="12"></span>
            </div>
            <div class="logo-sign"><span class="logo-text">LOTTERY</span></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const typeLines = document.querySelectorAll('.type-line');
  if (!typeLines.length) return;
  const typeWriter = (el) => {
    if (!el || el.dataset.typeActive === '1') return;
    el.dataset.typeActive = '1';
    const text = el.dataset.typeText?.trim() || el.textContent.trim() || '';
    const speed = Number(el.dataset.typeSpeed ?? 38);
    const displayEl = document.createElement('span');
    el.innerHTML = '';
    el.appendChild(displayEl);
    el.classList.remove('typing-done');
    let index = 0;
    const write = () => {
      if (index <= text.length) {
        displayEl.textContent = text.slice(0, index);
        index += 1;
        setTimeout(write, speed);
      } else {
        displayEl.textContent = text;
        el.classList.add('typing-done');
      }
    };
    write();
  };
  const threshold = 0.45;
  const inView = (el) => {
    const rect = el.getBoundingClientRect();
    const viewHeight = window.innerHeight || document.documentElement.clientHeight;
    const topLimit = viewHeight * (1 - threshold);
    const bottomLimit = viewHeight * threshold * -1;
    return rect.top <= topLimit && rect.bottom >= bottomLimit;
  };
  let pending = [];
  let observer;
  if ('IntersectionObserver' in window) {
    observer = new IntersectionObserver((entries, obs) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          typeWriter(entry.target);
          obs.unobserve(entry.target);
        }
      });
    }, { threshold });
  }
  const watchManual = () => {
    pending = pending.filter(el => {
      if (inView(el)) {
        typeWriter(el);
        return false;
      }
      return true;
    });
    if (!pending.length) {
      window.removeEventListener('scroll', watchManual);
    }
  };
  typeLines.forEach(el => {
    const text = el.dataset.typeText?.trim() || el.textContent.trim();
    if (!text) return;
    el.dataset.typeText = text;
    if (inView(el)) {
      typeWriter(el);
    } else if (observer) {
      observer.observe(el);
    } else {
      pending.push(el);
    }
  });
  if (pending.length) {
    window.addEventListener('scroll', watchManual, { passive: true });
  }
});

// Flip animation for lottery cards when they scroll into view
document.addEventListener('DOMContentLoaded', () => {
  const flipCards = document.querySelectorAll('.flip-on-scroll');
  if (!flipCards.length) return;

  const durationMs = 3500; // run animation for ~3.5 seconds

  if ('IntersectionObserver' in window) {
    const flipObserver = new IntersectionObserver((entries, obs) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const el = entry.target;
          el.classList.add('flip-animate');
          setTimeout(() => {
            el.classList.remove('flip-animate');
          }, durationMs);
          obs.unobserve(el); // run only once per card
        }
      });
    }, { threshold: 0.3 });

    flipCards.forEach(card => flipObserver.observe(card));
  } else {
    // Fallback: trigger on first scroll into view check
    const inView = el => {
      const rect = el.getBoundingClientRect();
      const viewHeight = window.innerHeight || document.documentElement.clientHeight;
      return rect.top < viewHeight * 0.85 && rect.bottom > 0;
    };

    const pending = Array.from(flipCards);
    const onScroll = () => {
      for (let i = pending.length - 1; i >= 0; i--) {
        const el = pending[i];
        if (inView(el)) {
          el.classList.add('flip-animate');
          setTimeout(() => {
            el.classList.remove('flip-animate');
          }, durationMs);
          pending.splice(i, 1);
        }
      }
      if (!pending.length) {
        window.removeEventListener('scroll', onScroll);
      }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }
});
</script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
