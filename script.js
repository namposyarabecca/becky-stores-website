// ===== ACCORDION =====
document.querySelectorAll('.accordion-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    const item = btn.closest('.accordion-item');
    const isOpen = item.classList.contains('open');
    document.querySelectorAll('.accordion-item').forEach(i => i.classList.remove('open'));
    if (!isOpen) item.classList.add('open');
  });
});

// ===== CONTACT FORM =====
const contactForm = document.getElementById('contactForm');
if (contactForm) {
  contactForm.addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = this.querySelector('.btn-pink');
    btn.textContent = 'Sending…'; btn.disabled = true;
    fetch('contact.php', { method: 'POST', body: new FormData(this) })
      .then(r => r.json()).then(d => {
        if (d.success) {
          this.style.display = 'none';
          const msg = document.getElementById('successMsg');
          if (msg) { msg.textContent = d.msg; msg.style.display = 'block'; }
        }
      }).catch(() => { btn.textContent = 'Send Message ✦'; btn.disabled = false; });
  });
}

// ===== REVIEW FORM =====
const reviewForm = document.getElementById('reviewForm');
if (reviewForm) {
  reviewForm.addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = this.querySelector('.btn-pink');
    btn.textContent = 'Submitting…'; btn.disabled = true;
    fetch('reviews.php', { method: 'POST', body: new FormData(this) })
      .then(r => r.json()).then(d => {
        if (d.success) {
          this.style.display = 'none';
          const msg = document.getElementById('reviewSuccess');
          if (msg) { msg.textContent = 'Thank you for your review! It will appear shortly. 💕'; msg.style.display = 'block'; }
        }
      }).catch(() => { btn.textContent = 'Submit Review ✦'; btn.disabled = false; });
  });
}

// ===== ORDER TRACKING FORM =====
const trackForm = document.getElementById('trackForm');
if (trackForm) {
  trackForm.addEventListener('submit', function(e) {
    e.preventDefault();
    const num = document.getElementById('orderNum').value.trim();
    if (num) {
      const panel = document.getElementById('statusPanel');
      if (panel) { panel.style.display = 'block'; panel.scrollIntoView({ behavior: 'smooth' }); }
    }
  });
}

// ===== AMBASSADOR FORM =====
const ambassadorForm = document.getElementById('ambassadorForm');
if (ambassadorForm) {
  ambassadorForm.addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = this.querySelector('.submit-btn');
    btn.textContent = 'Submitting…'; btn.disabled = true;
    fetch('ambassadors.php', { method: 'POST', body: new FormData(this) })
      .then(r => r.json())
      .then(data => {
        if (data.success) {
          this.style.display = 'none';
          const msg = document.getElementById('successMessage');
          if (msg) { msg.textContent = data.message; msg.style.display = 'block'; }
        }
      })
      .catch(() => {
        btn.textContent = 'Submit Application ✦';
        btn.disabled = false;
        alert('Something went wrong. Please try again.');
      });
  });
}
