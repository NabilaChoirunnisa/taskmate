
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#172b4d">
  <meta name="description" content="TaskMate adalah aplikasi manajemen tugas akademik pribadi untuk mengelola pekerjaan, deadline, dan produktivitas.">
  <title>TaskMate | Personal Academic Workspace</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
<div class="app-shell">

  <!-- SIDEBAR -->
  <aside class="sidebar" id="sidebar">

    <a class="brand" href="#" aria-label="TaskMate beranda">
      <span class="brand-mark">T</span>
      <span>
        <strong>TaskMate</strong>
        <small>PERSONAL ACADEMIC</small>
      </span>
    </a>

    <div class="workspace-label">MENU UTAMA</div>

    <nav class="main-nav" aria-label="Navigasi utama">
      <button class="nav-link active" data-view="dashboard">
        <span class="nav-icon">▦</span>
        Dashboard
      </button>

      <button class="nav-link" data-view="tasks">
        <span class="nav-icon">☷</span>
        Semua Tugas
        <span class="nav-count" id="navTaskCount">0</span>
      </button>

      <button class="nav-link" data-view="calendar">
        <span class="nav-icon">▦</span>
        Kalender
      </button>

      <button class="nav-link" data-view="reports">
        <span class="nav-icon">▥</span>
        Statistik
      </button>
    </nav>

    <div class="sidebar-bottom">
      <div class="workspace-card">
        <span class="workspace-avatar">TM</span>
        <div>
          <strong>Personal Workspace</strong>
          <small>Ruang kerja pribadi</small>
        </div>
        <span class="online-dot"></span>
      </div>

      <p class="sidebar-note">
        Kelola tugas kuliah, penelitian, dan aktivitas akademik dalam satu tempat.
      </p>

      <div class="sidebar-version">TASKMATE · PERSONAL EDITION</div>
    </div>

  </aside>

  <!-- MAIN AREA -->
  <main class="main-area">

    <!-- TOPBAR -->
    <header class="topbar">

      <button class="mobile-menu icon-button" id="menuToggle" aria-label="Buka menu">
        ☰
      </button>

      <div class="breadcrumb">
        <span>TaskMate</span>
        <b>/</b>
        <strong id="breadcrumbCurrent">Dashboard</strong>
      </div>

      <div class="topbar-actions">
        <span class="today-label" id="todayLabel"></span>

        <button
          class="icon-button notification-button"
          id="notificationButton"
          title="Aktifkan pengingat browser"
          aria-label="Aktifkan notifikasi"
        >
          ♧<i></i>
        </button>

        <button class="primary-button compact" id="topAddButton">
          ＋ <span>Tugas Baru</span>
        </button>
      </div>

    </header>

    <div class="content">

      <!-- DASHBOARD -->
      <section class="view-section active" id="view-dashboard">

        <div class="page-heading">
          <div>
            <p class="eyebrow">PERSONAL OVERVIEW</p>
            <h1>Dashboard</h1>
            <p class="page-subtitle">
              Pantau aktivitas dan prioritas akademik dalam satu tempat.
            </p>
          </div>

          <div class="heading-date" id="headingDate"></div>
        </div>

        <div class="welcome-banner">
          <div>
            <span class="banner-kicker">ACADEMIC PRODUCTIVITY</span>

            <h2>
              Rencanakan dengan terarah.<br>
              <em>Selesaikan dengan konsisten.</em>
            </h2>

            <p>
              Kelola pekerjaan kuliah, riset, dan tenggat akademik secara terstruktur.
            </p>
          </div>

          <div class="banner-art" aria-hidden="true">
            <span class="art-ring"></span>
            <span class="art-sheet">✓<br>✓<br>○</span>
            <span class="art-pencil">✎</span>
          </div>
        </div>

        <!-- STATISTICS -->
        <div class="stats-grid">

          <article class="stat-card">
            <div class="stat-top">
              <span>Total Tugas</span>
              <span class="stat-icon navy">▤</span>
            </div>
            <strong id="statTotal">0</strong>
            <small>Seluruh tugas tersimpan</small>
          </article>

          <article class="stat-card">
            <div class="stat-top">
              <span>Belum Dikerjakan</span>
              <span class="stat-icon amber">◷</span>
            </div>
            <strong id="statTodo">0</strong>
            <small>Menunggu untuk dimulai</small>
          </article>

          <article class="stat-card">
            <div class="stat-top">
              <span>Sedang Dikerjakan</span>
              <span class="stat-icon blue">↗</span>
            </div>
            <strong id="statDoing">0</strong>
            <small>Dalam proses pengerjaan</small>
          </article>

          <article class="stat-card">
            <div class="stat-top">
              <span>Selesai</span>
              <span class="stat-icon green">✓</span>
            </div>
            <strong id="statDone">0</strong>
            <small>Tugas telah dituntaskan</small>
          </article>

        </div>

        <!-- DASHBOARD CONTENT -->
        <div class="dashboard-grid">

          <section class="panel upcoming-panel">
            <div class="panel-heading">
              <div>
                <p class="eyebrow">DEADLINE TRACKER</p>
                <h3>Tenggat terdekat</h3>
              </div>

              <button class="text-button" data-go="tasks">
                Lihat semua →
              </button>
            </div>

            <div id="upcomingTasks" class="upcoming-list">
              <div class="loading-state">Memuat data tugas…</div>
            </div>
          </section>

          <section class="panel progress-panel">
            <div class="panel-heading">
              <div>
                <p class="eyebrow">WORK PROGRESS</p>
                <h3>Progres penyelesaian</h3>
              </div>
            </div>

            <div class="progress-number">
              <strong id="completionRate">0%</strong>
              <span>tingkat penyelesaian</span>
            </div>

            <div class="progress-track">
              <span id="completionBar"></span>
            </div>

            <div class="progress-legend">
              <span><i class="legend-dot done"></i>Selesai</span>
              <b id="progressDone">0</b>
            </div>

            <div class="progress-legend">
              <span><i class="legend-dot doing"></i>Sedang dikerjakan</span>
              <b id="progressDoing">0</b>
            </div>

            <div class="progress-legend">
              <span><i class="legend-dot todo"></i>Belum dikerjakan</span>
              <b id="progressTodo">0</b>
            </div>
          </section>

        </div>

        <section class="panel priority-panel">
          <div class="panel-heading">
            <div>
              <p class="eyebrow">FOCUS</p>
              <h3>Prioritas tinggi</h3>
            </div>

            <span class="subtle-label">Perlu perhatian</span>
          </div>

          <div id="highPriorityTasks" class="priority-list">
            <div class="empty-state">
              Belum ada tugas prioritas tinggi.
            </div>
          </div>
        </section>

      </section>

      <!-- ALL TASKS -->
      <section class="view-section" id="view-tasks">

        <div class="page-heading">
          <div>
            <p class="eyebrow">TASK MANAGEMENT</p>
            <h1>Semua Tugas</h1>
            <p class="page-subtitle">
              Kelola, cari, dan perbarui seluruh pekerjaan akademik.
            </p>
          </div>

          <button class="primary-button" id="addTaskButton">
            ＋ Tambah Tugas
          </button>
        </div>

        <!-- SEARCH AND FILTER -->
        <section class="panel task-toolbar">

          <label class="search-box">
            <span>⌕</span>
            <input
              id="searchInput"
              type="search"
              placeholder="Cari judul, deskripsi, atau kategori…"
              autocomplete="off"
            >
          </label>

          <select id="statusFilter" aria-label="Filter status">
            <option value="">Semua status</option>
            <option>Belum Dikerjakan</option>
            <option>Sedang Dikerjakan</option>
            <option>Selesai</option>
          </select>

          <select id="priorityFilter" aria-label="Filter prioritas">
            <option value="">Semua prioritas</option>
            <option>Rendah</option>
            <option>Sedang</option>
            <option>Tinggi</option>
          </select>

          <!-- FILTER KATEGORI BARU -->
          <select id="categoryFilter" aria-label="Filter kategori">
            <option value="">Semua kategori</option>
          </select>

          <button class="outline-button" id="clearFilters">
            Reset
          </button>

          <button class="outline-button export-button" id="exportButton">
            ↓ Ekspor CSV
          </button>

        </section>

        <!-- TASK TABLE -->
        <section class="panel task-table-panel">

          <div class="table-heading">
            <div>
              <h3>Daftar pekerjaan</h3>
              <p id="taskResultCount">Memuat tugas…</p>
            </div>

            <span class="shared-chip">● Penyimpanan pribadi</span>
          </div>

          <div class="table-scroll">

            <table class="task-table">

              <thead>
                <tr>
                  <th>Nama tugas</th>
                  <th>Kategori</th>
                  <th>Prioritas</th>
                  <th>Deadline</th>
                  <th>Status</th>
                  <th>Aksi</th>
                </tr>
              </thead>

              <tbody id="taskTableBody">
                <tr>
                  <td colspan="6" class="loading-state">
                    Memuat data tugas…
                  </td>
                </tr>
              </tbody>

            </table>

          </div>

          <div id="taskEmpty" class="empty-state hidden">
            Tidak ada tugas yang cocok. Coba ubah kata kunci atau filter.
          </div>

        </section>

      </section>

      <!-- CALENDAR -->
      <section class="view-section" id="view-calendar">

        <div class="page-heading">
          <div>
            <p class="eyebrow">SCHEDULE</p>
            <h1>Kalender Akademik</h1>
            <p class="page-subtitle">
              Lihat distribusi tenggat tugas berdasarkan tanggal.
            </p>
          </div>

          <button class="primary-button" data-add-task>
            ＋ Tambah Tugas
          </button>
        </div>

        <section class="panel calendar-panel">

          <div class="calendar-toolbar">

            <div>
              <h3 id="calendarMonth">Bulan Tahun</h3>
              <p>Tekan tanggal untuk melihat tugas pada hari tersebut.</p>
            </div>

            <div class="calendar-controls">
              <button class="outline-button" id="prevMonth" aria-label="Bulan sebelumnya">
                ←
              </button>

              <button class="outline-button" id="todayMonth">
                Hari ini
              </button>

              <button class="outline-button" id="nextMonth" aria-label="Bulan berikutnya">
                →
              </button>
            </div>

          </div>

          <div class="calendar-grid" id="calendarGrid"></div>

          <div class="calendar-detail" id="calendarDetail">
            <strong>Pilih tanggal</strong>
            <span>Tugas dengan deadline akan ditampilkan di sini.</span>
          </div>

        </section>

      </section>

      <!-- REPORTS -->
      <section class="view-section" id="view-reports">

        <div class="page-heading">

          <div>
            <p class="eyebrow">ANALYTICS</p>
            <h1>Statistik Produktivitas</h1>
            <p class="page-subtitle">
              Evaluasi beban tugas dan progres penyelesaian pribadi.
            </p>
          </div>

          <button class="outline-button" id="reportExportButton">
            ↓ Unduh data CSV
          </button>

        </div>

        <div class="stats-grid report-stats">

          <article class="stat-card">
            <div class="stat-top">
              <span>Tingkat Selesai</span>
              <span class="stat-icon green">✓</span>
            </div>
            <strong id="reportRate">0%</strong>
            <small>Proporsi tugas selesai</small>
          </article>

          <article class="stat-card">
            <div class="stat-top">
              <span>Terlambat</span>
              <span class="stat-icon red">!</span>
            </div>
            <strong id="reportOverdue">0</strong>
            <small>Deadline telah terlewati</small>
          </article>

          <article class="stat-card">
            <div class="stat-top">
              <span>Prioritas Tinggi</span>
              <span class="stat-icon amber">↑</span>
            </div>
            <strong id="reportHigh">0</strong>
            <small>Perlu perhatian khusus</small>
          </article>

          <article class="stat-card">
            <div class="stat-top">
              <span>Kategori Aktif</span>
              <span class="stat-icon blue">▦</span>
            </div>
            <strong id="reportCategories">0</strong>
            <small>Jenis pekerjaan berbeda</small>
          </article>

        </div>

        <div class="reports-grid">

          <section class="panel chart-panel">
            <div class="panel-heading">
              <div>
                <p class="eyebrow">STATUS DISTRIBUTION</p>
                <h3>Distribusi status</h3>
              </div>
            </div>

            <div id="statusChart" class="bar-chart"></div>
          </section>

          <section class="panel chart-panel">
            <div class="panel-heading">
              <div>
                <p class="eyebrow">PRIORITY DISTRIBUTION</p>
                <h3>Distribusi prioritas</h3>
              </div>
            </div>

            <div id="priorityChart" class="bar-chart"></div>
          </section>

        </div>

        <p class="report-footnote">
          Statistik dihitung dari seluruh data tugas yang tersimpan pada database pribadi.
        </p>

      </section>

    </div>

    <footer class="app-footer">
      <span>TaskMate Personal Academic</span>
      <span>Data tersimpan pada database lokal Docker</span>
    </footer>

  </main>

