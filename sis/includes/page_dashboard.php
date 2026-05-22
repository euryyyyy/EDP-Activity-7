<?php
$dept_counts = [];
foreach ($students as $s) {
    $dept_counts[$s['dept']] = ($dept_counts[$s['dept']] ?? 0) + 1;
}
arsort($dept_counts);

$users_count = 0;
try {
    $users_count = $db->fetchOne("SELECT COUNT(*) AS c FROM users")['c'] ?? 0;
} catch (Exception $e) {}
?>

<div class="page-header">
  <div class="page-title">Welcome back, <?= htmlspecialchars(explode(' ', $_SESSION['name']??'Admin')[0]) ?> 👋</div>
  <div class="page-desc">Here's an overview of the Student Information System.</div>
</div>

<?php if ($db_error): ?>
<div class="alert alert-error" style="margin-bottom:24px">
  <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><path stroke-linecap="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
  Database error: <?= htmlspecialchars($db_error) ?>
</div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px">
  <?php
  $stats = [
    ['label'=>'Total Students','val'=>count($students),'icon'=>'<path stroke-linecap="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197"/>','color'=>'#3b82f6'],
    ['label'=>'Departments','val'=>count($departments),'icon'=>'<path stroke-linecap="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>','color'=>'#8b5cf6'],
    ['label'=>'Courses','val'=>count($courses),'icon'=>'<path stroke-linecap="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>','color'=>'#10b981'],
    ['label'=>'System Users','val'=>$users_count,'icon'=>'<path stroke-linecap="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>','color'=>'#f59e0b'],
  ];
  foreach($stats as $s): ?>
  <div class="card" style="padding:20px;display:flex;align-items:center;gap:16px">
    <div style="width:44px;height:44px;border-radius:12px;background:<?= $s['color'] ?>22;display:flex;align-items:center;justify-content:center;flex-shrink:0">
      <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="<?= $s['color'] ?>" stroke-width="1.8"><?= $s['icon'] ?></svg>
    </div>
    <div>
      <div style="font-size:24px;font-weight:700;font-family:var(--font-head);color:var(--text)"><?= $s['val'] ?></div>
      <div style="font-size:12px;color:var(--text2)"><?= $s['label'] ?></div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:16px;margin-bottom:24px">
  <div class="card">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
      <div>
        <div style="font-family:var(--font-head);font-weight:600;font-size:15px">Students by Department</div>
        <div style="font-size:12px;color:var(--text2);margin-top:2px">Distribution across all departments</div>
      </div>
    </div>
    <?php foreach($dept_counts as $dept=>$count): $pct = count($students) ? round($count/count($students)*100) : 0; ?>
    <div style="margin-bottom:14px">
      <div style="display:flex;justify-content:space-between;margin-bottom:5px">
        <span style="font-size:12px;color:var(--text)"><?= htmlspecialchars($dept) ?></span>
        <span style="font-size:12px;color:var(--text2)"><?= $count ?> student<?= $count>1?'s':'' ?> (<?= $pct ?>%)</span>
      </div>
      <div style="height:6px;background:var(--surface2);border-radius:3px;overflow:hidden">
        <div style="height:100%;width:<?= $pct ?>%;background:var(--accent);border-radius:3px;transition:width .5s"></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="card">
    <div style="font-family:var(--font-head);font-weight:600;font-size:15px;margin-bottom:4px">Quick Stats</div>
    <div style="font-size:12px;color:var(--text2);margin-bottom:16px">Enrollment overview</div>
    <?php
    $sem_counts = [];
    foreach ($students as $s) $sem_counts[$s['semester']] = ($sem_counts[$s['semester']] ?? 0) + 1;
    $colors = ['1st Semester 2025'=>'var(--accent)','2nd Semester 2025'=>'#8b5cf6','1st Sem 2025'=>'var(--accent)','2nd Sem 2025'=>'#8b5cf6'];
    foreach($sem_counts as $sem=>$cnt):
      $c=$colors[$sem]??'var(--text2)';
    ?>
    <div style="background:var(--surface2);border-radius:var(--radius);padding:14px 16px;margin-bottom:12px">
      <div style="font-size:11px;color:var(--text2);margin-bottom:4px"><?= htmlspecialchars($sem) ?></div>
      <div style="font-size:28px;font-weight:700;font-family:var(--font-head);color:<?= $c ?>"><?= $cnt ?></div>
      <div style="font-size:11px;color:var(--text3)">students enrolled</div>
    </div>
    <?php endforeach; ?>
    <a href="index.php?page=reports" class="btn btn-ghost btn-sm" style="width:100%;justify-content:center;margin-top:4px">
      View Full Reports →
    </a>
  </div>
</div>

<div class="card">
  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
    <div>
      <div style="font-family:var(--font-head);font-weight:600;font-size:15px">All Students</div>
      <div style="font-size:12px;color:var(--text2);margin-top:2px">Registered students in the system</div>
    </div>
    <a href="index.php?page=reports" class="btn btn-sm">Generate Report</a>
  </div>
  <div style="overflow-x:auto">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Student Name</th>
          <th>Department</th>
          <th>Course</th>
          <th>Semester</th>
          <th>Birthdate</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($students as $s): ?>
        <tr>
          <td style="color:var(--text3)"><?= $s['id'] ?></td>
          <td style="font-weight:500"><?= htmlspecialchars($s['name']) ?></td>
          <td><span class="badge badge-blue"><?= htmlspecialchars($s['dept']) ?></span></td>
          <td style="color:var(--text2)"><?= htmlspecialchars($s['course']) ?></td>
          <td><?php
            $sc=['1st Semester 2025'=>'badge-green','2nd Semester 2025'=>'badge-purple',
                 '1st Sem 2025'=>'badge-green','2nd Sem 2025'=>'badge-purple'];
            $cls=$sc[$s['semester']]??'badge-amber';
          ?><span class="badge <?= $cls ?>"><?= htmlspecialchars($s['semester']) ?></span></td>
          <td style="color:var(--text2)"><?= $s['bdate'] ? date('M j, Y', strtotime($s['bdate'])) : '—' ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($students)): ?>
        <tr><td colspan="6" style="text-align:center;color:var(--text3);padding:32px">No student records found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
