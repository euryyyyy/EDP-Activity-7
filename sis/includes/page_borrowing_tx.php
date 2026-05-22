<?php
// Library Book Borrowing Transactions Page

// Search & filter
$search        = trim($_GET['q'] ?? '');
$filter_status = $_GET['status'] ?? '';

$where  = ['1=1'];
$params = [];
if ($search !== '') {
    $where[]  = "(s.first_name LIKE ? OR s.last_name LIKE ? OR b.title LIKE ? OR b.author LIKE ?)";
    $like     = "%$search%";
    $params   = array_merge($params, [$like, $like, $like, $like]);
}
if ($filter_status !== '') {
    $where[]  = "bb.status = ?";
    $params[] = $filter_status;
}

$sql_where = implode(' AND ', $where);
$tx_borrowings = $db->fetchAll(
    "SELECT bb.borrow_id, bb.borrow_date, bb.due_date, bb.return_date, bb.status,
            s.student_id, CONCAT(s.first_name, ' ', s.last_name) AS student_name,
            b.book_id, b.title AS book_title, b.author AS book_author, b.category AS book_category,
            CONCAT(u.first_name, ' ', u.last_name) AS staff_name
     FROM book_borrowings bb
     JOIN students s ON bb.student_id = s.student_id
     JOIN books b ON bb.book_id = b.book_id
     LEFT JOIN users u ON bb.processed_by = u.user_id
     WHERE $sql_where
     ORDER BY bb.borrow_id DESC",
    $params
);

// Fetch dropdown lists
$students_list = $db->fetchAll("SELECT student_id, CONCAT(first_name, ' ', last_name) AS name FROM students ORDER BY name");
$books_list    = $db->fetchAll("SELECT book_id, title, author, available_copies, total_copies FROM books ORDER BY title");

// Flash messages
$flash = $_SESSION['tx_msg'] ?? null;
unset($_SESSION['tx_msg']);
?>

<div class="page-header" style="display:flex;align-items:flex-start;justify-content:space-between;gap:16px">
  <div>
    <div class="page-title">Library Book Borrowing</div>
    <div class="page-desc">Process student book loans, manage returns, and monitor overdue items.</div>
  </div>
  <button class="btn" onclick="openModal('borrowModal')">
    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 4v16m8-8H4"/></svg>
    Issue Book Loan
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
    <input type="hidden" name="page" value="borrowing_tx">
    <div style="flex:1;min-width:200px">
      <label>Search Student or Book</label>
      <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Student name, book title, author…">
    </div>
    <div style="min-width:180px">
      <label>Status</label>
      <select name="status">
        <option value="">All Statuses</option>
        <option value="Borrowed" <?= $filter_status==='Borrowed'?'selected':'' ?>>Borrowed (Active)</option>
        <option value="Returned" <?= $filter_status==='Returned'?'selected':'' ?>>Returned</option>
        <option value="Overdue" <?= $filter_status==='Overdue'?'selected':'' ?>>Overdue</option>
      </select>
    </div>
    <div style="display:flex;gap:8px">
      <button type="submit" class="btn btn-sm">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/></svg>
        Filter
      </button>
      <a href="index.php?page=borrowing_tx" class="btn btn-ghost btn-sm">Clear</a>
    </div>
  </form>
</div>

