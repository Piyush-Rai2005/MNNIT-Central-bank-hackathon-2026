/* =============================================
   MNNIT Hackathon 2026 — main.js
   ============================================= */

/* ---------- Navbar scroll effect ---------- */
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
  navbar.classList.toggle('scrolled', window.scrollY > 40);
});

/* ---------- Hamburger toggle ---------- */
const hamburger = document.getElementById('hamburger');
const navLinks = document.getElementById('nav-links');
if (hamburger) {
  hamburger.addEventListener('click', () => {
    navLinks.classList.toggle('open');
    hamburger.classList.toggle('active');
  });
}
document.querySelectorAll('.nav-link').forEach(link => {
  link.addEventListener('click', () => {
    navLinks.classList.remove('open');
    hamburger.classList.remove('active');
  });
});

/* ---------- Scroll-reveal observer ---------- */
const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      e.target.classList.add('revealed');
      revealObserver.unobserve(e.target);
    }
  });
}, { threshold: 0.08 });

document.querySelectorAll(
  '.card, .prize-card, .timeline-item, .team-card, .highlight-item, .contact-item, .stat-item'
).forEach(el => {
  el.classList.add('reveal-hidden');
  revealObserver.observe(el);
});

/* ---------- Staggered children ---------- */
document.querySelectorAll('.cards-grid, .prizes-grid, .team-grid, .highlights-grid').forEach(grid => {
  Array.from(grid.children).forEach((child, i) => {
    child.style.transitionDelay = `${i * 80}ms`;
  });
});

/* ---------- Countdown Timer ---------- */
function initCountdown() {
  const countdownEl = document.getElementById('countdown');
  if (!countdownEl) return;

  const target = new Date('2026-07-25T09:00:00');

  function pad(n) { return String(n).padStart(2, '0'); }

  function tick() {
    const now = new Date();
    const diff = target - now;

    if (diff <= 0) {
      countdownEl.innerHTML = '<span class="event-live">🎉 Event is LIVE!</span>';
      return;
    }

    const days = Math.floor(diff / 864e5);
    const hours = Math.floor((diff % 864e5) / 36e5);
    const minutes = Math.floor((diff % 36e5) / 6e4);
    const seconds = Math.floor((diff % 6e4) / 1e3);

    countdownEl.querySelector('#cd-days').textContent = pad(days);
    countdownEl.querySelector('#cd-hours').textContent = pad(hours);
    countdownEl.querySelector('#cd-minutes').textContent = pad(minutes);
    countdownEl.querySelector('#cd-seconds').textContent = pad(seconds);
  }

  tick();
  setInterval(tick, 1000);
}
initCountdown();

/* ---------- Active nav on scroll (home page) ---------- */
const sections = document.querySelectorAll('section[id]');
if (sections.length > 0) {
  const navObserver = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
        const link = document.querySelector(`.nav-link[href*="${e.target.id}"]`);
        if (link) link.classList.add('active');
      }
    });
  }, { rootMargin: '-40% 0px -50% 0px' });
  sections.forEach(s => navObserver.observe(s));
}
