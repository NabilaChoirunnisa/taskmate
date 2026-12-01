
'use strict';

const API_URL = 'api/tasks.php';

const STATUS = [
  'Belum Dikerjakan',
  'Sedang Dikerjakan',
  'Selesai'
];

const PRIORITY = ['Rendah', 'Sedang', 'Tinggi'];

let tasks = [];
let calendarCursor = new Date();
let currentView = 'dashboard';

const $ = selector => document.querySelector(selector);
const $$ = selector => [...document.querySelectorAll(selector)];

const dateToday = new Date();
dateToday.setHours(0, 0, 0, 0);

// ==============================
// HELPER
// ==============================

function escapeHTML(value = '') {
  return String(value).replace(/[&<>"']/g, char => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#039;'
  })[char]);
}

function localDate(value) {
  if (!value) return null;

  const [y, m, d] = value.slice(0, 10).split('-').map(Number);
  return new Date(y, m - 1, d);
}

function dateKey(date) {
  return [
    date.getFullYear(),
    String(date.getMonth() + 1).padStart(2, '0'),
    String(date.getDate()).padStart(2, '0')
  ].join('-');
}

function formatDate(value, options = {
  day: 'numeric',
  month: 'short',
  year: 'numeric'
}) {
  const date = localDate(value);

  return date
    ? new Intl.DateTimeFormat('id-ID', options).format(date)
    : 'Tanpa deadline';
}

function daysUntil(value) {
  const date = localDate(value);

  return date
    ? Math.round((date - dateToday) / 86400000)
    : null;
}

function toast(message, type = 'success') {
  const region = $('#toastRegion');
  if (!region) return;

  const el = document.createElement('div');
  el.className = `toast ${type === 'error' ? 'error' : ''}`;
  el.textContent = message;

  region.appendChild(el);
  setTimeout(() => el.remove(), 3500);
}

// ==============================
// API
// ==============================

async function api(url = API_URL, options = {}) {
  const response = await fetch(url, options);
  const text = await response.text();

  let data;

  try {
    data = text ? JSON.parse(text) : null;
  } catch {
    throw new Error(
      'Respons server tidak valid. Periksa log PHP.'
    );
  }

  if (!response.ok) {
    throw new Error(
      data?.message || `Permintaan gagal (${response.status}).`
    );
  }

  return data;
}

async function loadTasks() {
  const tbody = $('#taskTableBody');

  if (tbody) {
    tbody.innerHTML =
      '<tr><td colspan="6" class="loading-state">Memuat data tugas...</td></tr>';
  }

  try {
    tasks = await api();

    updateCategoryFilter();
    renderAll();
    checkDeadlineNotifications();

  } catch (error) {
    if (tbody) {
      tbody.innerHTML =
        `<tr><td colspan="6" class="loading-state">${escapeHTML(error.message)}</td></tr>`;
    }

    toast(error.message, 'error');
  }
}

// ==============================
// CATEGORY FILTER
// ==============================

function updateCategoryFilter() {
  const select = $('#categoryFilter');

  if (!select) return;

  const selected = select.value;

  const categories = [
    ...new Set(
      tasks
        .map(t => (t.category || '').trim())
        .filter(Boolean)
    )
  ].sort((a, b) => a.localeCompare(b, 'id'));

  select.innerHTML =
    '<option value="">Semua kategori</option>' +
    categories.map(category =>
      `<option value="${escapeHTML(category)}">${escapeHTML(category)}</option>`
    ).join('');

  if (categories.includes(selected)) {
    select.value = selected;
  }
}

// ==============================
// RENDER ALL
// ==============================

function renderAll() {
  renderDashboard();
  renderTaskTable();
  renderCalendar();
  renderReports();

  const count = $('#navTaskCount');

  if (count) {
    count.textContent = tasks.length;
  }
}

