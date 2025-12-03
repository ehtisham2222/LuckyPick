<?php
require_once __DIR__ . '/includes/header.php';
?>
<br/>
<br/>
<div class="row g-4">
  <!-- 1) Lottery definitions (centered) -->
  <div class="col-12 reveal mb-4 mb-lg-5">
    <div class="text-center">
      <h1 class="display-6 fw-bold mb-2" data-animate="words" style="color:#ffffff">Lotteries</h1>
      <p class="text-muted type-line" data-type-text="Different formats, one goal: match the numbers and win. Here are common types.">Different formats, one goal: match the numbers and win. Here are common types.</p>
      <br/>
      <!-- Animated horizontal definition strip -->
      <div class="def-strip">
        <a class="def-card curved def1 flex-fill text-center" data-press href="<?= e(path_depth_prefix()) ?>blog.php#lotteries">
          <div class="h4 mb-1"><i class="fa-solid fa-hashtag me-1"></i> 6/49</div>
          <p class="mb-0 small">Pick 6 numbers from 49. Match all 6 to win the jackpot.</p>
        </a>
        <a class="def-card curved def2 flex-fill text-center" data-press href="<?= e(path_depth_prefix()) ?>blog.php#lotteries">
          <div class="h4 mb-1"><i class="fa-solid fa-star me-1"></i> 5 + Bonus</div>
          <p class="mb-0 small">Pick 5 main numbers plus a bonus (Powerball/Star) number.</p>
        </a>
        <a class="def-card curved def3 flex-fill text-center" data-press href="<?= e(path_depth_prefix()) ?>blog.php#lotteries">
          <div class="h4 mb-1"><i class="fa-regular fa-calendar me-1"></i> Daily</div>
          <p class="mb-0 small">Smaller pools and more frequent draws, often lower jackpots.</p>
        </a>
        <a class="def-card curved def4 flex-fill text-center" data-press href="<?= e(path_depth_prefix()) ?>blog.php#lotteries">
          <div class="h4 mb-1"><i class="fa-solid fa-ticket me-1"></i> Raffles</div>
          <p class="mb-0 small">Fixed tickets with pre-printed numbers; winning codes are drawn.</p>
        </a>
      </div>
    </div>
  </div>
  <!-- 2) Lottery carousel (small) -->
  <div class="col-12 reveal my-4 my-lg-5">
    <div id="lotteryCarousel" class="carousel slide carousel-fade blog-carousel carousel-wrap carousel-lg carousel-wide carousel-center" data-bs-ride="carousel" data-bs-interval="5000" data-bs-pause="hover">
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#lotteryCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#lotteryCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#lotteryCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
      </div>
      <div class="carousel-inner">
        <div class="carousel-item active position-relative">
          <img src="<?= e(path_depth_prefix()) ?>m1.jpg" class="d-block w-100" alt="Lottery image 1">
          <div class="overlay"></div>
          <div class="carousel-caption text-center"></div>
        </div>
        <div class="carousel-item position-relative">
          <img src="<?= e(path_depth_prefix()) ?>m3.jpg" class="d-block w-100" alt="Lottery image 2">
          <div class="overlay"></div>
          <div class="carousel-caption text-center"></div>
        </div>
        <div class="carousel-item position-relative">
          <img src="<?= e(path_depth_prefix()) ?>m2.jpg" class="d-block w-100" alt="Lottery image 3">
          <div class="overlay"></div>
          <div class="carousel-caption text-center"></div>
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#lotteryCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#lotteryCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
  </div>
  <br/>
  <br/>
  <!-- 3) Arcade-style mini games -->
  <div class="col-12 mt-4 mt-lg-5">
    <div class="text-center reveal">
      <h2 class="display-6 fw-bold mb-2 text-white" data-animate="words">Our Games</h2>
    
    </div>
  </div>

  <div class="row g-4 arcade-grid">
    <div class="col-12 col-lg-4 reveal">
      <article class="arcade-card wheel-card" data-press>
        <div class="arcade-thumb thumb-wheel">
          <span class="thumb-icon"><i class="fa-solid fa-circle-notch fa-spin"></i></span>
        </div>
        <div class="arcade-body">
          <h3 class="h5 mb-1 text-white text-center">Wheel Spin Jackpot</h3>
          <p class="small mb-3 text-center">Give the neon wheel a whirl, tap stop, and land on a random multiplier.</p>
          <button class="btn btn-chip arcade-btn" data-game-trigger="wheel"><i class="fa-solid fa-play me-1"></i> Play Now</button>
        </div>
      </article>
    </div>
    <div class="col-12 col-lg-4 reveal">
      <article class="arcade-card dice-card" data-press>
        <div class="arcade-thumb thumb-dice">
          <span class="thumb-icon"><i class="fa-solid fa-dice"></i></span>
        </div>
        <div class="arcade-body">
          <h3 class="h5 mb-1 text-white text-center">Lucky Dice Duel</h3>
          <p class="small mb-2 text-center">Roll a glowing red die. You get 3 moves – hit 2, 3, 5 or 6 to unlock rewards.</p>
          <button class="btn btn-chip arcade-btn" data-game-trigger="dice"><i class="fa-solid fa-dice-six me-1"></i> Roll Dice</button>
        </div>
      </article>
    </div>
    <div class="col-12 col-lg-4 reveal">
      <article class="arcade-card chest-card" data-press>
        <div class="arcade-thumb thumb-chest">
          <span class="thumb-icon"><i class="fa-solid fa-gift"></i></span>
        </div>
        <div class="arcade-body">
  
          <h3 class="h5 mb-1 text-white text-center">Mystery Pick</h3>
          <p class="small mb-2 text-center">Tap to open a glowing chest and reveal a random instant prize.</p>
          <button class="btn btn-chip arcade-btn" data-game-trigger="mystery"><i class="fa-solid fa-gift me-1"></i> Reveal Prize</button>
        </div>
      </article>
    </div>
  </div>
