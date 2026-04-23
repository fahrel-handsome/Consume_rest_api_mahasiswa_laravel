<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Mahasiswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<style>
/* ============================================
   DARK THEME
   ============================================ */
[data-theme="dark"] {
  --bg:          #111318;
  --bg-card:     #1b1f2d;
  --bg-hover:    #202538;
  --bg-input:    #14171f;
  --sb-bg:       #13161f;
  --border:      rgba(255,255,255,.07);
  --border-h:    rgba(255,255,255,.13);
  --t1:          #e8edf8;
  --t2:          #7b8aaa;
  --t3:          #3d4a66;
  --accent:      #5b8dee;
  --a-soft:      rgba(91,141,238,.14);
  --a-glow:      rgba(91,141,238,.3);
  --green:       #34c98a;
  --g-soft:      rgba(52,201,138,.13);
  --amber:       #f5a524;
  --am-soft:     rgba(245,165,36,.13);
  --red:         #f0657a;
  --r-soft:      rgba(240,101,122,.13);
  --sh:          0 4px 30px rgba(0,0,0,.5);
  --sh-sm:       0 2px 12px rgba(0,0,0,.3);
  --tog-bg:      #20253a;
  --tog-k:       #e8edf8;
}

/* ============================================
   LIGHT THEME
   ============================================ */
[data-theme="light"] {
  --bg:          #f0f3fa;
  --bg-card:     #ffffff;
  --bg-hover:    #f5f7ff;
  --bg-input:    #f3f5fc;
  --sb-bg:       #ffffff;
  --border:      rgba(0,0,0,.07);
  --border-h:    rgba(0,0,0,.13);
  --t1:          #111827;
  --t2:          #6b7280;
  --t3:          #c0c6d6;
  --accent:      #3b6fd4;
  --a-soft:      rgba(59,111,212,.1);
  --a-glow:      rgba(59,111,212,.22);
  --green:       #16a06a;
  --g-soft:      rgba(22,160,106,.1);
  --amber:       #d97706;
  --am-soft:     rgba(217,119,6,.1);
  --red:         #dc2626;
  --r-soft:      rgba(220,38,38,.1);
  --sh:          0 4px 28px rgba(0,0,0,.08);
  --sh-sm:       0 2px 12px rgba(0,0,0,.06);
  --tog-bg:      #e4e7f0;
  --tog-k:       #3b6fd4;
}

/* ============================================
   BASE
   ============================================ */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

html { scroll-behavior: smooth; }

body {
  background: var(--bg);
  font-family: 'DM Sans', sans-serif;
  color: var(--t1);
  min-height: 100vh;
  overflow-x: hidden;
}

/* smooth theme transitions */
body, .sidebar, .panel, .stat-card, .rekap-card, .prodi-count-card,
.modal-content, input, select, table, thead th, tbody tr {
  transition: background-color .25s, border-color .2s, color .15s, box-shadow .2s;
}

/* ============================================
   SIDEBAR
   ============================================ */
.sidebar {
  position: fixed;
  top: 0; left: 0;
  width: 226px;
  height: 100vh;
  background: var(--sb-bg);
  border-right: 1px solid var(--border);
  display: flex;
  flex-direction: column;
  padding: 26px 0 18px;
  z-index: 100;
  box-shadow: var(--sh-sm);
}

.sb-logo {
  padding: 0 20px 22px;
  border-bottom: 1px solid var(--border);
  margin-bottom: 18px;
}

.sb-logo-wrap { display: flex; align-items: center; gap: 12px; }

.sb-icon {
  width: 40px; height: 40px;
  background: linear-gradient(135deg, var(--accent), #8eb4ff);
  border-radius: 11px;
  display: flex; align-items: center; justify-content: center;
  color: white;
  font-size: 16px;
  box-shadow: 0 4px 14px var(--a-glow);
  flex-shrink: 0;
}

.sb-text h2 {
  font-family: 'Sora', sans-serif;
  font-size: 12.5px;
  font-weight: 700;
  line-height: 1.35;
  color: var(--t1);
}

.sb-text p { font-size: 11px; color: var(--t2); margin-top: 2px; }

.nav-sec { padding: 0 10px; flex: 1; }

.nav-lbl {
  font-size: 9.5px;
  font-weight: 700;
  letter-spacing: .11em;
  text-transform: uppercase;
  color: var(--t3);
  padding: 0 10px;
  margin-bottom: 6px;
}

.nav-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 9px 11px;
  border-radius: 9px;
  color: var(--t2);
  font-size: 13.5px;
  font-weight: 500;
  cursor: pointer;
  margin-bottom: 2px;
  border: 1px solid transparent;
  user-select: none;
  transition: all .18s;
}

.nav-item:hover { background: var(--bg-hover); color: var(--t1); }

.nav-item.active {
  background: var(--a-soft);
  color: var(--accent);
  border-color: rgba(91,141,238,.18);
}

.nav-ico {
  width: 29px; height: 29px;
  border-radius: 7px;
  display: flex; align-items: center; justify-content: center;
  font-size: 12.5px;
  flex-shrink: 0;
}