function counts() {
  return {
    total: tasks.length,

    todo: tasks.filter(t => t.status === STATUS[0]).length,

    doing: tasks.filter(t => t.status === STATUS[1]).length,

    done: tasks.filter(t => t.status === STATUS[2]).length,

    overdue: tasks.filter(t =>
      t.deadline &&
      daysUntil(t.deadline) < 0 &&
      t.status !== STATUS[2]
    ).length,

    high: tasks.filter(t =>
      t.priority === 'Tinggi' &&
      t.status !== STATUS[2]
    ).length,

    categories: new Set(
      tasks.map(t => (t.category || '').trim()).filter(Boolean)
    ).size
  };
}

function statusClass(status) {
  return status === STATUS[2]
    ? 'status-done'
    : status === STATUS[1]
      ? 'status-doing'
      : 'status-todo';
}

function priorityClass(priority) {
  return priority === 'Tinggi'
    ? 'priority-high'
    : priority === 'Rendah'
      ? 'priority-low'
      : 'priority-medium';
}

// ==============================
// DASHBOARD
// ==============================

function renderDashboard() {
  const c = counts();

  $('#statTotal').textContent = c.total;
  $('#statTodo').textContent = c.todo;
  $('#statDoing').textContent = c.doing;
  $('#statDone').textContent = c.done;

  const rate = c.total
    ? Math.round(c.done / c.total * 100)
    : 0;

  $('#completionRate').textContent = `${rate}%`;
  $('#completionBar').style.width = `${rate}%`;

  $('#progressDone').textContent = c.done;
  $('#progressDoing').textContent = c.doing;
  $('#progressTodo').textContent = c.todo;

  const upcoming = tasks
    .filter(t => t.deadline && t.status !== STATUS[2])
    .sort((a, b) => a.deadline.localeCompare(b.deadline))
    .slice(0, 5);

  $('#upcomingTasks').innerHTML = upcoming.length
    ? upcoming.map(t => {
        const d = daysUntil(t.deadline);
        const date = localDate(t.deadline);

        const label = d < 0
          ? `${Math.abs(d)} hari terlambat`
          : d === 0
            ? 'Hari ini'
            : d === 1
              ? 'Besok'
              : `${d} hari lagi`;

        return `
          <div class="upcoming-item">
            <div class="date-tile">
              <strong>${date.getDate()}</strong>
              <small>${date.toLocaleDateString('id-ID', { month: 'short' })}</small>
            </div>

            <div class="upcoming-info">
              <strong>${escapeHTML(t.title)}</strong>
              <small>
                ${escapeHTML(t.category || 'Tanpa kategori')}
                · ${escapeHTML(t.status)}
              </small>
            </div>

            <span class="due-label">${label}</span>
          </div>
        `;
      }).join('')
    : '<div class="empty-state">Belum ada deadline aktif.</div>';

  const high = tasks
    .filter(t => t.priority === 'Tinggi' && t.status !== STATUS[2])
    .slice(0, 4);

  $('#highPriorityTasks').innerHTML = high.length
    ? high.map(t => `
        <div class="priority-item">
          <div>
            <strong>${escapeHTML(t.title)}</strong>
            <small>
              ${escapeHTML(t.category || 'Tanpa kategori')}
              · ${t.deadline ? formatDate(t.deadline) : 'Tanpa deadline'}
            </small>
          </div>

          <span class="priority-tag">Prioritas tinggi</span>
        </div>
      `).join('')
    : '<div class="empty-state">Tidak ada tugas prioritas tinggi yang tertunda.</div>';
}

// ==============================
// SEARCH AND FILTER
// ==============================

function filteredTasks() {
  const q = $('#searchInput').value.trim().toLocaleLowerCase('id');

  const status = $('#statusFilter').value;
  const priority = $('#priorityFilter').value;
  const category = $('#categoryFilter').value;

  return tasks.filter(t => {
    const haystack = [
      t.title,
      t.description || '',
      t.category || ''
    ].join(' ').toLocaleLowerCase('id');

    return (
      (!q || haystack.includes(q)) &&
      (!status || t.status === status) &&
      (!priority || t.priority === priority) &&
      (!category || (t.category || '').trim() === category)
    );
  });
}