</div>

<!-- TASK FORM DIALOG -->
<dialog class="task-dialog" id="taskDialog">

  <form id="taskForm" method="dialog">

    <div class="dialog-heading">

      <div>
        <p class="eyebrow">TASK DETAILS</p>
        <h2 id="dialogTitle">Tambah tugas baru</h2>
        <p>Lengkapi informasi tugas akademik di bawah ini.</p>
      </div>

      <button
        type="button"
        class="icon-button close-dialog"
        id="closeDialog"
        aria-label="Tutup"
      >
        ×
      </button>

    </div>

    <input type="hidden" id="taskId">

    <label class="field-label" for="title">
      Judul tugas <span>*</span>
    </label>

    <input
      class="form-control"
      id="title"
      maxlength="255"
      placeholder="Contoh: Revisi Bab I Skripsi"
      required
    >

    <label class="field-label" for="description">
      Deskripsi
    </label>

    <textarea
      class="form-control"
      id="description"
      rows="3"
      placeholder="Tuliskan detail pekerjaan atau target yang perlu dicapai…"
    ></textarea>

    <div class="form-row">

      <div>
        <label class="field-label" for="category">
          Kategori
        </label>

        <input
          class="form-control"
          id="category"
          placeholder="Contoh: Skripsi, Kuliah, Riset"
        >
      </div>

      <div>
        <label class="field-label" for="priority">
          Prioritas
        </label>

        <select class="form-control" id="priority">
          <option>Rendah</option>
          <option selected>Sedang</option>
          <option>Tinggi</option>
        </select>
      </div>

    </div>

    <div class="form-row">

      <div>
        <label class="field-label" for="deadline">
          Deadline
        </label>

        <input
          class="form-control"
          type="text"
          id="deadline"
          placeholder="DD/MM/YYYY"
          inputmode="numeric"
          maxlength="10"
          autocomplete="off"
        >
      </div>

      <div>
        <label class="field-label" for="status">
          Status pengerjaan
        </label>

        <select class="form-control" id="status">
          <option>Belum Dikerjakan</option>
          <option>Sedang Dikerjakan</option>
          <option>Selesai</option>
        </select>
      </div>

    </div>

    <div class="dialog-actions">

      <button type="button" class="outline-button" id="cancelDialog">
        Batal
      </button>

      <button type="submit" class="primary-button" id="saveTaskButton">
        Simpan Tugas
      </button>

    </div>

    <p class="form-feedback" id="formFeedback" role="alert"></p>

  </form>

</dialog>

<!-- NOTIFICATION -->
<div class="toast-region" id="toastRegion" aria-live="polite"></div>

<script src="assets/js/app.js" defer></script>

</body>
</html>
