<?php
$in_layout = isset($_SESSION['logged_in']);
if(!$in_layout): ?>
<div style="max-width:640px;margin:0 auto;padding:24px 0">
  <div style="text-align:center;margin-bottom:32px">
    <div style="display:inline-flex;width:52px;height:52px;background:var(--accent);border-radius:14px;align-items:center;justify-content:center;font-family:var(--font-head);font-weight:800;font-size:24px;color:#fff;margin-bottom:16px">S</div>
    <h1 style="font-family:var(--font-head);font-size:24px;font-weight:700;color:var(--text)">About SIS Portal</h1>
    <p style="font-size:13px;color:var(--text2);margin-top:4px">Student Information System</p>
  </div>
<?php else: ?>
<div class="page-header">
  <div class="page-title">About the Program</div>
  <div class="page-desc">System overview, version info, and development credits.</div>
</div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
  <?php
  $info=[
    ['label'=>'System Name','val'=>'SIS Portal — Student Information System'],
    ['label'=>'Version','val'=>'1.0.0'],
    ['label'=>'Database','val'=>'MySQL 9.6 / student_information_system'],
    ['label'=>'Backend','val'=>'PHP 8.x'],
    ['label'=>'Academic Year','val'=>'2025–2026'],
    ['label'=>'Status','val'=>'Active / Production'],
  ];
  foreach($info as $i): ?>
  <div class="card" style="padding:16px 18px">
    <div style="font-size:10px;font-weight:600;color:var(--text3);letter-spacing:.06em;text-transform:uppercase;margin-bottom:4px"><?= $i['label'] ?></div>
    <div style="font-size:14px;font-weight:500;color:var(--text)"><?= $i['val'] ?></div>
  </div>
  <?php endforeach; ?>
</div>

<div class="card" style="margin-bottom:16px">
  <div style="font-family:var(--font-head);font-weight:600;font-size:16px;margin-bottom:12px">System Overview</div>
  <p style="font-size:13px;color:var(--text2);line-height:1.8;margin-bottom:12px">
    The <strong style="color:var(--text)">Student Information System (SIS Portal)</strong> is a web-based academic management platform
    designed to streamline the administration of student records, course enrollments, department management,
    and faculty assignments within an educational institution.
  </p>
  <p style="font-size:13px;color:var(--text2);line-height:1.8">
    Built on PHP and MySQL, the system provides administrators with tools to manage 10 departments,
    10 academic courses, and a growing roster of students and instructors — all from a single unified interface
    with role-based access control and real-time report generation.
  </p>
</div>

<div class="card" style="margin-bottom:16px">
  <div style="font-family:var(--font-head);font-weight:600;font-size:16px;margin-bottom:16px">Key Modules</div>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
    <?php
    $modules=[
      ['icon'=>'<path stroke-linecap="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4"/>','title'=>'Authentication','desc'=>'Secure login, session management, password recovery'],
      ['icon'=>'<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>','title'=>'Dashboard','desc'=>'Overview of students, enrollments, and departments'],
      ['icon'=>'<path stroke-linecap="round" d="M9 17v-2m3 2v-4m3 4v-6M5 20h14a2 2 0 002-2V6l-5-5H5a2 2 0 00-2 2v14a2 2 0 002 2z"/>','title'=>'Report Generator','desc'=>'Filterable reports with CSV and PDF export'],
      ['icon'=>'<path stroke-linecap="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>','title'=>'Database Triggers','desc'=>'INSERT, UPDATE, DELETE triggers on enrollment events'],
    ];
    foreach($modules as $m): ?>
    <div style="display:flex;gap:12px;background:var(--surface2);border-radius:var(--radius);padding:14px 16px">
      <div style="width:36px;height:36px;border-radius:8px;background:var(--accent-glow);display:flex;align-items:center;justify-content:center;flex-shrink:0">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="var(--accent2)" stroke-width="1.8"><?= $m['icon'] ?></svg>
      </div>
      <div>
        <div style="font-size:13px;font-weight:500;color:var(--text);margin-bottom:2px"><?= $m['title'] ?></div>
        <div style="font-size:12px;color:var(--text2);line-height:1.5"><?= $m['desc'] ?></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<div class="card" style="margin-bottom:16px">
  <div style="font-family:var(--font-head);font-weight:600;font-size:16px;margin-bottom:16px">Database Schema</div>
  <div style="display:flex;flex-wrap:wrap;gap:8px">
    <?php foreach(['students','instructors','courses','departments','enrollments','student_enrollment_report','instructor_assignment_report','department_student_report'] as $t): ?>
    <span class="badge badge-blue" style="font-size:12px;padding:5px 12px;font-family:monospace"><?= $t ?></span>
    <?php endforeach; ?>
  </div>
  <p style="font-size:12px;color:var(--text3);margin-top:12px">Tables and views exported from <code style="background:var(--surface2);padding:1px 6px;border-radius:4px">student_information_system</code> database — MySQL dump generated 2026-02-27.</p>
</div>

<div class="card">
  <div style="font-family:var(--font-head);font-weight:600;font-size:16px;margin-bottom:16px">Developed by</div>
  <div style="display:flex;align-items:center;gap:14px">
    <div style="width:48px;height:48px;border-radius:50%;background:var(--accent);display:flex;align-items:center;justify-content:center;font-family:var(--font-head);font-weight:700;font-size:18px;color:#fff;flex-shrink:0">LC</div>
    <div>
      <div style="font-size:15px;font-weight:500;color:var(--text)">Loyd Casasis</div>
      <div style="font-size:12px;color:var(--text2)">Information Technology &mdash; 2025</div>
      <div style="font-size:12px;color:var(--text3);margin-top:2px">Activity 2 &amp; 3 &mdash; Database Design &amp; Triggers</div>
    </div>
  </div>
</div>

<?php if(!$in_layout): ?>
<p style="text-align:center;margin-top:24px;font-size:12px;color:var(--text3)">
  <a href="index.php?page=login">← Back to login</a>
</p>
</div>
<?php endif; ?>
<!-- Updated by collaborator account -->

