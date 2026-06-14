const API = (window.APP_CONFIG && window.APP_CONFIG.API_BASE) ? window.APP_CONFIG.API_BASE : '/api';

function goBack() {
  window.location.href = 'index.html';
}

const urlParams = new URLSearchParams(window.location.search);
const className = urlParams.get('class') || '';
document.getElementById('class-title').textContent = className;

function createCard(j) {
  const card = document.createElement('div');
  card.className = 'student-card';

  const title = document.createElement('h2');
  title.textContent = j.address || 'Без адреси';
  card.appendChild(title);

  const p = document.createElement('p');
  const who = (j.contact_name || '').trim();
  const phone = (j.phone || '').trim();
  p.textContent = (who || phone) ? `${who}${who && phone ? ' • ' : ''}${phone}` : 'Контакт не вказаний';
  card.appendChild(p);

  card.onclick = () => showModal(j);
  return card;
}

fetch(`${API}/jobs_get.php`)
  .then(r => r.json())
  .then(data => {
    const list = (Array.isArray(data) ? data : []).filter(j => (j.class || '') === className);
    const c = document.getElementById('students-container');
    c.innerHTML = '';
    list.forEach(j => c.appendChild(createCard(j)));
  })
  .catch(err => console.error('jobs_get error', err));

function showModal(j) {
  const modal = document.getElementById('modal');
  const body = document.getElementById('modal-body');

  const docs = Array.isArray(j.documents) ? j.documents : [];

  body.innerHTML = `
    <h2>${j.address || ''}</h2>

    <p>Розділ: ${j.class || ''}</p>
    <p>Контакт: ${j.contact_name || ''}</p>
    <p>Телефон: ${j.phone ? `<a href="tel:${j.phone}">${j.phone}</a>` : ''}</p>
    <p>Нотатки:</p>
<div class="notes-box">
  ${j.notes || ''}
</div>


    <hr>

    <div style="display:flex; gap:10px; flex-wrap:wrap;">
      <button id="edit-job" style="background:#6a1b9a;">✏️ Редагувати</button>
      <button id="add-file">+ Додати файл</button>
      <button id="delete-job" style="background:#c62828;">🗑 Видалити обʼєкт</button>
      <input type="file" id="file-input" hidden>
    </div>

    <h3 style="margin-top:14px;">Файли</h3>
    <ul style="padding-left:18px;">
      ${
        docs.map(d => `
          <li style="display:flex; gap:8px; align-items:center; margin:8px 0;">
            <a href="${d.path}" target="_blank">${(d.path || '').split('/').pop()}</a>
            <button class="ren-file" data-id="${d.id}" style="background:#6a1b9a;">✏️</button>
            <button class="del-file" data-id="${d.id}" style="background:#c62828;">✕</button>
          </li>
        `).join('')
      }
    </ul>
  `;

  modal.style.display = 'block';

  const closeBtn = document.querySelector('.close');
  if (closeBtn) closeBtn.onclick = () => (modal.style.display = 'none');
  window.onclick = e => { if (e.target === modal) modal.style.display = 'none'; };

  const editBtn = document.getElementById('edit-job');
  if (editBtn) editBtn.onclick = () => {
    window.location.href = `edit_job.html?id=${encodeURIComponent(j.id)}`;
  };

  const addBtn = document.getElementById('add-file');
  const input = document.getElementById('file-input');
  addBtn.onclick = () => input.click();

  input.onchange = async () => {
    const f = input.files[0];
    if (!f) return;

    const fd = new FormData();
    fd.append('job_id', j.id);
    fd.append('file', f);

    const r = await fetch(`${API}/upload_job.php`, { method: 'POST', body: fd });
    const jj = await r.json().catch(() => null);
    if (!jj || !jj.ok) return alert('Помилка завантаження');

    location.reload();
  };

  const delJobBtn = document.getElementById('delete-job');
  if (delJobBtn) delJobBtn.onclick = async () => {
    if (!confirm('Видалити обʼєкт і всі його файли?')) return;

    const fd = new URLSearchParams();
    fd.set('id', j.id);

    const r = await fetch(`${API}/jobs_delete.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: fd.toString()
    });

    const jj = await r.json().catch(() => null);
    if (!jj || !jj.ok) return alert('Не видалилось');

    window.location.href = 'index.html';
  };

  document.querySelectorAll('.del-file').forEach(btn => {
    btn.onclick = async () => {
      if (!confirm('Видалити файл?')) return;

      const fd = new URLSearchParams();
      fd.set('file_id', btn.dataset.id);

      const r = await fetch(`${API}/job_file_delete.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: fd.toString()
      });

      const jj = await r.json().catch(() => null);
      if (!jj || !jj.ok) return alert('Не видалилось');

      location.reload();
    };
  });

  document.querySelectorAll('.ren-file').forEach(btn => {
    btn.onclick = async () => {
      const fileId = btn.dataset.id;
      const newName = prompt('Нова назва (без розширення):');
      if (!newName) return;

      const fd = new URLSearchParams();
      fd.set('file_id', fileId);
      fd.set('new_name', newName);

      const r = await fetch(`${API}/job_file_rename.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: fd.toString()
      });

      const jj = await r.json().catch(() => null);
      if (!jj || !jj.ok) return alert('Не перейменувалось');

      location.reload();
    };
  });
}
