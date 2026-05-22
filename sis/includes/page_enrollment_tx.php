<?php
// Course Enrollment Transactions Page

// Search & filter
$search       = trim($_GET['q'] ?? '');
$filter_dept  = $_GET['dept'] ?? '';
$filter_sem   = $_GET['semester'] ?? '';

$where  = ['1=1'];
$params = [];
if ($search !== '') {
    $where[]  = "(s.first_name LIKE ? OR s.last_name LIKE ? OR c.course_name LIKE ?)";
    $like     = "%$search%";
    $params   = array_merge($params, [$like, $like, $like]);
}
if ($filter_dept !== '') {
    $where[]  = "d.department_name = ?";
    $params[] = $filter_dept;
}
if ($filter_sem !== '') {
    $where[]  = "e.semester = ?";
    $params[] = $filter_sem;
}

$sql_where = implode(' AND ', $where);
$tx_enrollments = $db->fetchAll(
    "SELECT e.enrollment_id, e.semester,
            s.student_id, CONCAT(s.first_name, ' ', s.last_name) AS student_name,
            c.course_name, d.department_name AS dept,
            CONCAT(i.first_name, ' ', i.last_name) AS instructor_name
     FROM enrollments e
     JOIN students s ON e.student_id = s.student_id
     JOIN courses c ON e.course_id = c.course_id
     JOIN departments d ON s.department_id = d.department_id
     LEFT JOIN instructors i ON e.instructor_id = i.instructor_id
     WHERE $sql_where
     ORDER BY e.enrollment_id DESC",
    $params
);

// Fetch dropdown lists
$students_list = $db->fetchAll("SELECT student_id, CONCAT(first_name, ' ', last_name) AS name FROM students ORDER BY name");
$courses_list  = $db->fetchAll("SELECT course_id, course_name FROM courses ORDER BY course_name");
$instructors_list = $db->fetchAll("SELECT instructor_id, CONCAT(first_name, ' ', last_name) AS name FROM instructors ORDER BY name");
$depts_list = array_column($db->fetchAll("SELECT department_name FROM departments ORDER BY department_name"), 'department_name');
$semesters_list = ['1st Sem 2025', '2nd Sem 2025', '1st Semester 2025', '2nd Semester 2025'];

// Flash messages
$flash = $_SESSION['tx_msg'] ?? null;
unset($_SESSION['tx_msg']);
?>

<div class="page-header" style="display:flex;align-items:flex-start;justify-content:space-between;gap:16px">
  <div>
    <div class="page-title">Course Enrollment Transactions</div>
    <div class="page-desc">Process and manage student registrations for academic courses.</div>
  </div>
  <button class="btn" onclick="openModal('enrollModal')">
    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 4v16m8-8H4"/></svg>
    Enroll Student
  </button>
</div>

<?php if ($flash): ?>
<div class="alert alert-<?= $flash['type']==='success'?'success':'error' ?>" style="margin-bottom:20px">
  <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px">
    <?php if($flash['type']==='success'): ?><path stroke-linecap="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/><?php else: ?><path stroke-linecap="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/><?php endif; ?>
  </svg>
  <?= htmlspecialchars($flash['text']) ?>
</div>
<?php endif; ?>

<!-- Search & Filter Bar -->
<div class="card" style="margin-bottom:20px;padding:16px 20px">
  <form method="GET" action="index.php" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end">
    <input type="hidden" name="page" value="enrollment_tx">
    <div style="flex:1;min-width:200px">
      <label>Search Student or Course</label>
      <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Student name, course name…">
    </div>
    <div style="min-width:150px">
      <label>Department</label>
      <select name="dept">
        <option value="">All Departments</option>
        <?php foreach($depts_list as $d): ?>
        <option value="<?= htmlspecialchars($d) ?>" <?= $filter_dept===$d?'selected':'' ?>><?= htmlspecialchars($d) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div style="min-width:150px">
      <label>Semester</label>
      <select name="semester">
        <option value="">All Semesters</option>
        <?php foreach($semesters_list as $s): ?>
        <option value="<?= htmlspecialchars($s) ?>" <?= $filter_sem===$s?'selected':'' ?>><?= htmlspecialchars($s) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div style="display:flex;gap:8px">
      <button type="submit" class="btn btn-sm">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/></svg>
        Filter
      </button>
      <a href="index.php?page=enrollment_tx" class="btn btn-ghost btn-sm">Clear</a>
    </div>
  </form>