function renderTaskTable() {
  const filtered = filteredTasks();

  $('#taskResultCount').textContent =
    `Menampilkan ${filtered.length} dari ${tasks.length} tugas`;

  $('#taskEmpty').classList.toggle(
    'hidden',
    filtered.length > 0
  );

  $('#taskTableBody').innerHTML = filtered.map(t => `
    <tr>
      <td>
        <span class="task-title">${escapeHTML(t.title)}</span>
        <span class="task-description">
          ${escapeHTML(t.description || 'Tidak ada deskripsi')}
        </span>
      </td>

      <td>${escapeHTML(t.category || '—')}</td>

      <td>
        <span class="badge ${priorityClass(t.priority)}">
          ${escapeHTML(t.priority)}
        </span>
      </td>

      <td>
        ${t.deadline ? formatDate(t.deadline) : '—'}
        ${
          t.deadline && daysUntil(t.deadline) < 0 && t.status !== STATUS[2]
            ? '<br><span style="color:#b65d5d;font-size:9px">Terlambat</span>'
            : ''
        }
      </td>

      <td>
        <span class="badge ${statusClass(t.status)}">
          ${escapeHTML(t.status)}
        </span>
      </td>

      <td>
        <div class="action-group">
          <button class="action-button" data-edit="${t.id}">
            Edit
          </button>

          <button class="action-button delete" data-delete="${t.id}">
            Hapus
          </button>
        </div>
      </td>
    </tr>
  `).join('');
}

// ==============================
// CALENDAR
// ==============================

function renderCalendar() {
  const year = calendarCursor.getFullYear();
  const month = calendarCursor.getMonth();

  $('#calendarMonth').textContent =
    new Intl.DateTimeFormat('id-ID', {
      month: 'long',
      year: 'numeric'
    }).format(calendarCursor);

  const first = new Date(year, month, 1);
  const offset = (first.getDay() + 6) % 7;
  const start = new Date(year, month, 1 - offset);

  const names = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];

  let html = names.map(n =>
    `<div class="calendar-day-name">${n}</div>`
  ).join('');

  for (let i = 0; i < 42; i++) {
    const day = new Date(start);
    day.setDate(start.getDate() + i);

    const key = dateKey(day);

    const dayTasks = tasks.filter(t => t.deadline === key);

    const cls = `
      ${day.getMonth() !== month ? 'muted' : ''}
      ${key === dateKey(dateToday) ? 'today' : ''}
    `;

    html += `
      <button type="button"
        class="calendar-cell ${cls}"
        data-date="${key}"
        aria-label="${key}, ${dayTasks.length} tugas">

        <span class="day-number">${day.getDate()}</span>

        ${dayTasks.slice(0, 2).map(t => `
          <span class="calendar-event ${t.status === STATUS[2] ? 'done' : ''}">
            ${escapeHTML(t.title)}
          </span>
        `).join('')}

        ${dayTasks.length > 2
          ? `<span class="calendar-event">+${dayTasks.length - 2} lainnya</span>`
          : ''}
      </button>
    `;
  }

  $('#calendarGrid').innerHTML = html;
}

function showCalendarDate(key) {
  const dayTasks = tasks.filter(t => t.deadline === key);

  $('#calendarDetail').innerHTML = `
    <strong>
      ${formatDate(key, {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric'
      })}
    </strong>

    ${
      dayTasks.length
        ? dayTasks.map(t => `
            <span>
              ${escapeHTML(t.title)}
              · ${escapeHTML(t.status)}
            </span>
          `).join('')
        : '<span>Tidak ada tugas dengan deadline pada tanggal ini.</span>'
    }
  `;
}

// ==============================
// STATISTICS
// ==============================

