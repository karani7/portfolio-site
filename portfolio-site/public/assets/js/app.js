document.addEventListener('DOMContentLoaded', ()=>{
  // Smooth scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(a=>{
    a.addEventListener('click', e=>{
      const href = a.getAttribute('href');
      if (href.startsWith('#')) {
        e.preventDefault();
        const el = document.querySelector(href);
        if (el) el.scrollIntoView({behavior:'smooth',block:'start'});
      }
    });
  });

  // AJAX contact form
  const form = document.getElementById('contactForm');
  const feedback = document.getElementById('formFeedback');
  if (form) {
    form.addEventListener('submit', async e=>{
      e.preventDefault();
      feedback.textContent = 'Sending…';
      const fd = new FormData(form);
      try {
        const res = await fetch(form.action, {method:'POST', body:fd, headers:{'X-Requested-With':'XMLHttpRequest'}});
        const json = await res.json();
        if (json.ok) {
          feedback.textContent = 'Message sent — thank you!';
          form.reset();
        } else {
          feedback.textContent = 'Error: ' + (json.error || 'Unknown');
        }
      } catch (err) {
        feedback.textContent = 'Network error';
      }
    });
  }
});