</div>

<!-- Wheel spin overlay -->
<div class="wheel-overlay" id="wheelOverlay" hidden>
  <div class="wheel-modal" role="dialog" aria-live="polite">
    <button class="btn btn-close btn-close-white wheel-close" type="button" aria-label="Close wheel mini game"></button>
    <div class="wheel-stage">
      <div class="wheel-shadow"></div>
      <div class="wheel-pointer"></div>
      <div class="wheel-spinner" id="wheelSpinner">
        <div class="wheel-core"></div>
        <ul class="wheel-values" id="wheelValues"></ul>
      </div>
      <div class="wheel-countdown" id="wheelCountdown" hidden>
        <svg class="countdown-ring" viewBox="0 0 120 120" aria-hidden="true">
          <circle class="countdown-track" cx="60" cy="60" r="54"></circle>
          <circle class="countdown-progress" id="wheelCountdownCircle" cx="60" cy="60" r="54"></circle>
        </svg>
        <div class="countdown-value" id="wheelCountdownValue">10</div>
      </div>
    </div>
    <div class="wheel-controls">
      <div class="wheel-result" id="wheelResult">Hit spin to begin!</div>
      <div class="btn-group gap-2">
        <button class="btn btn-light text-dark" id="wheelSpinBtn"><i class="fa-solid fa-rotate me-1"></i> Spin</button>
        <button class="btn btn-danger" id="wheelStopBtn" disabled><i class="fa-solid fa-stop me-1"></i> Stop</button>
      </div>
    </div>
  </div>
</div>

<!-- Dice duel overlay -->
<div class="dice-overlay" id="diceOverlay" hidden>
  <div class="dice-modal" role="dialog" aria-live="polite">
    <button class="btn btn-close btn-close-white dice-close" type="button" aria-label="Close dice mini game"></button>
    <div class="dice-stage">
      <div class="dice-trail"></div>
      <div class="dice-box">
        <div class="dice" id="diceCube" data-face="">
          <span class="pip pip-1"></span>
          <span class="pip pip-2"></span>
          <span class="pip pip-3"></span>
          <span class="pip pip-4"></span>
          <span class="pip pip-5"></span>
          <span class="pip pip-6"></span>
          <span class="pip pip-7"></span>
        </div>
        <div class="dice-glow"></div>
      </div>
    </div>
    <div class="dice-status">
      <div class="status-item">
        <span class="label">Moves left</span>
        <strong id="diceMoves">3</strong>
      </div>
      <div class="status-item">
        <span class="label">Lucky streak</span>
        <strong id="diceStreak">0</strong>
      </div>
    </div>
    <div class="dice-value" id="diceValue">Tap roll to duel.</div>
    <div class="dice-reward" id="diceReward">
      <p class="reward-title">No roll yet…</p>
      <p class="reward-detail">You have 3 moves. Rewards trigger on 2, 3, 5 and 6.</p>
    </div>
    <div class="dice-legend">
      <div class="dice-legend-row"><span class="face">2</span><span>Lucky Pair – small boost.</span></div>
      <div class="dice-legend-row"><span class="face">3</span><span>Triple Charm – extra bonus.</span></div>
      <div class="dice-legend-row"><span class="face">5</span><span>High Five – premium reward.</span></div>
      <div class="dice-legend-row"><span class="face">6</span><span>Jackpot Six – top reward!</span></div>
    </div>
    <div class="dice-celebrate" id="diceCelebrate" hidden>
      <i class="fa-solid fa-fire"></i>
      <div class="celebrate-copy">
        <h5>Lucky burst!</h5>
        <p>Glow trails ignite when you win.</p>
      </div>
    </div>
    <button class="btn btn-chip dice-roll-btn" id="diceRollBtn"><i class="fa-solid fa-dice"></i> Roll Now</button>
    <div class="dice-confetti-layer" id="diceConfetti"></div>
  </div>