.nav-item.active .nav-ico { background: var(--a-soft); }

.sb-footer {
  padding: 14px 20px 0;
  border-top: 1px solid var(--border);
}

.online-badge { display: flex; align-items: center; gap: 8px; font-size: 12px; color: var(--t2); }

.dot {
  width: 7px; height: 7px;
  border-radius: 50%;
  background: var(--green);
  box-shadow: 0 0 8px var(--g-soft);
  animation: blink 2s ease infinite;
}

@keyframes blink {
  0%,100% { opacity:1; transform:scale(1); }
  50%      { opacity:.5; transform:scale(1.4); }
}

/* ============================================
   MAIN
   ============================================ */
.main { margin-left: 226px; padding: 30px 34px; min-height: 100vh; }

/* ============================================
   TOPBAR
   ============================================ */
.topbar {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  margin-bottom: 26px;
}

.topbar h1 {
  font-family: 'Sora', sans-serif;
  font-size: 23px;
  font-weight: 700;
  letter-spacing: -.02em;
  color: var(--t1);
}

.topbar p { font-size: 13px; color: var(--t2); margin-top: 3px; }

.topbar-right { display: flex; align-items: center; gap: 12px; }

/* Theme toggle */
.tog-wrap { display: flex; align-items: center; gap: 7px; font-size: 12px; color: var(--t2); }

.tog {
  width: 44px; height: 24px;
  background: var(--tog-bg);
  border-radius: 50px;
  border: 1px solid var(--border);
  position: relative;
  cursor: pointer;
}

.tog::after {
  content: '';
  position: absolute;
  top: 3px; left: 3px;
  width: 16px; height: 16px;
  border-radius: 50%;
  background: var(--tog-k);
  transition: transform .28s cubic-bezier(.4,0,.2,1);
}

[data-theme="light"] .tog::after { transform: translateX(20px); }

/* Button Add */
.btn-add {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 10px 20px;
  background: var(--accent);
  color: white;
  border: none;
  border-radius: 9px;
  font-family: 'Sora', sans-serif;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  box-shadow: 0 4px 18px var(--a-glow);
  transition: all .2s;
}

.btn-add:hover { filter: brightness(1.1); transform: translateY(-2px); box-shadow: 0 8px 24px var(--a-glow); }

/* ============================================
   STAT CARDS
   ============================================ */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(3,1fr);
  gap: 16px;
  margin-bottom: 22px;
}

.stat-card {
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: 15px;
  padding: 22px;
  position: relative;
  overflow: hidden;
  box-shadow: var(--sh-sm);
  animation: up .35s ease backwards;
}

.stat-card:nth-child(1) { animation-delay:.05s; }
.stat-card:nth-child(2) { animation-delay:.1s; }
.stat-card:nth-child(3) { animation-delay:.15s; }

@keyframes up {
  from { opacity:0; transform:translateY(16px); }
  to   { opacity:1; transform:none; }
}

.stat-card:hover { transform: translateY(-3px); box-shadow: var(--sh); border-color: var(--border-h); }

.stat-label { font-size: 10.5px; font-weight: 700; letter-spacing: .09em; text-transform: uppercase; color: var(--t2); margin-bottom: 10px; }
.stat-val { font-family: 'Sora', sans-serif; font-size: 36px; font-weight: 800; letter-spacing: -.03em; line-height: 1; }
.stat-val.blue  { color: var(--accent); }
.stat-val.green { color: var(--green); }
.stat-val.amber { color: var(--amber); font-size: 20px; padding-top: 8px; }

.stat-bg-ico { position: absolute; bottom: 12px; right: 18px; font-size: 40px; opacity: .06; }
[data-theme="light"] .stat-bg-ico { opacity: .09; }

/* ============================================
   PANEL
   ============================================ */
.panel {
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: 15px;
  overflow: hidden;
  box-shadow: var(--sh-sm);
  animation: up .35s ease .18s backwards;
}

.panel-bar {
  padding: 16px 22px;
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  gap: 14px;
}

.panel-title { font-family: 'Sora', sans-serif; font-size: 13.5px; font-weight: 700; color: var(--t1); flex-shrink: 0; }

.search-wrap { flex: 1; position: relative; max-width: 400px; }
.search-wrap i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--t3); font-size: 12.5px; pointer-events: none; }

.s-input {
  width: 100%;
  background: var(--bg-input);
  border: 1px solid var(--border);
  border-radius: 8px;
  padding: 9px 12px 9px 36px;
  color: var(--t1);
  font-family: 'DM Sans', sans-serif;
  font-size: 13.5px;
  outline: none;
  transition: all .2s;
}

.s-input::placeholder { color: var(--t3); }
.s-input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px var(--a-soft); }

/* Table */
.table-wrap { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; }

thead th {
  background: var(--bg);
  color: var(--t2);
  font-family: 'Sora', sans-serif;
  font-size: 10px;
  font-weight: 700;
  letter-spacing: .1em;
  text-transform: uppercase;
  padding: 13px 20px;
  border-bottom: 1px solid var(--border);
  white-space: nowrap;
}

