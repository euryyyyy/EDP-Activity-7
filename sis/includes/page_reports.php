<?php
// Report Generator Page with Data Grid & Excel Export
// (Excel Export handler moved to index.php to prevent "headers already sent" warning)

// Active Tab
$active_tab = $_GET['tab'] ?? 'enrollments';
if (!in_array($active_tab, ['enrollments', 'borrowings', 'payments'])) {
    $active_tab = 'enrollments';
}

// Fetch filter options
$depts_list = array_column($db->fetchAll("SELECT department_name FROM departments ORDER BY department_name"), 'department_name');
$semesters_list = ['1st Sem 2025', '2nd Sem 2025', '1st Semester 2025', '2nd Semester 2025'];
$methods_list = ['Cash', 'GCash', 'Bank Transfer', 'Credit Card'];

// Flash messages
$flash = $_SESSION['tx_msg'] ?? null;
unset($_SESSION['tx_msg']);
?>

<div class="page-header">
  <div class="page-title">Report Generation Module</div>
  <div class="page-desc">Filter system transactions, view them in a styled data grid, and export them to formatted Excel templates.</div>
</div>

<?php if ($flash): ?>
<div class="alert alert-<?= $flash['type']==='success'?'success':'error' ?>" style="margin-bottom:20px">
  <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px">
    <?php if($flash['type']==='success'): ?><path stroke-linecap="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/><?php else: ?><path stroke-linecap="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/><?php endif; ?>
  </svg>
  <?= htmlspecialchars($flash['text']) ?>
</div>
<?php endif; ?>

<!-- Tabs navigation -->
<div style="display:flex;gap:4px;border-bottom:1px solid var(--border);margin-bottom:24px">
  <a href="index.php?page=reports&tab=enrollments" class="btn btn-sm <?= $active_tab==='enrollments'?'':'btn-ghost' ?>" style="border-bottom-left-radius:0;border-bottom-right-radius:0;padding:12px 24px;border-bottom:none">
    Course Enrollments
  </a>
  <a href="index.php?page=reports&tab=borrowings" class="btn btn-sm <?= $active_tab==='borrowings'?'':'btn-ghost' ?>" style="border-bottom-left-radius:0;border-bottom-right-radius:0;padding:12px 24px;border-bottom:none">
    Book Borrowings
  </a>
  <a href="index.php?page=reports&tab=payments" class="btn btn-sm <?= $active_tab==='payments'?'':'btn-ghost' ?>" style="border-bottom-left-radius:0;border-bottom-right-radius:0;padding:12px 24px;border-bottom:none">
    Tuition Payments
  </a>
</div>