</div>

<!-- Mystery pick overlay -->
<div class="mystery-overlay" id="mysteryOverlay" hidden>
  <div class="mystery-modal" role="dialog" aria-live="polite">
    <button class="btn btn-close btn-close-white mystery-close" type="button" aria-label="Close mystery game"></button>
    <div class="mystery-header text-center">
      <span class="mystery-pill">3 moves • 2 hidden gifts</span>
      <h3 class="h4 text-white mb-2">Vault Reveal Challenge</h3>
      <p class="small text-muted mb-0">Choose any three vaults. Two contain shimmering rewards, the rest are decoys.</p>
    </div>
    <div class="mystery-status">
      <div class="status-item">
        <span class="label">Moves left</span>
        <strong id="mysteryMoves">3</strong>
      </div>
      <div class="status-item">
        <span class="label">Gifts found</span>
        <strong id="mysteryFound">0</strong>
      </div>
    </div>
    <div class="mystery-grid" id="mysteryGrid">
      <button class="mystery-box" type="button" data-index="0">
        <span class="mystery-box-lid"></span>
        <span class="mystery-box-body"><i class="fa-solid fa-gift"></i></span>
        <small>Vault 1</small>
      </button>
      <button class="mystery-box" type="button" data-index="1">
        <span class="mystery-box-lid"></span>
        <span class="mystery-box-body"><i class="fa-solid fa-gift"></i></span>
        <small>Vault 2</small>
      </button>
      <button class="mystery-box" type="button" data-index="2">
        <span class="mystery-box-lid"></span>
        <span class="mystery-box-body"><i class="fa-solid fa-gift"></i></span>
        <small>Vault 3</small>
      </button>
      <button class="mystery-box" type="button" data-index="3">
        <span class="mystery-box-lid"></span>
        <span class="mystery-box-body"><i class="fa-solid fa-gift"></i></span>
        <small>Vault 4</small>
      </button>
      <button class="mystery-box" type="button" data-index="4">
        <span class="mystery-box-lid"></span>
        <span class="mystery-box-body"><i class="fa-solid fa-gift"></i></span>
        <small>Vault 5</small>
      </button>
      <button class="mystery-box" type="button" data-index="5">
        <span class="mystery-box-lid"></span>
        <span class="mystery-box-body"><i class="fa-solid fa-gift"></i></span>
        <small>Vault 6</small>
      </button>
    </div>
    <div class="mystery-message" id="mysteryMessage">Tap a vault to begin your hunt.</div>
    <div class="mystery-celebrate" id="mysteryCelebrate" hidden>
      <div class="celebrate-icon">
        <i class="fa-solid fa-wand-magic-sparkles"></i>
      </div>
      <div class="celebrate-text">
        <h4>Streak of Luck!</h4>
        <p>Magical rewards unlocked.</p>
      </div>
    </div>
    <div class="mystery-actions">
      <button class="btn btn-outline-light mystery-reset" type="button"><i class="fa-solid fa-rotate me-1"></i> Play Again</button>
    </div>
    <div class="mystery-confetti-layer" id="mysteryConfetti"></div>
  </div>
