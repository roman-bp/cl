const API = (window.APP_CONFIG && window.APP_CONFIG.API_BASE) ? window.APP_CONFIG.API_BASE : '/api';

const params = new URLSearchParams(location.search);
const id = params.get('id');

const statusEl = document.getElementById('status');
function setStatus(t) { statusEl.textContent = t || ''; }

async function loadJob() {
  if (!id) { setStatus('Немає id'); return; }

  const r = await fetch(`${API}/jobs_one.php?id=${encodeURIComponent(id)}`);
  const j = await r.json().catch(() => null);

  if (!j || !j.ok) { setStatus('Не можу загрузити обʼєкт'); return; }

  const job = j.job;
  document.getElementById('job_id').value = job.id || '';
  document.getElementById('class').value = job.class || '';
  document.getElementById('address').value = job.address || '';
  document.getElementById('contact_name').value = job.contact_name || '';
  document.getElementById('phone').value = job.phone || '';
  document.getElementById('notes').value = job.notes || '';
}

document.getElementById('backBtn').onclick = () => history.back();

document.getElementById('editForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  setStatus('Зберігаю...');

  const fd = new FormData(e.target);

  const r = await fetch(`${API}/jobs_update.php`, { method: 'POST', body: fd });
  const j = await r.json().catch(() => null);

  if (!j || !j.ok) { setStatus('Помилка збереження'); return; }

  setStatus('Збережено ✅');
  setTimeout(() => history.back(), 350);
});

loadJob();