tbody tr { border-bottom: 1px solid var(--border); }
tbody tr:last-child { border-bottom: none; }
tbody tr:hover { background: var(--bg-hover); }

tbody td { padding: 14px 20px; font-size: 13.5px; color: var(--t1); vertical-align: middle; }

.nim-cell { font-family: 'Sora', sans-serif; font-size: 12.5px; font-weight: 700; color: var(--accent); }

.prodi-badge {
  display: inline-flex; align-items: center; gap: 5px;
  padding: 4px 11px;
  background: var(--a-soft); color: var(--accent);
  border: 1px solid rgba(91,141,238,.18);
  border-radius: 50px; font-size: 11.5px; font-weight: 600; white-space: nowrap;
}

.email-cell { color: var(--t2); font-size: 13px; }

.actions { display: flex; gap: 5px; }

.btn-ic {
  width: 31px; height: 31px;
  border: none; border-radius: 7px;
  display: flex; align-items: center; justify-content: center;
  font-size: 12px; cursor: pointer; transition: all .18s;
}

.btn-ic:hover { transform: translateY(-2px); }
.bv { background: var(--a-soft); color: var(--accent); }
.be { background: var(--am-soft); color: var(--amber); }
.bd { background: var(--r-soft); color: var(--red); }
.bv:hover { box-shadow: 0 4px 12px var(--a-glow); }
.be:hover { box-shadow: 0 4px 12px rgba(245,165,36,.28); }
.bd:hover { box-shadow: 0 4px 12px rgba(240,101,122,.28); }

.empty-state { text-align: center; padding: 50px 20px; color: var(--t3); }
.empty-state i { font-size: 36px; display: block; margin-bottom: 10px; }
.empty-state p { font-size: 13px; color: var(--t2); }

/* ============================================
   PRODI PAGE
   ============================================ */
.prodi-top {
  display: grid;
  grid-template-columns: repeat(3,1fr);
  gap: 16px;
  margin-bottom: 20px;
}

.prodi-mini {
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: 14px;
  padding: 20px 22px;
  box-shadow: var(--sh-sm);
}

.prodi-mini .lbl { font-size: 10.5px; font-weight: 700; letter-spacing: .09em; text-transform: uppercase; color: var(--t2); margin-bottom: 8px; }
.prodi-mini .val { font-family: 'Sora', sans-serif; font-size: 30px; font-weight: 800; }

/* ============================================
   REKAP PAGE
   ============================================ */
.rekap-grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 18px; }

.rekap-card {
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: 14px;
  padding: 20px 22px;
  box-shadow: var(--sh-sm);
}

.rekap-card h4 {
  font-family: 'Sora', sans-serif;
  font-size: 13px; font-weight: 700; color: var(--t1);
  margin-bottom: 14px;
  display: flex; align-items: center; gap: 8px;
}

.rekap-card h4 .ico {
  width: 24px; height: 24px; border-radius: 7px;
  background: var(--a-soft); color: var(--accent);
  font-size: 11px; display: flex; align-items: center; justify-content: center;
}

.chart-h { position: relative; height: 200px; }

/* Summary pills grid */
.pills-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 9px; }

.pill {
  background: var(--bg);
  border: 1px solid var(--border);
  border-radius: 9px;
  padding: 11px 13px;
  display: flex; align-items: center; gap: 9px;
}

.pill .p-icon {
  width: 28px; height: 28px;
  border-radius: 7px;
  display: flex; align-items: center; justify-content: center;
  font-size: 12px; flex-shrink: 0;
}

.pill .p-num { font-family: 'Sora', sans-serif; font-size: 17px; font-weight: 800; line-height: 1; }
.pill .p-lbl { font-size: 10.5px; color: var(--t2); margin-top: 2px; }

/* Status bars */
.bar-row { margin-bottom: 11px; }
.bar-labels { display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 5px; }
.bar-labels .bname { color: var(--t2); font-weight: 500; }
.bar-labels .bcount { color: var(--t1); font-weight: 700; font-family: 'Sora', sans-serif; }
.bar-track { height: 6px; background: var(--bg); border-radius: 50px; overflow: hidden; }
.bar-fill { height: 100%; border-radius: 50px; transition: width .6s cubic-bezier(.4,0,.2,1); }

/* ============================================
   MODAL
   ============================================ */
.modal-content {
  background: var(--bg-card) !important;
  border: 1px solid var(--border) !important;
  border-radius: 18px !important;
  color: var(--t1);
  box-shadow: 0 30px 80px rgba(0,0,0,.55) !important;
}

.modal-header { border-bottom: 1px solid var(--border) !important; padding: 20px 24px; }
.modal-title { font-family: 'Sora', sans-serif; font-size: 16px; font-weight: 700; color: var(--t1); }
.btn-close { opacity: .4; }
[data-theme="dark"] .btn-close { filter: invert(1); }
.modal-body { padding: 20px 24px; }
.modal-footer { border-top: 1px solid var(--border) !important; padding: 14px 24px; }