function renderBarChart(target, labels, values, colors = false) {
  const max = Math.max(1, ...values);

  $(target).innerHTML = labels.map((label, i) => `
    <div class="chart-row">
      <span>${escapeHTML(label)}</span>

      <div class="chart-track">
        <div class="chart-fill ${colors ? 'gold' : ''}"
          style="width:${values[i] / max * 100}%">
        </div>
      </div>

      <b class="chart-value">${values[i]}</b>
    </div>
  `).join('');
}

function renderReports() {
  const c = counts();

  const rate = c.total
    ? Math.round(c.done / c.total * 100)
    : 0;

  $('#reportRate').textContent = `${rate}%`;
  $('#reportOverdue').textContent = c.overdue;
  $('#reportHigh').textContent = c.high;
  $('#reportCategories').textContent = c.categories;

  renderBarChart(
    '#statusChart',
    STATUS,
    [c.todo, c.doing, c.done]
  );

  renderBarChart(
    '#priorityChart',
    PRIORITY,
    [
      tasks.filter(t => t.priority === 'Rendah').length,
      tasks.filter(t => t.priority === 'Sedang').length,
      tasks.filter(t => t.priority === 'Tinggi').length
    ],
    true
  );
}

// ==============================
// CRUD
// ==============================

function formatDeadlineInput(value) {
  if (!value) return '';

  const parts = value.split('-');

  if (parts.length !== 3) return '';

  const [year, month, day] = parts;

  return `${day}/${month}/${year}`;
}

function parseDeadlineInput(value) {
  const input = value.trim();

  if (!input) return '';

  const match = input.match(
    /^(\d{2})\/(\d{2})\/(\d{4})$/
  );

  if (!match) return null;

  const day = Number(match[1]);
  const month = Number(match[2]);
  const year = Number(match[3]);

  const date = new Date(year, month - 1, day);

  if (
    date.getFullYear() !== year ||
    date.getMonth() !== month - 1 ||
    date.getDate() !== day
  ) {
    return null;
  }

  return `${year}-${String(month).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
}


function openTaskDialog(task = null) {
  $('#taskForm').reset();

  $('#taskId').value = task?.id || '';

  $('#dialogTitle').textContent =
    task ? 'Edit tugas' : 'Tambah tugas baru';

  $('#saveTaskButton').textContent =
    task ? 'Simpan Perubahan' : 'Simpan Tugas';

  $('#title').value = task?.title || '';
  $('#description').value = task?.description || '';
  $('#category').value = task?.category || '';
  $('#priority').value = task?.priority || 'Sedang';
  $('#deadline').value = formatDeadlineInput(task?.deadline || '');
  $('#status').value = task?.status || STATUS[0];

  $('#formFeedback').textContent = '';

  $('#taskDialog').showModal();

  setTimeout(() => $('#title').focus(), 50);
}

function closeTaskDialog() {
  $('#taskDialog').close();
}

async function saveTask(event) {
  event.preventDefault();

  const id = $('#taskId').value;

  const deadlineInput = $('#deadline').value;
const parsedDeadline = parseDeadlineInput(deadlineInput);

if (parsedDeadline === null) {
  $('#formFeedback').textContent =
    'Format tanggal harus DD/MM/YYYY. Contoh: 15/12/2026';

  $('#deadline').focus();
  return;
}

const data = {
  title: $('#title').value.trim(),
  description: $('#description').value.trim(),
  category: $('#category').value.trim(),
  priority: $('#priority').value,
  deadline: parsedDeadline,
  status: $('#status').value
};

  if (!data.title) {
    $('#formFeedback').textContent = 'Judul tugas wajib diisi.';
    return;
  }

  const button = $('#saveTaskButton');

  button.disabled = true;
  button.textContent = 'Menyimpan...';

  try {
    const result = await api(
      id
        ? `${API_URL}?id=${encodeURIComponent(id)}`
        : API_URL,
      {
        method: id ? 'PUT' : 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
      }
    );

    closeTaskDialog();
    toast(result.message);

    await loadTasks();

  } catch (error) {
    $('#formFeedback').textContent = error.message;

  } finally {
    button.disabled = false;

    button.textContent = id
      ? 'Simpan Perubahan'
      : 'Simpan Tugas';
  }
}

async function deleteTask(id) {
  const task = tasks.find(t => String(t.id) === String(id));

  if (!task) return;

  if (!confirm(
    `Hapus tugas "${task.title}"? Tindakan ini tidak dapat dibatalkan.`
  )) return;

  try {
    const result = await api(
      `${API_URL}?id=${encodeURIComponent(id)}`,
      { method: 'DELETE' }
    );

    toast(result.message);

    await loadTasks();

  } catch (error) {
    toast(error.message, 'error');
  }
}

// ==============================
// EXPORT CSV
// ==============================

function csvCell(value) {
  let text = String(value ?? '');

  if (/^[=+\-@]/.test(text)) {
    text = "'" + text;
  }

  return `"${text.replace(/"/g, '""')}"`;
}

