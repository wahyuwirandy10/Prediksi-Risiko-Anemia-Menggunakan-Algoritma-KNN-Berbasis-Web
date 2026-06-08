<?php
// includes/sidebar.php
$current_page = basename($_SERVER['PHP_SELF'], '.php');
$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
<title><?= $page_title ?? 'Prediksi Anemia' ?> — Prediksi Anemia</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{
  --primary:#6c63ff;--primary-dark:#5a52e0;--primary-light:#8b85ff;
  --accent:#00d4aa;--accent2:#ff6b9d;--accent3:#ffd166;
  --bg:#0a0a14;--surface:#12121e;--surface2:#1a1a2e;--surface3:#22223a;
  --border:rgba(255,255,255,0.07);--border2:rgba(255,255,255,0.12);
  --text:#f0f0ff;--text-muted:#8888aa;
  --sidebar-w:260px;--topbar-h:64px;
  --success:#22c55e;--danger:#ef4444;--warning:#f59e0b;--info:#3b82f6;
}
html{-webkit-text-size-adjust:100%}
body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;display:flex;overflow-x:hidden}
::-webkit-scrollbar{width:4px}::-webkit-scrollbar-track{background:transparent}::-webkit-scrollbar-thumb{background:rgba(108,99,255,0.3);border-radius:3px}

/* ── OVERLAY ── */
.sidebar-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);backdrop-filter:blur(4px);z-index:99}
.sidebar-overlay.show{display:block}