</div>

<!-- Transaction Table -->
<div class="card">
  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
    <div>
      <span style="font-family:var(--font-head);font-weight:600;font-size:15px">Enrollment Records</span>
      <span style="font-size:12px;color:var(--text2);margin-left:10px"><?= count($tx_enrollments) ?> record<?= count($tx_enrollments)!==1?'s':'' ?> found</span>
    </div>
  </div>
  <div style="overflow-x:auto">
    <table>
      <thead>
        <tr>
          <th>Tx ID</th>
          <th>Student Name</th>
          <th>Department</th>
          <th>Course Enrolled</th>
          <th>Instructor Assigned</th>
          <th>Semester</th>
          <?php if ($_SESSION['role'] === 'Administrator'): ?><th>Actions</th><?php endif; ?>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($tx_enrollments)): ?>
        <tr><td colspan="7" style="text-align:center;color:var(--text3);padding:32px">No enrollment transactions found.</td></tr>
        <?php endif; ?>
        <?php foreach($tx_enrollments as $tx): ?>
        <tr>
          <td style="color:var(--text3);font-family:monospace">#ENR-<?= str_pad($tx['enrollment_id'], 5, '0', STR_PAD_LEFT) ?></td>
          <td>
            <div style="font-weight:500"><?= htmlspecialchars($tx['student_name']) ?></div>
            <div style="font-size:11px;color:var(--text3)">ID: <?= $tx['student_id'] ?></div>
          </td>
          <td><span class="badge badge-blue"><?= htmlspecialchars($tx['dept']) ?></span></td>
          <td style="color:var(--text2);font-weight:500"><?= htmlspecialchars($tx['course_name']) ?></td>
          <td style="color:var(--text2)"><?= htmlspecialchars($tx['instructor_name'] ?: 'Not Assigned') ?></td>
          <td>
            <span class="badge badge-purple"><?= htmlspecialchars($tx['semester']) ?></span>
          </td>
          <?php if ($_SESSION['role'] === 'Administrator'): ?>
          <td>
            <form method="POST" style="display:inline">
              <input type="hidden" name="action" value="delete_enrollment">
              <input type="hidden" name="enrollment_id" value="<?= $tx['enrollment_id'] ?>">
              <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Permanently delete this enrollment record?')" title="Delete">
                <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                Delete
              </button>
            </form>
          </td>
          <?php endif; ?>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- ── ENROLL STUDENT MODAL ────────────────────────────────────────────────── -->
<div class="modal-overlay" id="enrollModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">New Course Enrollment</div>
      <button class="modal-close" onclick="closeModal('enrollModal')">&times;</button>
    </div>
    <div class="modal-body">
      <form method="POST">
        <input type="hidden" name="action" value="add_enrollment">
        
        <div class="field">
          <label>Select Student</label>
          <select name="student_id" required>
            <option value="">-- Choose Student --</option>
            <?php foreach($students_list as $s): ?>
            <option value="<?= $s['student_id'] ?>"><?= htmlspecialchars($s['name']) ?> (ID: <?= $s['student_id'] ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="field">
          <label>Select Course</label>
          <select name="course_id" required>
            <option value="">-- Choose Course --</option>
            <?php foreach($courses_list as $c): ?>
            <option value="<?= $c['course_id'] ?>"><?= htmlspecialchars($c['course_name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="field">
          <label>Select Instructor</label>
          <select name="instructor_id" required>
            <option value="">-- Choose Instructor --</option>
            <?php foreach($instructors_list as $i): ?>
            <option value="<?= $i['instructor_id'] ?>"><?= htmlspecialchars($i['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="field">
          <label>Semester</label>
          <select name="semester" required>
            <?php foreach($semesters_list as $sem): ?>
            <option value="<?= htmlspecialchars($sem) ?>"><?= htmlspecialchars($sem) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:24px">
          <button type="button" class="btn btn-ghost" onclick="closeModal('enrollModal')">Cancel</button>
          <button type="submit" class="btn">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 4v16m8-8H4"/></svg>
            Enroll Student
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function openModal(id) {
  document.getElementById(id).classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeModal(id) {
  document.getElementById(id).classList.remove('open');
  document.body.style.overflow = '';
}
document.querySelectorAll('.modal-overlay').forEach(o => {
  o.addEventListener('click', e => { if (e.target === o) closeModal(o.id); });
});
</script>
