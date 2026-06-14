const API = (window.APP_CONFIG && window.APP_CONFIG.API_BASE) ? window.APP_CONFIG.API_BASE : '/api';

// Назва апки з config.js
const titleEl = document.getElementById('app-title');
if (titleEl && window.APP_CONFIG && window.APP_CONFIG.APP_NAME) {
  titleEl.textContent = window.APP_CONFIG.APP_NAME;
}
if (window.APP_CONFIG && window.APP_CONFIG.APP_NAME) {
  document.title = window.APP_CONFIG.APP_NAME;
}

fetch(`${API}/jobs_get.php`)
  .then(response => response.json())
  .then(data => {

    const classes = {};

    (Array.isArray(data) ? data : []).forEach(job => {
      const className = job.class || 'Без розділу';

      if (!classes[className]) {
        classes[className] = [];
      }

      classes[className].push(job);
    });

    const container = document.getElementById('classes-container');
    container.innerHTML = '';

    Object.keys(classes).forEach(className => {
      const classLink = document.createElement('a');
      classLink.href = `class.html?class=${encodeURIComponent(className)}`;
      classLink.textContent = className;
      classLink.className = 'class-link';
      container.appendChild(classLink);
    });

    if (Object.keys(classes).length === 0) {
      container.innerHTML = 'Поки немає обʼєктів';
    }
  })
  .catch(error => {
    console.error('Помилка:', error);
    const c = document.getElementById('classes-container');
    if (c) c.innerHTML = 'Помилка підключення';
  });

  const search = document.getElementById('searchInput');
if (search) {
  search.addEventListener('input', () => {
    const q = search.value.trim().toLowerCase();
    document.querySelectorAll('.class-link').forEach(a => {
      const t = (a.textContent || '').toLowerCase();
      a.style.display = t.includes(q) ? '' : 'none';
    });
  });
}