<!-- Tab Content -->
<?php if ($active_tab === 'enrollments'): 
    $f_dept = $_GET['f_dept'] ?? '';
    $f_sem = $_GET['f_sem'] ?? '';

    $where = ['1=1'];
    $params = [];
    if ($f_dept !== '') { $where[] = "d.department_name = ?"; $params[] = $f_dept; }
    if ($f_sem !== '') { $where[] = "e.semester = ?"; $params[] = $f_sem; }

    $sql_where = implode(' AND ', $where);
    $records = $db->fetchAll("
        SELECT e.enrollment_id, CONCAT(s.first_name, ' ', s.last_name) AS student_name,
               d.department_name AS dept, c.course_name AS course, 
               CONCAT(i.first_name, ' ', i.last_name) AS instructor, e.semester
        FROM enrollments e
        JOIN students s ON e.student_id = s.student_id
        JOIN courses c ON e.course_id = c.course_id
        JOIN departments d ON s.department_id = d.department_id
        LEFT JOIN instructors i ON e.instructor_id = i.instructor_id
        WHERE $sql_where
        ORDER BY e.enrollment_id DESC
    ", $params);
?>
<div style="display:grid;grid-template-columns:280px 1fr;gap:20px;align-items:start">
  <!-- Filter Sidebar -->
  <div>
    <div class="card" style="margin-bottom:16px">
      <div style="font-family:var(--font-head);font-weight:600;font-size:14px;margin-bottom:16px">Report Parameters</div>
      <form method="GET" action="index.php">
        <input type="hidden" name="page" value="reports">
        <input type="hidden" name="tab" value="enrollments">
        
        <div class="field">
          <label>Department</label>
          <select name="f_dept">
            <option value="">All Departments</option>
            <?php foreach($depts_list as $d): ?>
            <option value="<?= htmlspecialchars($d) ?>" <?= $f_dept===$d?'selected':'' ?>><?= htmlspecialchars($d) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="field">
          <label>Semester</label>
          <select name="f_sem">
            <option value="">All Semesters</option>
            <?php foreach($semesters_list as $s): ?>
            <option value="<?= htmlspecialchars($s) ?>" <?= $f_sem===$s?'selected':'' ?>><?= htmlspecialchars($s) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <button type="submit" class="btn btn-sm" style="width:100%;justify-content:center">
          Apply Filters
        </button>
      </form>
    </div>

    <!-- Export Action -->
    <div class="card" style="padding:16px 20px">
      <div style="font-size:11px;font-weight:600;color:var(--text2);margin-bottom:12px;text-transform:uppercase;letter-spacing:.04em">Excel Template Export</div>
      <form method="POST">
        <input type="hidden" name="action" value="export_excel">
        <input type="hidden" name="report_type" value="enrollments">
        <input type="hidden" name="filter_dept" value="<?= htmlspecialchars($f_dept) ?>">
        <input type="hidden" name="filter_sem" value="<?= htmlspecialchars($f_sem) ?>">
        <button type="submit" class="btn btn-success btn-sm" style="width:100%;justify-content:center;gap:6px">
          <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
          Export to MS Excel
        </button>
      </form>
    </div>
  </div>

  <!-- Data Grid -->
  <div>
    <div class="card">
      <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:20px;flex-wrap:wrap">
        <div>
          <span style="font-family:var(--font-head);font-weight:600;font-size:15px">Data Grid Control</span>
          <span style="font-size:12px;color:var(--text2);margin-left:10px" id="grid-count"><?= count($records) ?> records found</span>
        </div>
        <div style="max-width:240px;width:100%">
          <input type="text" id="live-search" placeholder="Type here to search grid…" style="padding:6px 12px;font-size:13px">
        </div>
      </div>

      <div style="overflow-x:auto">
        <table id="report-grid">
          <thead>
            <tr>
              <th>ID</th>
              <th>Student Name</th>
              <th>Department</th>
              <th>Course</th>
              <th>Instructor</th>
              <th>Semester</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($records)): ?>
            <tr><td colspan="6" style="text-align:center;color:var(--text3);padding:32px">No records match the active criteria.</td></tr>
            <?php endif; ?>
            <?php foreach($records as $r): ?>
            <tr class="grid-row">
              <td style="color:var(--text3);font-family:monospace">#<?= $r['enrollment_id'] ?></td>
              <td style="font-weight:500" class="searchable"><?= htmlspecialchars($r['student_name']) ?></td>
              <td class="searchable"><span class="badge badge-blue"><?= htmlspecialchars($r['dept']) ?></span></td>
              <td style="color:var(--text2)" class="searchable"><?= htmlspecialchars($r['course']) ?></td>
              <td style="color:var(--text2)" class="searchable"><?= htmlspecialchars($r['instructor'] ?: 'Unassigned') ?></td>
              <td><span class="badge badge-purple"><?= htmlspecialchars($r['semester']) ?></span></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php elseif ($active_tab === 'borrowings'): 
    $f_status = $_GET['f_status'] ?? '';

    $where = ['1=1'];
    $params = [];
    if ($f_status !== '') { $where[] = "bb.status = ?"; $params[] = $f_status; }

    $sql_where = implode(' AND ', $where);
    $records = $db->fetchAll("
        SELECT bb.borrow_id, CONCAT(s.first_name, ' ', s.last_name) AS student_name,
               b.title AS book_title, b.category AS book_category,
               bb.borrow_date, bb.due_date, bb.return_date, bb.status
        FROM book_borrowings bb
        JOIN students s ON bb.student_id = s.student_id
        JOIN books b ON bb.book_id = b.book_id
        WHERE $sql_where
        ORDER BY bb.borrow_id DESC
    ", $params);
?>
<div style="display:grid;grid-template-columns:280px 1fr;gap:20px;align-items:start">
  <!-- Filter Sidebar -->
  <div>
    <div class="card" style="margin-bottom:16px">
      <div style="font-family:var(--font-head);font-weight:600;font-size:14px;margin-bottom:16px">Report Parameters</div>
      <form method="GET" action="index.php">
        <input type="hidden" name="page" value="reports">
        <input type="hidden" name="tab" value="borrowings">
        
        <div class="field">
          <label>Borrowing Status</label>
          <select name="f_status">
            <option value="">All Statuses</option>
            <option value="Borrowed" <?= $f_status==='Borrowed'?'selected':'' ?>>Borrowed</option>
            <option value="Returned" <?= $f_status==='Returned'?'selected':'' ?>>Returned</option>
            <option value="Overdue" <?= $f_status==='Overdue'?'selected':'' ?>>Overdue</option>
          </select>
        </div>

        <button type="submit" class="btn btn-sm" style="width:100%;justify-content:center">
          Apply Filters
        </button>
      </form>
    </div>

    <!-- Export Action -->
    <div class="card" style="padding:16px 20px">
      <div style="font-size:11px;font-weight:600;color:var(--text2);margin-bottom:12px;text-transform:uppercase;letter-spacing:.04em">Excel Template Export</div>
      <form method="POST">
        <input type="hidden" name="action" value="export_excel">
        <input type="hidden" name="report_type" value="borrowings">
        <input type="hidden" name="filter_status" value="<?= htmlspecialchars($f_status) ?>">
        <button type="submit" class="btn btn-success btn-sm" style="width:100%;justify-content:center;gap:6px">
          <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
          Export to MS Excel
        </button>
      </form>
    </div>
  </div>

  <!-- Data Grid -->
  <div>
    <div class="card">
      <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:20px;flex-wrap:wrap">
        <div>
          <span style="font-family:var(--font-head);font-weight:600;font-size:15px">Data Grid Control</span>
          <span style="font-size:12px;color:var(--text2);margin-left:10px" id="grid-count"><?= count($records) ?> records found</span>
        </div>
        <div style="max-width:240px;width:100%">
          <input type="text" id="live-search" placeholder="Type here to search grid…" style="padding:6px 12px;font-size:13px">
        </div>
      </div>

      <div style="overflow-x:auto">
        <table id="report-grid">
          <thead>
            <tr>
              <th>ID</th>
              <th>Student Name</th>
              <th>Book Loaned</th>
              <th>Loan Date</th>
              <th>Due Date</th>
              <th>Return Date</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($records)): ?>
            <tr><td colspan="7" style="text-align:center;color:var(--text3);padding:32px">No records match the active criteria.</td></tr>
            <?php endif; ?>
            <?php foreach($records as $r): ?>
            <tr class="grid-row">
              <td style="color:var(--text3);font-family:monospace">#<?= $r['borrow_id'] ?></td>
              <td style="font-weight:500" class="searchable"><?= htmlspecialchars($r['student_name']) ?></td>
              <td class="searchable">
                <div style="font-weight:500;color:var(--text)"><?= htmlspecialchars($r['book_title']) ?></div>
                <div style="font-size:11px;color:var(--text3)"><?= htmlspecialchars($r['book_category']) ?></div>
              </td>
              <td style="color:var(--text2)"><?= date('M j, Y', strtotime($r['borrow_date'])) ?></td>
              <td style="color:var(--text2)"><?= date('M j, Y', strtotime($r['due_date'])) ?></td>
              <td style="color:var(--text2)">
                <?= $r['return_date'] ? date('M j, Y', strtotime($r['return_date'])) : '<span style="color:var(--text3)">Not Returned</span>' ?>
              </td>
              <td>
                <?php 
                $badges = ['Borrowed'=>'badge-amber', 'Returned'=>'badge-green', 'Overdue'=>'badge-red'];
                $b_cls = $badges[$r['status']] ?? 'badge-gray';
                ?>
                <span class="badge <?= $b_cls ?>"><?= $r['status'] ?></span>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php elseif ($active_tab === 'payments'): 
    $f_method = $_GET['f_method'] ?? '';

    $where = ['1=1'];
    $params = [];
    if ($f_method !== '') { $where[] = "p.payment_method = ?"; $params[] = $f_method; }

    $sql_where = implode(' AND ', $where);
    $records = $db->fetchAll("
        SELECT p.payment_id, p.reference_number, CONCAT(s.first_name, ' ', s.last_name) AS student_name,
               p.amount, p.payment_date, p.payment_method, p.remarks
        FROM payments p
        JOIN students s ON p.student_id = s.student_id
        WHERE $sql_where
        ORDER BY p.payment_id DESC
    ", $params);
?>
<div style="display:grid;grid-template-columns:280px 1fr;gap:20px;align-items:start">
  <!-- Filter Sidebar -->
  <div>
    <div class="card" style="margin-bottom:16px">
      <div style="font-family:var(--font-head);font-weight:600;font-size:14px;margin-bottom:16px">Report Parameters</div>
      <form method="GET" action="index.php">
        <input type="hidden" name="page" value="reports">
        <input type="hidden" name="tab" value="payments">
        
        <div class="field">
          <label>Payment Method</label>
          <select name="f_method">
            <option value="">All Methods</option>
            <?php foreach($methods_list as $m): ?>
            <option value="<?= htmlspecialchars($m) ?>" <?= $f_method===$m?'selected':'' ?>><?= htmlspecialchars($m) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <button type="submit" class="btn btn-sm" style="width:100%;justify-content:center">
          Apply Filters
        </button>
      </form>
    </div>

    <!-- Export Action -->
    <div class="card" style="padding:16px 20px">
      <div style="font-size:11px;font-weight:600;color:var(--text2);margin-bottom:12px;text-transform:uppercase;letter-spacing:.04em">Excel Template Export</div>
      <form method="POST">
        <input type="hidden" name="action" value="export_excel">
        <input type="hidden" name="report_type" value="payments">
        <input type="hidden" name="filter_method" value="<?= htmlspecialchars($f_method) ?>">
        <button type="submit" class="btn btn-success btn-sm" style="width:100%;justify-content:center;gap:6px">
          <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
          Export to MS Excel
        </button>
      </form>
    </div>
  </div>

  <!-- Data Grid -->
  <div>
    <div class="card">
      <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:20px;flex-wrap:wrap">
        <div>
          <span style="font-family:var(--font-head);font-weight:600;font-size:15px">Data Grid Control</span>
          <span style="font-size:12px;color:var(--text2);margin-left:10px" id="grid-count"><?= count($records) ?> records found</span>
        </div>
        <div style="max-width:240px;width:100%">
          <input type="text" id="live-search" placeholder="Type here to search grid…" style="padding:6px 12px;font-size:13px">
        </div>
      </div>

      <div style="overflow-x:auto">
        <table id="report-grid">
          <thead>
            <tr>
              <th>ID</th>
              <th>Reference Number</th>
              <th>Student Name</th>
              <th>Amount Paid</th>
              <th>Payment Date</th>
              <th>Method</th>
              <th>Remarks</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($records)): ?>
            <tr><td colspan="7" style="text-align:center;color:var(--text3);padding:32px">No records match the active criteria.</td></tr>
            <?php endif; ?>
            <?php foreach($records as $r): ?>
            <tr class="grid-row">
              <td style="color:var(--text3);font-family:monospace">#<?= $r['payment_id'] ?></td>
              <td style="font-family:monospace;font-weight:500;color:var(--accent2)" class="searchable"><?= htmlspecialchars($r['reference_number']) ?></td>
              <td style="font-weight:500" class="searchable"><?= htmlspecialchars($r['student_name']) ?></td>
              <td style="font-weight:600;color:var(--success)">₱<?= number_format($r['amount'], 2) ?></td>
              <td style="color:var(--text2)"><?= date('M j, Y', strtotime($r['payment_date'])) ?></td>
              <td>
                <?php 
                $badges = ['Cash'=>'badge-gray', 'GCash'=>'badge-green', 'Bank Transfer'=>'badge-blue', 'Credit Card'=>'badge-purple'];
                $b_cls = $badges[$r['payment_method']] ?? 'badge-blue';
                ?>
                <span class="badge <?= $b_cls ?>"><?= htmlspecialchars($r['payment_method']) ?></span>
              </td>
              <td style="color:var(--text2);font-size:12px" class="searchable"><?= htmlspecialchars($r['remarks'] ?: '-') ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- Client-side live search scripts -->
<script>
document.addEventListener('DOMContentLoaded', () => {
  const searchInput = document.getElementById('live-search');
  if (searchInput) {
    searchInput.addEventListener('keyup', (e) => {
      const q = e.target.value.toLowerCase().trim();
      const rows = document.querySelectorAll('.grid-row');
      let visibleCount = 0;
      
      rows.forEach(row => {
        let matches = false;
        const searchables = row.querySelectorAll('.searchable');
        searchables.forEach(cell => {
          if (cell.innerText.toLowerCase().includes(q)) {
            matches = true;
          }
        });
        
        if (matches || q === '') {
          row.style.display = '';
          visibleCount++;
        } else {
          row.style.display = 'none';
        }
      });
      
      const counter = document.getElementById('grid-count');
      if (counter) {
        counter.innerText = `${visibleCount} record${visibleCount !== 1 ? 's' : ''} found`;
      }
    });
  }
});
</script>