.f-lbl { font-size: 10.5px; font-weight: 700; letter-spacing: .07em; text-transform: uppercase; color: var(--t2); margin-bottom: 5px; display: block; }

.f-inp {
  width: 100%;
  background: var(--bg-input);
  border: 1px solid var(--border);
  border-radius: 8px;
  padding: 9px 12px;
  color: var(--t1);
  font-family: 'DM Sans', sans-serif;
  font-size: 13.5px;
  outline: none;
  -webkit-appearance: none;
  transition: all .2s;
}

.f-inp::placeholder { color: var(--t3); }
.f-inp:focus { border-color: var(--accent); box-shadow: 0 0 0 3px var(--a-soft); }
.f-inp option { background: var(--bg-card); }

.btn-save {
  display: inline-flex; align-items: center; gap: 7px;
  padding: 10px 24px;
  background: var(--accent); color: white;
  border: none; border-radius: 9px;
  font-family: 'Sora', sans-serif; font-size: 13.5px; font-weight: 600;
  cursor: pointer; box-shadow: 0 4px 16px var(--a-glow); transition: all .2s;
}

.btn-save:hover { filter: brightness(1.1); transform: translateY(-1px); }

/* ============================================
   PAGES
   ============================================ */
.page { display: none; animation: up .28s ease; }
.page.active { display: block; }

/* ============================================
   SWEETALERT OVERRIDE
   ============================================ */
.swal2-popup {
  background: var(--bg-card) !important;
  border: 1px solid var(--border) !important;
  border-radius: 16px !important;
  font-family: 'DM Sans', sans-serif !important;
  color: var(--t1) !important;
}

.swal2-title { font-family: 'Sora', sans-serif !important; color: var(--t1) !important; }
.swal2-html-container { color: var(--t2) !important; }
.swal2-confirm { background: var(--accent) !important; border-radius: 8px !important; font-family: 'Sora', sans-serif !important; }
.swal2-cancel  { background: var(--bg) !important; color: var(--t2) !important; border-radius: 8px !important; font-family: 'Sora', sans-serif !important; }
.swal2-icon.swal2-success [class^='swal2-success-line'] { background: var(--green) !important; }
.swal2-icon.swal2-success { border-color: var(--green) !important; }
.swal2-icon.swal2-warning { border-color: var(--amber) !important; color: var(--amber) !important; }
.swal2-icon.swal2-error   { border-color: var(--red) !important; color: var(--red) !important; }
.swal2-icon.swal2-info    { border-color: var(--accent) !important; color: var(--accent) !important; }

/* Scrollbar */
::-webkit-scrollbar { width: 5px; height: 5px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: var(--border); border-radius: 4px; }
</style>
</head>
<body>

<!-- ============================================
     SIDEBAR
     ============================================ -->
<aside class="sidebar">
  <div class="sb-logo">
    <div class="sb-logo-wrap">
      <div class="sb-icon"><i class="fa-solid fa-graduation-cap"></i></div>
      <div class="sb-text">
        <h2>Sistem Informasi<br>Mahasiswa</h2>
        <p>Universitas Negeri Surabaya</p>
      </div>
    </div>
  </div>

  <nav class="nav-sec">
    <div class="nav-lbl">Menu Utama</div>
    <div class="nav-item active" data-page="dashboard" onclick="navigate(this,'dashboard')">
      <div class="nav-ico"><i class="fa-solid fa-table-cells-large"></i></div>
      <span>Dashboard</span>
    </div>
    <div class="nav-item" data-page="mahasiswa" onclick="navigate(this,'mahasiswa')">
      <div class="nav-ico"><i class="fa-solid fa-users"></i></div>
      <span>Mahasiswa</span>
    </div>
    <div class="nav-item" data-page="prodi" onclick="navigate(this,'prodi')">
      <div class="nav-ico"><i class="fa-solid fa-building-columns"></i></div>
      <span>Program Studi</span>
    </div>
    <div class="nav-item" data-page="rekap" onclick="navigate(this,'rekap')">
      <div class="nav-ico"><i class="fa-solid fa-chart-bar"></i></div>
      <span>Rekap Data</span>
    </div>
  </nav>

  <div class="sb-footer">
    <div class="online-badge">
      <div class="dot"></div>
      <span>Sistem Online</span>
    </div>
  </div>
</aside>

<!-- ============================================
     MAIN
     ============================================ -->
