// Update year
document.getElementById('year').textContent = new Date().getFullYear();

// Theme toggle
document.getElementById('themeToggle').addEventListener('click', () => {
  document.documentElement.classList.toggle('light');
});

// Smooth scroll
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', e => {
    e.preventDefault();
    document.querySelector(a.getAttribute('href')).scrollIntoView({behavior: 'smooth'});
  });
});

// Contact form
const form = document.getElementById('contactForm');
form.addEventListener('submit', async e => {
  e.preventDefault();
  const status = document.getElementById('formStatus');
  status.textContent = "Sending...";
  const formData = new FormData(form);
  try {
    const res = await fetch('contact.php', { method:'POST', body: formData });
    const data = await res.json();
    status.textContent = data.success ? "✅ Sent!" : "❌ Failed: " + data.error;
    if (data.success) form.reset();
  } catch {
    status.textContent = "❌ Server error.";
  }
});
