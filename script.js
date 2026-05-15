/* Lady Lobster — script.js (Enhanced Luxury Edition) */

// ── Nav: scroll state ──────────────────────────────────────
const nav = document.getElementById('nav');
window.addEventListener('scroll', () => {
  nav.classList.toggle('scrolled', window.scrollY > 60);
}, { passive: true });

// ── Mobile menu ────────────────────────────────────────────
const hamburger  = document.getElementById('hamburger');
const mobileMenu = document.getElementById('mobileMenu');
const menuClose  = document.getElementById('menuClose');

function openMenu() {
  mobileMenu.classList.add('open');
  mobileMenu.setAttribute('aria-hidden', 'false');
  hamburger.setAttribute('aria-expanded', 'true');
  document.body.style.overflow = 'hidden';
}
function closeMenu() {
  mobileMenu.classList.remove('open');
  mobileMenu.setAttribute('aria-hidden', 'true');
  hamburger.setAttribute('aria-expanded', 'false');
  document.body.style.overflow = '';
}

hamburger.addEventListener('click', openMenu);
menuClose.addEventListener('click', closeMenu);
document.querySelectorAll('.mobile-link').forEach(link => {
  link.addEventListener('click', closeMenu);
});

// ── Menu tabs ──────────────────────────────────────────────
document.querySelectorAll('.tab-btn').forEach(btn => {
  btn.addEventListener('click', function () {
    const target = this.dataset.tab;

    document.querySelectorAll('.tab-btn').forEach(b => {
      b.classList.remove('tab-btn--active');
      b.setAttribute('aria-selected', 'false');
    });
    document.querySelectorAll('.menu__panel').forEach(p => {
      p.classList.add('menu__panel--hidden');
    });

    this.classList.add('tab-btn--active');
    this.setAttribute('aria-selected', 'true');
    const panel = document.getElementById('tab-' + target);
    if (panel) panel.classList.remove('menu__panel--hidden');
  });
});

// ── Date input: populate time slots per day ────────────────
const datumInput  = document.getElementById('datum');
const tijdstipSel = document.getElementById('tijdstip');

// Set minimum date to today
(function setMinDate() {
  if (!datumInput) return;
  const today = new Date().toISOString().split('T')[0];
  datumInput.setAttribute('min', today);
})();

function getLastHour(dayOfWeek) {
  // 0 = Sun, 5 = Fri, 6 = Sat
  return (dayOfWeek === 0 || dayOfWeek >= 5) ? 23 : 22;
}

function populateTimeSlots(dateStr) {
  tijdstipSel.innerHTML = '<option value="">Kies een tijdstip</option>';
  if (!dateStr) return;

  const date     = new Date(dateStr + 'T12:00:00');
  const lastHour = getLastHour(date.getDay());

  for (let h = 9; h <= lastHour; h++) {
    const label = h.toString().padStart(2, '0') + ':00';
    const opt   = document.createElement('option');
    opt.value       = label;
    opt.textContent = label;
    tijdstipSel.appendChild(opt);
  }
}

if (datumInput) {
  datumInput.addEventListener('change', e => populateTimeSlots(e.target.value));
}

// ── Reservation form ───────────────────────────────────────
const reserveerForm = document.getElementById('reserveerForm');
if (reserveerForm) {
  reserveerForm.addEventListener('submit', function (e) {
    e.preventDefault();

    const btn = this.querySelector('#submitBtn');
    btn.textContent = 'Moment…';
    btn.disabled    = true;

    setTimeout(() => {
      this.innerHTML = `
        <div class="form-success">
          <span class="form-success__icon">🦞</span>
          <h3>We hebben u!</h3>
          <p>Uw reserveringsaanvraag is ontvangen.<br />
             Wij bevestigen uw tafel binnen 2 uur per e-mail.<br />
             Tot dan — we zien u op het strand.</p>
        </div>
      `;
    }, 1100);
  });
}

// ── Newsletter form ────────────────────────────────────────
const newsletterForm = document.getElementById('newsletterForm');
if (newsletterForm) {
  newsletterForm.addEventListener('submit', function (e) {
    e.preventDefault();
    const btn = this.querySelector('button[type="submit"]');
    btn.textContent = 'Moment…';
    btn.disabled = true;

    setTimeout(() => {
      this.innerHTML = `
        <p class="newsletter-success">Bedankt! U ontvangt binnenkort updates van ons. 🦞</p>
      `;
    }, 900);
  });
}

// ── Scroll reveal ──────────────────────────────────────────
(function initReveal() {
  const selectors = [
    '.verhaal__grid > *',
    '.menu-card',
    '.sfeer__quote',
    '.reserveer__inner > *',
    '.locatie__grid > *',
    '.stat',
    '.footer__grid > *',
    '.chef__inner > *',
    '.pd-card',
    '.pd__cta',
    '.review-card',
    '.press-bar__logos',
    '.newsletter__inner > *',
  ];

  const els = document.querySelectorAll(selectors.join(', '));
  els.forEach(el => el.classList.add('reveal'));

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      const siblings = [...entry.target.parentElement.children]
        .filter(c => c.classList.contains('reveal'));
      const idx = siblings.indexOf(entry.target);
      setTimeout(() => entry.target.classList.add('visible'), idx * 75);
      observer.unobserve(entry.target);
    });
  }, { threshold: 0.1 });

  els.forEach(el => observer.observe(el));
})();

// ── Active nav link tracking ───────────────────────────────
(function initActiveNav() {
  const sections = document.querySelectorAll('section[id]');
  const navLinks = document.querySelectorAll('.nav__links a[href^="#"]');

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const id = entry.target.id;
        navLinks.forEach(link => {
          const isActive = link.getAttribute('href') === `#${id}`;
          link.style.color = isActive ? 'var(--cream)' : '';
        });
      }
    });
  }, { threshold: 0.45 });

  sections.forEach(s => observer.observe(s));
})();

// ── Atmosphere cells: 3D tilt on hover ────────────────────
document.querySelectorAll('.sfeer-cel').forEach(cel => {
  cel.addEventListener('mousemove', e => {
    const rect = cel.getBoundingClientRect();
    const x    = (e.clientX - rect.left) / rect.width  - 0.5;
    const y    = (e.clientY - rect.top)  / rect.height - 0.5;
    cel.style.transform = `scale(1.02) rotateY(${x * 6}deg) rotateX(${-y * 6}deg)`;
    cel.style.zIndex    = '2';
  });
  cel.addEventListener('mouseleave', () => {
    cel.style.transform = '';
    cel.style.zIndex    = '';
  });
});

// ── Private dining cards: subtle parallax glow on hover ───
document.querySelectorAll('.pd-card').forEach(card => {
  card.addEventListener('mousemove', e => {
    const rect = card.getBoundingClientRect();
    const x = ((e.clientX - rect.left) / rect.width)  * 100;
    const y = ((e.clientY - rect.top)  / rect.height) * 100;
    card.style.setProperty('--glow-x', `${x}%`);
    card.style.setProperty('--glow-y', `${y}%`);
  });
  card.addEventListener('mouseleave', () => {
    card.style.removeProperty('--glow-x');
    card.style.removeProperty('--glow-y');
  });
});

// ── Smooth anchor scroll offset for fixed nav ─────────────
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    const targetId = this.getAttribute('href').slice(1);
    if (!targetId) return;
    const target = document.getElementById(targetId);
    if (!target) return;
    e.preventDefault();
    const navHeight = nav ? nav.offsetHeight : 0;
    const top = target.getBoundingClientRect().top + window.scrollY - navHeight - 8;
    window.scrollTo({ top, behavior: 'smooth' });
  });
});
