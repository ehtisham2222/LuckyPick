// assets/js/script.js
(function(){
  // Validate play form unique numbers
  const playForm = document.getElementById('play-form');
  if (playForm) {
    playForm.addEventListener('submit', function(e){
      const inputs = Array.from(playForm.querySelectorAll('.number-input'));
      const values = inputs.map(i => i.value.trim()).filter(Boolean);
      const set = new Set(values);
      if (values.length !== inputs.length || set.size !== values.length) {
        e.preventDefault();
        alert('Please fill all numbers with unique values.');
      }
    });
  }

  // Auto-dismiss flash messages after 5s
  const flash = document.querySelector('.page-content .alert');
  if (flash && window.bootstrap && bootstrap.Alert) {
    setTimeout(()=>{
      try {
        const inst = bootstrap.Alert.getOrCreateInstance(flash);
        inst.close();
      } catch(e) { /* ignore */ }
    }, 5000);
  }

  // Split words for nicer text reveal
  const splitTargets = document.querySelectorAll('[data-animate="words"]');
  splitTargets.forEach(el => {
    const text = el.textContent.trim().replace(/\s+/g,' ');
    const parts = text.split(' ');
    const frag = document.createDocumentFragment();
    el.textContent = '';
    const wrap = document.createElement('span');
    wrap.className = 'split-words';
    parts.forEach((p, i) => {
      const span = document.createElement('span');
      span.className = 'word';
      span.style.setProperty('--i', i);
      span.textContent = p;
      wrap.appendChild(span);
      if (i !== parts.length - 1) wrap.appendChild(document.createTextNode(' '));
    });
    frag.appendChild(wrap);
    el.appendChild(frag);
  });

  // Reveal-on-scroll animations (without AOS)
  const reveals = document.querySelectorAll('.reveal');
  if (reveals.length) {
    if ('IntersectionObserver' in window) {
      document.documentElement.classList.add('has-reveal');
      const io = new IntersectionObserver((entries)=>{
        entries.forEach(en=>{ if (en.isIntersecting) { en.target.classList.add('show'); io.unobserve(en.target); } });
      }, {threshold: 0.15});
      reveals.forEach(el=>io.observe(el));
    } else {
      // No IO support – just show content; keep site usable
      reveals.forEach(el=>el.classList.add('show'));
    }
  }

  // Start Ken Burns zoom when the blog carousel is in view
  const kbCarousel = document.getElementById('lotteryCarousel');
  if (kbCarousel && 'IntersectionObserver' in window) {
    const kbIO = new IntersectionObserver((entries)=>{
      entries.forEach(en=>{
        if (en.isIntersecting) {
          kbCarousel.classList.add('kb-start');
          kbIO.unobserve(kbCarousel);
        }
      });
    }, {threshold: 0.25});
    kbIO.observe(kbCarousel);
  }

  // Lucky Draw: animate badges when results present
  if (document.body.classList.contains('page-lucky_draw')) {
    const statCards = document.querySelectorAll('.card-stat .badge');
    statCards.forEach((b,i)=> setTimeout(()=> b.classList.add('pop-in'), i*60));
    
    // Handle select dropdown on mobile to prevent overflow
    const luckySelects = document.querySelectorAll('.lucky-select-form .form-select, #draw-form select.form-select');
    luckySelects.forEach(select => {
      // Ensure select is properly sized
      select.style.maxWidth = '100%';
      select.style.width = '100%';
      select.style.boxSizing = 'border-box';
      
      // On focus/click, scroll into view and ensure it's visible
      select.addEventListener('focus', function() {
        // Small delay to ensure dropdown is opening
        setTimeout(() => {
          // Scroll the select into view if needed
          this.scrollIntoView({ behavior: 'smooth', block: 'center', inline: 'nearest' });
          
          // Ensure parent containers are visible
          let parent = this.parentElement;
          while (parent) {
            if (parent.classList.contains('lucky-select-card') || parent.classList.contains('lucky-panel-card')) {
              parent.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'nearest' });
              break;
            }
            parent = parent.parentElement;
          }
        }, 100);
      });
      
      // On change, ensure it stays in view
      select.addEventListener('change', function() {
        setTimeout(() => {
          this.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'nearest' });
        }, 50);
      });
    });
  }

  // Smooth scroll helper for any CTA using data-scroll-target
  document.querySelectorAll('[data-scroll-target]').forEach(btn => {
    const targetSelector = btn.getAttribute('data-scroll-target');
    const target = targetSelector ? document.querySelector(targetSelector) : null;
    if (!target) return;
    btn.addEventListener('click', () => {
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  // Press feedback for image cards
  document.querySelectorAll('[data-press]').forEach(el=>{
    const down = ()=> el.classList.add('pressed');
    const up = ()=> el.classList.remove('pressed');
    el.addEventListener('mousedown', down);
    el.addEventListener('touchstart', down, {passive:true});
    ['mouseup','mouseleave','touchend','touchcancel'].forEach(ev=> el.addEventListener(ev, up));
  });

})();