function exportCSV() {
  const rows = [[
    'ID',
    'Judul',
    'Deskripsi',
    'Kategori',
    'Prioritas',
    'Deadline',
    'Status',
    'Dibuat',
    'Diperbarui'
  ]];

  tasks.forEach(t => {
    rows.push([
      t.id,
      t.title,
      t.description,
      t.category,
      t.priority,
      t.deadline,
      t.status,
      t.created_at,
      t.updated_at
    ]);
  });

  const csv = '\uFEFF' +
    rows.map(row =>
      row.map(csvCell).join(';')
    ).join('\r\n');

  const blob = new Blob([csv], {
    type: 'text/csv;charset=utf-8;'
  });

  const url = URL.createObjectURL(blob);

  const a = document.createElement('a');

  a.href = url;
  a.download = `taskmate-laporan-${dateKey(dateToday)}.csv`;

  document.body.appendChild(a);
  a.click();
  a.remove();

  URL.revokeObjectURL(url);

  toast('Laporan CSV berhasil disiapkan.');
}

// ==============================
// NOTIFICATIONS
// ==============================

async function enableNotifications() {
  if (!('Notification' in window)) {
    toast('Browser tidak mendukung notifikasi.', 'error');
    return;
  }

  const permission = await Notification.requestPermission();

  if (permission !== 'granted') {
    toast('Izin notifikasi belum diberikan.', 'error');
    return;
  }

  toast('Pengingat browser berhasil diaktifkan.');

  checkDeadlineNotifications();
}

function checkDeadlineNotifications() {
  if (
    !('Notification' in window) ||
    Notification.permission !== 'granted'
  ) return;

  const upcoming = tasks.filter(t =>
    t.deadline &&
    t.status !== STATUS[2] &&
    daysUntil(t.deadline) >= 0 &&
    daysUntil(t.deadline) <= 1
  );

  let lastShown = {};

  try {
    lastShown = JSON.parse(
      sessionStorage.getItem('taskmateNoticeShown') || '{}'
    );
  } catch {
    lastShown = {};
  }

  upcoming.forEach(t => {
    const key = `${t.id}-${dateKey(dateToday)}`;

    if (lastShown[key]) return;

    const when = daysUntil(t.deadline) === 0
      ? 'jatuh tempo hari ini'
      : 'jatuh tempo besok';

    new Notification('TaskMate - Pengingat deadline', {
      body: `${t.title} ${when}.`
    });

    lastShown[key] = true;
  });

  sessionStorage.setItem(
    'taskmateNoticeShown',
    JSON.stringify(lastShown)
  );
}

// ==============================
// NAVIGATION
// ==============================