</div>
<script>
(function(){
  const wheelOverlay = document.getElementById('wheelOverlay');
  const wheelSpinner = document.getElementById('wheelSpinner');
  const wheelResult = document.getElementById('wheelResult');
  const spinBtn = document.getElementById('wheelSpinBtn');
  const stopBtn = document.getElementById('wheelStopBtn');
  const wheelCloseBtn = document.querySelector('.wheel-close');
  const countdownWrap = document.getElementById('wheelCountdown');
  const countdownValue = document.getElementById('wheelCountdownValue');
  const countdownCircle = document.getElementById('wheelCountdownCircle');
  const wheelValues = document.getElementById('wheelValues');
  const prizePool = [
    { label: '$2', message: 'Congrats! You won $2.', color: '#ffc857' },
    { label: '$5', message: 'Nice! $5 bonus credited.', color: '#ff6f91' },
    { label: '$10', message: 'Great spin! $10 reward unlocked.', color: '#a855f7' },
    { label: '$20', message: '$20 jackpot! Enjoy the boost.', color: '#4c46f5' },
    { label: '$50', message: 'Massive! $50 prize secured.', color: '#17a2c4' },
    { label: 'Free Spin', message: 'Free Spin unlocked – go again!', color: '#27c07d' }
  ];
  const segment = 360 / prizePool.length;
  // Pointer is visually at the top of the wheel, which corresponds to 270deg
  // in CSS conic-gradient coordinates (0deg = right, 90 = bottom, 180 = left, 270 = top).
  const pointerAngle = 270;
  const diceOverlay = document.getElementById('diceOverlay');
  const diceCloseBtn = document.querySelector('.dice-close');
  const diceRollBtn = document.getElementById('diceRollBtn');
  const diceCube = document.getElementById('diceCube');
  const diceValue = document.getElementById('diceValue');
  const diceReward = document.getElementById('diceReward');
  const diceMovesEl = document.getElementById('diceMoves');
  const diceStreakEl = document.getElementById('diceStreak');
  const diceCelebration = document.getElementById('diceCelebrate');
  const diceCelebrateIcon = diceCelebration?.querySelector('i');
  const diceCelebrateTitle = diceCelebration?.querySelector('h5');
  const diceCelebrateDetail = diceCelebration?.querySelector('p');
  const diceConfettiLayer = document.getElementById('diceConfetti');
  const typeLines = document.querySelectorAll('.type-line');
  // Simple dice rewards: 2, 3, 5 and 6 grant prizes; 1 and 4 have no reward.
  const diceRewards = {
    2: { title: 'Lucky Pair', detail: 'Small bonus unlocked.', icon: '🎁' },
    3: { title: 'Triple Charm', detail: 'Extra bonus awarded.', icon: '✨' },
    5: { title: 'High Five', detail: 'Premium reward triggered.', icon: '🚀' },
    6: { title: 'Jackpot Six', detail: 'Top reward – huge boost!', icon: '💎' }
  };
  const mysteryOverlay = document.getElementById('mysteryOverlay');
  const mysteryModal = mysteryOverlay?.querySelector('.mystery-modal');
  const mysteryCloseBtn = document.querySelector('.mystery-close');
  const mysteryGrid = document.getElementById('mysteryGrid');
  const mysteryBoxes = Array.from(mysteryGrid?.querySelectorAll('.mystery-box') ?? []);
  const mysteryMovesEl = document.getElementById('mysteryMoves');
  const mysteryFoundEl = document.getElementById('mysteryFound');
  const mysteryMessageEl = document.getElementById('mysteryMessage');
  const mysteryResetBtn = document.querySelector('.mystery-reset');
  const mysteryConfettiLayer = document.getElementById('mysteryConfetti');
  const celebrationBanner = document.getElementById('mysteryCelebrate');
  const celebrationTitle = celebrationBanner?.querySelector('h4');
  const celebrationDetail = celebrationBanner?.querySelector('p');
  const confettiPalette = ['#ff4d6d','#ff9f1c','#ffe066','#3ddad7','#c77dff','#f72585'];
  const TOTAL_MOVES = 3;
  const TOTAL_GIFTS = 2;
  const DICE_TOTAL_MOVES = 3;
  let mysteryGiftSlots = new Set();
  let mysteryMovesLeft = TOTAL_MOVES;
  let mysteryGiftsFound = 0;
  let mysteryFinished = false;
  let diceMovesLeft = DICE_TOTAL_MOVES;
  let diceStreak = 0;
  let diceCelebrateTimer = null;
  let spinning = false;
  let currentRotation = 0;
  let countdownTimer = null;
  const circumference = 2 * Math.PI * 54;

  const renderValues = () => {
    if (!wheelValues) return;
    wheelValues.innerHTML = '';
    prizePool.forEach((prize, index) => {
      const li = document.createElement('li');
      li.className = 'wheel-value';
      li.dataset.gift = prize.label;
      const rotation = (index * segment) + segment / 2;
      li.style.setProperty('--value-rotation', `${rotation}deg`);
      li.style.setProperty('--value-color', prize.color);
      li.innerHTML = `<span>${prize.label}</span>`;
      wheelValues.appendChild(li);
    });
  };

  // Full-page confetti burst used when wheel rewards are granted
  const spawnPageConfetti = (duration = 4000) => {
    const overlay = document.createElement('div');
    overlay.className = 'confetti-overlay';
    overlay.setAttribute('aria-hidden', 'true');
    document.body.appendChild(overlay);

    const totalPieces = 160;
    for (let i = 0; i < totalPieces; i++) {
      const piece = document.createElement('span');
      piece.className = 'confetti-piece';
      piece.style.setProperty('--left', `${Math.random() * 100}%`);
      piece.style.setProperty('--delay', `${Math.random() * 1.5}s`);
      piece.style.setProperty('--duration', `${3 + Math.random() * 2.5}s`);
      piece.style.setProperty('--hue', Math.floor(Math.random() * 360));
      piece.style.setProperty('--distance', `${80 + Math.random() * 50}vh`);
      piece.style.setProperty('--drift', `${Math.random() * 40 - 20}px`);
      piece.style.setProperty('--startY', `${Math.random() * 40 - 20}vh`);
      overlay.appendChild(piece);
    }

    requestAnimationFrame(() => overlay.classList.add('is-active'));

    setTimeout(() => {
      overlay.classList.add('is-fading');
      setTimeout(() => overlay.remove(), 1000);
    }, duration);
  };

  const highlightGift = (label) => {
    wheelValues?.querySelectorAll('.wheel-value').forEach(item => {
      item.classList.toggle('active', item.dataset.gift === label);
    });
  };

  const setWheelGradient = () => {
    if (!wheelSpinner) return;
    const stops = prizePool.map((prize, index) => {
      const start = index * segment;
      const end = start + segment;
      return `${prize.color} ${start}deg ${end}deg`;
    }).join(', ');
    wheelSpinner.style.setProperty('--wheel-gradient', stops);
  };

  const normalizeAngle = (angle) => {
    const mod = angle % 360;
    return mod < 0 ? mod + 360 : mod;
  };

  const resetCountdown = () => {
    clearInterval(countdownTimer ?? 0);
    countdownTimer = null;
    if (countdownWrap) countdownWrap.hidden = true;
    if (countdownValue) countdownValue.textContent = '';
    if (countdownCircle) {
      countdownCircle.style.strokeDasharray = `${circumference}`;
      countdownCircle.style.strokeDashoffset = `${circumference}`;
      countdownCircle.style.transform = 'rotate(-90deg) scaleX(-1)';
    }
  };

  const stopSpin = () => {
    if (!spinning) return;
    spinning = false;
    wheelSpinner.classList.remove('wheel-loop');

    // Choose the prize index once and base both rotation AND reward on it,
    // so the pointer and message always match.
    const index = Math.floor(Math.random() * prizePool.length);
    const desiredAngle = normalizeAngle(pointerAngle - (index * segment + segment / 2));
    const currentNormalized = normalizeAngle(currentRotation);
    let delta = currentNormalized - desiredAngle;
    if (delta < 0) delta += 360;
    // Extra spins must be a whole number of full turns (multiples of 360)
    // so that the final angle lands exactly on the desired prize.
    const baseTurns = 2; // at least 2 full spins
    const extraTurns = Math.floor(Math.random() * 3); // +0..2 extra spins
    const extraSpins = 360 * (baseTurns + extraTurns);
    const spinAmount = extraSpins + delta;

    currentRotation -= spinAmount;
    wheelSpinner.style.setProperty('--wheel-rotation', `${currentRotation}deg`);
    wheelSpinner.classList.add('wheel-set');

    // Determine the landed prize purely from the final wheel angle
    const finalAngle = normalizeAngle(currentRotation);
    const pointerDiff = normalizeAngle(pointerAngle - finalAngle);
    const landedIndex = Math.floor(pointerDiff / segment) % prizePool.length;
    const selected = prizePool[landedIndex];

    wheelResult.textContent = selected.message;
    highlightGift(selected.label);

    // Trigger a short full-page confetti burst when the reward is revealed
    spawnPageConfetti(4000);

    stopBtn.disabled = true;
    setTimeout(() => { spinBtn.disabled = false; }, 800);
    resetCountdown();
  };

  const startCountdown = (seconds = 10) => {
    if (!countdownWrap || !countdownValue || !countdownCircle) return;
    countdownWrap.hidden = false;
    countdownValue.textContent = seconds;
    const step = circumference / seconds;
    let remaining = seconds;
    countdownCircle.style.strokeDasharray = `${circumference}`;
    countdownCircle.style.strokeDashoffset = `${circumference}`;
    countdownCircle.style.transform = 'rotate(-90deg) scaleX(-1)';
    clearInterval(countdownTimer ?? 0);
    countdownTimer = setInterval(() => {
      remaining -= 1;
      countdownValue.textContent = Math.max(remaining, 0);
      countdownCircle.style.strokeDashoffset = `${circumference - (seconds - remaining) * step}`;
      if (remaining <= 0) {
        clearInterval(countdownTimer);
        countdownTimer = null;
        countdownValue.textContent = '0';
        if (spinning) stopSpin();
      }
    }, 1000);
  };

  renderValues();
  setWheelGradient();
  const openDice = () => {
    diceOverlay.hidden = false;
    resetDiceGame();
    setDiceMessage('Tap roll to begin. You have 3 moves.', 'fa-hand-pointer');
    diceReward.querySelector('.reward-title').textContent = 'No roll yet…';
    diceReward.querySelector('.reward-detail').textContent = 'Rewards trigger on 2, 3, 5 and 6.';
    diceCube.classList.remove('dice-rolling');
    diceCube.dataset.face = '';
    diceRollBtn.disabled = false;
  };

  const closeDice = () => {
    diceOverlay.hidden = true;
    diceCube.classList.remove('dice-rolling');
  };

  const rollDice = () => {
    if (!diceCube || !diceRollBtn) return;
    if (diceMovesLeft <= 0) {
      setDiceMessage('All moves used. Close and reopen to refresh.', 'fa-hourglass-end');
      return;
    }
    diceRollBtn.disabled = true;
    diceCube.classList.remove('dice-rolling');
    diceCube.dataset.face = '';
    // trigger reflow so animation restarts consistently
    void diceCube.offsetWidth;
    diceCube.classList.add('dice-rolling');
    setDiceMessage('Dice rolling…', 'fa-dice');
    setTimeout(() => {
      diceCube.classList.remove('dice-rolling');
      const roll = Math.ceil(Math.random() * 6);
      diceCube.dataset.face = roll;
      diceMovesLeft -= 1;

      const reward = diceRewards[roll];
      if (reward) {
        diceReward.querySelector('.reward-title').textContent = `${reward.icon} ${reward.title}`;
        diceReward.querySelector('.reward-detail').textContent = reward.detail;
        setDiceMessage(`You rolled ${roll}!`, 'fa-face-grin-stars');
        diceStreak += 1;
        triggerDiceCelebration('fa-fire-flame-curved', 'Nice Win!', `You unlocked ${reward.title}.`);
        // Local dice confetti inside the modal
        spawnDiceConfetti();
        // Full-page confetti burst, same style as wheel spin game
        spawnPageConfetti(4000);
      } else {
        diceReward.querySelector('.reward-title').textContent = 'No reward this time';
        diceReward.querySelector('.reward-detail').textContent = 'Roll again while you still have moves.';
        setDiceMessage(`You rolled ${roll}.`, 'fa-face-meh');
        diceStreak = 0;
        hideDiceCelebration();
      }

      updateDiceStatus();
      if (diceMovesLeft <= 0) {
        setDiceMessage('No moves left. Close the game to play again.', 'fa-wand-magic-sparkles');
        diceRollBtn.disabled = true;
      } else {
        setTimeout(() => { diceRollBtn.disabled = false; }, 600);
      }
    }, 1200);
  };

  const setDiceMessage = (text, icon) => {
    if (!diceValue) return;
    diceValue.innerHTML = icon ? `<i class="fa-solid ${icon} me-1 fa-beat"></i>${text}` : text;
  };

  const updateDiceStatus = () => {
    if (diceMovesEl) diceMovesEl.textContent = diceMovesLeft;
    if (diceStreakEl) diceStreakEl.textContent = diceStreak;
  };

  const resetDiceGame = () => {
    diceMovesLeft = DICE_TOTAL_MOVES;
    diceStreak = 0;
    updateDiceStatus();
    hideDiceCelebration();
    diceRollBtn.disabled = false;
  };

  const hideDiceCelebration = () => {
    if (!diceCelebration) return;
    diceCelebration.hidden = true;
    diceCelebration.classList.remove('show');
    if (diceCelebrateTimer) {
      clearTimeout(diceCelebrateTimer);
      diceCelebrateTimer = null;
    }
  };

  const triggerDiceCelebration = (icon, title, detail) => {
    if (!diceCelebration) return;
    if (diceCelebrateIcon) {
      diceCelebrateIcon.className = `fa-solid ${icon} fa-bounce`;
    }
    if (diceCelebrateTitle) diceCelebrateTitle.textContent = title;
    if (diceCelebrateDetail) diceCelebrateDetail.textContent = detail;
    diceCelebration.hidden = false;
    diceCelebration.classList.add('show');
    if (diceCelebrateTimer) clearTimeout(diceCelebrateTimer);
    diceCelebrateTimer = setTimeout(() => {
      hideDiceCelebration();
    }, 2200);
  };

  const spawnDiceConfetti = () => {
    if (!diceConfettiLayer) return;
    const burst = document.createElement('span');
    burst.className = 'dice-confetti-burst';
    for (let i = 0; i < 16; i++) {
      const shard = document.createElement('i');
      shard.style.setProperty('--dice-confetti-x', `${(Math.random() * 260) - 130}px`);
      shard.style.setProperty('--dice-confetti-delay', `${Math.random() * 0.25}s`);
      shard.style.background = confettiPalette[i % confettiPalette.length];
      burst.appendChild(shard);
    }
    diceConfettiLayer.appendChild(burst);
    setTimeout(() => burst.remove(), 1400);
  };

  const typeWriter = (el) => {
    if (!el || el.dataset.typeActive === '1') return;
    el.dataset.typeActive = '1';
    const text = el.dataset.typeText?.trim() || el.textContent.trim() || '';
    const speed = Number(el.dataset.typeSpeed ?? 35);
    el.textContent = '';
    el.classList.remove('typing-done');
    let index = 0;
    const write = () => {
      if (index <= text.length) {
        el.textContent = text.slice(0, index);
        index += 1;
        setTimeout(write, speed);
      } else {
        el.textContent = text;
        el.classList.add('typing-done');
      }
    };
    write();
  };

  if (typeLines.length) {
    const typeObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          typeWriter(entry.target);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });
    typeLines.forEach(el => {
      const text = el.dataset.typeText?.trim() || el.textContent.trim();
      if (text) {
        el.dataset.typeText = text;
        typeObserver.observe(el);
      }
    });
  }

  const randomizeGifts = () => {
    const total = mysteryBoxes.length;
    const required = Math.min(TOTAL_GIFTS, total);
    const slots = new Set();
    if (!total) return slots;
    while (slots.size < required) {
      slots.add(Math.floor(Math.random() * total));
    }
    return slots;
  };

  const updateMysteryStatus = () => {
    if (mysteryMovesEl) mysteryMovesEl.textContent = mysteryMovesLeft;
    if (mysteryFoundEl) mysteryFoundEl.textContent = mysteryGiftsFound;
  };

  const setMysteryMessage = (text, icon) => {
    if (!mysteryMessageEl) return;
    if (icon) {
      mysteryMessageEl.innerHTML = `<i class="fa-solid ${icon} me-1"></i>${text}`;
    } else {
      mysteryMessageEl.textContent = text;
    }
  };

  const spawnConfetti = () => {
    if (!mysteryConfettiLayer) return;
    const burst = document.createElement('div');
    burst.className = 'confetti-burst';
    for (let i = 0; i < 12; i++) {
      const piece = document.createElement('span');
      piece.style.setProperty('--confetti-x', `${(Math.random() * 140) - 70}px`);
      piece.style.setProperty('--confetti-delay', `${Math.random() * 0.2}s`);
      piece.style.background = confettiPalette[i % confettiPalette.length];
      piece.style.opacity = `${0.7 + Math.random() * 0.3}`;
      burst.appendChild(piece);
    }
    mysteryConfettiLayer.appendChild(burst);
    setTimeout(() => burst.remove(), 1500);
  };

  const spawnSparkles = (target) => {
    if (!target) return;
    const stream = document.createElement('div');
    stream.className = 'sparkle-trail';
    for (let i = 0; i < 10; i++) {
      const sparkle = document.createElement('span');
      sparkle.style.setProperty('--sparkle-x', `${(Math.random() * 50) - 25}px`);
      sparkle.style.setProperty('--sparkle-delay', `${Math.random() * 0.3}s`);
      stream.appendChild(sparkle);
    }
    target.appendChild(stream);
    setTimeout(() => stream.remove(), 1200);
  };

  const showCelebration = (title, detail, duration = 1800) => {
    if (!celebrationBanner) return;
    celebrationTitle && (celebrationTitle.textContent = title);
    celebrationDetail && (celebrationDetail.textContent = detail);
    celebrationBanner.hidden = false;
    celebrationBanner.classList.add('show');
    setTimeout(() => {
      celebrationBanner?.classList.remove('show');
    }, duration);
    setTimeout(() => {
      celebrationBanner && (celebrationBanner.hidden = true);
    }, duration + 250);
  };

  const finishMysteryGame = (won) => {
    mysteryFinished = true;
    mysteryBoxes.forEach(box => {
      box.disabled = true;
      if (!box.classList.contains('revealed')) {
        const boxIndex = Number(box.dataset.index ?? -1);
        if (mysteryGiftSlots.has(boxIndex)) {
          box.classList.add('revealed', 'gift', 'hint');
        }
      }
    });
    if (won) {
      setMysteryMessage('Incredible! You uncovered every gift.', 'fa-wand-magic-sparkles');
      mysteryModal?.classList.add('is-winning');
      // Local confetti inside mystery modal
      spawnConfetti();
      // Full-page confetti burst, same style as wheel and dice games
      spawnPageConfetti(4000);
      showCelebration('Grand Sorcery!', 'Every vault erupted with treasure.');
    } else if (mysteryGiftsFound > 0) {
      setMysteryMessage('Nice find! Hidden vaults reset when you play again.', 'fa-star-half-stroke');
    } else {
      setMysteryMessage('Better luck next time. The vaults are reshuffled.', 'fa-face-grimace');
    }
  };

  const handleMysteryPick = (box) => {
    if (!box || mysteryFinished || mysteryMovesLeft <= 0 || box.classList.contains('revealed')) return;
    const index = Number(box.dataset.index ?? -1);
    if (index < 0) return;
    mysteryMovesLeft -= 1;
    box.classList.add('revealed');
    box.disabled = true;
    if (mysteryGiftSlots.has(index)) {
      box.classList.add('gift');
      mysteryGiftsFound += 1;
      setMysteryMessage('Jackpot! Keep revealing to find every prize.', 'fa-gem');
      spawnSparkles(box);
      // Local confetti around the opened vault
      spawnConfetti();
      // Full-page confetti burst on each vault reward
      spawnPageConfetti(4000);
      showCelebration('Vault Reward!', 'Glittering tokens unlocked.');
      if (mysteryGiftsFound >= TOTAL_GIFTS) {
        finishMysteryGame(true);
      }
    } else {
      box.classList.add('empty');
      setMysteryMessage('Empty vault. Two glittering prizes remain somewhere...', 'fa-circle-minus');
    }
    updateMysteryStatus();
    if (!mysteryFinished && mysteryMovesLeft <= 0) {
      finishMysteryGame(mysteryGiftsFound >= TOTAL_GIFTS);
    }
  };

  const resetMysteryGame = () => {
    mysteryGiftSlots = randomizeGifts();
    mysteryMovesLeft = TOTAL_MOVES;
    mysteryGiftsFound = 0;
    mysteryFinished = false;
    mysteryModal?.classList.remove('is-winning');
    setMysteryMessage('Choose any vault to begin your hunt.', 'fa-hand-pointer');
    mysteryBoxes.forEach(box => {
      box.disabled = false;
      box.classList.remove('revealed', 'gift', 'empty', 'hint');
    });
    mysteryConfettiLayer?.replaceChildren();
    if (celebrationBanner) {
      celebrationBanner.hidden = true;
      celebrationBanner.classList.remove('show');
    }
    updateMysteryStatus();
  };

  const openMystery = () => {
    if (!mysteryOverlay) return;
    resetMysteryGame();
    mysteryOverlay.hidden = false;
  };

  const closeMystery = () => {
    if (!mysteryOverlay) return;
    mysteryOverlay.hidden = true;
  };

  const openWheel = () => {
    wheelOverlay.hidden = false;
    wheelResult.textContent = 'Hit spin to begin!';
    spinBtn.disabled = false;
    stopBtn.disabled = true;
    wheelSpinner.classList.remove('wheel-loop');
    highlightGift(null);
    resetCountdown();
  };
  const closeWheel = () => {
    wheelOverlay.hidden = true;
    wheelSpinner.classList.remove('wheel-loop');
    highlightGift(null);
    resetCountdown();
  };

  document.querySelectorAll('[data-game-trigger]').forEach(btn => {
    btn.addEventListener('click', () => {
      const type = btn.dataset.gameTrigger;
      if (type === 'wheel') {
        openWheel();
      } else if (type === 'dice') {
        openDice();
      } else if (type === 'mystery') {
        openMystery();
      }
    });
  });

  spinBtn?.addEventListener('click', () => {
    wheelSpinner.classList.add('wheel-loop');
    spinBtn.disabled = true;
    stopBtn.disabled = false;
    wheelResult.textContent = 'Wheel spinning... gifts are lighting up!';
    spinning = true;
    startCountdown(10);
  });

  stopBtn?.addEventListener('click', stopSpin);

  wheelCloseBtn?.addEventListener('click', closeWheel);
  wheelOverlay?.addEventListener('click', (evt) => {
    if (evt.target === wheelOverlay) closeWheel();
  });
  diceCloseBtn?.addEventListener('click', closeDice);
  diceOverlay?.addEventListener('click', (evt) => {
    if (evt.target === diceOverlay) closeDice();
  });
  diceRollBtn?.addEventListener('click', rollDice);
  mysteryBoxes.forEach(box => box.addEventListener('click', () => handleMysteryPick(box)));
  mysteryResetBtn?.addEventListener('click', resetMysteryGame);
  mysteryCloseBtn?.addEventListener('click', closeMystery);
  mysteryOverlay?.addEventListener('click', (evt) => {
    if (evt.target === mysteryOverlay) closeMystery();
  });
})();
</script>
<br/>
<br/>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