<!-- Transaction Table -->
<div class="card">
  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
    <div>
      <span style="font-family:var(--font-head);font-weight:600;font-size:15px">Borrowing Transactions</span>
      <span style="font-size:12px;color:var(--text2);margin-left:10px"><?= count($tx_borrowings) ?> record<?= count($tx_borrowings)!==1?'s':'' ?> found</span>
    </div>
  </div>
  <div style="overflow-x:auto">
    <table>
      <thead>
        <tr>
          <th>Tx ID</th>
          <th>Student Name</th>
          <th>Book Details</th>
          <th>Borrow Date</th>
          <th>Due Date</th>
          <th>Return Date</th>
          <th>Status</th>
          <th>Processed By</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($tx_borrowings)): ?>
        <tr><td colspan="9" style="text-align:center;color:var(--text3);padding:32px">No borrowing transactions found.</td></tr>
        <?php endif; ?>
        <?php foreach($tx_borrowings as $tx): ?>
        <tr>
          <td style="color:var(--text3);font-family:monospace">#TXB-<?= str_pad($tx['borrow_id'], 5, '0', STR_PAD_LEFT) ?></td>
          <td>
            <div style="font-weight:500"><?= htmlspecialchars($tx['student_name']) ?></div>
            <div style="font-size:11px;color:var(--text3)">ID: <?= $tx['student_id'] ?></div>
          </td>
          <td>
            <div style="font-weight:500;color:var(--text)"><?= htmlspecialchars($tx['book_title']) ?></div>
            <div style="font-size:11px;color:var(--text2)">by <?= htmlspecialchars($tx['book_author']) ?> | <span style="color:var(--accent2)"><?= htmlspecialchars($tx['book_category']) ?></span></div>
          </td>
          <td style="color:var(--text2)"><?= date('M j, Y', strtotime($tx['borrow_date'])) ?></td>
          <td style="color:var(--text2)"><?= date('M j, Y', strtotime($tx['due_date'])) ?></td>
          <td style="color:var(--text2)">
            <?= $tx['return_date'] ? date('M j, Y', strtotime($tx['return_date'])) : '<span style="color:var(--text3)">&mdash;</span>' ?>
          </td>
          <td>
            <?php 
            $badges = ['Borrowed'=>'badge-amber', 'Returned'=>'badge-green', 'Overdue'=>'badge-red'];
            $b_cls = $badges[$tx['status']] ?? 'badge-gray';
            ?>
            <span class="badge <?= $b_cls ?>"><?= $tx['status'] ?></span>
          </td>
          <td style="color:var(--text3);font-size:12px"><?= htmlspecialchars($tx['staff_name'] ?: 'System') ?></td>
          <td>
            <div style="display:flex;gap:6px">
              <?php if ($tx['status'] !== 'Returned'): ?>
              <form method="POST" style="display:inline">
                <input type="hidden" name="action" value="return_book">
                <input type="hidden" name="borrow_id" value="<?= $tx['borrow_id'] ?>">
                <input type="hidden" name="return_date" value="<?= date('Y-m-d') ?>">
                <button type="submit" class="btn btn-success btn-sm">
                  <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M5 13l4 4L19 7"/></svg>
                  Return Book
                </button>
              </form>
              <?php endif; ?>
              
              <?php if ($_SESSION['role'] === 'Administrator'): ?>
              <form method="POST" style="display:inline">
                <input type="hidden" name="action" value="delete_borrowing">
                <input type="hidden" name="borrow_id" value="<?= $tx['borrow_id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Permanently delete this transaction record?')" title="Delete">
                  <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
              </form>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- ── BORROW BOOK MODAL ───────────────────────────────────────────────────── -->
<div class="modal-overlay" id="borrowModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Issue Book Loan</div>
      <button class="modal-close" onclick="closeModal('borrowModal')">&times;</button>
    </div>
    <div class="modal-body">
      <form method="POST">
        <input type="hidden" name="action" value="borrow_book">
        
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
          <label>Select Book</label>
          <select name="book_id" required>
            <option value="">-- Choose Book --</option>
            <?php foreach($books_list as $b): ?>
            <option value="<?= $b['book_id'] ?>" <?= $b['available_copies']<=0 ? 'disabled' : '' ?>>
              <?= htmlspecialchars($b['title']) ?> by <?= htmlspecialchars($b['author']) ?> 
              (Available: <?= $b['available_copies'] ?>/<?= $b['total_copies'] ?>)
            </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0 16px">
          <div class="field">
            <label>Borrow Date</label>
            <input type="date" name="borrow_date" value="<?= date('Y-m-d') ?>" required>
          </div>
          <div class="field">
            <label>Due Date</label>
            <input type="date" name="due_date" value="<?= date('Y-m-d', strtotime('+14 days')) ?>" required>
          </div>
        </div>

        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:24px">
          <button type="button" class="btn btn-ghost" onclick="closeModal('borrowModal')">Cancel</button>
          <button type="submit" class="btn">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 4v16m8-8H4"/></svg>
            Confirm Loan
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