<main class="main">

  <!-- ======= DASHBOARD ======= -->
  <div id="page-dashboard" class="page active">
    <div class="topbar">
      <div>
        <h1>Dashboard</h1>
        <p>Pusat data sistem informasi mahasiswa</p>
      </div>
      <div class="topbar-right">
        <div class="tog-wrap">
          <i class="fa-solid fa-moon" id="ico-moon"></i>
          <div class="tog" onclick="toggleTheme()" title="Ganti tema"></div>
          <i class="fa-solid fa-sun" id="ico-sun" style="display:none"></i>
        </div>
        <button class="btn-add" onclick="showTambah()"><i class="fa fa-plus"></i> Tambah Mahasiswa</button>
      </div>
    </div>

    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-label">Total Mahasiswa</div>
        <div class="stat-val blue" id="totalData">—</div>
        <div class="stat-bg-ico"><i class="fa fa-users"></i></div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Program Studi</div>
        <div class="stat-val green" id="totalProdi">—</div>
        <div class="stat-bg-ico"><i class="fa fa-building-columns"></i></div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Status Sistem</div>
        <div class="stat-val amber">Online</div>
        <div class="stat-bg-ico"><i class="fa fa-server"></i></div>
      </div>
    </div>

    <div class="panel">
      <div class="panel-bar">
        <div class="panel-title">Daftar Mahasiswa</div>
        <div class="search-wrap">
          <i class="fa fa-magnifying-glass"></i>
          <input type="text" id="search" class="s-input" placeholder="Cari nama mahasiswa...">
        </div>
      </div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>NIM</th><th>Nama</th><th>Program Studi</th><th>Email</th><th>Aksi</th></tr></thead>
          <tbody id="tbody"></tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ======= MAHASISWA ======= -->
  <div id="page-mahasiswa" class="page">
    <div class="topbar">
      <div>
        <h1>Data Mahasiswa</h1>
        <p>Kelola seluruh data mahasiswa terdaftar</p>
      </div>
      <div class="topbar-right">
        <div class="tog-wrap">
          <i class="fa-solid fa-moon" id="ico-moon2"></i>
          <div class="tog" onclick="toggleTheme()"></div>
          <i class="fa-solid fa-sun" id="ico-sun2" style="display:none"></i>
        </div>
        <button class="btn-add" onclick="showTambah()"><i class="fa fa-plus"></i> Tambah Mahasiswa</button>
      </div>
    </div>

    <div class="panel">
      <div class="panel-bar">
        <div class="panel-title">Semua Mahasiswa</div>
        <div class="search-wrap">
          <i class="fa fa-magnifying-glass"></i>
          <input type="text" id="search2" class="s-input" placeholder="Cari nama mahasiswa...">
        </div>
      </div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>NIM</th><th>Nama</th><th>Program Studi</th><th>Email</th><th>Aksi</th></tr></thead>
          <tbody id="tbody2"></tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ======= PROGRAM STUDI ======= -->
  <div id="page-prodi" class="page">
    <div class="topbar">
      <div>
        <h1>Program Studi</h1>
        <p>Daftar program studi yang terdaftar di sistem</p>
      </div>
      <div class="topbar-right">
        <div class="tog-wrap">
          <i class="fa-solid fa-moon" id="ico-moon3"></i>
          <div class="tog" onclick="toggleTheme()"></div>
          <i class="fa-solid fa-sun" id="ico-sun3" style="display:none"></i>
        </div>
      </div>
    </div>

    <div class="prodi-top">
      <div class="prodi-mini">
        <div class="lbl">Total Program Studi</div>
        <div class="val blue" id="prodiTotal">—</div>
      </div>
      <div class="prodi-mini">
        <div class="lbl">Total Mahasiswa</div>
        <div class="val green" id="prodiMhsTotal">—</div>
      </div>
      <div class="prodi-mini">
        <div class="lbl">Rata-rata per Prodi</div>
        <div class="val amber" style="font-size:20px;padding-top:7px" id="prodiAvg">—</div>
      </div>
    </div>

    <div class="panel">
      <div class="panel-bar">
        <div class="panel-title">Daftar Program Studi</div>
        <div class="search-wrap">
          <i class="fa fa-magnifying-glass"></i>
          <input type="text" id="searchProdi" class="s-input" placeholder="Cari program studi...">
        </div>
      </div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>#</th><th>Nama Program Studi</th><th>Jumlah Mahasiswa</th><th>Distribusi</th></tr></thead>
          <tbody id="tbodyProdi"></tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ======= REKAP DATA ======= -->
  <div id="page-rekap" class="page">
    <div class="topbar">
      <div>
        <h1>Rekap Data</h1>
        <p>Statistik dan distribusi data mahasiswa secara keseluruhan</p>
      </div>
      <div class="topbar-right">
        <div class="tog-wrap">
          <i class="fa-solid fa-moon" id="ico-moon4"></i>
          <div class="tog" onclick="toggleTheme()"></div>
          <i class="fa-solid fa-sun" id="ico-sun4" style="display:none"></i>
        </div>
      </div>
    </div>

    <div class="rekap-grid2">
      <div class="rekap-card">
        <h4><span class="ico"><i class="fa fa-chart-pie"></i></span> Ringkasan Cepat</h4>
        <div class="pills-grid" id="rekapPills"></div>
      </div>
      <div class="rekap-card">
        <h4><span class="ico"><i class="fa fa-venus-mars"></i></span> Distribusi Jenis Kelamin</h4>
        <div class="chart-h"><canvas id="chartGender"></canvas></div>
      </div>
    </div>

    <div class="rekap-grid2">
      <div class="rekap-card">
        <h4><span class="ico"><i class="fa fa-circle-check"></i></span> Status Mahasiswa</h4>
        <div id="barStatus"></div>
      </div>
      <div class="rekap-card">
        <h4><span class="ico"><i class="fa fa-calendar"></i></span> Mahasiswa per Angkatan</h4>
        <div class="chart-h"><canvas id="chartAngkatan"></canvas></div>
      </div>
    </div>
  </div>