/* ── SIDEBAR ── */
.sidebar{width:var(--sidebar-w);min-height:100vh;background:var(--surface);border-right:1px solid var(--border);display:flex;flex-direction:column;position:fixed;top:0;left:0;bottom:0;z-index:100;transition:transform 0.3s cubic-bezier(.4,0,.2,1);will-change:transform}
.sidebar.closed{transform:translateX(-100%)}
.sidebar-logo{padding:20px 18px;display:flex;align-items:center;gap:12px;border-bottom:1px solid var(--border)}
.logo-icon{width:40px;height:40px;background:linear-gradient(135deg,var(--primary),var(--accent));border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;box-shadow:0 6px 20px rgba(108,99,255,0.4)}
.logo-text{font-family:'Space Grotesk',sans-serif;font-size:17px;font-weight:700;background:linear-gradient(135deg,#fff,var(--primary-light));-webkit-background-clip:text;-webkit-text-fill-color:transparent}
.logo-ver{font-size:10px;color:var(--text-muted);margin-top:1px}
.sidebar-nav{flex:1;padding:14px 10px;overflow-y:auto}
.nav-section{margin-bottom:20px}
.nav-section-label{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:var(--text-muted);padding:0 10px;margin-bottom:6px}
.nav-item{display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:12px;color:var(--text-muted);text-decoration:none;font-size:14px;font-weight:500;transition:all 0.2s;margin-bottom:2px;position:relative;-webkit-tap-highlight-color:transparent}
.nav-item:hover,.nav-item:active{background:rgba(108,99,255,0.08);color:var(--text)}
.nav-item.active{background:linear-gradient(135deg,rgba(108,99,255,0.2),rgba(108,99,255,0.1));color:var(--primary-light);font-weight:600}
.nav-item.active::before{content:'';position:absolute;left:0;top:20%;bottom:20%;width:3px;background:var(--primary);border-radius:0 2px 2px 0}
.nav-icon{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;background:rgba(255,255,255,0.04)}
.nav-item.active .nav-icon{background:rgba(108,99,255,0.2)}
.sidebar-footer{padding:14px 10px;border-top:1px solid var(--border)}
.user-card{display:flex;align-items:center;gap:10px;padding:10px 12px;background:var(--surface2);border-radius:12px;cursor:pointer;transition:all 0.2s;text-decoration:none;color:inherit}
.user-card:active{background:var(--surface3)}
.user-avatar{width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,var(--primary),var(--accent2));display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;flex-shrink:0;color:#fff}
.user-name{font-size:13px;font-weight:600;line-height:1.3}
.user-role{font-size:11px;color:var(--text-muted)}

/* ── TOPBAR & MAIN ── */
.main-wrapper{flex:1;margin-left:var(--sidebar-w);display:flex;flex-direction:column;min-height:100vh;transition:margin 0.3s}
.topbar{height:var(--topbar-h);background:var(--surface);border-bottom:1px solid var(--border);display:flex;align-items:center;padding:0 20px;gap:12px;position:sticky;top:0;z-index:50}
.topbar-left{flex:1;min-width:0}
.page-title{font-family:'Space Grotesk',sans-serif;font-size:17px;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.page-breadcrumb{font-size:11px;color:var(--text-muted);margin-top:1px}
.topbar-right{display:flex;align-items:center;gap:8px;flex-shrink:0}
.topbar-btn{width:38px;height:38px;background:var(--surface2);border:1px solid var(--border);border-radius:10px;display:flex;align-items:center;justify-content:center;color:var(--text-muted);cursor:pointer;transition:all 0.2s;text-decoration:none;flex-shrink:0;-webkit-tap-highlight-color:transparent}
.topbar-btn:active{background:var(--surface3);color:var(--text)}
.menu-btn{display:none}
.content{flex:1;padding:20px;overflow-x:hidden}

/* ── CARDS ── */
.card{background:var(--surface);border:1px solid var(--border);border-radius:18px;padding:20px}
.card-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;gap:10px}
.card-title{font-family:'Space Grotesk',sans-serif;font-size:15px;font-weight:700;display:flex;align-items:center;gap:8px}

/* ── BADGES ── */
.badge{display:inline-flex;align-items:center;gap:4px;padding:3px 9px;border-radius:20px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.3px}
.badge-success{background:rgba(34,197,94,0.12);color:#86efac;border:1px solid rgba(34,197,94,0.2)}
.badge-danger{background:rgba(239,68,68,0.12);color:#fca5a5;border:1px solid rgba(239,68,68,0.2)}
.badge-warning{background:rgba(245,158,11,0.12);color:#fde68a;border:1px solid rgba(245,158,11,0.2)}
.badge-info{background:rgba(59,130,246,0.12);color:#93c5fd;border:1px solid rgba(59,130,246,0.2)}
.badge-primary{background:rgba(108,99,255,0.15);color:var(--primary-light);border:1px solid rgba(108,99,255,0.25)}

/* ── FORMS ── */
.form-group{margin-bottom:18px}
.form-label{display:block;font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:7px}
.form-control{width:100%;padding:12px 16px;background:var(--surface2);border:1.5px solid var(--border);border-radius:12px;color:var(--text);font-size:15px;font-family:inherit;outline:none;transition:all 0.3s;-webkit-appearance:none;appearance:none}
.form-control:focus{border-color:var(--primary);background:rgba(108,99,255,0.06);box-shadow:0 0 0 3px rgba(108,99,255,0.12)}
select.form-control option{background:var(--surface2)}
.input-wrap{position:relative}
.input-wrap .fi{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:15px;pointer-events:none}
.input-wrap .form-control{padding-left:42px}

/* ── BUTTONS ── */
.btn{display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border-radius:12px;font-size:14px;font-weight:600;font-family:inherit;cursor:pointer;border:none;transition:all 0.2s;text-decoration:none;-webkit-tap-highlight-color:transparent;touch-action:manipulation}
.btn-primary{background:linear-gradient(135deg,var(--primary),var(--primary-dark));color:#fff}
.btn-primary:active{opacity:0.85}
.btn-outline{background:transparent;color:var(--text-muted);border:1px solid var(--border)}
.btn-outline:active{background:var(--surface2);color:var(--text)}
.btn-danger{background:rgba(239,68,68,0.15);color:#fca5a5;border:1px solid rgba(239,68,68,0.2)}
.btn-sm{padding:7px 13px;font-size:12px}
.btn-lg{padding:13px 24px;font-size:15px}

/* ── TABLES ── */
.table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch;border-radius:12px}
table{width:100%;border-collapse:collapse;min-width:600px}
th{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--text-muted);padding:12px 14px;text-align:left;border-bottom:1px solid var(--border);white-space:nowrap}
td{padding:13px 14px;font-size:13px;border-bottom:1px solid rgba(255,255,255,0.03)}
tr:last-child td{border-bottom:none}
tr:hover td{background:rgba(108,99,255,0.04)}

/* ── STAT GRID ── */
.stat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:20px}
.stat-card{background:var(--surface);border:1px solid var(--border);border-radius:18px;padding:18px;position:relative;overflow:hidden;transition:all 0.3s}
.stat-card::before{content:'';position:absolute;top:0;right:0;width:70px;height:70px;border-radius:50%;background:var(--card-color,var(--primary));opacity:0.08;transform:translate(20px,-20px)}
.stat-icon{width:40px;height:40px;border-radius:11px;display:flex;align-items:center;justify-content:center;font-size:18px;margin-bottom:12px}
.stat-value{font-family:'Space Grotesk',sans-serif;font-size:26px;font-weight:700;line-height:1;margin-bottom:5px}
.stat-label{font-size:12px;color:var(--text-muted)}
.stat-trend{display:flex;align-items:center;gap:4px;font-size:11px;margin-top:6px}
.trend-up{color:var(--success)}.trend-down{color:var(--danger)}

/* ── ALERTS ── */
.alert{border-radius:12px;padding:12px 16px;font-size:13px;display:flex;align-items:center;gap:10px;margin-bottom:16px}
.alert-error{background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.25);color:#fca5a5}
.alert-success{background:rgba(34,197,94,0.1);border:1px solid rgba(34,197,94,0.25);color:#86efac}
.alert-info{background:rgba(59,130,246,0.1);border:1px solid rgba(59,130,246,0.25);color:#93c5fd}

/* ── LAYOUT GRIDS ── */
.dashboard-grid{display:grid;grid-template-columns:1fr 340px;gap:16px;margin-bottom:20px}
.two-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px}

/* ── DESKTOP: sidebar open ── */
@media(min-width:901px){
  .sidebar{transform:translateX(0) !important}
  .menu-btn{display:none !important}
  .main-wrapper{margin-left:var(--sidebar-w)}
}

/* ── TABLET ── */
@media(max-width:900px){
  .sidebar{transform:translateX(-100%)}
  .sidebar.open{transform:translateX(0)}
  .main-wrapper{margin-left:0}
  .menu-btn{display:flex !important}
  .stat-grid{grid-template-columns:repeat(2,1fr)}
  .dashboard-grid{grid-template-columns:1fr}
  .two-grid{grid-template-columns:1fr}
  .topbar-pred-btn{display:none}
}

/* ── MOBILE ── */
@media(max-width:600px){
  :root{--topbar-h:58px}
  .content{padding:14px}
  .topbar{padding:0 14px;gap:10px}
  .stat-grid{grid-template-columns:1fr 1fr;gap:10px}
  .stat-card{padding:14px;border-radius:14px}
  .stat-value{font-size:22px}
  .stat-icon{width:36px;height:36px;font-size:16px;margin-bottom:10px}
  .card{padding:16px;border-radius:14px}
  .card-header{flex-wrap:wrap}
  /* History card mobile stacked */
  .history-card-inner{grid-template-columns:auto 1fr !important;grid-template-rows:auto auto;gap:12px !important;padding:14px 16px !important}
  .hc-params{display:none !important}
  .hc-actions{grid-column:2;justify-self:end;align-self:start}
  /* Pred grid mobile */
  .pred-grid{grid-template-columns:1fr !important}
  .info-panel .param-ref:last-child{display:none}
  /* Profile grid */
  .profile-grid{grid-template-columns:1fr !important}
}

@media(max-width:400px){
  .stat-grid{grid-template-columns:1fr}
  .page-breadcrumb{display:none}
}
.user-avatar-img{
  width:36px;
  height:36px;
  border-radius:10px;
  object-fit:cover;
  flex-shrink:0;
  border:1px solid var(--border2);
}
.profile-avatar-img{
  width:90px;
  height:90px;
  border-radius:24px;
  object-fit:cover;
  border:2px solid var(--border2);
}
</style>
</head>
<body>

<!-- Overlay for mobile sidebar -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-logo">
    <div class="logo-icon">🩸</div>
    <div>
      <div class="logo-text">Prediksi Anemia</div>
      <div class="logo-ver">v1.0 · Skripsi 2026</div>
    </div>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section">
      <div class="nav-section-label">Menu Utama</div>
      <a href="dashboard.php" class="nav-item <?= $current_page==='dashboard'?'active':'' ?>" onclick="closeSidebar()">
        <div class="nav-icon"><i class="bi bi-grid-fill"></i></div>Dashboard
      </a>
      <a href="prediksi.php" class="nav-item <?= $current_page==='prediksi'?'active':'' ?>" onclick="closeSidebar()">
        <div class="nav-icon"><i class="bi bi-cpu-fill"></i></div>Prediksi Anemia
      </a>
      <a href="riwayat.php" class="nav-item <?= $current_page==='riwayat'?'active':'' ?>" onclick="closeSidebar()">
        <div class="nav-icon"><i class="bi bi-clock-history"></i></div>Riwayat Prediksi
      </a>
    </div>
    <div class="nav-section">
      <div class="nav-section-label">Akun</div>
      <a href="profile.php" class="nav-item <?= $current_page==='profile'?'active':'' ?>" onclick="closeSidebar()">
        <div class="nav-icon"><i class="bi bi-person-circle"></i></div>Profil Saya
      </a>
      <a href="logout.php" class="nav-item" style="color:#fca5a5">
        <div class="nav-icon" style="color:#ef4444"><i class="bi bi-box-arrow-left"></i></div>Keluar
      </a>
    </div>
  </nav>
  <div class="sidebar-footer">
    <a href="profile.php" class="user-card" onclick="closeSidebar()">
    <?php
    $avatar = !empty($user['avatar']) ? 'uploads/avatars/' . $user['avatar'] : '';
    ?>

    <?php if($avatar && file_exists($avatar)): ?>
    <img src="<?= htmlspecialchars($avatar) ?>" class="user-avatar-img">
    <?php else: ?>
    <div class="user-avatar"><?= strtoupper(substr($user['nama']??'U',0,1)) ?></div>
    <?php endif; ?>
      <div>
        <div class="user-name"><?= htmlspecialchars($user['nama']??'User') ?></div>
        <div class="user-role"><?= ucfirst($user['role']??'user') ?> · <?= $user['umur']??'-' ?> thn</div>
      </div>
    </a>
  </div>
</aside>

<!-- MAIN WRAPPER -->
<div class="main-wrapper">
<div class="topbar">
  <button onclick="openSidebar()" class="topbar-btn menu-btn" aria-label="Menu">
    <i class="bi bi-list" style="font-size:20px"></i>
  </button>
  <div class="topbar-left">
    <div class="page-title"><?= $page_title??'Dashboard' ?></div>
    <div class="page-breadcrumb">Prediksi Anemia / <?= $page_title??'Dashboard' ?></div>
  </div>
  <div class="topbar-right">
    <a href="prediksi.php" class="btn btn-primary btn-sm topbar-pred-btn">
      <i class="bi bi-plus-lg"></i><span style="white-space:nowrap">Prediksi Baru</span>
    </a>
    <a href="profile.php" class="topbar-btn"><i class="bi bi-person-fill" style="font-size:16px"></i></a>
  </div>
</div>
<div class="content">

<script>
function openSidebar(){
  document.getElementById('sidebar').classList.add('open');
  document.getElementById('sidebarOverlay').classList.add('show');
  document.body.style.overflow='hidden';
}
function closeSidebar(){
  document.getElementById('sidebar').classList.remove('open');
  document.getElementById('sidebarOverlay').classList.remove('show');
  document.body.style.overflow='';
}
// Close on ESC
document.addEventListener('keydown',e=>{if(e.key==='Escape')closeSidebar()});
</script>