function navigate(view) {
  currentView = view;

  $$('.view-section').forEach(el => {
    el.classList.toggle(
      'active',
      el.id === `view-${view}`
    );
  });

  $$('.nav-link').forEach(el => {
    el.classList.toggle(
      'active',
      el.dataset.view === view
    );
  });

  const labels = {
    dashboard: 'Dashboard',
    tasks: 'Semua Tugas',
    calendar: 'Kalender',
    reports: 'Statistik'
  };

  $('#breadcrumbCurrent').textContent =
    labels[view] || 'Dashboard';

  $('#sidebar').classList.remove('open');

  if (view === 'calendar') {
    renderCalendar();
  }
}

// ==============================
// INITIALIZATION
// ==============================

function initialize() {
  const now = new Date();

  $('#todayLabel').textContent =
    new Intl.DateTimeFormat('id-ID', {
      weekday: 'short',
      day: 'numeric',
      month: 'short'
    }).format(now);

  $('#headingDate').textContent =
    new Intl.DateTimeFormat('id-ID', {
      weekday: 'long',
      day: 'numeric',
      month: 'long',
      year: 'numeric'
    }).format(now);

  $$('.nav-link').forEach(button => {
    button.addEventListener('click', () => {
      navigate(button.dataset.view);
    });
  });

  $$('[data-go]').forEach(button => {
    button.addEventListener('click', () => {
      navigate(button.dataset.go);
    });
  });

  $('#topAddButton').addEventListener('click', () => {
    openTaskDialog();
  });

  $('#addTaskButton').addEventListener('click', () => {
    openTaskDialog();
  });

  $$('[data-add-task]').forEach(button => {
    button.addEventListener('click', () => {
      openTaskDialog();
    });
  });

  $('#closeDialog').addEventListener('click', closeTaskDialog);
  $('#cancelDialog').addEventListener('click', closeTaskDialog);

  $('#taskForm').addEventListener('submit', saveTask);

  $('#taskTableBody').addEventListener('click', event => {
    const edit = event.target.closest('[data-edit]');
    const del = event.target.closest('[data-delete]');

    if (edit) {
      openTaskDialog(
        tasks.find(t => String(t.id) === edit.dataset.edit)
      );
    }

    if (del) {
      deleteTask(del.dataset.delete);
    }
  });

  // SEARCH
  $('#searchInput').addEventListener('input', renderTaskTable);

  // FILTER STATUS
  $('#statusFilter').addEventListener('change', renderTaskTable);

  // FILTER PRIORITAS
  $('#priorityFilter').addEventListener('change', renderTaskTable);

  // FILTER KATEGORI
  $('#categoryFilter').addEventListener('change', renderTaskTable);

  // RESET SEMUA FILTER
  $('#clearFilters').addEventListener('click', () => {
    $('#searchInput').value = '';
    $('#statusFilter').value = '';
    $('#priorityFilter').value = '';
    $('#categoryFilter').value = '';

    renderTaskTable();

    toast('Semua filter berhasil direset.');
  });

  $('#exportButton').addEventListener('click', exportCSV);
  $('#reportExportButton').addEventListener('click', exportCSV);

  $('#notificationButton').addEventListener(
    'click',
    enableNotifications
  );

  // CALENDAR
  $('#prevMonth').addEventListener('click', () => {
    calendarCursor.setMonth(calendarCursor.getMonth() - 1);
    renderCalendar();
  });

  $('#nextMonth').addEventListener('click', () => {
    calendarCursor.setMonth(calendarCursor.getMonth() + 1);
    renderCalendar();
  });

  $('#todayMonth').addEventListener('click', () => {
    calendarCursor = new Date();
    renderCalendar();
  });

  $('#calendarGrid').addEventListener('click', event => {
    const cell = event.target.closest('[data-date]');

    if (cell) {
      showCalendarDate(cell.dataset.date);
    }
  });

  $('#menuToggle').addEventListener('click', () => {
    $('#sidebar').classList.toggle('open');
  });

  // LOAD DATABASE
  loadTasks();
}

document.addEventListener('DOMContentLoaded', initialize);