</main>

<!-- ============================================
     MODAL FORM
     ============================================ -->
<div class="modal fade" id="modalForm">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-0">
        <h5 class="modal-title">Form Mahasiswa</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="mode">
        <div class="row g-3">
          <div class="col-md-6"><label class="f-lbl">NIM</label><input type="text" id="nim" class="f-inp" placeholder="Nomor Induk Mahasiswa"></div>
          <div class="col-md-6"><label class="f-lbl">Nama Lengkap</label><input type="text" id="nama" class="f-inp" placeholder="Nama lengkap"></div>
          <div class="col-md-6"><label class="f-lbl">Jenis Kelamin</label>
            <select id="jenis_kelamin" class="f-inp"><option value="L">Laki-laki</option><option value="P">Perempuan</option></select>
          </div>
          <div class="col-md-6"><label class="f-lbl">Tanggal Lahir</label><input type="date" id="tanggal_lahir" class="f-inp"></div>
          <div class="col-md-6"><label class="f-lbl">Program Studi</label><input type="text" id="program_studi" class="f-inp" placeholder="Nama program studi"></div>
          <div class="col-md-6"><label class="f-lbl">Angkatan</label><input type="number" id="angkatan" class="f-inp" placeholder="Tahun angkatan"></div>
          <div class="col-md-6"><label class="f-lbl">Email</label><input type="email" id="email" class="f-inp" placeholder="Alamat email"></div>
          <div class="col-md-6"><label class="f-lbl">Status</label>
            <select id="status" class="f-inp"><option value="Aktif">Aktif</option><option value="Cuti">Cuti</option><option value="Lulus">Lulus</option><option value="Drop Out">Drop Out</option></select>
          </div>
          <div class="col-md-6"><label class="f-lbl">Agama</label>
            <select id="agama" class="f-inp"><option>Islam</option><option>Kristen Protestan</option><option>Katolik</option><option>Hindu</option><option>Buddha</option><option>Konghucu</option></select>
          </div>
          <div class="col-md-6"><label class="f-lbl">Hobi</label><input type="text" id="hobi" class="f-inp" placeholder="Hobi"></div>
          <div class="col-12"><label class="f-lbl">Alamat</label><input type="text" id="alamat" class="f-inp" placeholder="Alamat lengkap"></div>
        </div>
      </div>
      <div class="modal-footer border-0">
        <button class="btn-save" onclick="simpan()"><i class="fa fa-save"></i> Simpan Data</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
/* ============================================
   GLOBAL STATE
   ============================================ */
const api = '/api/mahasiswa';
let modal = new bootstrap.Modal(document.getElementById('modalForm'));
let allData = [];
let chartG = null, chartA = null;

/* ============================================
   THEME
   ============================================ */
function toggleTheme() {
  const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
  document.documentElement.setAttribute('data-theme', isDark ? 'light' : 'dark');
  syncThemeIcons(!isDark);
  if (allData.length) buildRekap(allData);
}

function syncThemeIcons(isLight) {
  for (let i = 1; i <= 4; i++) {
    const sfx = i === 1 ? '' : i;
    const m = document.getElementById('ico-moon' + sfx);
    const s = document.getElementById('ico-sun' + sfx);
    if (m) m.style.display = isLight ? 'none' : '';
    if (s) s.style.display = isLight ? '' : 'none';
  }
}

/* ============================================
   NAVIGATION
   ============================================ */
function navigate(el, page) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
  document.getElementById('page-' + page).classList.add('active');
  el.classList.add('active');

  if (page === 'prodi') buildProdiPage(allData, '');
  if (page === 'rekap') buildRekap(allData);
  if (page === 'mahasiswa') renderTable(allData, 'tbody2');
}

/* ============================================
   LOAD DATA
   ============================================ */
function loadData(keyword = '') {
  fetch(api + '?nama=' + keyword)
    .then(r => r.json())
    .then(data => {
      allData = data;
      document.getElementById('totalData').innerText = data.length;
      const prodiSet = new Set(data.map(d => d.program_studi).filter(Boolean));
      document.getElementById('totalProdi').innerText = prodiSet.size;
      renderTable(data, 'tbody');
    });
}

function renderTable(data, id) {
  const el = document.getElementById(id);
  if (!data.length) {
    el.innerHTML = `<tr><td colspan="5"><div class="empty-state"><i class="fa fa-inbox"></i><p>Tidak ada data ditemukan</p></div></td></tr>`;
    return;
  }
  el.innerHTML = data.map(d => `
    <tr>
      <td class="nim-cell">${d.nim}</td>
      <td style="font-weight:500">${d.nama}</td>
      <td><span class="prodi-badge">${d.program_studi ?? '-'}</span></td>
      <td class="email-cell">${d.email ?? '-'}</td>
      <td><div class="actions">
        <button class="btn-ic bv" onclick="detail('${d.nim}')" title="Detail"><i class="fa fa-eye"></i></button>
        <button class="btn-ic be" onclick="edit('${d.nim}')" title="Edit"><i class="fa fa-pen"></i></button>
        <button class="btn-ic bd" onclick="hapus('${d.nim}')" title="Hapus"><i class="fa fa-trash"></i></button>
      </div></td>
    </tr>`).join('');
}

