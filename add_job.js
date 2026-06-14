const API = (window.APP_CONFIG && window.APP_CONFIG.API_BASE) ? window.APP_CONFIG.API_BASE : '/api';

const form = document.getElementById('jobForm');
const statusEl = document.getElementById('status');

function setStatus(text, ok = true) {
  statusEl.textContent = text;
  statusEl.style.color = ok ? '#1b5e20' : '#c62828';
}

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  setStatus('Зберігаю...');

  const fd = new FormData(form);

  const payload = new URLSearchParams();
  payload.set('class', fd.get('class'));
  payload.set('address', fd.get('address'));
  payload.set('contact_name', fd.get('contact_name') || '');
  payload.set('phone', fd.get('phone') || '');
  payload.set('notes', fd.get('notes') || '');

  const r = await fetch(`${API}/jobs_add.php`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8' },
    body: payload.toString()
  });

  const j = await r.json().catch(() => null);
  if (!j || !j.ok) {
    setStatus('Помилка створення обʼєкта', false);
    return;
  }

  const jobId = j.job_id;

  const input = document.getElementById('files');
  if (input && input.files && input.files.length > 0) {
    for (const file of input.files) {
      const up = new FormData();
      up.append('job_id', jobId);
      up.append('file', file);

      const upRes = await fetch(`${API}/upload_job.php`, { method: 'POST', body: up });
      const upJson = await upRes.json().catch(() => null);

      if (!upRes.ok || !upJson || !upJson.ok) {
        setStatus('Обʼєкт створено, але частина файлів не завантажилась', false);
        return;
      }
    }
  }

  setStatus('Збережено ✅');
  setTimeout(() => (window.location.href = 'index.html'), 600);
});
