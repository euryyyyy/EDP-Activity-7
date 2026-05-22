<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SIS &mdash; Student Information System</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">
<style>
:root{
  --bg:#0a0f1e;
  --surface:#111827;
  --surface2:#1a2235;
  --border:#1e2d45;
  --accent:#3b82f6;
  --accent2:#60a5fa;
  --accent-glow:rgba(59,130,246,0.15);
  --text:#e8edf5;
  --text2:#8899b4;
  --text3:#4a5a72;
  --danger:#ef4444;
  --success:#10b981;
  --warning:#f59e0b;
  --font-head:'Syne',sans-serif;
  --font-body:'DM Sans',sans-serif;
  --radius:10px;
  --radius-lg:16px;
  --sidebar:240px;
}
*{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%;background:var(--bg);color:var(--text);font-family:var(--font-body);font-size:14px;line-height:1.6}
a{color:var(--accent2);text-decoration:none}
a:hover{text-decoration:underline}
input,select,textarea{
  width:100%;padding:10px 14px;background:var(--surface2);border:1px solid var(--border);
  border-radius:var(--radius);color:var(--text);font-family:var(--font-body);font-size:14px;
  outline:none;transition:border-color .2s,box-shadow .2s
}
input:focus,select:focus,textarea:focus{border-color:var(--accent);box-shadow:0 0 0 3px var(--accent-glow)}
input::placeholder{color:var(--text3)}
select option{background:var(--surface2)}
label{display:block;font-size:12px;font-weight:500;color:var(--text2);margin-bottom:6px;letter-spacing:.04em;text-transform:uppercase}
.btn{
  display:inline-flex;align-items:center;gap:8px;padding:10px 20px;
  background:var(--accent);color:#fff;border:none;border-radius:var(--radius);
  font-family:var(--font-body);font-size:14px;font-weight:500;cursor:pointer;
  transition:opacity .2s,transform .1s;white-space:nowrap
}
.btn:hover{opacity:.88}
.btn:active{transform:scale(.98)}
.btn-ghost{background:transparent;border:1px solid var(--border);color:var(--text2)}
.btn-ghost:hover{border-color:var(--accent);color:var(--accent2);opacity:1}
.btn-danger{background:var(--danger)}
.btn-success{background:var(--success)}
.btn-warning{background:var(--warning);color:#1a1a1a}
.btn-sm{padding:6px 14px;font-size:12px}
.card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);padding:24px}
.field{margin-bottom:18px}
.alert{padding:12px 16px;border-radius:var(--radius);font-size:13px;margin-bottom:16px;display:flex;align-items:flex-start;gap:10px}
.alert-error{background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);color:#fca5a5}
.alert-success{background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.3);color:#6ee7b7}
.alert-info{background:rgba(59,130,246,.1);border:1px solid rgba(59,130,246,.3);color:#93c5fd}
.badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:500;letter-spacing:.03em}
.badge-blue{background:rgba(59,130,246,.15);color:#93c5fd}
.badge-green{background:rgba(16,185,129,.15);color:#6ee7b7}
.badge-amber{background:rgba(245,158,11,.15);color:#fcd34d}
.badge-red{background:rgba(239,68,68,.15);color:#fca5a5}
.badge-purple{background:rgba(139,92,246,.15);color:#c4b5fd}
.badge-gray{background:rgba(100,116,139,.15);color:#94a3b8}

/* Modal */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:1000;align-items:center;justify-content:center;padding:20px}
.modal-overlay.open{display:flex}
.modal{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);width:100%;max-width:520px;max-height:90vh;overflow-y:auto}
.modal-header{padding:20px 24px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
.modal-title{font-family:var(--font-head);font-size:16px;font-weight:600}
.modal-close{background:none;border:none;color:var(--text2);cursor:pointer;font-size:20px;line-height:1;padding:4px}
.modal-close:hover{color:var(--text)}
.modal-body{padding:24px}

<?php $inner_pages = ['dashboard','reports','user_management','enrollment_tx','borrowing_tx','payment_tx']; ?>
<?php if (in_array($page, $inner_pages) && isset($_SESSION['logged_in'])): ?>
.layout{display:flex;min-height:100vh}
.sidebar{
  width:var(--sidebar);min-width:var(--sidebar);background:var(--surface);
  border-right:1px solid var(--border);display:flex;flex-direction:column;
  position:sticky;top:0;height:100vh;overflow-y:auto
}
.sidebar-brand{padding:24px 20px 20px;border-bottom:1px solid var(--border)}
.brand-icon{
  width:36px;height:36px;background:var(--accent);border-radius:10px;
  display:flex;align-items:center;justify-content:center;margin-bottom:12px;
  font-family:var(--font-head);font-weight:800;font-size:16px;color:#fff
}
.brand-name{font-family:var(--font-head);font-size:15px;font-weight:700;color:var(--text)}
.brand-sub{font-size:11px;color:var(--text3);margin-top:2px}
.nav{padding:16px 12px;flex:1}
.nav-section{font-size:10px;font-weight:600;color:var(--text3);letter-spacing:.08em;text-transform:uppercase;padding:0 8px;margin:16px 0 6px}
.nav-item{
  display:flex;align-items:center;gap:10px;padding:9px 10px;
  border-radius:var(--radius);color:var(--text2);font-size:13px;font-weight:400;
  cursor:pointer;transition:all .15s;margin-bottom:2px;text-decoration:none
}
.nav-item:hover{background:var(--surface2);color:var(--text);text-decoration:none}
.nav-item.active{background:var(--accent-glow);color:var(--accent2);font-weight:500}
.nav-item svg{width:16px;height:16px;flex-shrink:0;opacity:.7}
.nav-item.active svg{opacity:1}
.sidebar-foot{padding:16px 20px;border-top:1px solid var(--border)}
.user-row{display:flex;align-items:center;gap:10px}
.user-ava{
  width:32px;height:32px;border-radius:50%;background:var(--accent);
  display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:#fff;flex-shrink:0
}
.user-name{font-size:13px;font-weight:500;color:var(--text)}
.user-role{font-size:11px;color:var(--text3)}
.main-content{flex:1;display:flex;flex-direction:column;min-width:0}
.topbar{
  height:56px;background:var(--surface);border-bottom:1px solid var(--border);
  display:flex;align-items:center;padding:0 28px;gap:16px;position:sticky;top:0;z-index:10
}
.topbar-title{font-family:var(--font-head);font-size:16px;font-weight:600;color:var(--text);flex:1}
.topbar-meta{font-size:12px;color:var(--text3)}
.page-body{padding:28px;flex:1}
.page-header{margin-bottom:24px}
.page-title{font-family:var(--font-head);font-size:22px;font-weight:700;color:var(--text)}
.page-desc{font-size:13px;color:var(--text2);margin-top:4px}
table{width:100%;border-collapse:collapse}
th{text-align:left;padding:10px 14px;font-size:11px;font-weight:600;color:var(--text3);letter-spacing:.06em;text-transform:uppercase;border-bottom:1px solid var(--border)}
td{padding:11px 14px;font-size:13px;color:var(--text);border-bottom:1px solid var(--border)}
tr:last-child td{border-bottom:none}
tr:hover td{background:var(--surface2)}
<?php endif; ?>
</style>
</head>
<body>

<?php if (in_array($page, $inner_pages) && isset($_SESSION['logged_in'])): ?>
<div class="layout">
<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="brand-icon">S</div>
    <div class="brand-name">SIS Portal</div>
    <div class="brand-sub">Student Information System</div>
  </div>
  <nav class="nav">
    <div class="nav-section">Main</div>
    <a href="index.php?page=dashboard" class="nav-item <?= $page==='dashboard'?'active':'' ?>">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
      Dashboard
    </a>
    <a href="index.php?page=reports" class="nav-item <?= $page==='reports'?'active':'' ?>">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M9 17v-2m3 2v-4m3 4v-6M5 20h14a2 2 0 002-2V6l-5-5H5a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
      Report Generator
    </a>
    <div class="nav-section">Transactions</div>
    <a href="index.php?page=enrollment_tx" class="nav-item <?= $page==='enrollment_tx'?'active':'' ?>">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
      Course Enrollments
    </a>
    <a href="index.php?page=borrowing_tx" class="nav-item <?= $page==='borrowing_tx'?'active':'' ?>">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
      Library Borrowings
    </a>
    <a href="index.php?page=payment_tx" class="nav-item <?= $page==='payment_tx'?'active':'' ?>">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M9 8h6m-5 0a3 3 0 110 6h5m0 0a3 3 0 11-6 0m6 0v2m-6-8V4m3 16v-2"/></svg>
      Tuition Payments
    </a>
    <?php if ($_SESSION['role'] === 'Administrator'): ?>
    <div class="nav-section">Administration</div>
    <a href="index.php?page=user_management" class="nav-item <?= $page==='user_management'?'active':'' ?>">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197"/></svg>
      User Management
    </a>
    <?php endif; ?>
    <div class="nav-section">Info</div>
    <a href="index.php?page=about" class="nav-item">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M12 16v-4m0-4h.01"/></svg>
      About the Program
    </a>
  </nav>
  <div class="sidebar-foot">
    <div class="user-row">
      <div class="user-ava"><?= strtoupper(substr($_SESSION['name']??'A',0,1)) ?></div>
      <div>
        <div class="user-name"><?= htmlspecialchars($_SESSION['name']??'Admin') ?></div>
        <div class="user-role"><?= htmlspecialchars($_SESSION['role']??'Administrator') ?></div>
      </div>
    </div>
    <form method="POST" style="margin-top:14px">
      <input type="hidden" name="action" value="logout">
      <button type="submit" class="btn btn-ghost btn-sm" style="width:100%;justify-content:center">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1"/></svg>
        Sign out
      </button>
    </form>
  </div>
</aside>
<div class="main-content">
  <div class="topbar">
    <div class="topbar-title">
      <?php $titles=['dashboard'=>'Dashboard','reports'=>'Report Generator','user_management'=>'User Management','enrollment_tx'=>'Course Enrollments','borrowing_tx'=>'Library Borrowings','payment_tx'=>'Tuition Payments']; echo $titles[$page]??ucfirst($page); ?>
    </div>
    <div class="topbar-meta"><?= date('l, F j, Y') ?></div>
  </div>
  <div class="page-body">

<?php else: ?>
<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;background:var(--bg)">
  <div style="position:fixed;top:0;left:0;right:0;bottom:0;overflow:hidden;pointer-events:none;z-index:0">
    <div style="position:absolute;top:-200px;right:-100px;width:600px;height:600px;background:radial-gradient(circle,rgba(59,130,246,.07) 0%,transparent 70%);border-radius:50%"></div>
    <div style="position:absolute;bottom:-200px;left:-100px;width:500px;height:500px;background:radial-gradient(circle,rgba(139,92,246,.06) 0%,transparent 70%);border-radius:50%"></div>
  </div>
  <div style="position:relative;z-index:1;width:100%;max-width:440px">
<?php endif; ?>
