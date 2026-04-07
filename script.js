/* Lady Lobster — JS */

// ── Nav: scroll state ─────────────────────────
const nav = document.getElementById('nav');
window.addEventListener('scroll', () => {
  nav.classList.toggle('scrolled', window.scrollY > 60);
}, { passive: true });

// ── Hamburger / mobile menu ───────────────────
const hamburger   = document.getElementById('hamburger');
const mobileMenu  = document.getElementById('mobileMenu');
const mobileLinks = document.querySelectorAll('.mobile-link');

hamburger.addEventListener('click', () => {
  const open = mobileMenu.classList.toggle('open');
  hamburger.setAttribute('aria-expanded', open);
  document.body.style.overflow = open ? 'hidden' : '';
});

mobileLinks.forEach(link => {
  link.addEventListener('click', () => {
    mobileMenu.classList.remove('open');
    hamburger.setAttribute('aria-expanded', false);
    document.body.style.overflow = '';
  });
});

// ── Hero particles ────────────────────────────
(function spawnParticles() {
  const container = document.getElementById('particles');
  if (!container) return;

  const COUNT = 28;
  for (let i = 0; i < COUNT; i++) {
    const p = document.createElement('div');
    p.className = 'particle';
    const x      = Math.random() * 100;
    const delay  = Math.random() * 12;
    const dur    = 8 + Math.random() * 10;
    const drift  = (Math.random() - 0.5) * 60;
    const size   = 1 + Math.random() * 2.5;

    Object.assign(p.style, {
      left:              `${x}%`,
      bottom:            `${Math.random() * 20}%`,
      width:             `${size}px`,
      height:            `${size}px`,
      animationDelay:    `${delay}s`,
      animationDuration: `${dur}s`,
      '--drift':         `${drift}px`,
    });
    container.appendChild(p);
  }
})();

// ── Scroll-reveal ─────────────────────────────
(function initReveal() {
  const targets = [
    '.story__grid > *',
    '.menu-card',
    '.atmos__quote',
    '.reserve__inner > *',
    '.location__grid > *',
    '.stat',
  ];

  const els = document.querySelectorAll(targets.join(', '));
  els.forEach(el => el.classList.add('reveal'));

  const obs = new IntersectionObserver((entries) => {
    entries.forEach((e, i) => {
      if (e.isIntersecting) {
        // Stagger siblings
        const siblings = [...e.target.parentElement.children].filter(c => c.classList.contains('reveal'));
        const idx      = siblings.indexOf(e.target);
        setTimeout(() => e.target.classList.add('visible'), idx * 80);
        obs.unobserve(e.target);
      }
    });
  }, { threshold: 0.12 });

  els.forEach(el => obs.observe(el));
})();

// ── Reservation form ──────────────────────────
document.getElementById('reserveForm').addEventListener('submit', function(e) {
  e.preventDefault();

  const btn = this.querySelector('button[type="submit"]');
  btn.textContent = 'Sending…';
  btn.disabled    = true;

  // Simulate network request
  setTimeout(() => {
    this.innerHTML = `
      <div class="form-success">
        <div class="form-success__icon">🦞</div>
        <h3>We've got you!</h3>
        <p>Your reservation request has been received.<br />
           We'll confirm your table within 2 hours via email.<br />
           See you on the beach.</p>
      </div>
    `;
  }, 1200);
});

// ── Set min date on date input ────────────────
const dateInput = document.getElementById('date');
if (dateInput) {
  const today = new Date().toISOString().split('T')[0];
  dateInput.setAttribute('min', today);
}

// ── Smooth active nav links ───────────────────
(function activeNav() {
  const sections = document.querySelectorAll('section[id]');
  const navLinks = document.querySelectorAll('.nav__links a[href^="#"]');

  const obs = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const id = entry.target.id;
        navLinks.forEach(link => {
          const active = link.getAttribute('href') === `#${id}`;
          link.style.color = active ? 'var(--white)' : '';
        });
      }
    });
  }, { threshold: 0.5 });

  sections.forEach(s => obs.observe(s));
})();

// ── Atmosphere grid: parallax tilt on hover ───
document.querySelectorAll('.atmos-cell').forEach(cell => {
  cell.addEventListener('mousemove', e => {
    const rect = cell.getBoundingClientRect();
    const x    = (e.clientX - rect.left) / rect.width  - 0.5;
    const y    = (e.clientY - rect.top)  / rect.height - 0.5;
    cell.style.transform = `scale(1.02) rotateY(${x * 5}deg) rotateX(${-y * 5}deg)`;
    cell.style.zIndex    = '2';
  });
  cell.addEventListener('mouseleave', () => {
    cell.style.transform = '';
    cell.style.zIndex    = '';
  });
});
