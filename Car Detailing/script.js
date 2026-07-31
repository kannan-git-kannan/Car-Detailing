// ShineX Car Care — interactions

// Mobile nav toggle
const navToggle = document.getElementById('navToggle');
const navMenu = document.getElementById('navMenu');
if (navToggle && navMenu) {
  navToggle.addEventListener('click', () => {
    const isOpen = navMenu.classList.toggle('open');
    navToggle.setAttribute('aria-expanded', String(isOpen));
  });
  navMenu.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', () => {
      navMenu.classList.remove('open');
      navToggle.setAttribute('aria-expanded', 'false');
    });
  });
}

// Scroll-triggered reveal
const revealEls = document.querySelectorAll('.reveal');
if ('IntersectionObserver' in window && revealEls.length) {
  const io = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        io.unobserve(entry.target);
      }
    });
  }, { threshold: 0.15 });
  revealEls.forEach(el => io.observe(el));
} else {
  revealEls.forEach(el => el.classList.add('is-visible'));
}

// Play the hero "shine sweep" once on load, then let hover handle it
window.addEventListener('load', () => {
  const heroCard = document.querySelector('.car-card.shine');
  if (!heroCard) return;
  setTimeout(() => {
    heroCard.classList.add('run');
    setTimeout(() => heroCard.classList.remove('run'), 1200);
  }, 500);
});

// Appointment form — basic client-side handling
const form = document.getElementById('apptForm');
const status = document.getElementById('formStatus');

if (form) {
  // Prevent picking a date in the past
  const dateInput = form.querySelector('#date');
  if (dateInput) {
    const today = new Date().toISOString().split('T')[0];
    dateInput.setAttribute('min', today);
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    status.textContent = 'Sending your request…';
    status.className = 'form-status';

    try {
      const res = await fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
      });

      if (res.ok) {
        status.textContent = 'Request sent — we\'ll confirm shortly.';
        status.className = 'form-status ok';
        form.reset();
      } else {
        throw new Error('Server responded with an error');
      }
    } catch (err) {
      status.textContent = 'Could not send right now — call us instead at +91 98765 43210.';
      status.className = 'form-status err';
    }
  });
}