loadData();

document.getElementById('search').addEventListener('keyup', function () { loadData(this.value); });
document.getElementById('search2').addEventListener('keyup', function () {
  const q = this.value.toLowerCase();
  renderTable(allData.filter(d => d.nama.toLowerCase().includes(q)), 'tbody2');
});

/* ============================================
   PROGRAM STUDI PAGE
   ============================================ */
function buildProdiPage(data, keyword) {
  const map = {};
  data.forEach(d => { const p = d.program_studi || 'Tidak Diketahui'; map[p] = (map[p] || 0) + 1; });
  const entries = Object.entries(map).sort((a,b) => b[1]-a[1]);
  const filtered = keyword ? entries.filter(([n]) => n.toLowerCase().includes(keyword.toLowerCase())) : entries;
  const total = data.length;

  document.getElementById('prodiTotal').innerText = entries.length;
  document.getElementById('prodiMhsTotal').innerText = total;
  document.getElementById('prodiAvg').innerText = entries.length ? (total / entries.length).toFixed(1) : '0';

  if (!filtered.length) {
    document.getElementById('tbodyProdi').innerHTML = `<tr><td colspan="4"><div class="empty-state"><i class="fa fa-inbox"></i><p>Program studi tidak ditemukan</p></div></td></tr>`;
    return;
  }

  document.getElementById('tbodyProdi').innerHTML = filtered.map(([name, count], i) => `
    <tr>
      <td style="color:var(--t2);font-size:12px;font-weight:700">${i+1}</td>
      <td><span class="prodi-badge">${name}</span></td>
      <td style="font-family:'Sora',sans-serif;font-weight:800;font-size:18px;color:var(--accent)">${count}</td>
      <td>
        <div style="display:flex;align-items:center;gap:10px">
          <div style="flex:1;height:5px;background:var(--bg);border-radius:50px;overflow:hidden">
            <div style="height:100%;width:${total?(count/total*100).toFixed(1):0}%;background:var(--accent);border-radius:50px"></div>
          </div>
          <span style="font-size:11.5px;color:var(--t2);width:38px;text-align:right">${total?(count/total*100).toFixed(1):0}%</span>
        </div>
      </td>
    </tr>`).join('');
}

document.getElementById('searchProdi').addEventListener('keyup', function () { buildProdiPage(allData, this.value); });

/* ============================================
   REKAP DATA PAGE
   ============================================ */
function cssVar(v) { return getComputedStyle(document.documentElement).getPropertyValue(v).trim(); }

function buildRekap(data) {
  const accent = cssVar('--accent'), green = cssVar('--green'), amber = cssVar('--amber'), red = cssVar('--red');
  const textC = cssVar('--t2'), gridC = document.documentElement.getAttribute('data-theme') === 'dark'
    ? 'rgba(255,255,255,.05)' : 'rgba(0,0,0,.06)';

  const laki = data.filter(d => d.jenis_kelamin === 'L').length;
  const perempuan = data.length - laki;
  const aktif = data.filter(d => d.status === 'Aktif').length;
  const prodiSet = new Set(data.map(d => d.program_studi).filter(Boolean));

  // Pills
  document.getElementById('rekapPills').innerHTML = [
    { ico: 'fa-users', col: accent, bg: 'a-soft', n: data.length, l: 'Total Mahasiswa' },
    { ico: 'fa-circle-check', col: green, bg: 'g-soft', n: aktif, l: 'Mahasiswa Aktif' },
    { ico: 'fa-mars', col: accent, bg: 'a-soft', n: laki, l: 'Laki-laki' },
    { ico: 'fa-venus', col: red, bg: 'r-soft', n: perempuan, l: 'Perempuan' },
    { ico: 'fa-building-columns', col: amber, bg: 'am-soft', n: prodiSet.size, l: 'Program Studi' },
    { ico: 'fa-percent', col: green, bg: 'g-soft', n: data.length ? ((aktif/data.length)*100).toFixed(0)+'%' : '0%', l: 'Tingkat Aktif' },
  ].map(p => `
    <div class="pill">
      <div class="p-icon" style="background:var(--${p.bg});color:${p.col}"><i class="fa ${p.ico}"></i></div>
      <div><div class="p-num" style="color:${p.col}">${p.n}</div><div class="p-lbl">${p.l}</div></div>
    </div>`).join('');

  // Gender doughnut
  if (chartG) chartG.destroy();
  chartG = new Chart(document.getElementById('chartGender').getContext('2d'), {
    type: 'doughnut',
    data: { labels: ['Laki-laki','Perempuan'], datasets: [{ data: [laki, perempuan], backgroundColor: [accent, red], borderWidth: 0, hoverOffset: 6 }] },
    options: {
      responsive: true, maintainAspectRatio: false, cutout: '65%',
      plugins: { legend: { position: 'bottom', labels: { color: textC, font: { family: 'DM Sans', size: 12 }, padding: 14, boxWidth: 10 } } }
    }
  });

  // Status bars
  const statusMap = {}, sColors = { Aktif: green, Cuti: amber, Lulus: accent, 'Drop Out': red };
  data.forEach(d => { const s = d.status || 'Lainnya'; statusMap[s] = (statusMap[s]||0)+1; });
  const maxS = Math.max(...Object.values(statusMap), 1);
  document.getElementById('barStatus').innerHTML = Object.entries(statusMap).sort((a,b)=>b[1]-a[1]).map(([s,c]) => `
    <div class="bar-row">
      <div class="bar-labels"><span class="bname">${s}</span><span class="bcount">${c}</span></div>
      <div class="bar-track"><div class="bar-fill" style="width:${(c/maxS*100).toFixed(1)}%;background:${sColors[s]||accent}"></div></div>
    </div>`).join('');

  // Angkatan bar chart
  const angMap = {};
  data.forEach(d => { if (d.angkatan) angMap[d.angkatan] = (angMap[d.angkatan]||0)+1; });
  const angEntries = Object.entries(angMap).sort((a,b)=>a[0]-b[0]);

  if (chartA) chartA.destroy();
  chartA = new Chart(document.getElementById('chartAngkatan').getContext('2d'), {
    type: 'bar',
    data: { labels: angEntries.map(e=>e[0]), datasets: [{ label: 'Mahasiswa', data: angEntries.map(e=>e[1]), backgroundColor: accent+'bb', borderRadius: 5, borderSkipped: false }] },
    options: {
      responsive: true, maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: {
        x: { ticks: { color: textC, font: { family: 'DM Sans' } }, grid: { color: gridC } },
        y: { ticks: { color: textC, stepSize: 1, font: { family: 'DM Sans' } }, grid: { color: gridC }, beginAtZero: true }
      }
    }
  });
}

/* ============================================
   CRUD
   ============================================ */
function showTambah() {
  document.getElementById('mode').value = 'tambah';
  document.getElementById('nim').readOnly = false;
  document.querySelectorAll('#modalForm input:not([type=hidden])').forEach(e => e.value = '');
  modal.show();
}

function simpan() {
  const g = id => document.getElementById(id).value;
  const data = { nim:g('nim'),nama:g('nama'),jenis_kelamin:g('jenis_kelamin'),alamat:g('alamat'),tanggal_lahir:g('tanggal_lahir'),program_studi:g('program_studi'),angkatan:g('angkatan'),email:g('email'),status:g('status'),agama:g('agama'),hobi:g('hobi') };
  const mv = g('mode');
  fetch(mv==='edit' ? api+'/'+data.nim : api, {
    method: mv==='edit' ? 'PUT' : 'POST',
    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
    body: JSON.stringify(data)
  })
  .then(async r => { if (!r.ok) throw await r.text(); return r.json(); })
  .then(() => { modal.hide(); loadData(); Swal.fire({ icon:'success', title:'Berhasil', text:'Data berhasil disimpan' }); })
  .catch(() => { Swal.fire({ icon:'error', title:'Gagal', text:'Periksa input atau data sudah ada' }); });
}

function edit(nim) {
  fetch(api+'/'+nim).then(r=>r.json()).then(d => {
    document.getElementById('mode').value = 'edit';
    ['nim','nama','jenis_kelamin','alamat','tanggal_lahir','program_studi','angkatan','email','status','agama','hobi'].forEach(k => { document.getElementById(k).value = d[k]??''; });
    document.getElementById('nim').readOnly = true;
    modal.show();
  });
}

function detail(nim) {
  fetch(api+'/'+nim).then(r=>r.json()).then(d => {
    Swal.fire({ title: d.nama, icon: 'info',
      html: `<div style="text-align:left;line-height:2;font-size:13.5px">
        <b>NIM</b>: ${d.nim}<br><b>Prodi</b>: ${d.program_studi}<br><b>Angkatan</b>: ${d.angkatan}<br>
        <b>Email</b>: ${d.email}<br><b>Alamat</b>: ${d.alamat}<br><b>Status</b>: ${d.status}<br><b>Agama</b>: ${d.agama}
      </div>`
    });
  });
}

function hapus(nim) {
  Swal.fire({ title:'Hapus data ini?', text:'Tindakan ini tidak dapat dibatalkan.', icon:'warning',
    showCancelButton:true, confirmButtonText:'Hapus', cancelButtonText:'Batal'
  }).then(r => {
    if (r.isConfirmed) {
      fetch(api+'/'+nim, { method:'DELETE' })
        .then(() => { loadData(); Swal.fire('Terhapus!','Data berhasil dihapus.','success'); });
    }
  });
}
</script>
</body>
</html>